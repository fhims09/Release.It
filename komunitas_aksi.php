<?php
require 'config/koneksi.php';
migrasi_komunitas_sekali($pdo);

$isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
    || (isset($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false);

function respon_json($data, $kode = 200) {
    http_response_code($kode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}

$aksi = $_POST['aksi'] ?? $_GET['aksi'] ?? '';

// 1. LOGOUT
if ($aksi === 'logout') {
    cek_csrf($isAjax);
    unset($_SESSION['pengguna']);
    session_regenerate_id(true);
    if ($isAjax) {
        respon_json(['sukses' => true, 'pesan' => 'Berhasil keluar dari akun.']);
    }
    header('Location: komunitas.php?pesan=logout_sukses');
    exit;
}

// 2. LOGIN PENGGUNA
if ($aksi === 'login') {
    cek_csrf($isAjax);
    $sekarang = time();
    $gagal = array_values(array_filter($_SESSION['komunitas_login_gagal'] ?? [], fn($w) => $sekarang - $w < 900));
    if (count($gagal) >= 5) {
        if ($isAjax) respon_json(['sukses' => false, 'pesan' => 'Terlalu banyak percobaan gagal. Coba lagi dalam 15 menit.'], 429);
        header('Location: komunitas.php?error=login_terkunci');
        exit;
    }
    $username = strtolower(trim($_POST['username'] ?? ''));
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        if ($isAjax) respon_json(['sukses' => false, 'pesan' => 'Username dan password wajib diisi.'], 400);
        header('Location: komunitas.php?error=login_kosong');
        exit;
    }

    $st = $pdo->prepare("SELECT * FROM pengguna WHERE username = ?");
    $st->execute([$username]);
    $user = $st->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        unset($_SESSION['komunitas_login_gagal']);
        $_SESSION['pengguna'] = [
            'id' => (int)$user['id'],
            'username' => $user['username'],
            'nama' => $user['nama']
        ];
        if ($isAjax) respon_json(['sukses' => true, 'pesan' => 'Selamat datang kembali, ' . $user['nama'] . '!', 'user' => $_SESSION['pengguna']]);
        header('Location: komunitas.php?pesan=login_sukses');
        exit;
    } else {
        $gagal[] = $sekarang;
        $_SESSION['komunitas_login_gagal'] = $gagal;
        if ($isAjax) respon_json(['sukses' => false, 'pesan' => 'Username atau password tidak sesuai.'], 401);
        header('Location: komunitas.php?error=login_gagal');
        exit;
    }
}

