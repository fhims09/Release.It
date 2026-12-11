-- Jalankan file ini di phpMyAdmin (tab SQL) jika database sudah terlanjur diimpor.
USE releaseit;

INSERT INTO konten (tipe, isi, id_mood)
SELECT 'kutipan', 'Istirahat bukan hadiah setelah semuanya selesai. Istirahat adalah bagian dari perjalanan itu sendiri.', 1
WHERE NOT EXISTS (SELECT 1 FROM konten WHERE tipe = 'kutipan' AND isi = 'Istirahat bukan hadiah setelah semuanya selesai. Istirahat adalah bagian dari perjalanan itu sendiri.' AND id_mood = 1);
INSERT INTO konten (tipe, isi, id_mood)
SELECT 'kutipan', 'Kamu boleh berhenti sebentar untuk bernapas. Tugas yang menunggu tidak akan menghilang, tapi tenagamu layak dipulihkan.', 1
WHERE NOT EXISTS (SELECT 1 FROM konten WHERE tipe = 'kutipan' AND isi = 'Kamu boleh berhenti sebentar untuk bernapas. Tugas yang menunggu tidak akan menghilang, tapi tenagamu layak dipulihkan.' AND id_mood = 1);
INSERT INTO konten (tipe, isi, id_mood)
SELECT 'kutipan', 'Tidak semua hari harus produktif. Hari ini kamu bertahan, dan itu sudah cukup.', 1
WHERE NOT EXISTS (SELECT 1 FROM konten WHERE tipe = 'kutipan' AND isi = 'Tidak semua hari harus produktif. Hari ini kamu bertahan, dan itu sudah cukup.' AND id_mood = 1);
INSERT INTO konten (tipe, isi, id_mood)
SELECT 'kutipan', 'Lelah tandanya kamu sudah berusaha. Beri dirimu izin untuk mengisi ulang tenaga.', 1
WHERE NOT EXISTS (SELECT 1 FROM konten WHERE tipe = 'kutipan' AND isi = 'Lelah tandanya kamu sudah berusaha. Beri dirimu izin untuk mengisi ulang tenaga.' AND id_mood = 1);
INSERT INTO konten (tipe, isi, id_mood)
SELECT 'kutipan', 'Pikiran yang berisik bukan berarti ramalan. Coba kembali ke satu hal yang bisa kamu rasakan sekarang: napas, kursi, suara di sekitarmu.', 2
WHERE NOT EXISTS (SELECT 1 FROM konten WHERE tipe = 'kutipan' AND isi = 'Pikiran yang berisik bukan berarti ramalan. Coba kembali ke satu hal yang bisa kamu rasakan sekarang: napas, kursi, suara di sekitarmu.' AND id_mood = 2);
INSERT INTO konten (tipe, isi, id_mood)
SELECT 'kutipan', 'Kamu tidak perlu menyelesaikan seluruh masa depan malam ini. Cukup langkah kecil berikutnya.', 2
WHERE NOT EXISTS (SELECT 1 FROM konten WHERE tipe = 'kutipan' AND isi = 'Kamu tidak perlu menyelesaikan seluruh masa depan malam ini. Cukup langkah kecil berikutnya.' AND id_mood = 2);
INSERT INTO konten (tipe, isi, id_mood)
SELECT 'kutipan', 'Rasa cemas mengajakmu berjaga. Kamu boleh bilang padanya, terima kasih, tapi sekarang kita aman.', 2
WHERE NOT EXISTS (SELECT 1 FROM konten WHERE tipe = 'kutipan' AND isi = 'Rasa cemas mengajakmu berjaga. Kamu boleh bilang padanya, terima kasih, tapi sekarang kita aman.' AND id_mood = 2);
INSERT INTO konten (tipe, isi, id_mood)
SELECT 'kutipan', 'Tarik napas pelan, hembuskan lebih pelan. Satu menit saja sudah cukup untuk memulai.', 2
WHERE NOT EXISTS (SELECT 1 FROM konten WHERE tipe = 'kutipan' AND isi = 'Tarik napas pelan, hembuskan lebih pelan. Satu menit saja sudah cukup untuk memulai.' AND id_mood = 2);
INSERT INTO konten (tipe, isi, id_mood)
SELECT 'kutipan', 'Sedih tidak harus buru-buru pergi. Biarkan ia duduk sebentar, lalu kamu bisa memilih kapan melangkah lagi.', 3
WHERE NOT EXISTS (SELECT 1 FROM konten WHERE tipe = 'kutipan' AND isi = 'Sedih tidak harus buru-buru pergi. Biarkan ia duduk sebentar, lalu kamu bisa memilih kapan melangkah lagi.' AND id_mood = 3);
INSERT INTO konten (tipe, isi, id_mood)
SELECT 'kutipan', 'Tidak apa-apa tidak baik-baik saja hari ini. Besok boleh berbeda, dan kamu tidak harus menunggunya sendirian.', 3
WHERE NOT EXISTS (SELECT 1 FROM konten WHERE tipe = 'kutipan' AND isi = 'Tidak apa-apa tidak baik-baik saja hari ini. Besok boleh berbeda, dan kamu tidak harus menunggunya sendirian.' AND id_mood = 3);
INSERT INTO konten (tipe, isi, id_mood)
SELECT 'kutipan', 'Air mata bukan tanda kalah. Itu cara hati merapikan bebannya.', 3
WHERE NOT EXISTS (SELECT 1 FROM konten WHERE tipe = 'kutipan' AND isi = 'Air mata bukan tanda kalah. Itu cara hati merapikan bebannya.' AND id_mood = 3);
INSERT INTO konten (tipe, isi, id_mood)
SELECT 'kutipan', 'Menceritakan perasaan kepada orang yang kamu percaya bukan merepotkan. Itu cara kita saling menjaga.', 3
WHERE NOT EXISTS (SELECT 1 FROM konten WHERE tipe = 'kutipan' AND isi = 'Menceritakan perasaan kepada orang yang kamu percaya bukan merepotkan. Itu cara kita saling menjaga.' AND id_mood = 3);
INSERT INTO konten (tipe, isi, id_mood)
SELECT 'kutipan', 'Marah menunjukkan ada hal penting bagimu yang terasa tidak adil. Dengarkan pesannya, lalu pilih cara yang tidak melukai dirimu.', 4
WHERE NOT EXISTS (SELECT 1 FROM konten WHERE tipe = 'kutipan' AND isi = 'Marah menunjukkan ada hal penting bagimu yang terasa tidak adil. Dengarkan pesannya, lalu pilih cara yang tidak melukai dirimu.' AND id_mood = 4);
INSERT INTO konten (tipe, isi, id_mood)
SELECT 'kutipan', 'Sebelum menjawab, tarik napas tiga kali. Kamu boleh menunda reaksi sampai kepalamu lebih dingin.', 4
WHERE NOT EXISTS (SELECT 1 FROM konten WHERE tipe = 'kutipan' AND isi = 'Sebelum menjawab, tarik napas tiga kali. Kamu boleh menunda reaksi sampai kepalamu lebih dingin.' AND id_mood = 4);
INSERT INTO konten (tipe, isi, id_mood)
SELECT 'kutipan', 'Menuliskan semua kekesalan lalu melepaskannya bisa membuat dada terasa lebih longgar.', 4
WHERE NOT EXISTS (SELECT 1 FROM konten WHERE tipe = 'kutipan' AND isi = 'Menuliskan semua kekesalan lalu melepaskannya bisa membuat dada terasa lebih longgar.' AND id_mood = 4);
INSERT INTO konten (tipe, isi, id_mood)
SELECT 'kutipan', 'Kamu boleh marah dan tetap menjadi orang baik. Perasaan dan tindakan adalah dua hal yang berbeda.', 4
WHERE NOT EXISTS (SELECT 1 FROM konten WHERE tipe = 'kutipan' AND isi = 'Kamu boleh marah dan tetap menjadi orang baik. Perasaan dan tindakan adalah dua hal yang berbeda.' AND id_mood = 4);
INSERT INTO konten (tipe, isi, id_mood)
SELECT 'kutipan', 'Perasaan kosong tidak mengurangi nilaimu. Kadang hati sedang istirahat panjang setelah terlalu lama menahan.', 5
WHERE NOT EXISTS (SELECT 1 FROM konten WHERE tipe = 'kutipan' AND isi = 'Perasaan kosong tidak mengurangi nilaimu. Kadang hati sedang istirahat panjang setelah terlalu lama menahan.' AND id_mood = 5);
INSERT INTO konten (tipe, isi, id_mood)
SELECT 'kutipan', 'Mulailah dari hal yang sangat kecil hari ini: minum air, buka jendela, atau kirim pesan singkat ke seseorang.', 5
WHERE NOT EXISTS (SELECT 1 FROM konten WHERE tipe = 'kutipan' AND isi = 'Mulailah dari hal yang sangat kecil hari ini: minum air, buka jendela, atau kirim pesan singkat ke seseorang.' AND id_mood = 5);
INSERT INTO konten (tipe, isi, id_mood)
SELECT 'kutipan', 'Kamu tidak harus merasakan sesuatu dengan sempurna. Hadir di hari ini saja sudah cukup.', 5
WHERE NOT EXISTS (SELECT 1 FROM konten WHERE tipe = 'kutipan' AND isi = 'Kamu tidak harus merasakan sesuatu dengan sempurna. Hadir di hari ini saja sudah cukup.' AND id_mood = 5);
INSERT INTO konten (tipe, isi, id_mood)
SELECT 'kutipan', 'Jika rasa kosong ini terasa lama dan berat, bercerita kepada konselor atau orang tepercaya adalah langkah yang berani.', 5
WHERE NOT EXISTS (SELECT 1 FROM konten WHERE tipe = 'kutipan' AND isi = 'Jika rasa kosong ini terasa lama dan berat, bercerita kepada konselor atau orang tepercaya adalah langkah yang berani.' AND id_mood = 5);

