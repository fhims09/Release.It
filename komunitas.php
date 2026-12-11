<?php
require 'config/koneksi.php';
migrasi_komunitas_sekali($pdo);
$judul = 'Ruang Komunitas';
$kelas = 'komunitas';

$userAktif = pengguna_aktif();
$aliasBawaan = buat_alias_anonim();

// Filter topik & pencarian & urutan
$slugTopik = trim($_GET['topik'] ?? '');
$cari = trim($_GET['q'] ?? '');
$urut = $_GET['urut'] ?? 'terbaru';
$halaman = max(1, (int)($_GET['halaman'] ?? 1));
$perHalaman = 20;

$semuaTopik = $pdo->query("SELECT t.*, (SELECT COUNT(*) FROM komunitas_post WHERE id_topik = t.id AND status = 'publik') AS jumlah_post FROM komunitas_topik t ORDER BY t.urutan ASC")->fetchAll();
$topikAktif = null;
if ($slugTopik !== '') {
    foreach ($semuaTopik as $tItem) {
        if ($tItem['slug'] === $slugTopik) { $topikAktif = $tItem; break; }
    }
}

$kondisi = ["p.status = 'publik'"];
$params = [];

if ($slugTopik !== '') {
    $kondisi[] = "t.slug = ?";
    $params[] = $slugTopik;
}

if ($cari !== '') {
    $kondisi[] = "(p.judul LIKE ? OR p.isi LIKE ?)";
    $params[] = '%' . $cari . '%';
    $params[] = '%' . $cari . '%';
}

$whereSql = $kondisi ? 'WHERE ' . implode(' AND ', $kondisi) : '';

$orderSql = "ORDER BY p.created_at DESC";
if ($urut === 'peluk') {
    $orderSql = "ORDER BY (p.reaksi_peluk + p.reaksi_semangat + p.reaksi_relate) DESC, p.created_at DESC";
}

$sqlJumlah = "SELECT COUNT(*)
        FROM komunitas_post p
        JOIN komunitas_topik t ON t.id = p.id_topik
        $whereSql";
$stJumlah = $pdo->prepare($sqlJumlah);
$stJumlah->execute($params);
$jumlahPost = (int)$stJumlah->fetchColumn();
$totalHalaman = max(1, (int)ceil($jumlahPost / $perHalaman));
$halaman = min($halaman, $totalHalaman);
$offset = ($halaman - 1) * $perHalaman;

$sql = "SELECT p.*, t.nama AS nama_topik, t.slug AS slug_topik
        FROM komunitas_post p
        JOIN komunitas_topik t ON t.id = p.id_topik
        $whereSql
        $orderSql
        LIMIT $perHalaman OFFSET $offset";

$st = $pdo->prepare($sql);
$st->execute($params);
$daftarPost = $st->fetchAll();

$reaksiPerPost = [];
$balasanPerPost = [];
$kunciSesi = kunci_sesi_klien();
if ($daftarPost) {
    $idPost = array_map('intval', array_column($daftarPost, 'id'));
    $placeholderPost = implode(',', array_fill(0, count($idPost), '?'));

    $stReaksi = $pdo->prepare("SELECT id_post, tipe FROM komunitas_reaksi WHERE kunci_sesi = ? AND id_post IN ($placeholderPost)");
    $stReaksi->execute(array_merge([$kunciSesi], $idPost));
    foreach ($stReaksi->fetchAll() as $reaksi) {
        $reaksiPerPost[(int)$reaksi['id_post']][] = $reaksi['tipe'];
    }

    $stBalasan = $pdo->prepare("SELECT * FROM komunitas_balasan WHERE id_post IN ($placeholderPost) ORDER BY created_at ASC");
    $stBalasan->execute($idPost);
    foreach ($stBalasan->fetchAll() as $balasan) {
        $balasanPerPost[(int)$balasan['id_post']][] = $balasan;
    }
}

