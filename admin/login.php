<?php
require '../config/koneksi.php';
if (!empty($_SESSION['admin'])) { header('Location: index.php'); exit; }
$base = '../'; $judul = 'Login admin'; $error = '';

// Pembatasan percobaan login: maksimal 5 kegagalan per IP dalam 15 menit
$pdo->exec("CREATE TABLE IF NOT EXISTS login_gagal (
    id INT AUTO_INCREMENT PRIMARY KEY, ip VARCHAR(45) NOT NULL, waktu DATETIME NOT NULL, INDEX (ip, waktu))");
$ip = $_SERVER['REMOTE_ADDR'] ?? '0';
$pdo->exec("DELETE FROM login_gagal WHERE waktu < NOW() - INTERVAL 1 DAY");
$s = $pdo->prepare("SELECT COUNT(*) FROM login_gagal WHERE ip = ? AND waktu > NOW() - INTERVAL 15 MINUTE");
$s->execute([$ip]);
$terkunci = (int)$s->fetchColumn() >= 5;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    if ($terkunci) {
        $error = 'Terlalu banyak percobaan gagal. Coba lagi dalam 15 menit.';
    } else {
        $s = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
        $s->execute([trim($_POST['username'] ?? '')]);
        $a = $s->fetch();
        if ($a && password_verify($_POST['password'] ?? '', $a['password'])) {
            $pdo->prepare("DELETE FROM login_gagal WHERE ip = ?")->execute([$ip]);
            session_regenerate_id(true);
            $_SESSION['admin'] = $a['username'];
            header('Location: index.php'); exit;
        }
        $pdo->prepare("INSERT INTO login_gagal (ip, waktu) VALUES (?, NOW())")->execute([$ip]);
        $error = 'Username atau password salah.';
    }
}
require '../includes/header.php';
?>
<section class="hero hero-pesanku">
  <div class="header-pesanku">
    <h1>Masuk admin</h1>
    <p>Akses panel kurasi konten, respons Rilis, dan moderasi ruang publik.</p>
  </div>
  <?php if ($error): ?><div class="info salah" role="alert"><?= e($error) ?></div><?php endif; ?>
  <div class="kartu kartu-kelola-pesan">
    <form method="post" class="form">
      <?= csrf_field() ?>
      <div class="grup-input">
        <label for="username">Username</label>
        <input id="username" name="username" type="text" autocomplete="username" required>
      </div>
      <div class="grup-input">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>
      </div>
      <div class="baris-tombol-edit-pesan">
        <button class="tombol" type="submit">Masuk</button>
      </div>
    </form>
  </div>
</section>
<?php require '../includes/footer.php'; ?>