-- Migrasi fitur moderasi komunitas pada database lama
SET @releaseit_col_sql = IF(
  (SELECT COUNT(*) FROM information_schema.columns
   WHERE table_schema = DATABASE() AND table_name = 'komunitas_post' AND column_name = 'status') = 0,
  "ALTER TABLE komunitas_post ADD COLUMN status ENUM('publik','tersembunyi') DEFAULT 'publik'",
  'SET @releaseit_noop = 1'
);
PREPARE releaseit_col_stmt FROM @releaseit_col_sql;
EXECUTE releaseit_col_stmt;
DEALLOCATE PREPARE releaseit_col_stmt;

SET @releaseit_col_sql = IF(
  (SELECT COUNT(*) FROM information_schema.columns
   WHERE table_schema = DATABASE() AND table_name = 'komunitas_post' AND column_name = 'is_example') = 0,
  'ALTER TABLE komunitas_post ADD COLUMN is_example TINYINT(1) DEFAULT 0',
  'SET @releaseit_noop = 1'
);
PREPARE releaseit_col_stmt FROM @releaseit_col_sql;
EXECUTE releaseit_col_stmt;
DEALLOCATE PREPARE releaseit_col_stmt;

SET @releaseit_col_sql = IF(
  (SELECT COUNT(*) FROM information_schema.columns
   WHERE table_schema = DATABASE() AND table_name = 'pesan_harapan' AND column_name = 'reaksi_peluk') = 0,
  'ALTER TABLE pesan_harapan ADD COLUMN reaksi_peluk INT NOT NULL DEFAULT 0',
  'SET @releaseit_noop = 1'
);
PREPARE releaseit_col_stmt FROM @releaseit_col_sql;
EXECUTE releaseit_col_stmt;
DEALLOCATE PREPARE releaseit_col_stmt;

