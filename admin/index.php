<?php
require '../config/koneksi.php';
require '../includes/auth.php';
$base = '../'; $judul = 'Kelola konten';

// DELETE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $hapusId = (int)($_POST['hapus'] ?? 0);
    if ($hapusId > 0) {
        $pdo->prepare("DELETE FROM konten WHERE id = ?")->execute([$hapusId]);
    }
    header('Location: index.php'); exit;
}

// Ringkasan cepat untuk dashboard admin
$totalKonten = (int)$pdo->query("SELECT COUNT(*) FROM konten")->fetchColumn();
$pesanPending = (int)$pdo->query("SELECT COUNT(*) FROM pesan_harapan WHERE status = 'pending'")->fetchColumn();
$totalBot = (int)$pdo->query("SELECT COUNT(*) FROM respons_bot")->fetchColumn();
$laporanBaru = 0;
try {
    $laporanBaru = (int)$pdo->query("SELECT COUNT(*) FROM komunitas_laporan WHERE status = 'baru'")->fetchColumn();
} catch (PDOException $e) {}

// READ + cari + filter tipe
$q = trim($_GET['q'] ?? ''); $tipe = $_GET['tipe'] ?? '';
$sql = "SELECT k.*, m.nama AS mood FROM konten k JOIN mood m ON m.id = k.id_mood WHERE 1";
$par = [];
if ($q !== '') { $sql .= " AND k.isi LIKE ?"; $par[] = "%$q%"; }
if (in_array($tipe, ['kutipan','video','gambar'], true)) { $sql .= " AND k.tipe = ?"; $par[] = $tipe; }
$s = $pdo->prepare($sql . " ORDER BY k.id DESC");
$s->execute($par);
$rows = $s->fetchAll();
require '../includes/header.php';
?>
<section>
  <h1>Kelola konten</h1>

  <div class="admin-stats">
    <div class="admin-stat-card">
      <div class="admin-stat-label">Total Konten</div>
      <div class="admin-stat-value"><?= $totalKonten ?></div>
    </div>
    <div class="admin-stat-card">
      <div class="admin-stat-label">Pesan Menunggu Kurasi</div>
      <div class="admin-stat-value"><?= $pesanPending ?></div>
    </div>
    <div class="admin-stat-card">
      <div class="admin-stat-label">Laporan Komunitas Baru</div>
      <div class="admin-stat-value"><?= $laporanBaru ?></div>
    </div>
    <div class="admin-stat-card">
      <div class="admin-stat-label">Aturan Respons Bot</div>
      <div class="admin-stat-value"><?= $totalBot ?></div>
    </div>
  </div>

  <form method="get" class="admin-search">
    <label class="admin-search-field">
      <svg class="admin-search-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <circle cx="10.8" cy="10.8" r="6.8"></circle>
        <path d="m16 16 4.2 4.2"></path>
      </svg>
      <input type="search" name="q" aria-label="Cari isi konten" placeholder="Cari isi konten" value="<?= e($q) ?>">
    </label>
    <select name="tipe" aria-label="Filter tipe konten">
      <option value="">Semua tipe</option>
      <?php foreach (['kutipan','video','gambar'] as $t): ?>
        <option value="<?= $t ?>" <?= $tipe === $t ? 'selected' : '' ?>><?= $t ?></option>
      <?php endforeach; ?>
    </select>
    <button class="tombol kecil" type="submit">Cari</button>
    <a class="tombol kecil sekunder" href="konten_form.php">Tambah konten</a>
  </form>
  <div class="gulir">
  <table>
    <thead>
      <tr><th>Tipe</th><th>Isi</th><th>Mood</th><th>Aksi</th></tr>
    </thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
    <tr>
      <td><span class="badge-status-pesan kuning"><?= e($r['tipe']) ?></span></td>
      <td><?= e(mb_strimwidth($r['isi'], 0, 90, '...')) ?></td>
      <td><?= e($r['mood']) ?></td>
      <td>
        <div class="inline">
          <a href="konten_form.php?id=<?= (int)$r['id'] ?>" class="link">Ubah</a>
          <form method="post" class="inline">
            <?= csrf_field() ?><button name="hapus" value="<?= (int)$r['id'] ?>" class="link-bahaya" data-confirm="Konfirmasi hapus">Hapus</button>
          </form>
        </div>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="4">Belum ada konten yang cocok.</td></tr><?php endif; ?>
    </tbody>
  </table>
  </div>
</section>
<?php require '../includes/footer.php'; ?>