// Pesan notifikasi dari query string
$pesanSukses = '';
$pesanError = '';
if (isset($_GET['pesan'])) {
    if ($_GET['pesan'] === 'post_sukses') $pesanSukses = 'Ceritamu berhasil dibagikan ke ruang komunitas.';
    if ($_GET['pesan'] === 'balasan_sukses') $pesanSukses = 'Pesan dukunganmu sudah terkirim.';
    if ($_GET['pesan'] === 'login_sukses') $pesanSukses = 'Berhasil masuk ke akunmu.';
    if ($_GET['pesan'] === 'daftar_sukses') $pesanSukses = 'Akunmu berhasil dibuat. Selamat datang di Release.It!';
    if ($_GET['pesan'] === 'logout_sukses') $pesanSukses = 'Kamu sudah keluar dan kembali ke mode anonim.';
    if ($_GET['pesan'] === 'edit_sukses') $pesanSukses = 'Cerita berhasil diperbarui.';
    if ($_GET['pesan'] === 'hapus_sukses') $pesanSukses = 'Cerita berhasil dihapus.';
}
if (isset($_GET['error'])) {
    if ($_GET['error'] === 'login_gagal') $pesanError = 'Username atau kata sandi tidak cocok.';
    elseif ($_GET['error'] === 'login_kosong') $pesanError = 'Silakan isi username dan kata sandi.';
    elseif ($_GET['error'] === 'login_terkunci') $pesanError = 'Terlalu banyak percobaan gagal. Coba lagi dalam 15 menit.';
    elseif ($_GET['error'] === 'password_pendek') $pesanError = 'Kata sandi minimal 8 karakter.';
    elseif ($_GET['error'] === 'username_tidak_valid') $pesanError = 'Username tidak valid (minimal 3 karakter huruf kecil, angka, underscore).';
    elseif ($_GET['error'] === 'nama_tidak_valid') $pesanError = 'Nama panggilan 2 sampai 50 karakter.';
    elseif ($_GET['error'] === 'username_sudah_dipakai') $pesanError = 'Username ini sudah digunakan.';
    elseif ($_GET['error'] === 'kirim_terlalu_banyak') $pesanError = 'Batas kirim cerita sudah tercapai. Istirahat sejenak ya.';
    elseif ($_GET['error'] === 'balas_terlalu_banyak') $pesanError = 'Batas 30 balasan per jam sudah tercapai.';
    elseif ($_GET['error'] === 'masuk_untuk_mengelola') $pesanError = 'Masuk ke akun dulu untuk mengubah atau menghapus cerita.';
    elseif ($_GET['error'] === 'tidak_diizinkan') $pesanError = 'Cerita itu tidak dapat kamu kelola.';
    elseif ($_GET['error'] === 'isi_edit_tidak_valid') $pesanError = 'Judul 3-150 karakter dan isi 5-2500 karakter.';
    else $pesanError = 'Permintaan tidak dapat diproses. Silakan coba lagi.';
}

require 'includes/header.php';
?>

