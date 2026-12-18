-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 18 Des 2026 pada 10.29
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `releaseit`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', '$2y$10$Fnbnxvcd3gQVTjj2.Vv3DeprrVpsDKrZg8ZSZUq8UGsvT5j0vf7kS');

-- --------------------------------------------------------

--
-- Struktur dari tabel `komunitas_balasan`
--

CREATE TABLE `komunitas_balasan` (
  `id` int(11) NOT NULL,
  `id_post` int(11) NOT NULL,
  `id_pengguna` int(11) DEFAULT NULL,
  `nama_pengirim` varchar(100) NOT NULL,
  `is_anonim` tinyint(1) DEFAULT 0,
  `isi` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('tampil','ditinjau','disembunyikan') NOT NULL DEFAULT 'tampil'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `komunitas_laporan`
--

CREATE TABLE `komunitas_laporan` (
  `id` int(11) NOT NULL,
  `id_post` int(11) NOT NULL,
  `id_pengguna` int(11) DEFAULT NULL,
  `kunci_sesi` varchar(64) NOT NULL,
  `alasan` varchar(500) NOT NULL,
  `status` enum('baru','ditinjau','selesai') DEFAULT 'baru',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `komunitas_post`
--

CREATE TABLE `komunitas_post` (
  `id` int(11) NOT NULL,
  `id_topik` int(11) NOT NULL,
  `id_pengguna` int(11) DEFAULT NULL,
  `nama_pengirim` varchar(100) NOT NULL,
  `is_anonim` tinyint(1) DEFAULT 0,
  `judul` varchar(200) NOT NULL,
  `isi` text NOT NULL,
  `reaksi_peluk` int(11) DEFAULT 0,
  `reaksi_semangat` int(11) DEFAULT 0,
  `reaksi_relate` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('publik','tersembunyi') NOT NULL DEFAULT 'publik',
  `is_example` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `komunitas_post`
--

INSERT INTO `komunitas_post` (`id`, `id_topik`, `id_pengguna`, `nama_pengirim`, `is_anonim`, `judul`, `isi`, `reaksi_peluk`, `reaksi_semangat`, `reaksi_relate`, `created_at`, `status`, `is_example`) VALUES
(1, 1, NULL, 'Tim Release.It', 0, 'Selamat datang di Ruang Komunitas Release.It', 'Ruang ini hadir untuk kita saling mendengarkan tanpa prasangka. Kamu boleh bercerita memakai akunmu atau sepenuhnya anonim. Tidak ada cerita yang terlalu sepele atau tidak berharga. Bila hari ini terasa berat, tarik napas sejenak, kamu aman di sini.', 0, 0, 0, '2026-11-20 05:33:14', 'publik', 0),
(3, 5, NULL, 'Seseorang Yang Mulai Sadar #AKU', 1, 'Aku Rasa Aku Mulai Berani', 'Aku adalah seorang yang bahkan menyapa orang pun tidak berani, aku sungkan, aku malu, dan aku menyedihkan. Aku tidak tahu sejak kapan aku sudah tidak berani menatap mata orang ketika berbicara, menyapa orang saat berpas-pas an, dan melakukan hal-hal yang aku sukai tanpa merasa takut di judge orang lain. Dahulu aku adalah anak yang ceria, aku suka berbicara dengan orang lain, aku suka bertegur sapa dengan orang lain, dan aku suka bertemu dengan orang-orang baru.\r\n   Aku sadar ketika aku berada di kelas 11 Muhammadiyah Aliyah Swasta Lawang Tigo Balai, aku sudah mulai mengerti bahwa diriku yang sekarang disebabkan oleh suatu hal yang tidak bisa aku ubah, aku Insecure dengan fisik ku sendiri, aku malu bahwa diri ku tidak se cakap dan se ganteng orang lain, entah kenapa itu semua membuat diriku merasa aku tidak berani menyentuh rumput keluar. Ketika aku kelas 10 aku se akan mematung ketika mendengar bahwa ada yang menyukai diriku, aku kaget, bingung, dan bahagia dalam satu waktu, itu membuat diriku merasa aneh, dan saat itu aku memulai akhir dari kehidupan menyedihkan ini.\r\n   Kalian pasti berfikir disaat itu aku pacaran dan merasa berubah . BIG NO!, aku malah merasa sepertinya aku ga layak deh kalo misal dengan diri dia terus menerus, sifat insecure ku masih tetap ada walau aku merasa something juga berubah dari diriku, dimana aku yang tidak berani bertegur sapa memulai bertegur sapa dengan orang lain dan sebagainya, which is itu bagus ya, tapi yang ga aku sadari, aku pede karena ada someone yang memerhatikan aku sebegitu kuatnya kekuatan cinta dan aku tau itu. Namun saat itu kami putus, bukan karena salah ku, dan bukan karena salah dia, aku menerima bahwa kenyataannya kami putus dan dia tidak ada alasan untuk aku membenci dirinya, dan akhirnya kami pun berpisah.\r\n   Semenjak saat itu aku paham, aku gaboleh seperti ini terus, mendapatkan orang yang mencintai diri ku tanpa ada effort sedikit pun, aku berusaha mulai untuk merawat diri ku sendiri, mulai dari mengenal produk skincare, seperti memakai serum untuk penghilang jerawat dan aku mulai paham dengan kandungan yang boleh dan tidak boleh dipakai pas jerawat, dan something pencerah wajah which is itu Niacinamide dan lain-lain. Waktu itu pun aku tidak hanya paham di produk skincare yang bakalan meng upgrade wajah ku, aku juga belajar untuk merubah diriku menjadi orang lain, yang mana aku malas-malas an di kelas menjadi orang yang Peringkat kelas nya naik satu per satu, i think ga 1 per satu sih, CHATNYA LIMIT.', 2, 2, 2, '2026-12-13 10:14:30', 'publik', 0),
(4, 5, NULL, 'Seseorang Yang Mulai Sadar #AKU', 1, 'Aku Rasa Aku Mulai Berani#2', 'Aku lanjut ya...\r\nAku rasa peringkat ku bukan naik 1 per satu karena dari ranking 16 tiba-tiba ranking 9 lalu ranking 5 dan ranking 2 terus hingga kelas 12 selesai. Aku merasa bahwa diriku sudah berubah, ya jelas dari hal-hal yang sebelumnya aku pikir itu mustahil ternyata aku bisa menggapainya, aku senang, aku bahagia, seorang yang sebelumnya bahkan tidak berani menyentuh rumput akhirnya menapaki kaki di depan orang tua dan murid lainnya sebagai seseorang yang memegang peringkat 2 kelas, aku sangat bahagia sekali, aku juga mengikuti lomba classmeet ping-pong dan aku menang, aku mengikuti kaligrafi dan aku menang, dan semua itu bermula dari aku putus dan mulai mengupgrade diri.\r\n   Semua hal memang ga bisa kita atur sesuai kehendak diri kita sendiri, tapi ada satu hal yang perlu kalian ketahui bahwa semua hal yang ga bisa kalian ubah kadang baik untuk kalian, kalian tinggal memoles sedikit dengan usaha dan bersyukur dengan diri kalian sendiri, kalian sebenarnya mampu, kalian sebenarnya bisa, tinggal diri kalian yang memulai apakah kalian mau memulai dan mau merubah segala hal dari diri kalian hingga kalian dapat apa yang kalian inginkan hingga saat ini, aku yakin semua orang yang membaca ini tidak percaya dengan cerita ku diatas, tapi bagaimanapun aku melalui kisah nyata tersebut, sekian dari aku, kalian harus bersyukur dan bertindak hingga kalian merasa dan harus berterima kasih ke diri kalian sendiri bahwa kalian sudah sampai di titik ini which is sesuatu yang kalian inginkan.', 2, 2, 2, '2026-12-13 10:20:47', 'publik', 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `komunitas_reaksi`
--

CREATE TABLE `komunitas_reaksi` (
  `id` int(11) NOT NULL,
  `id_post` int(11) NOT NULL,
  `tipe` varchar(20) NOT NULL,
  `kunci_sesi` varchar(64) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `komunitas_reaksi`
--

INSERT INTO `komunitas_reaksi` (`id`, `id_post`, `tipe`, `kunci_sesi`, `created_at`) VALUES
(1, 1, 'peluk', 'e09b787b04b4306cafca6965599a71e327263b88ed76a23decd76a48f6f7675b', '2026-11-20 13:35:21'),
(2, 1, 'semangat', 'e09b787b04b4306cafca6965599a71e327263b88ed76a23decd76a48f6f7675b', '2026-11-20 13:35:21'),
(3, 1, 'relate', 'e09b787b04b4306cafca6965599a71e327263b88ed76a23decd76a48f6f7675b', '2026-11-20 13:35:22'),
(5, 3, 'peluk', 'd17dcaba176f09d18334f59737d78fa539cc5b0bd69a55d5c118b0c20e40222e', '2026-12-13 10:20:51'),
(6, 3, 'semangat', 'd17dcaba176f09d18334f59737d78fa539cc5b0bd69a55d5c118b0c20e40222e', '2026-12-13 10:20:51'),
(7, 3, 'relate', 'd17dcaba176f09d18334f59737d78fa539cc5b0bd69a55d5c118b0c20e40222e', '2026-12-13 10:20:52'),
(8, 4, 'peluk', 'd17dcaba176f09d18334f59737d78fa539cc5b0bd69a55d5c118b0c20e40222e', '2026-12-13 10:20:53'),
(9, 4, 'semangat', 'd17dcaba176f09d18334f59737d78fa539cc5b0bd69a55d5c118b0c20e40222e', '2026-12-13 10:20:53'),
(10, 4, 'relate', 'd17dcaba176f09d18334f59737d78fa539cc5b0bd69a55d5c118b0c20e40222e', '2026-12-13 10:20:54'),
(11, 4, 'peluk', 'dab921b1d0ad897b249fd19f008dde87a483c988467d5b7611c8b476343fefc9', '2026-12-13 10:21:56'),
(12, 4, 'semangat', 'dab921b1d0ad897b249fd19f008dde87a483c988467d5b7611c8b476343fefc9', '2026-12-13 10:21:56'),
(13, 4, 'relate', 'dab921b1d0ad897b249fd19f008dde87a483c988467d5b7611c8b476343fefc9', '2026-12-13 10:21:57'),
(14, 3, 'peluk', 'dab921b1d0ad897b249fd19f008dde87a483c988467d5b7611c8b476343fefc9', '2026-12-13 10:21:58'),
(15, 3, 'semangat', 'dab921b1d0ad897b249fd19f008dde87a483c988467d5b7611c8b476343fefc9', '2026-12-13 10:21:59'),
(16, 3, 'relate', 'dab921b1d0ad897b249fd19f008dde87a483c988467d5b7611c8b476343fefc9', '2026-12-13 10:21:59');

-- --------------------------------------------------------

--
-- Struktur dari tabel `komunitas_topik`
--

CREATE TABLE `komunitas_topik` (
  `id` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `slug` varchar(50) NOT NULL,
  `deskripsi` varchar(255) NOT NULL,
  `urutan` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `komunitas_topik`
--

INSERT INTO `komunitas_topik` (`id`, `nama`, `slug`, `deskripsi`, `urutan`) VALUES
(1, 'Ruang Bebas Curhat', 'bebas', 'Ceritakan apa saja yang mengganjal di hatimu hari ini.', 1),
(2, 'Keluh Kesah Kuliah', 'kuliah', 'Tugas menumpuk, skripsi, ujian, atau dinamika dosen.', 2),
(3, 'Hati dan Relasi', 'relasi', 'Dinamika pertemanan, keluarga, asmara, dan kesepian.', 3),
(4, 'Overthinking dan Cemas', 'cemas', 'Pikiran yang berputar tentang masa depan dan rasa ragu.', 4),
(5, 'Kemenangan Kecil', 'syukur', 'Hal-hal kecil yang berhasil kamu lalui hari ini.', 5);

-- --------------------------------------------------------

--
-- Struktur dari tabel `konten`
--

CREATE TABLE `konten` (
  `id` int(11) NOT NULL,
  `tipe` enum('kutipan','video','gambar') NOT NULL,
  `isi` text NOT NULL,
  `id_mood` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `konten`
--

INSERT INTO `konten` (`id`, `tipe`, `isi`, `id_mood`, `created_at`) VALUES
(1, 'kutipan', 'Kamu tidak harus kuat setiap hari. Istirahat juga bagian dari berjuang.', 1, '2026-11-09 10:02:45'),
(2, 'kutipan', 'Perasaan cemas itu nyata, tapi bukan ramalan. Tarik napas, satu langkah kecil saja dulu.', 2, '2026-11-09 10:02:45'),
(3, 'kutipan', 'Boleh menangis. Air mata itu cara tubuh meletakkan beban sebentar.', 3, '2026-11-09 10:02:45'),
(4, 'kutipan', 'Marah itu tanda ada batasmu yang terinjak. Beri ia ruang, lalu lepaskan pelan-pelan.', 4, '2026-11-09 10:02:45'),
(5, 'kutipan', 'Kosong bukan berarti tidak berharga. Kadang hati hanya butuh waktu untuk terisi lagi.', 5, '2026-11-09 10:02:45'),
(6, 'kutipan', 'Istirahat bukan hadiah setelah semuanya selesai. Istirahat adalah bagian dari perjalanan itu sendiri.', 1, '2026-11-15 15:32:03'),
(7, 'kutipan', 'Kamu boleh berhenti sebentar untuk bernapas. Tugas yang menunggu tidak akan menghilang, tapi tenagamu layak dipulihkan.', 1, '2026-11-15 15:32:03'),
(8, 'kutipan', 'Tidak semua hari harus produktif. Hari ini kamu bertahan, dan itu sudah cukup.', 1, '2026-11-15 15:32:03'),
(9, 'kutipan', 'Lelah tandanya kamu sudah berusaha. Beri dirimu izin untuk mengisi ulang tenaga.', 1, '2026-11-15 15:32:03'),
(10, 'kutipan', 'Pikiran yang berisik bukan berarti ramalan. Coba kembali ke satu hal yang bisa kamu rasakan sekarang: napas, kursi, suara di sekitarmu.', 2, '2026-11-15 15:32:03'),
(11, 'kutipan', 'Kamu tidak perlu menyelesaikan seluruh masa depan malam ini. Cukup langkah kecil berikutnya.', 2, '2026-11-15 15:32:03'),
(12, 'kutipan', 'Rasa cemas mengajakmu berjaga. Kamu boleh bilang padanya, terima kasih, tapi sekarang kita aman.', 2, '2026-11-15 15:32:03'),
(13, 'kutipan', 'Tarik napas pelan, hembuskan lebih pelan. Satu menit saja sudah cukup untuk memulai.', 2, '2026-11-15 15:32:03'),
(14, 'kutipan', 'Sedih tidak harus buru-buru pergi. Biarkan ia duduk sebentar, lalu kamu bisa memilih kapan melangkah lagi.', 3, '2026-11-15 15:32:03'),
(15, 'kutipan', 'Tidak apa-apa tidak baik-baik saja hari ini. Besok boleh berbeda, dan kamu tidak harus menunggunya sendirian.', 3, '2026-11-15 15:32:03'),
(16, 'kutipan', 'Air mata bukan tanda kalah. Itu cara hati merapikan bebannya.', 3, '2026-11-15 15:32:03'),
(17, 'kutipan', 'Menceritakan perasaan kepada orang yang kamu percaya bukan merepotkan. Itu cara kita saling menjaga.', 3, '2026-11-15 15:32:03'),
(18, 'kutipan', 'Marah menunjukkan ada hal penting bagimu yang terasa tidak adil. Dengarkan pesannya, lalu pilih cara yang tidak melukai dirimu.', 4, '2026-11-15 15:32:03'),
(19, 'kutipan', 'Sebelum menjawab, tarik napas tiga kali. Kamu boleh menunda reaksi sampai kepalamu lebih dingin.', 4, '2026-11-15 15:32:03'),
(20, 'kutipan', 'Menuliskan semua kekesalan lalu melepaskannya bisa membuat dada terasa lebih longgar.', 4, '2026-11-15 15:32:03'),
(21, 'kutipan', 'Kamu boleh marah dan tetap menjadi orang baik. Perasaan dan tindakan adalah dua hal yang berbeda.', 4, '2026-11-15 15:32:03'),
(22, 'kutipan', 'Perasaan kosong tidak mengurangi nilaimu. Kadang hati sedang istirahat panjang setelah terlalu lama menahan.', 5, '2026-11-15 15:32:03'),
(23, 'kutipan', 'Mulailah dari hal yang sangat kecil hari ini: minum air, buka jendela, atau kirim pesan singkat ke seseorang.', 5, '2026-11-15 15:32:03'),
(24, 'kutipan', 'Kamu tidak harus merasakan sesuatu dengan sempurna. Hadir di hari ini saja sudah cukup.', 5, '2026-11-15 15:32:03'),
(25, 'kutipan', 'Jika rasa kosong ini terasa lama dan berat, bercerita kepada konselor atau orang tepercaya adalah langkah yang berani.', 5, '2026-11-15 15:32:03'),
(26, 'kutipan', 'Istirahat bukan hadiah setelah semuanya selesai. Istirahat adalah bagian dari perjalanan itu sendiri.', 1, '2026-11-15 15:32:10'),
(27, 'kutipan', 'Kamu boleh berhenti sebentar untuk bernapas. Tugas yang menunggu tidak akan menghilang, tapi tenagamu layak dipulihkan.', 1, '2026-11-15 15:32:10'),
(28, 'kutipan', 'Tidak semua hari harus produktif. Hari ini kamu bertahan, dan itu sudah cukup.', 1, '2026-11-15 15:32:10'),
(29, 'kutipan', 'Lelah tandanya kamu sudah berusaha. Beri dirimu izin untuk mengisi ulang tenaga.', 1, '2026-11-15 15:32:10'),
(30, 'kutipan', 'Pikiran yang berisik bukan berarti ramalan. Coba kembali ke satu hal yang bisa kamu rasakan sekarang: napas, kursi, suara di sekitarmu.', 2, '2026-11-15 15:32:10'),
(31, 'kutipan', 'Kamu tidak perlu menyelesaikan seluruh masa depan malam ini. Cukup langkah kecil berikutnya.', 2, '2026-11-15 15:32:10'),
(32, 'kutipan', 'Rasa cemas mengajakmu berjaga. Kamu boleh bilang padanya, terima kasih, tapi sekarang kita aman.', 2, '2026-11-15 15:32:10'),
(33, 'kutipan', 'Tarik napas pelan, hembuskan lebih pelan. Satu menit saja sudah cukup untuk memulai.', 2, '2026-11-15 15:32:10'),
(34, 'kutipan', 'Sedih tidak harus buru-buru pergi. Biarkan ia duduk sebentar, lalu kamu bisa memilih kapan melangkah lagi.', 3, '2026-11-15 15:32:10'),
(35, 'kutipan', 'Tidak apa-apa tidak baik-baik saja hari ini. Besok boleh berbeda, dan kamu tidak harus menunggunya sendirian.', 3, '2026-11-15 15:32:10'),
(36, 'kutipan', 'Air mata bukan tanda kalah. Itu cara hati merapikan bebannya.', 3, '2026-11-15 15:32:10'),
(37, 'kutipan', 'Menceritakan perasaan kepada orang yang kamu percaya bukan merepotkan. Itu cara kita saling menjaga.', 3, '2026-11-15 15:32:10'),
(38, 'kutipan', 'Marah menunjukkan ada hal penting bagimu yang terasa tidak adil. Dengarkan pesannya, lalu pilih cara yang tidak melukai dirimu.', 4, '2026-11-15 15:32:10'),
(39, 'kutipan', 'Sebelum menjawab, tarik napas tiga kali. Kamu boleh menunda reaksi sampai kepalamu lebih dingin.', 4, '2026-11-15 15:32:10'),
(40, 'kutipan', 'Menuliskan semua kekesalan lalu melepaskannya bisa membuat dada terasa lebih longgar.', 4, '2026-11-15 15:32:10'),
(41, 'kutipan', 'Kamu boleh marah dan tetap menjadi orang baik. Perasaan dan tindakan adalah dua hal yang berbeda.', 4, '2026-11-15 15:32:10'),
(42, 'kutipan', 'Perasaan kosong tidak mengurangi nilaimu. Kadang hati sedang istirahat panjang setelah terlalu lama menahan.', 5, '2026-11-15 15:32:10'),
(43, 'kutipan', 'Mulailah dari hal yang sangat kecil hari ini: minum air, buka jendela, atau kirim pesan singkat ke seseorang.', 5, '2026-11-15 15:32:10'),
(44, 'kutipan', 'Kamu tidak harus merasakan sesuatu dengan sempurna. Hadir di hari ini saja sudah cukup.', 5, '2026-11-15 15:32:10'),
(45, 'kutipan', 'Jika rasa kosong ini terasa lama dan berat, bercerita kepada konselor atau orang tepercaya adalah langkah yang berani.', 5, '2026-11-15 15:32:10');

-- --------------------------------------------------------

--
-- Struktur dari tabel `login_gagal`
--

CREATE TABLE `login_gagal` (
  `id` int(11) NOT NULL,
  `ip` varchar(45) NOT NULL,
  `waktu` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mood`
--

CREATE TABLE `mood` (
  `id` int(11) NOT NULL,
  `nama` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `mood`
--

INSERT INTO `mood` (`id`, `nama`) VALUES
(1, 'Capek'),
(2, 'Cemas'),
(3, 'Sedih'),
(4, 'Marah'),
(5, 'Kosong');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengguna`
--

CREATE TABLE `pengguna` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `avatar` varchar(50) DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pengguna`
--

INSERT INTO `pengguna` (`id`, `username`, `nama`, `password`, `avatar`, `created_at`) VALUES
(1, 'farisskuyy', 'Farisskuyy', '$2y$10$NTbSve7AXa2hDBirtHysH.QUUnW4fnng54aOlqx6FGdEdHlkJiRmm', 'user', '2026-12-13 10:21:48');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesan_harapan`
--

CREATE TABLE `pesan_harapan` (
  `id` int(11) NOT NULL,
  `isi` varchar(300) NOT NULL,
  `id_mood` int(11) NOT NULL,
  `kode_edit` varchar(10) NOT NULL,
  `status` enum('pending','disetujui') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reaksi_peluk` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pesan_harapan`
--

INSERT INTO `pesan_harapan` (`id`, `isi`, `id_mood`, `kode_edit`, `status`, `created_at`, `reaksi_peluk`) VALUES
(1, 'Semangat jikalaupun tidak ada yang menyemangati, karena sejatinya penyemangat yang baik adalah diri kita sendiri. ^^', 1, 'C608C7', 'disetujui', '2026-11-15 15:35:02', 0),
(2, 'Semua yang mau menggapai cita-cita nya jangan menyerah, segala sesuatu yang kamu usahakan pasti akan kamu dapatkan, Be Strong and Keep Ur Chin Up', 1, 'CCE20F', 'disetujui', '2026-12-13 10:24:22', 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesan_harapan_peluk`
--

CREATE TABLE `pesan_harapan_peluk` (
  `id` int(11) NOT NULL,
  `id_pesan` int(11) NOT NULL,
  `kunci_sesi` varchar(64) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `respons_bot`
--

CREATE TABLE `respons_bot` (
  `id` int(11) NOT NULL,
  `kata_kunci` varchar(255) NOT NULL,
  `balasan` text NOT NULL,
  `id_mood` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `respons_bot`
--

INSERT INTO `respons_bot` (`id`, `kata_kunci`, `balasan`, `id_mood`) VALUES
(1, 'halo,hai,hi,selamat pagi,selamat malam,selamat siang', 'Hai, aku Rilis. Di sini kamu boleh cerita apa saja, tanpa dinilai. Hari ini rasanya bagaimana?', NULL),
(2, 'capek,lelah,letih,capai,burnout,kewalahan', 'Kedengarannya kamu sudah menanggung banyak dan tubuh serta pikiranmu butuh jeda. Capek itu valid. Bagian mana yang paling melelahkan akhir-akhir ini?', 1),
(3, 'cemas,khawatir,takut,panik,overthinking,gelisah,deg-degan', 'Cemas memang melelahkan, apalagi saat pikiran terus berputar. Kamu aman untuk menceritakannya di sini. Apa yang paling kamu khawatirkan sekarang?', 2),
(4, 'sedih,nangis,menangis,kecewa,patah hati,terluka', 'Terima kasih sudah mau cerita. Rasa sedih itu nyata dan boleh dirasakan. Mau ceritakan apa yang membuatmu merasa begini?', 3),
(5, 'marah,kesal,emosi,benci,muak,jengkel', 'Wajar kalau kamu marah. Biasanya ada hal penting yang terasa tidak adil atau tidak dihargai. Apa yang baru saja terjadi?', 4),
(6, 'kosong,hampa,mati rasa,kesepian,sendirian', 'Perasaan kosong itu berat, apalagi kalau terasa sendirian. Kamu tidak harus menjelaskannya dengan sempurna. Sudah berapa lama perasaan ini ada?', 5),
(7, 'stres,stress,tugas,skripsi,kuliah,deadline,dosen,ujian,nilai', 'Tekanan kuliah bisa menumpuk sampai terasa menyesakkan. Kamu tidak sedang lemah, kamu sedang memikul banyak hal. Mana yang paling mendesak buatmu sekarang?', 2),
(8, 'keluarga,orang tua,ortu,ayah,ibu,teman,pacar,sahabat', 'Hubungan dengan orang terdekat memang bisa paling menyentuh perasaan. Aku mendengarkan. Apa yang terjadi dengan mereka?', NULL),
(9, 'terima kasih,makasih,thanks', 'Sama-sama. Kamu sudah berani menuliskan perasaanmu, itu langkah yang tidak kecil. Aku tetap di sini kalau mau lanjut cerita.', NULL),
(10, '*', 'Aku mendengarkan. Boleh ceritakan sedikit lebih banyak?', NULL),
(11, '*', 'Terima kasih sudah membagikannya. Pelan-pelan saja, tidak ada yang terburu-buru di sini.', NULL),
(12, '*', 'Aku mengerti ini tidak mudah. Bagian mana yang paling terasa berat buatmu?', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `topik_video`
--

CREATE TABLE `topik_video` (
  `id` int(11) NOT NULL,
  `slug` varchar(30) NOT NULL,
  `youtube_id` varchar(11) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `kanal` varchar(100) DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `topik_video`
--

INSERT INTO `topik_video` (`id`, `slug`, `youtube_id`, `judul`, `kanal`, `aktif`, `created_at`) VALUES
(1, 'masa_depan', 'aPfxom-N1LM', 'KEHILANGAN JATI DIRI Di Usia Muda? Gini Cara RESET DIRI Dari 0! | SUARA BERKELAS #26', 'SUARA BERKELAS', 1, '2026-11-30 08:38:47'),
(2, 'masa_depan', 'SgcDuK4P27U', 'CARA KELUAR DARI HIDUP GINI-GINI AJA - INSIGHTS 101 (Ft. ADYTHIA PRATAMA)', 'Creativera™', 1, '2026-11-30 08:40:52'),
(3, 'masa_depan', 'SLirx7iIbko', 'Pria dengan Misi Besar Tidak Hidup Sembarangan', 'Insight Berkelas', 1, '2026-11-30 08:41:03'),
(4, 'masa_depan', '-Z2gIXkOd2s', 'Mengetahui Tujuan Hidup dan Merencanakan Masa Depan', 'Satu Persen - Indonesian Life School', 1, '2026-11-30 08:41:37');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `komunitas_balasan`
--
ALTER TABLE `komunitas_balasan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_post` (`id_post`),
  ADD KEY `idx_waktu` (`created_at`);

--
-- Indeks untuk tabel `komunitas_laporan`
--
ALTER TABLE `komunitas_laporan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_laporan` (`id_post`,`kunci_sesi`),
  ADD KEY `id_pengguna` (`id_pengguna`);

--
-- Indeks untuk tabel `komunitas_post`
--
ALTER TABLE `komunitas_post`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_topik` (`id_topik`),
  ADD KEY `idx_waktu` (`created_at`),
  ADD KEY `idx_status_waktu` (`status`,`created_at`),
  ADD KEY `idx_status_topik_waktu` (`status`,`id_topik`,`created_at`);

--
-- Indeks untuk tabel `komunitas_reaksi`
--
ALTER TABLE `komunitas_reaksi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_reaksi` (`id_post`,`tipe`,`kunci_sesi`);

--
-- Indeks untuk tabel `komunitas_topik`
--
ALTER TABLE `komunitas_topik`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indeks untuk tabel `konten`
--
ALTER TABLE `konten`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_mood` (`id_mood`);

--
-- Indeks untuk tabel `login_gagal`
--
ALTER TABLE `login_gagal`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ip` (`ip`,`waktu`);

--
-- Indeks untuk tabel `mood`
--
ALTER TABLE `mood`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `pesan_harapan`
--
ALTER TABLE `pesan_harapan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_edit` (`kode_edit`),
  ADD KEY `id_mood` (`id_mood`);

--
-- Indeks untuk tabel `pesan_harapan_peluk`
--
ALTER TABLE `pesan_harapan_peluk`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_peluk` (`id_pesan`,`kunci_sesi`);

--
-- Indeks untuk tabel `respons_bot`
--
ALTER TABLE `respons_bot`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_mood` (`id_mood`);

--
-- Indeks untuk tabel `topik_video`
--
ALTER TABLE `topik_video`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_video` (`slug`,`youtube_id`),
  ADD KEY `idx_slug` (`slug`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `komunitas_balasan`
--
ALTER TABLE `komunitas_balasan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `komunitas_laporan`
--
ALTER TABLE `komunitas_laporan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `komunitas_post`
--
ALTER TABLE `komunitas_post`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `komunitas_reaksi`
--
ALTER TABLE `komunitas_reaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `komunitas_topik`
--
ALTER TABLE `komunitas_topik`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `konten`
--
ALTER TABLE `konten`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT untuk tabel `login_gagal`
--
ALTER TABLE `login_gagal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `mood`
--
ALTER TABLE `mood`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `pesan_harapan`
--
ALTER TABLE `pesan_harapan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `pesan_harapan_peluk`
--
ALTER TABLE `pesan_harapan_peluk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `respons_bot`
--
ALTER TABLE `respons_bot`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `topik_video`
--
ALTER TABLE `topik_video`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `komunitas_laporan`
--
ALTER TABLE `komunitas_laporan`
  ADD CONSTRAINT `komunitas_laporan_ibfk_1` FOREIGN KEY (`id_post`) REFERENCES `komunitas_post` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `komunitas_laporan_ibfk_2` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `konten`
--
ALTER TABLE `konten`
  ADD CONSTRAINT `konten_ibfk_1` FOREIGN KEY (`id_mood`) REFERENCES `mood` (`id`);

--
-- Ketidakleluasaan untuk tabel `pesan_harapan`
--
ALTER TABLE `pesan_harapan`
  ADD CONSTRAINT `pesan_harapan_ibfk_1` FOREIGN KEY (`id_mood`) REFERENCES `mood` (`id`);

--
-- Ketidakleluasaan untuk tabel `pesan_harapan_peluk`
--
ALTER TABLE `pesan_harapan_peluk`
  ADD CONSTRAINT `pesan_harapan_peluk_ibfk_1` FOREIGN KEY (`id_pesan`) REFERENCES `pesan_harapan` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `respons_bot`
--
ALTER TABLE `respons_bot`
  ADD CONSTRAINT `respons_bot_ibfk_1` FOREIGN KEY (`id_mood`) REFERENCES `mood` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
