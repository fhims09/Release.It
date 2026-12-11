<?php
require_once __DIR__ . '/icons.php';
$base = $base ?? '';
$halamanSekarang = basename($_SERVER['PHP_SELF'] ?? '');
$userNav = function_exists('pengguna_aktif') ? pengguna_aktif() : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf" content="<?= e(csrf_token()) ?>">
<title><?= e($judul ?? 'Release.It') ?> | Release.It</title>
<link rel="icon" type="image/svg+xml" href="<?= $base ?>assets/img/favicon.svg?v=20261211">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,600;0,9..144,700;1,9..144,400&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= $base ?>assets/style.css?v=20261211-sanctuary">
<?php if ($base === '' && $halamanSekarang === 'index.php'): ?>
<link rel="stylesheet" href="<?= $base ?>assets/topik.css?v=20261211-sanctuary">
<?php endif; ?>
<?php if (($halamanSekarang ?? '') === 'komunitas.php'): ?>
<link rel="stylesheet" href="<?= $base ?>assets/komunitas.css?v=20261211-sanctuary">
<?php endif; ?>
</head>
<body class="<?= e($kelas ?? ($base ? 'admin' : '')) ?>">
<?php
$hematData = false;
if (!empty($_SERVER['HTTP_SAVE_DATA']) && strtolower((string)$_SERVER['HTTP_SAVE_DATA']) === 'on') $hematData = true;
?>
<?php if (!$hematData): ?>
<video class="background-bintang-jatuh" autoplay muted loop playsinline preload="auto" aria-hidden="true" tabindex="-1">
  <source data-src="<?= e($base) ?>assets/background_bintang_jatuh.mp4" type="video/mp4">
</video>
<?php endif; ?>
<div id="scrollProgress" class="scroll-progress" aria-hidden="true"></div>

<header class="atas">
  <div class="atas-wadah">
    <div class="atas-kiri">
      <a class="logo" href="<?= $base ?>index.php" aria-label="Beranda Release.It">
        <span class="logo-titik" aria-hidden="true">&#10022;</span> Release<span class="logo-aksen">.It</span>
      </a>
      <span class="motto-header">Ruang Teduh Mahasiswa</span>
    </div>

    <div class="atas-aksi-nav">
      <?php if ($base === ''): ?>
      <button type="button" class="btn-ambience" id="btnAmbience" aria-label="Buka Pemutar Suara Teduh" title="Suara Alam &amp; Relaksasi">
        <?= ui_ikon('headphones') ?>
        <span class="ambience-label">Suara Teduh</span>
        <span class="ambience-status-dot" id="ambienceDot" aria-hidden="true"></span>
      </button>
      <?php endif; ?>

      <button type="button" class="btn-menu-toggle" id="btnMenuToggle" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="navUtama">
        <span class="bar-toggle"></span>
        <span class="bar-toggle"></span>
        <span class="bar-toggle"></span>
      </button>
    </div>

    <nav id="navUtama" aria-label="Navigasi Utama">
      <?php if ($base === ''): ?>
        <a href="index.php" class="<?= $halamanSekarang === 'index.php' ? 'aktif' : '' ?>" <?= $halamanSekarang === 'index.php' ? 'aria-current="page"' : '' ?>>
          Curhat
        </a>
        <a href="napas.php" class="<?= $halamanSekarang === 'napas.php' ? 'aktif' : '' ?>" <?= $halamanSekarang === 'napas.php' ? 'aria-current="page"' : '' ?>>
          Napas
        </a>
        <a href="dinding.php" class="<?= $halamanSekarang === 'dinding.php' ? 'aktif' : '' ?>" <?= $halamanSekarang === 'dinding.php' ? 'aria-current="page"' : '' ?>>
          Dinding Harapan
        </a>
        <a href="komunitas.php" class="<?= $halamanSekarang === 'komunitas.php' ? 'aktif' : '' ?>" <?= $halamanSekarang === 'komunitas.php' ? 'aria-current="page"' : '' ?>>
          Komunitas
        </a>

        <div class="nav-user-item">
          <?php if ($userNav): ?>
            <a href="komunitas.php" class="nav-user-badge aktif-user" title="Masuk sebagai <?= e($userNav['nama']) ?>">
              <?= ui_ikon('user') ?>
              <span class="user-teks"><?= e($userNav['nama']) ?></span>
            </a>
          <?php else: ?>
            <a href="komunitas.php" class="nav-user-badge" title="Ruang Komunitas: Masuk atau Anonim">
              <?= ui_ikon('shield') ?>
              <span class="user-teks">Mode Anonim</span>
            </a>
          <?php endif; ?>
        </div>
      <?php else: ?>
        <a href="index.php" class="<?= $halamanSekarang === 'index.php' ? 'aktif' : '' ?>">Konten</a>
        <a href="bot.php" class="<?= $halamanSekarang === 'bot.php' ? 'aktif' : '' ?>">Respons bot</a>
        <a href="pesan.php" class="<?= $halamanSekarang === 'pesan.php' ? 'aktif' : '' ?>">Moderasi pesan</a>
        <a href="komunitas.php" class="<?= $halamanSekarang === 'komunitas.php' ? 'aktif' : '' ?>">Komunitas</a>
        <a href="password.php" class="<?= $halamanSekarang === 'password.php' ? 'aktif' : '' ?>">Ganti password</a>
        <a href="logout.php">Keluar</a>
      <?php endif; ?>
    </nav>
  </div>
