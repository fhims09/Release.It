</main>
<footer class="bawah">
  <div class="bawah-konten">
    <div class="bawah-peringatan">
      <div class="peringatan-label">Bantuan Darurat & Kesehatan Mental</div>
      <p>Release.It adalah ruang saling berbagi dan bukan pengganti layanan medis profesional atau psikolog. Jika kamu atau orang terdekat berada dalam situasi krisis atau ingin menyakiti diri, segera hubungi layanan Kemenkes di <strong>119 ext. 8</strong>, darurat <strong>112</strong>, atau hubungi konselor terdekat.</p>
    </div>
    <div class="bawah-links">
      <div class="links-judul">Navigasi Ruang</div>
      <div class="links-daftar">
        <a href="<?= $base ?>index.php">Curhat Rilis</a>
        <a href="<?= $base ?>napas.php">Ruang Tenang</a>
        <a href="<?= $base ?>dinding.php">Dinding Harapan</a>
        <a href="<?= $base ?>komunitas.php">Ruang Komunitas</a>
      </div>
      <div class="bawah-hakcipta">Release.It &bull; Dibuat untuk saling menjaga.</div>
    </div>
  </div>
</footer>
<script src="<?= $base ?>assets/app.js?v=20261130-global-bg-hd"></script>
<?php if ($base === '' && ($halamanSekarang ?? basename($_SERVER['PHP_SELF'] ?? '')) === 'index.php'): ?>
<script src="<?= $base ?>assets/topik.js?v=9-centered-plus"></script>
<?php endif; ?>
<?php if (($halamanSekarang ?? basename($_SERVER['PHP_SELF'] ?? '')) === 'komunitas.php'): ?>
<script src="<?= $base ?>assets/komunitas.js"></script>
<?php endif; ?>
</body>
</html>
