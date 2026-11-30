<?php
require '../config/koneksi.php';
require '../includes/auth.php';
migrasi_komunitas_sekali($pdo);
$base = '../'; $judul = 'Moderasi komunitas';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $id = (int)($_POST['id'] ?? 0);
    if ($_POST['aksi'] === 'sembunyikan') {
        $pdo->prepare("UPDATE komunitas_post SET status='tersembunyi' WHERE id=?")->execute([$id]);
    } elseif ($_POST['aksi'] === 'publikkan') {
        $pdo->prepare("UPDATE komunitas_post SET status='publik' WHERE id=?")->execute([$id]);
    } elseif ($_POST['aksi'] === 'hapus') {
        $pdo->prepare("DELETE FROM komunitas_post WHERE id=?")->execute([$id]);
    } elseif ($_POST['aksi'] === 'tinjau_laporan') {
        $pdo->prepare("UPDATE komunitas_laporan SET status='ditinjau' WHERE id_post=?")->execute([$id]);
    }
    header('Location: komunitas.php');
    exit;
}

$posts = $pdo->query("SELECT p.*, t.nama AS nama_topik,
    (SELECT COUNT(*) FROM komunitas_laporan l WHERE l.id_post=p.id AND l.status='baru') AS laporan_baru
    FROM komunitas_post p JOIN komunitas_topik t ON t.id=p.id_topik
    ORDER BY p.created_at DESC")->fetchAll();
$laporan = $pdo->query("SELECT l.*, p.judul FROM komunitas_laporan l
    JOIN komunitas_post p ON p.id=l.id_post ORDER BY l.created_at DESC")->fetchAll();
require '../includes/header.php';
?>
<section>
  <h1>Moderasi komunitas</h1>
  <h2>Postingan</h2>
  <div class="gulir">
  <table>
    <tr><th>Penulis</th><th>Judul</th><th>Status</th><th>Laporan baru</th><th>Aksi</th></tr>
    <?php foreach ($posts as $p): ?>
    <tr>
      <td><?= e($p['nama_pengirim']) ?></td>
      <td><?= e(mb_strimwidth($p['judul'], 0, 70, '...')) ?></td>
      <td><?= e($p['status']) ?></td>
      <td><?= (int)$p['laporan_baru'] ?></td>
      <td>
        <form method="post" class="inline">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
          <?php if ($p['status'] === 'publik'): ?>
            <button name="aksi" value="sembunyikan" class="link">Sembunyikan</button>
          <?php else: ?>
            <button name="aksi" value="publikkan" class="link">Publikkan</button>
          <?php endif; ?>
          <button name="aksi" value="hapus" class="link-bahaya" onclick="return confirm('Hapus postingan ini beserta balasannya?')">Hapus</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
  </div>
  <h2>Laporan pengguna</h2>
  <div class="gulir">
  <table>
    <tr><th>Postingan</th><th>Alasan</th><th>Status</th><th>Aksi</th></tr>
    <?php foreach ($laporan as $l): ?>
    <tr>
      <td><?= e(mb_strimwidth($l['judul'], 0, 50, '...')) ?></td>
      <td><?= e($l['alasan']) ?></td>
      <td><?= e($l['status']) ?></td>
      <td>
        <?php if ($l['status'] === 'baru'): ?>
        <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$l['id_post'] ?>"><button name="aksi" value="tinjau_laporan" class="link">Tandai ditinjau</button></form>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
  </div>
</section>
<?php require '../includes/footer.php'; ?>