</header>

<?php if ($base === ''): ?>
<div id="ambienceModal" class="ambience-modal" hidden role="dialog" aria-modal="true" aria-labelledby="judulAmbience">
  <div class="ambience-box">
    <div class="ambience-header">
      <div class="ambience-title-group">
        <?= ui_ikon('waves') ?>
        <h3 id="judulAmbience">Suara Teduh</h3>
      </div>
      <button type="button" class="btn-tutup-modal" id="btnTutupAmbience" aria-label="Tutup pemutar suara">
        <?= ui_ikon('x') ?>
      </button>
    </div>
    <p class="ambience-desc">Bunyi alami yang disintesis langsung di browsermu untuk meredakan kecemasan dan menemani saat membaca atau menulis.</p>

    <div class="ambience-options">
      <button type="button" class="ambience-chip aktif" data-sound="rain">
        <?= ui_ikon('cloud-rain') ?>
        <span class="chip-text">Hujan Tenang</span>
      </button>
      <button type="button" class="ambience-chip" data-sound="waves">
        <?= ui_ikon('waves') ?>
        <span class="chip-text">Ombak Laut</span>
      </button>
      <button type="button" class="ambience-chip" data-sound="wind">
        <?= ui_ikon('wind') ?>
        <span class="chip-text">Semilir Angin</span>
      </button>
      <button type="button" class="ambience-chip" data-sound="brown">
        <?= ui_ikon('coffee') ?>
        <span class="chip-text">Brown Noise</span>
      </button>
    </div>

    <div class="ambience-controls">
      <div class="volume-slider-group">
        <label for="volumeAmbience" class="volume-label">
          <span><?= ui_ikon('volume') ?> Volume</span>
          <span id="volumeAngka">40%</span>
        </label>
        <input type="range" id="volumeAmbience" min="0" max="100" value="40" aria-label="Volume Suara Relaksasi">
      </div>
      <div class="ambience-actions">
        <button type="button" class="tombol" id="btnPlayAmbience">
          <span id="playIcon">&#9654;</span> <span id="playText">Putar Suasana</span>
        </button>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<div id="toastContainer" class="toast-container" aria-live="polite" aria-atomic="true"></div>
<main>
<?php if (!empty($pwDefault)): ?>
<div class="info salah">Password admin masih bawaan. <a href="password.php">Ganti sekarang</a>.</div>
<?php endif; ?>
