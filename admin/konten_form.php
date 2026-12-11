<?php
require '../config/koneksi.php';
require '../includes/auth.php';
$base = '../'; $judul = 'Form konten'; $error = '';
$moods = $pdo->query("SELECT * FROM mood ORDER BY id")->fetchAll();
$id = (int)($_GET['id'] ?? 0);
$d = ['tipe' => 'kutipan', 'isi' => '', 'id_mood' => 0];
if ($id) {
    $s = $pdo->prepare("SELECT * FROM konten WHERE id = ?"); $s->execute([$id]);
    $d = $s->fetch();
    if (!$d) { header('Location: index.php'); exit; }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $d = ['tipe' => $_POST['tipe'] ?? '', 'isi' => trim($_POST['isi'] ?? ''), 'id_mood' => (int)($_POST['id_mood'] ?? 0)];
    $moodValid = false;
    foreach ($moods as $m) {
        if ((int)$m['id'] === $d['id_mood']) { $moodValid = true; break; }
    }
    $skemaGambar = strtolower((string)parse_url($d['isi'], PHP_URL_SCHEME));
    if (!in_array($d['tipe'], ['kutipan','video','gambar'], true)) $error = 'Tipe tidak valid.';
    elseif ($d['isi'] === '' || !$moodValid) $error = 'Isi dan mood yang valid wajib diisi.';
    elseif ($d['tipe'] === 'video' && !youtube_id($d['isi'])) $error = 'Link YouTube tidak dikenali.';
    elseif ($d['tipe'] === 'gambar' && (!filter_var($d['isi'], FILTER_VALIDATE_URL) || !in_array($skemaGambar, ['http', 'https'], true))) $error = 'Link gambar harus berupa URL http/https yang valid.';
    else {
        if ($id) {   // UPDATE
            $pdo->prepare("UPDATE konten SET tipe=?, isi=?, id_mood=? WHERE id=?")
                ->execute([$d['tipe'], $d['isi'], $d['id_mood'], $id]);
        } else {     // CREATE
            $pdo->prepare("INSERT INTO konten (tipe, isi, id_mood) VALUES (?,?,?)")
                ->execute([$d['tipe'], $d['isi'], $d['id_mood']]);
        }
        header('Location: index.php'); exit;
    }
}
require '../includes/header.php';
?>
<section class="hero hero-pesanku">
  <div class="header-pesanku">
    <h1><?= $id ? 'Ubah konten' : 'Tambah konten' ?></h1>
  </div>
  <?php if ($error): ?><div class="info salah" role="alert"><?= e($error) ?></div><?php endif; ?>
  <div class="kartu kartu-kelola-pesan">
    <form method="post" class="form">
      <?= csrf_field() ?>
      <div class="grup-input">
        <label for="tipe">Tipe</label>
        <select id="tipe" name="tipe">
          <?php foreach (['kutipan','video','gambar'] as $t): ?>
            <option value="<?= $t ?>" <?= $d['tipe'] === $t ? 'selected' : '' ?>><?= $t ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="grup-input">
        <label for="isi">Isi (teks kutipan, link YouTube, atau link gambar)</label>
        <textarea id="isi" name="isi" rows="3" required><?= e($d['isi']) ?></textarea>
      </div>
      <div class="grup-input">
        <label for="id_mood">Mood</label>
        <select id="id_mood" name="id_mood" required>
          <option value="">Pilih mood</option>
          <?php foreach ($moods as $m): ?>
            <option value="<?= (int)$m['id'] ?>" <?= $d['id_mood'] == $m['id'] ? 'selected' : '' ?>><?= e($m['nama']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="baris-tombol-edit-pesan">
        <button class="tombol" type="submit">Simpan konten</button>
        <a href="index.php" class="tombol sekunder">Kembali</a>
      </div>
    </form>
  </div>
</section>
<?php require '../includes/footer.php'; ?>
