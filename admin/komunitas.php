<?php
require '../config/koneksi.php';
require '../includes/auth.php';
migrasi_komunitas_sekali($pdo);
$base = '../'; $judul = 'Moderasi komunitas';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $aksi = $_POST['aksi'] ?? '';
    if ($id > 0) {
        if ($aksi === 'sembunyikan') {
            $pdo->prepare("UPDATE komunitas_post SET status='tersembunyi' WHERE id=?")->execute([$id]);
        } elseif ($aksi === 'publikkan') {
            $pdo->prepare("UPDATE komunitas_post SET status='publik' WHERE id=?")->execute([$id]);
        } elseif ($aksi === 'hapus') {
            $pdo->prepare("DELETE FROM komunitas_post WHERE id=?")->execute([$id]);
        } elseif ($aksi === 'tinjau_laporan') {
            $pdo->prepare("UPDATE komunitas_laporan SET status='ditinjau' WHERE id_post=? AND status='baru'")->execute([$id]);
        } elseif ($aksi === 'selesai_laporan') {
            $pdo->prepare("UPDATE komunitas_laporan SET status='selesai' WHERE id_post=?")->execute([$id]);
        }
    }
    header('Location: komunitas.php');
    exit;
}

$posts = $pdo->query("SELECT p.*, t.nama AS nama_topik,
    (SELECT COUNT(*) FROM komunitas_laporan l WHERE l.id_post=p.id AND l.status='baru') AS laporan_baru
    FROM komunitas_post p JOIN komunitas_topik t ON t.id=p.id_topik
    ORDER BY p.created_at DESC")->fetchAll();
$laporan = $pdo->query("SELECT l.*, p.judul FROM komunitas_laporan l
    JOIN komunitas_post p ON p.id=l.id_post ORDER BY l.status='baru' DESC, l.created_at DESC")->fetchAll();
require '../includes/header.php';
?>
<section>
  <h1>Moderasi komunitas</h1>
  <h2 class="admin-section-title">Postingan</h2>
  <div class="gulir">
  <table>
    <thead>
      <tr><th>Penulis</th><th>Cerita</th><th>Status</th><th>Laporan baru</th><th>Aksi</th></tr>
    </thead>
    <tbody>
    <?php foreach ($posts as $p): ?>
    <tr>
      <td><?= e($p['nama_pengirim']) ?></td>
      <td>
        <strong><?= e(mb_strimwidth($p['judul'], 0, 70, '...')) ?></strong>
        <div class="admin-post-preview"><?= e(mb_strimwidth($p['isi'], 0, 140, '...')) ?></div>
      </td>
      <td>
        <span class="badge-status-pesan <?= $p['status'] === 'publik' ? 'hijau' : 'kuning' ?>"><?= e($p['status']) ?></span>
      </td>
      <td><?= (int)$p['laporan_baru'] ?></td>
      <td>
        <form method="post" class="inline">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
          <?php if ($p['status'] === 'publik'): ?>
            <button name="aksi" value="sembunyikan" class="link">Sembunyikan</button>
          <?php else: ?>
            <button name="aksi" value="publikkan" class="link">Publikkan</button>
          <?php endif; ?>
          <button name="aksi" value="hapus" class="link-bahaya" data-confirm="Konfirmasi hapus">Hapus</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$posts): ?><tr><td colspan="5">Belum ada postingan komunitas.</td></tr><?php endif; ?>
    </tbody>
  </table>
  </div>

  <h2 class="admin-section-title">Laporan pengguna</h2>
  <div class="gulir">
  <table>
    <thead>
      <tr><th>Postingan</th><th>Alasan</th><th>Status</th><th>Aksi</th></tr>
    </thead>
    <tbody>
    <?php foreach ($laporan as $l): ?>
    <tr>
      <td><?= e(mb_strimwidth($l['judul'], 0, 50, '...')) ?></td>
      <td><?= e($l['alasan']) ?></td>
      <td>
        <span class="badge-status-pesan <?= $l['status'] === 'selesai' ? 'hijau' : ($l['status'] === 'baru' ? 'merah' : 'kuning') ?>"><?= e($l['status']) ?></span>
      </td>
      <td>
        <form method="post" class="inline">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$l['id_post'] ?>">
          <?php if ($l['status'] === 'baru'): ?>
            <button name="aksi" value="tinjau_laporan" class="link">Tandai ditinjau</button>
          <?php endif; ?>
          <?php if ($l['status'] !== 'selesai'): ?>
            <button name="aksi" value="selesai_laporan" class="link">Selesaikan</button>
          <?php endif; ?>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$laporan): ?><tr><td colspan="4">Belum ada laporan pengguna.</td></tr><?php endif; ?>
    </tbody>
  </table>
  </div>
</section>
<?php require '../includes/footer.php'; ?>