<section class="hero hero-komunitas">
  <div class="komunitas-intro">
    <h1>Ruang Komunitas</h1>
    <p>Lingkaran aman untuk saling berbagi, mendengarkan, dan menguatkan. Kamu bebas bersuara memakai akun atau sepenuhnya anonim.</p>
    <div class="bantuan-komunitas" role="note">
      Jika tulisanmu menunjukkan bahaya pada dirimu sendiri, kamu tetap dapat mengirimnya. Komunitas tidak menggantikan bantuan profesional.
      Jika dalam bahaya sekarang, hubungi <strong>119 ext. 8</strong> atau <strong>112</strong>.
    </div>
  </div>

  <!-- Status Partisipasi: Login atau Anonim -->
  <div class="kartu kartu-status-user">
    <div class="status-user-info">
      <?php if ($userAktif): ?>
        <div class="user-badge-lingkaran anggota" aria-hidden="true"><?= ui_ikon('user') ?></div>
        <div>
          <div class="label-status">Status Masuk</div>
          <div class="nama-user-aktif">
            <strong><?= e($userAktif['nama']) ?></strong>
            <span class="tag-username">@<?= e($userAktif['username']) ?></span>
            <span class="badge-role">Anggota</span>
          </div>
          <p class="keterangan-status">Kamu terhubung dengan akunmu. Saat membagikan cerita atau membalas, kamu tetap bisa memilih opsi anonim.</p>
        </div>
      <?php else: ?>
        <div class="user-badge-lingkaran anonim" aria-hidden="true"><?= ui_ikon('shield') ?></div>
        <div>
          <div class="label-status">Status Partisipasi</div>
          <div class="nama-user-aktif">
            <strong>Mode Tamu Anonim</strong>
            <span class="badge-role anon">Bebas Akun</span>
          </div>
          <p class="keterangan-status">Kamu dapat membaca, bereaksi, dan menulis cerita tanpa perlu mendaftar. Identitas aslimu aman dan tidak terlihat.</p>
        </div>
      <?php endif; ?>
    </div>

    <div class="status-user-aksi">
      <button type="button" class="tombol" id="btnBukaTulis" aria-expanded="false" aria-controls="kotakTulisPost">
        <?= ui_ikon('edit') ?> Tulis Cerita
      </button>
      <?php if ($userAktif): ?>
        <form action="komunitas_aksi.php" method="post" class="inline">
          <?= csrf_field() ?>
          <input type="hidden" name="aksi" value="logout">
          <button type="submit" class="tombol sekunder tombol-kecil">Keluar Akun</button>
        </form>
      <?php else: ?>
        <button type="button" class="tombol sekunder tombol-kecil" id="btnBukaModalAuth">
          Masuk / Daftar
        </button>
      <?php endif; ?>
    </div>
  </div>

  <?php if ($pesanSukses): ?>
    <div class="info" role="status" aria-live="polite"><?= e($pesanSukses) ?></div>
  <?php endif; ?>
  <?php if ($pesanError): ?>
    <div class="info salah" role="alert"><?= e($pesanError) ?></div>
  <?php endif; ?>

  <!-- Formulir Tulis Cerita Baru -->
  <div id="kotakTulisPost" class="kotak-tulis-post" hidden>
    <div class="kartu form-post-kartu">
      <div class="form-post-header">
        <h2>Bagikan Cerita di Komunitas</h2>
        <button type="button" class="tombol-tutup-form" id="btnTutupTulis" aria-label="Tutup formulir">
          <?= ui_ikon('x') ?>
        </button>
      </div>
      <p class="form-post-petunjuk">Postingan dapat dilaporkan dan ditinjau moderator. Hindari menyebut nama asli orang lain atau informasi sensitif.</p>

      <form action="komunitas_aksi.php" method="post" class="form form-komunitas" id="formPostBaru">
        <?= csrf_field() ?>
        <input type="hidden" name="aksi" value="post_baru">
        <div class="jebakan" aria-hidden="true"><label>Jangan diisi<input name="website" tabindex="-1" autocomplete="off"></label></div>

        <div class="grup-input">
          <label for="post_topik">Pilih Ruang Topik</label>
          <select id="post_topik" name="id_topik" required>
            <option value="">Pilih topik yang sesuai</option>
            <?php foreach ($semuaTopik as $topik): ?>
              <option value="<?= (int)$topik['id'] ?>" <?= $slugTopik === $topik['slug'] ? 'selected' : '' ?>>
                <?= e($topik['nama']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="grup-input">
          <label for="post_judul">Judul Cerita</label>
          <input type="text" id="post_judul" name="judul" minlength="3" maxlength="150" placeholder="Ringkasan singkat apa yang kamu rasakan..." required>
        </div>

        <div class="grup-input">
          <label for="post_isi">Isi Cerita / Keluh Kesah</label>
          <textarea id="post_isi" name="isi" rows="5" minlength="5" maxlength="2500" placeholder="Tuliskan dengan leluasa. Di sini tidak ada yang akan menghakimimu..." required></textarea>
          <div class="counter-karakter-dinding"><span id="counterPostIsi">0</span> / 2500 karakter</div>
        </div>

        <fieldset class="grup-identitas-pengirim">
          <legend class="legend-identitas">Identitas Pengirim</legend>

          <?php if ($userAktif): ?>
            <label class="opsi-radio">
              <input type="radio" name="is_anonim" value="0" checked onchange="toggleAliasBox(false)">
              <span>Kirim sebagai akun saya: <strong><?= e($userAktif['nama']) ?></strong></span>
            </label>
            <label class="opsi-radio">
              <input type="radio" name="is_anonim" value="1" onchange="toggleAliasBox(true)">
              <span>Kirim sebagai <strong>Anonim</strong> (sembunyikan nama akun)</span>
            </label>
          <?php else: ?>
            <input type="hidden" name="is_anonim" value="1">
            <div class="info-anonim-tamu">
              Kamu membagikan cerita sebagai pengunjung <strong>Anonim</strong>.
            </div>
          <?php endif; ?>

          <div id="kotakAliasAnonim" class="kotak-alias <?= $userAktif ? 'alias-tersembunyi' : '' ?>">
            <label for="alias_anonim">Nama Samaran yang Ditampilkan</label>
            <div class="baris-alias">
              <input type="text" id="alias_anonim" name="alias_anonim" value="<?= e($aliasBawaan) ?>" maxlength="40">
              <button type="button" class="tombol sekunder tombol-kecil" id="btnAcakAlias" title="Acak nama samaran baru">
                <?= ui_ikon('shuffle') ?> Acak Nama
              </button>
            </div>
          </div>
        </fieldset>

        <div class="baris-tombol-form">
          <button type="submit" class="tombol">Bagikan ke Komunitas</button>
          <button type="button" class="tombol sekunder" id="btnBatalTulis">Batal</button>
        </div>
      </form>
    </div>
  </div>
</section>

<!-- Filter Topik & Pencarian -->
<section class="bagian-filter-komunitas">
  <div class="filter-topik-bar">
    <div class="label-filter-topik">Ruang Diskusi</div>
    <div class="mood-list list-topik">
      <a class="chip <?= $slugTopik === '' ? 'aktif' : '' ?>" href="komunitas.php<?= $cari ? '?q=' . urlencode($cari) : '' ?>">
        Semua Cerita
      </a>
      <?php foreach ($semuaTopik as $topik): ?>
        <a class="chip <?= $slugTopik === $topik['slug'] ? 'aktif' : '' ?>"
           href="?topik=<?= e(urlencode($topik['slug'])) ?><?= $cari ? '&amp;q=' . e(urlencode($cari)) : '' ?>">
          <?= e($topik['nama']) ?> (<?= (int)$topik['jumlah_post'] ?>)
        </a>
      <?php endforeach; ?>
    </div>
    <?php if ($topikAktif): ?>
      <p class="form-post-petunjuk" style="margin: 0 0 0.85rem;">
        <strong><?= e($topikAktif['nama']) ?></strong> &mdash; <?= e($topikAktif['deskripsi']) ?>
      </p>
    <?php endif; ?>
  </div>

  <?php
    $sortParamsBase = [];
    if ($slugTopik !== '') $sortParamsBase['topik'] = $slugTopik;
    if ($cari !== '') $sortParamsBase['q'] = $cari;
  ?>
  <div class="baris-kendali-post">
    <form method="get" class="form-cari-komunitas" role="search">
      <?php if ($slugTopik): ?><input type="hidden" name="topik" value="<?= e($slugTopik) ?>"><?php endif; ?>
      <?php if ($urut === 'peluk'): ?><input type="hidden" name="urut" value="peluk"><?php endif; ?>
      <label for="inputCari" class="visually-hidden">Cari cerita</label>
      <input type="search" id="inputCari" name="q" value="<?= e($cari) ?>" placeholder="Cari topik atau kata kunci..." class="input-cari">
      <button type="submit" class="tombol tombol-kecil">Cari</button>
      <?php if ($cari): ?>
        <a href="komunitas.php<?= $slugTopik ? '?topik=' . e(urlencode($slugTopik)) : '' ?>" class="chip tombol-reset-cari">Reset</a>
      <?php endif; ?>
    </form>

    <div class="opsi-urutan">
      <span class="label-urutan">Urutkan:</span>
      <a href="?<?= e(http_build_query(array_merge($sortParamsBase, ['urut' => 'terbaru']))) ?>" class="chip <?= $urut !== 'peluk' ? 'aktif' : '' ?>">Terbaru</a>
      <a href="?<?= e(http_build_query(array_merge($sortParamsBase, ['urut' => 'peluk']))) ?>" class="chip <?= $urut === 'peluk' ? 'aktif' : '' ?>">Paling Didukung</a>
    </div>
  </div>
</section>

<!-- Daftar Postingan Komunitas -->
<section class="bagian-daftar-post">
  <?php if (empty($daftarPost)): ?>
    <div class="kartu kartu-kosong-komunitas">
      <div class="ikon-kosong" aria-hidden="true"><?= ui_ikon('sparkles') ?></div>
      <h2>Belum Ada Cerita di Ruang Ini</h2>
      <p>Jadilah orang pertama yang menuangkan isi hati atau menyalakan lentera harapan di sini.</p>
      <button type="button" class="tombol" onclick="bukaFormTulis()">Mulai Tulis Cerita Pertama</button>
    </div>
  <?php else: ?>
    <div class="feed-komunitas" role="feed" aria-label="Cerita komunitas">
      <?php foreach ($daftarPost as $p): ?>
        <?php
          $postId = (int)$p['id'];
          $reaksiSaya = $reaksiPerPost[$postId] ?? [];
          $balasanList = $balasanPerPost[$postId] ?? [];
        ?>
        <article class="kartu kartu-post-komunitas" id="post-<?= $postId ?>">
          <header class="header-post">
            <div class="info-penulis">
              <span class="avatar-penulis <?= $p['is_anonim'] ? 'avatar-anon' : 'avatar-user' ?>" aria-hidden="true">
                <?= $p['is_anonim'] ? ui_ikon('shield') : ui_ikon('user') ?>
              </span>
              <div>
                <div class="nama-penulis">
                  <strong><?= e($p['nama_pengirim']) ?></strong>
                  <?php if ($p['is_anonim']): ?>
                    <span class="lencana lencana-anon">Anonim</span>
                  <?php else: ?>
                    <span class="lencana lencana-anggota">Anggota</span>
                  <?php endif; ?>
                </div>
                <time datetime="<?= e($p['created_at']) ?>" class="waktu-post">
                  <?= e(waktu_lalu($p['created_at'])) ?>
                </time>
              </div>
            </div>
            <div class="header-post-tags">
              <a href="?topik=<?= e(urlencode($p['slug_topik'])) ?>" class="tag-topik-post">
                <?= e($p['nama_topik']) ?>
              </a>
              <?php if (!empty($p['is_example'])): ?>
                <span class="lencana lencana-anggota">Contoh dari tim</span>
              <?php endif; ?>
            </div>
          </header>

          <h2 class="judul-post" id="judul-post-<?= $postId ?>"><?= e($p['judul']) ?></h2>
          <div class="isi-post" id="isi-post-<?= $postId ?>">
            <p><?= nl2br(e($p['isi'])) ?></p>
          </div>

          <footer class="footer-post">
            <div class="grup-reaksi" data-post-id="<?= $postId ?>">
              <button type="button"
                      class="btn-reaksi <?= in_array('peluk', $reaksiSaya, true) ? 'aktif' : '' ?>"
                      data-tipe="peluk"
                      title="Kirim pelukan hangat untuk pengirim">
                <?= ui_ikon('heart') ?>
                <span class="label-reaksi">Peluk Hangat</span>
                <span class="hitung-reaksi"><?= (int)$p['reaksi_peluk'] ?></span>
              </button>

              <button type="button"
                      class="btn-reaksi <?= in_array('semangat', $reaksiSaya, true) ? 'aktif' : '' ?>"
                      data-tipe="semangat"
                      title="Kirim energi semangat">
                <?= ui_ikon('sparkles') ?>
                <span class="label-reaksi">Kamu Kuat</span>
                <span class="hitung-reaksi"><?= (int)$p['reaksi_semangat'] ?></span>
              </button>

              <button type="button"
                      class="btn-reaksi <?= in_array('relate', $reaksiSaya, true) ? 'aktif' : '' ?>"
                      data-tipe="relate"
                      title="Aku juga merasakan hal serupa">
                <?= ui_ikon('message') ?>
                <span class="label-reaksi">Relate</span>
                <span class="hitung-reaksi"><?= (int)$p['reaksi_relate'] ?></span>
              </button>
            </div>

            <button type="button"
                    class="btn-buka-balasan"
                    onclick="toggleBalasan(<?= $postId ?>, this)"
                    aria-expanded="false"
                    aria-controls="balasan-box-<?= $postId ?>">
              <?= ui_ikon('message') ?>
              <span>Balasan (<span id="hitung-balasan-<?= $postId ?>"><?= count($balasanList) ?></span>)</span>
            </button>
            <div class="aksi-moderasi-post">
              <?php if ($userAktif && (int)$p['id_pengguna'] === (int)$userAktif['id']): ?>
                <button type="button"
                        class="link btn-edit-post"
                        data-id="<?= $postId ?>"
                        data-judul="<?= e($p['judul']) ?>"
                        data-isi="<?= e($p['isi']) ?>">Edit</button>
                <button type="button"
                        class="link-bahaya btn-hapus-post"
                        data-id="<?= $postId ?>">Hapus</button>
              <?php endif; ?>
              <button type="button" class="link btn-laporkan-post" data-id="<?= $postId ?>">Laporkan</button>
            </div>
          </footer>

          <!-- Wadah Balasan / Diskusi -->
          <div id="balasan-box-<?= $postId ?>" class="wadah-balasan" hidden>
            <div class="daftar-balasan" id="daftar-balasan-<?= $postId ?>">
              <?php if (empty($balasanList)): ?>
                <div class="pesan-belum-ada-balasan">
                  Belum ada tanggapan untuk cerita ini. Tinggalkan sepatah kata yang menguatkan.
                </div>
              <?php else: ?>
                <?php foreach ($balasanList as $b): ?>
                  <div class="item-balasan">
                    <div class="header-balasan">
                      <span class="penulis-balasan">
                        <strong><?= e($b['nama_pengirim']) ?></strong>
                        <?php if ($b['is_anonim']): ?>
                          <span class="mini-lencana anon">Anonim</span>
                        <?php else: ?>
                          <span class="mini-lencana anggota">Anggota</span>
                        <?php endif; ?>
                      </span>
                      <time datetime="<?= e($b['created_at']) ?>" class="waktu-balasan">
                        <?= e(waktu_lalu($b['created_at'])) ?>
                      </time>
                    </div>
                    <div class="isi-balasan">
                      <?= nl2br(e($b['isi'])) ?>
                    </div>
                  </div>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>

            <form action="komunitas_aksi.php" method="post" class="form-kirim-balasan" onsubmit="kirimBalasanAjax(event, <?= $postId ?>)">
              <?= csrf_field() ?>
              <input type="hidden" name="aksi" value="balas_post">
              <input type="hidden" name="id_post" value="<?= $postId ?>">

              <div class="baris-penulis-balasan">
                <?php if ($userAktif): ?>
                  <span class="label-membalas">Membalas sebagai: <strong><?= e($userAktif['nama']) ?></strong></span>
                  <label class="opsi-centang-anon">
                    <input type="checkbox" name="is_anonim" value="1">
                    <span>Balas secara anonim</span>
                  </label>
                <?php else: ?>
                  <input type="hidden" name="is_anonim" value="1">
                  <span class="label-membalas">Membalas sebagai: <strong>Anonim</strong></span>
                <?php endif; ?>
              </div>

              <div class="baris-input-balasan">
                <textarea name="isi" rows="2" maxlength="1000" placeholder="Tuliskan kata-kata penyemangat yang tulus..." required aria-label="Tulis balasan dukungan"></textarea>
                <button type="submit" class="tombol tombol-kecil">Kirim Dukungan</button>
              </div>
            </form>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
  <?php if ($totalHalaman > 1): ?>
    <?php
      $filterPaginasi = [];
      if ($slugTopik !== '') $filterPaginasi['topik'] = $slugTopik;
      if ($cari !== '') $filterPaginasi['q'] = $cari;
      if ($urut === 'peluk') $filterPaginasi['urut'] = $urut;
    ?>
    <nav class="paginasi-komunitas" aria-label="Navigasi halaman cerita">
      <?php if ($halaman > 1): ?>
        <a class="tombol sekunder tombol-kecil" href="?<?= e(http_build_query(array_merge($filterPaginasi, ['halaman' => $halaman - 1]))) ?>">Sebelumnya</a>
      <?php endif; ?>
      <span>Halaman <?= (int)$halaman ?> dari <?= (int)$totalHalaman ?></span>
      <?php if ($halaman < $totalHalaman): ?>
        <a class="tombol sekunder tombol-kecil" href="?<?= e(http_build_query(array_merge($filterPaginasi, ['halaman' => $halaman + 1]))) ?>">Berikutnya</a>
      <?php endif; ?>
    </nav>
  <?php endif; ?>
</section>

<!-- MODAL LOGIN & DAFTAR AKUN PENGGUNA -->
<div id="modalAuth" class="modal-latar" hidden role="dialog" aria-modal="true" aria-labelledby="judulModalAuth">
  <div class="modal-kotak">
    <div class="modal-header">
      <h2 id="judulModalAuth">Akun Komunitas Release.It</h2>
      <button type="button" class="tombol-tutup-modal" id="btnTutupModalAuth" aria-label="Tutup jendela login">
        <?= ui_ikon('x') ?>
      </button>
    </div>

    <div class="modal-tab-nav" role="tablist">
      <button type="button" class="tab-btn aktif" id="tabMasukBtn" role="tab" aria-selected="true" onclick="pindahTabAuth('masuk')">
        Masuk Akun
      </button>
      <button type="button" class="tab-btn" id="tabDaftarBtn" role="tab" aria-selected="false" onclick="pindahTabAuth('daftar')">
        Daftar Akun Baru
      </button>
    </div>

    <div class="modal-body">
      <div id="authErrorBox" class="info salah" hidden role="alert"></div>

      <form id="formMasuk" action="komunitas_aksi.php" method="post" class="form form-auth">
        <?= csrf_field() ?>
        <input type="hidden" name="aksi" value="login">

        <div class="grup-input">
          <label for="login_username">Username</label>
          <input type="text" id="login_username" name="username" autocomplete="username" placeholder="Masukkan username kamu" required>
        </div>

        <div class="grup-input">
          <label for="login_password">Kata Sandi</label>
          <input type="password" id="login_password" name="password" autocomplete="current-password" placeholder="Masukkan kata sandi" required>
        </div>

        <div class="baris-aksi-modal">
          <button type="submit" class="tombol">Masuk Sekarang</button>
        </div>
      </form>

      <form id="formDaftar" action="komunitas_aksi.php" method="post" class="form form-auth" hidden>
        <?= csrf_field() ?>
        <input type="hidden" name="aksi" value="daftar">

        <div class="grup-input">
          <label for="daftar_nama">Nama Panggilan / Display Name</label>
          <input type="text" id="daftar_nama" name="nama" minlength="2" maxlength="50" placeholder="Contoh: Rian, Maya, Senja" required>
          <span class="petunjuk-input">Nama ini yang akan terlihat oleh anggota komunitas.</span>
        </div>

        <div class="grup-input">
          <label for="daftar_username">Username Akun</label>
          <input type="text" id="daftar_username" name="username" minlength="3" maxlength="30" pattern="[a-z0-9_]+" placeholder="huruf kecil, angka, atau underscore" required autocomplete="username">
        </div>

        <div class="grup-input">
          <label for="daftar_password">Kata Sandi</label>
          <input type="password" id="daftar_password" name="password" minlength="8" placeholder="Minimal 8 karakter" required autocomplete="new-password">
        </div>

        <div class="baris-aksi-modal">
          <button type="submit" class="tombol">Daftar Akun Baru</button>
        </div>
      </form>

      <div class="catatan-privasi-modal">
        <p><strong>Privasi Terjaga</strong>: Kami tidak meminta email, nomor telepon, atau data pribadi lainnya. Kamu juga bisa tetap menggunakan Release.It tanpa membuat akun sama sekali.</p>
      </div>
    </div>
  </div>
</div>

<!-- MODAL EDIT CERITA -->
<div id="modalEditPost" class="modal-latar" hidden role="dialog" aria-modal="true" aria-labelledby="judulModalEdit">
  <div class="modal-kotak">
    <div class="modal-header">
      <h2 id="judulModalEdit">Ubah Cerita</h2>
      <button type="button" class="tombol-tutup-modal" id="btnTutupModalEdit" aria-label="Tutup jendela ubah cerita">
        <?= ui_ikon('x') ?>
      </button>
    </div>
    <div class="modal-body">
      <div id="editPostErrorBox" class="info salah" hidden role="alert"></div>
      <form id="formEditPost" action="komunitas_aksi.php" method="post" class="form">
        <?= csrf_field() ?>
        <input type="hidden" name="aksi" value="ubah_post">
        <input type="hidden" name="id_post" id="edit_id_post" value="">

        <div class="grup-input">
          <label for="edit_judul">Judul Cerita</label>
          <input type="text" id="edit_judul" name="judul" minlength="3" maxlength="150" required>
        </div>

        <div class="grup-input">
          <label for="edit_isi">Isi Cerita</label>
          <textarea id="edit_isi" name="isi" rows="5" minlength="5" maxlength="2500" required></textarea>
        </div>

        <div class="baris-aksi-modal">
          <button type="button" class="tombol sekunder" id="btnBatalEditPost">Batal</button>
          <button type="submit" class="tombol">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- MODAL LAPORKAN CERITA -->
<div id="modalLaporkan" class="modal-latar" hidden role="dialog" aria-modal="true" aria-labelledby="judulModalLapor">
  <div class="modal-kotak">
    <div class="modal-header">
      <h2 id="judulModalLapor">Laporkan Postingan</h2>
      <button type="button" class="tombol-tutup-modal" id="btnTutupModalLapor" aria-label="Tutup jendela laporan">
        <?= ui_ikon('x') ?>
      </button>
    </div>
    <div class="modal-body">
      <div id="laporErrorBox" class="info salah" hidden role="alert"></div>
      <form id="formLaporkan" class="form">
        <input type="hidden" id="lapor_id_post" value="">
        <p class="form-post-petunjuk">Pilih atau tuliskan alasan mengapa postingan ini perlu ditinjau moderator:</p>
        <div class="alasan-preset-grup" id="alasanPresetGrup">
          <button type="button" class="chip" data-alasan="Mengandung ujaran kebencian atau penghinaan">Ujaran kebencian</button>
          <button type="button" class="chip" data-alasan="Spam, iklan, atau tidak relevan">Spam / iklan</button>
          <button type="button" class="chip" data-alasan="Memuat ancaman atau membahayakan keselamatan">Bahaya / ancaman</button>
        </div>
        <div class="grup-input">
          <label for="lapor_alasan">Keterangan</label>
          <textarea id="lapor_alasan" rows="3" minlength="3" maxlength="500" placeholder="Jelaskan singkat alasan laporanmu..." required></textarea>
        </div>
        <div class="baris-aksi-modal">
          <button type="button" class="tombol sekunder" id="btnBatalLapor">Batal</button>
          <button type="submit" class="tombol">Kirim Laporan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- MODAL KONFIRMASI HAPUS CERITA -->
<div id="modalHapusPost" class="modal-latar" hidden role="dialog" aria-modal="true" aria-labelledby="judulModalHapus">
  <div class="modal-kotak">
    <div class="modal-header">
      <h2 id="judulModalHapus">Hapus Cerita?</h2>
      <button type="button" class="tombol-tutup-modal" id="btnTutupModalHapus" aria-label="Tutup konfirmasi hapus">
        <?= ui_ikon('x') ?>
      </button>
    </div>
    <div class="modal-body">
      <p>Cerita beserta semua balasannya akan dihapus permanen dan tidak bisa dikembalikan.</p>
      <input type="hidden" id="hapus_id_post" value="">
      <div class="baris-aksi-modal">
        <button type="button" class="tombol sekunder" id="btnBatalHapusPost">Batal</button>
        <button type="button" class="tombol bahaya" id="btnKonfirmasiHapusPost">Ya, Hapus Cerita</button>
      </div>
    </div>
  </div>
</div>

<?php require 'includes/footer.php'; ?>