CREATE TABLE IF NOT EXISTS pesan_harapan_peluk (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_pesan INT NOT NULL,
  kunci_sesi VARCHAR(64) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_peluk (id_pesan, kunci_sesi),
  FOREIGN KEY (id_pesan) REFERENCES pesan_harapan(id) ON DELETE CASCADE
);

SET @releaseit_index_sql = IF(
  (SELECT COUNT(*) FROM information_schema.statistics
   WHERE table_schema = DATABASE() AND table_name = 'komunitas_post' AND index_name = 'idx_status_waktu') = 0,
  'ALTER TABLE komunitas_post ADD INDEX idx_status_waktu (status, created_at)',
  'SET @releaseit_noop = 1'
);
PREPARE releaseit_index_stmt FROM @releaseit_index_sql;
EXECUTE releaseit_index_stmt;
DEALLOCATE PREPARE releaseit_index_stmt;

SET @releaseit_index_sql = IF(
  (SELECT COUNT(*) FROM information_schema.statistics
   WHERE table_schema = DATABASE() AND table_name = 'komunitas_post' AND index_name = 'idx_status_topik_waktu') = 0,
  'ALTER TABLE komunitas_post ADD INDEX idx_status_topik_waktu (status, id_topik, created_at)',
  'SET @releaseit_noop = 1'
);
PREPARE releaseit_index_stmt FROM @releaseit_index_sql;
EXECUTE releaseit_index_stmt;
DEALLOCATE PREPARE releaseit_index_stmt;

CREATE TABLE IF NOT EXISTS komunitas_laporan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_post INT NOT NULL,
  id_pengguna INT NULL,
  kunci_sesi VARCHAR(64) NOT NULL,
  alasan VARCHAR(500) NOT NULL,
  status ENUM('baru','ditinjau','selesai') DEFAULT 'baru',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_laporan (id_post, kunci_sesi),
  FOREIGN KEY (id_post) REFERENCES komunitas_post(id) ON DELETE CASCADE,
  FOREIGN KEY (id_pengguna) REFERENCES pengguna(id) ON DELETE SET NULL
);

-- Tambahkan contoh sambutan satu kali tanpa menghapus postingan berdasarkan nama pengirim.
INSERT INTO komunitas_post (id_topik, id_pengguna, nama_pengirim, is_anonim, judul, isi, reaksi_peluk, reaksi_semangat, reaksi_relate, status, is_example)
SELECT id, NULL, 'Contoh dari Tim Release.It', 0,
       'Selamat datang di Ruang Komunitas Release.It',
       'Contoh sambutan ini ditulis oleh tim Release.It untuk memperkenalkan komunitas. Kamu dapat berbagi cerita dengan nama akun atau tetap anonim.',
       0, 0, 0, 'publik', 1
FROM komunitas_topik
WHERE slug = 'bebas'
  AND NOT EXISTS (
    SELECT 1 FROM komunitas_post
    WHERE is_example = 1 AND judul = 'Selamat datang di Ruang Komunitas Release.It'
  )
LIMIT 1;