// 3. DAFTAR AKUN BARU
if ($aksi === 'daftar') {
    cek_csrf($isAjax);
    $username = strtolower(trim($_POST['username'] ?? ''));
    $nama = trim($_POST['nama'] ?? '');
    $password = $_POST['password'] ?? '';

    if (mb_strlen($username) < 3 || mb_strlen($username) > 30 || !preg_match('/^[a-z0-9_]+$/', $username)) {
        $msg = 'Username minimal 3 karakter (hanya huruf kecil, angka, dan underscore).';
        if ($isAjax) respon_json(['sukses' => false, 'pesan' => $msg], 400);
        header('Location: komunitas.php?error=username_tidak_valid');
        exit;
    }

    if (mb_strlen($nama) < 2 || mb_strlen($nama) > 50) {
        $msg = 'Nama panggilan 2 sampai 50 karakter.';
        if ($isAjax) respon_json(['sukses' => false, 'pesan' => $msg], 400);
        header('Location: komunitas.php?error=nama_tidak_valid');
        exit;
    }

    if (strlen($password) < 8) {
        $msg = 'Kata sandi minimal 8 karakter demi keamanan akunmu.';
        if ($isAjax) respon_json(['sukses' => false, 'pesan' => $msg], 400);
        header('Location: komunitas.php?error=password_pendek');
        exit;
    }

    // Cek duplikasi username
    $stCek = $pdo->prepare("SELECT id FROM pengguna WHERE username = ?");
    $stCek->execute([$username]);
    if ($stCek->fetch()) {
        $msg = 'Username ini sudah digunakan, silakan pilih username lain.';
        if ($isAjax) respon_json(['sukses' => false, 'pesan' => $msg], 409);
        header('Location: komunitas.php?error=username_sudah_dipakai');
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stInsert = $pdo->prepare("INSERT INTO pengguna (username, nama, password) VALUES (?, ?, ?)");
    $stInsert->execute([$username, $nama, $hash]);
    $newId = (int)$pdo->lastInsertId();

    session_regenerate_id(true);
    $_SESSION['pengguna'] = [
        'id' => $newId,
        'username' => $username,
        'nama' => $nama
    ];

    if ($isAjax) respon_json(['sukses' => true, 'pesan' => 'Pendaftaran berhasil. Selamat bergabung, ' . $nama . '!', 'user' => $_SESSION['pengguna']]);
    header('Location: komunitas.php?pesan=daftar_sukses');
    exit;
}

// 4. BUAT POSTINGAN BARU
if ($aksi === 'post_baru') {
    cek_csrf($isAjax);

    // Anti-bot jebakan
    if (!empty($_POST['website'])) {
        header('Location: komunitas.php');
        exit;
    }

    // Rate limiting
    $sekarang = time();
    $waktuKirim = array_values(array_filter($_SESSION['komunitas_kirim'] ?? [], function ($w) use ($sekarang) {
        return ($sekarang - $w) < 3600;
    }));
    if (count($waktuKirim) >= 10) {
        $msg = 'Kamu sudah membagikan banyak pesan dalam 1 jam terakhir. Istirahat sejenak ya.';
        if ($isAjax) respon_json(['sukses' => false, 'pesan' => $msg], 429);
        header('Location: komunitas.php?error=kirim_terlalu_banyak');
        exit;
    }

    $id_topik = (int)($_POST['id_topik'] ?? 0);
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    $mau_anonim = !empty($_POST['is_anonim']);
    $alias_input = trim($_POST['alias_anonim'] ?? '');

    $cekTopik = $pdo->prepare("SELECT id FROM komunitas_topik WHERE id = ?");
    $cekTopik->execute([$id_topik]);
    if (!$id_topik || !$cekTopik->fetch()) {
        $msg = 'Silakan pilih ruang topik cerita yang valid terlebih dahulu.';
        if ($isAjax) respon_json(['sukses' => false, 'pesan' => $msg], 400);
        header('Location: komunitas.php?error=topik_tidak_valid');
        exit;
    }

    if (mb_strlen($judul) < 3 || mb_strlen($judul) > 150) {
        $msg = 'Judul cerita 3 sampai 150 karakter.';
        if ($isAjax) respon_json(['sukses' => false, 'pesan' => $msg], 400);
        header('Location: komunitas.php?error=judul_tidak_valid');
        exit;
    }

    if (mb_strlen($isi) < 5 || mb_strlen($isi) > 2500) {
        $msg = 'Isi cerita minimal 5 karakter dan maksimal 2500 karakter.';
        if ($isAjax) respon_json(['sukses' => false, 'pesan' => $msg], 400);
        header('Location: komunitas.php?error=isi_tidak_valid');
        exit;
    }

    $userAktif = pengguna_aktif();
    $id_pengguna = null;
    $is_anonim = 1;
    $nama_pengirim = '';

    if ($userAktif && !$mau_anonim) {
        // Kirim dengan nama akun
        $id_pengguna = $userAktif['id'];
        $is_anonim = 0;
        $nama_pengirim = $userAktif['nama'];
    } else {
        // Kirim sebagai anonim
        $is_anonim = 1;
        $id_pengguna = null;
        if (nama_alias_valid($alias_input)) {
            $nama_pengirim = $alias_input;
        } else {
            $nama_pengirim = buat_alias_anonim();
        }
    }

    $st = $pdo->prepare("INSERT INTO komunitas_post (id_topik, id_pengguna, nama_pengirim, is_anonim, judul, isi) VALUES (?, ?, ?, ?, ?, ?)");
    $st->execute([$id_topik, $id_pengguna, $nama_pengirim, $is_anonim, $judul, $isi]);
    $newPostId = (int)$pdo->lastInsertId();
    $butuhBantuan = teks_berisiko($judul . ' ' . $isi);

    $waktuKirim[] = $sekarang;
    $_SESSION['komunitas_kirim'] = $waktuKirim;

    if ($isAjax) {
        respon_json([
            'sukses' => true,
            'pesan' => 'Ceritamu berhasil dibagikan ke ruang komunitas.',
            'post_id' => $newPostId,
            'bantuan' => $butuhBantuan
        ]);
    }
    header('Location: komunitas.php?pesan=post_sukses#post-' . $newPostId);
    exit;
}

// 5. BUAT BALASAN / DUKUNGAN PADA POSTINGAN
if ($aksi === 'balas_post') {
    cek_csrf($isAjax);

    $sekarang = time();
    $waktuBalas = array_values(array_filter($_SESSION['komunitas_balas'] ?? [], fn($w) => $sekarang - $w < 3600));
    if (count($waktuBalas) >= 30) {
        if ($isAjax) respon_json(['sukses' => false, 'pesan' => 'Batas 30 balasan per jam sudah tercapai. Istirahat sejenak ya.'], 429);
        header('Location: komunitas.php?error=balas_terlalu_banyak');
        exit;
    }

    $id_post = (int)($_POST['id_post'] ?? 0);
    $isi = trim($_POST['isi'] ?? '');
    $mau_anonim = !empty($_POST['is_anonim']);
    $alias_input = trim($_POST['alias_anonim'] ?? '');

    if (!$id_post || mb_strlen($isi) < 2 || mb_strlen($isi) > 1000) {
        $msg = 'Balasan harus berisi 2 sampai 1000 karakter.';
        if ($isAjax) respon_json(['sukses' => false, 'pesan' => $msg], 400);
        header('Location: komunitas.php?error=balasan_tidak_valid');
        exit;
    }

    // Pastikan post tujuan ada dan publik
    $cekPost = $pdo->prepare("SELECT id FROM komunitas_post WHERE id = ? AND status = 'publik'");
    $cekPost->execute([$id_post]);
    if (!$cekPost->fetch()) {
        $msg = 'Postingan tidak ditemukan.';
        if ($isAjax) respon_json(['sukses' => false, 'pesan' => $msg], 404);
        header('Location: komunitas.php?error=' . urlencode($msg));
        exit;
    }

    $userAktif = pengguna_aktif();
    $id_pengguna = null;
    $is_anonim = 1;
    $nama_pengirim = '';

    if ($userAktif && !$mau_anonim) {
        $id_pengguna = $userAktif['id'];
        $is_anonim = 0;
        $nama_pengirim = $userAktif['nama'];
    } else {
        $is_anonim = 1;
        $id_pengguna = null;
        if (nama_alias_valid($alias_input)) {
            $nama_pengirim = $alias_input;
        } else {
            $nama_pengirim = buat_alias_anonim();
        }
    }

    $st = $pdo->prepare("INSERT INTO komunitas_balasan (id_post, id_pengguna, nama_pengirim, is_anonim, isi) VALUES (?, ?, ?, ?, ?)");
    $st->execute([$id_post, $id_pengguna, $nama_pengirim, $is_anonim, $isi]);
    $newReplyId = (int)$pdo->lastInsertId();
    $waktuBalas[] = $sekarang;
    $_SESSION['komunitas_balas'] = $waktuBalas;
    $butuhBantuan = teks_berisiko($isi);

    if ($isAjax) {
        respon_json([
            'sukses' => true,
            'pesan' => 'Pesan dukungan berhasil dikirimkan.',
            'balasan' => [
                'id' => $newReplyId,
                'nama' => $nama_pengirim,
                'is_anonim' => $is_anonim,
                'isi' => $isi,
                'waktu' => 'baru saja'
            ],
            'bantuan' => $butuhBantuan
        ]);
    }
    header('Location: komunitas.php?pesan=balasan_sukses#post-' . $id_post);
    exit;
}

// 6. KIRIM REAKSI (PELUK, SEMANGAT, RELATE)
if ($aksi === 'reaksi') {
    cek_csrf(true);

    $id_post = (int)($_POST['id_post'] ?? 0);
    $tipe = $_POST['tipe'] ?? '';
    $daftarTipe = ['peluk', 'semangat', 'relate'];

    if (!$id_post || !in_array($tipe, $daftarTipe, true)) {
        respon_json(['sukses' => false, 'pesan' => 'Data reaksi tidak valid.'], 400);
    }

    $cekPostPublik = $pdo->prepare("SELECT id FROM komunitas_post WHERE id = ? AND status = 'publik'");
    $cekPostPublik->execute([$id_post]);
    if (!$cekPostPublik->fetch()) {
        respon_json(['sukses' => false, 'pesan' => 'Postingan tidak ditemukan.'], 404);
    }

    // Gunakan hash sesi untuk mencegah spamming reaksi berulang kali
    $kunciSesi = kunci_sesi_klien();

    // Cek apakah sudah pernah bereaksi dengan tipe yang sama
    $cek = $pdo->prepare("SELECT id FROM komunitas_reaksi WHERE id_post = ? AND tipe = ? AND kunci_sesi = ?");
    $cek->execute([$id_post, $tipe, $kunciSesi]);

    $kolom = 'reaksi_' . $tipe;
    $sudahPernah = $cek->fetch();

    if ($sudahPernah) {
        // Batalkan reaksi (toggle off)
        $pdo->prepare("DELETE FROM komunitas_reaksi WHERE id = ?")->execute([$sudahPernah['id']]);
        $pdo->prepare("UPDATE komunitas_post SET $kolom = GREATEST(0, $kolom - 1) WHERE id = ?")->execute([$id_post]);
        $status = 'dihapus';
    } else {
        // Tambahkan reaksi
        $pdo->prepare("INSERT INTO komunitas_reaksi (id_post, tipe, kunci_sesi) VALUES (?, ?, ?)")->execute([$id_post, $tipe, $kunciSesi]);
        $pdo->prepare("UPDATE komunitas_post SET $kolom = $kolom + 1 WHERE id = ?")->execute([$id_post]);
        $status = 'ditambah';
    }

    // Ambil angka reaksi terbaru
    $stHitung = $pdo->prepare("SELECT reaksi_peluk, reaksi_semangat, reaksi_relate FROM komunitas_post WHERE id = ?");
    $stHitung->execute([$id_post]);
    $hasil = $stHitung->fetch();

    respon_json([
        'sukses' => true,
        'status' => $status,
        'peluk' => (int)($hasil['reaksi_peluk'] ?? 0),
        'semangat' => (int)($hasil['reaksi_semangat'] ?? 0),
        'relate' => (int)($hasil['reaksi_relate'] ?? 0)
    ]);
}

// 7. EDIT/HAPUS POSTINGAN MILIK SENDIRI
if ($aksi === 'ubah_post') {
    cek_csrf($isAjax);
    $userAktif = pengguna_aktif();
    $id_post = (int)($_POST['id_post'] ?? 0);
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    if (!$userAktif) {
        if ($isAjax) respon_json(['sukses' => false, 'pesan' => 'Masuk ke akun dulu untuk mengubah cerita.'], 401);
        header('Location: komunitas.php?error=masuk_untuk_mengelola');
        exit;
    }
    $cek = $pdo->prepare("SELECT id FROM komunitas_post WHERE id=? AND id_pengguna=?");
    $cek->execute([$id_post, $userAktif['id']]);
    if (!$cek->fetch()) {
        if ($isAjax) respon_json(['sukses' => false, 'pesan' => 'Cerita itu tidak dapat kamu kelola.'], 403);
        header('Location: komunitas.php?error=tidak_diizinkan');
        exit;
    }
    if (mb_strlen($judul) < 3 || mb_strlen($judul) > 150 || mb_strlen($isi) < 5 || mb_strlen($isi) > 2500) {
        if ($isAjax) respon_json(['sukses' => false, 'pesan' => 'Judul harus 3-150 karakter dan isi cerita 5-2500 karakter.'], 400);
        header('Location: komunitas.php?error=isi_edit_tidak_valid');
        exit;
    }
    $pdo->prepare("UPDATE komunitas_post SET judul=?, isi=? WHERE id=? AND id_pengguna=?")
        ->execute([$judul, $isi, $id_post, $userAktif['id']]);
    if ($isAjax) {
        respon_json([
            'sukses' => true,
            'pesan' => 'Cerita berhasil diperbarui.',
            'post' => ['id' => $id_post, 'judul' => $judul, 'isi' => $isi],
            'bantuan' => teks_berisiko($judul . ' ' . $isi)
        ]);
    }
    header('Location: komunitas.php?pesan=edit_sukses#post-' . $id_post);
    exit;
}

if ($aksi === 'hapus_post') {
    cek_csrf($isAjax);
    $userAktif = pengguna_aktif();
    $id_post = (int)($_POST['id_post'] ?? 0);
    if (!$userAktif) {
        if ($isAjax) respon_json(['sukses' => false, 'pesan' => 'Masuk ke akun dulu untuk menghapus cerita.'], 401);
        header('Location: komunitas.php?error=masuk_untuk_mengelola');
        exit;
    }
    $stHapus = $pdo->prepare("DELETE FROM komunitas_post WHERE id=? AND id_pengguna=?");
    $stHapus->execute([$id_post, $userAktif['id']]);
    if ($isAjax) {
        if ($stHapus->rowCount() > 0) respon_json(['sukses' => true, 'pesan' => 'Cerita berhasil dihapus.']);
        respon_json(['sukses' => false, 'pesan' => 'Cerita tidak ditemukan atau bukan milikmu.'], 403);
    }
    header('Location: komunitas.php?pesan=hapus_sukses');
    exit;
}

// 8. LAPORKAN POSTINGAN UNTUK DITINJAU MODERATOR
if ($aksi === 'laporkan') {
    cek_csrf($isAjax);
    $id_post = (int)($_POST['id_post'] ?? 0);
    $alasan = trim($_POST['alasan'] ?? '');
    if (!$id_post || mb_strlen($alasan) < 3 || mb_strlen($alasan) > 500) {
        if ($isAjax) respon_json(['sukses' => false, 'pesan' => 'Alasan laporan harus 3 sampai 500 karakter.'], 400);
        header('Location: komunitas.php?error=laporan_tidak_valid');
        exit;
    }
    $kunci = kunci_sesi_klien();
    $cek = $pdo->prepare("SELECT id FROM komunitas_post WHERE id=? AND status='publik'");
    $cek->execute([$id_post]);
    if (!$cek->fetch()) respon_json(['sukses' => false, 'pesan' => 'Postingan tidak ditemukan.'], 404);
    $userAktif = pengguna_aktif();
    try {
        $pdo->prepare("INSERT INTO komunitas_laporan (id_post, id_pengguna, kunci_sesi, alasan) VALUES (?, ?, ?, ?)")
            ->execute([$id_post, $userAktif['id'] ?? null, $kunci, $alasan]);
        respon_json(['sukses' => true, 'pesan' => 'Laporan diterima dan akan ditinjau moderator.']);
    } catch (PDOException $e) {
        respon_json(['sukses' => false, 'pesan' => 'Postingan ini sudah pernah kamu laporkan.']);
    }
}

// Aksi tidak dikenal
respon_json(['sukses' => false, 'pesan' => 'Aksi tidak ditemukan.'], 404);
