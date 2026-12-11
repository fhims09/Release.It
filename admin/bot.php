<?php
require '../config/koneksi.php';
require '../includes/auth.php';
$base = '../'; $judul = 'Respons bot';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {          // DELETE
    cek_csrf();
    $hapusId = (int)($_POST['hapus'] ?? 0);
    if ($hapusId > 0) {
        $pdo->prepare("DELETE FROM respons_bot WHERE id = ?")->execute([$hapusId]);
    }
    header('Location: bot.php'); exit;
}
$q = trim($_GET['q'] ?? '');                          // READ + cari
$s = $pdo->prepare("SELECT r.*, m.nama AS mood FROM respons_bot r LEFT JOIN mood m ON m.id = r.id_mood
                    WHERE r.kata_kunci LIKE ? OR r.balasan LIKE ? ORDER BY r.id DESC");
$s->execute(["%$q%", "%$q%"]);
$rows = $s->fetchAll();
require '../includes/header.php';
?>
<section>
  <h1>Respons chatbot</h1>
  <p>Rilis memilih balasan dari kata kunci pesan pengguna. Kata kunci <strong>*</strong> dipakai sebagai balasan cadangan.</p>
  <form method="get" class="admin-search">
    <label class="admin-search-field">
      <svg class="admin-search-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <circle cx="10.8" cy="10.8" r="6.8"></circle>
        <path d="m16 16 4.2 4.2"></path>
      </svg>
      <input type="search" name="q" aria-label="Cari kata kunci atau balasan" placeholder="Cari kata kunci atau balasan" value="<?= e($q) ?>">
    </label>
    <button class="tombol kecil" type="submit">Cari</button>
    <a class="tombol kecil sekunder" href="bot_form.php">Tambah respons</a>
  </form>
  <div class="gulir"><table>
    <thead>
      <tr><th>Kata kunci</th><th>Balasan</th><th>Mood</th><th>Aksi</th></tr>
    </thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
    <tr>
      <td><code><?= e($r['kata_kunci']) ?></code></td>
      <td><?= e(mb_strimwidth($r['balasan'], 0, 95, '...')) ?></td>
      <td><?= e($r['mood'] ?? '-') ?></td>
      <td>
        <div class="inline">
          <a href="bot_form.php?id=<?= (int)$r['id'] ?>" class="link">Ubah</a>
          <form method="post" class="inline">
            <?= csrf_field() ?><button name="hapus" value="<?= (int)$r['id'] ?>" class="link-bahaya" data-confirm="Konfirmasi hapus">Hapus</button>
          </form>
        </div>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="4">Belum ada respons yang cocok.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
</section>
<?php require '../includes/footer.php'; ?>
