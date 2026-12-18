<?php
define('TOPIK_DISABLE_DYNAMIC_SEARCH', true);
require_once __DIR__ . '/../includes/topik.php';

function pastikan($kondisi, $pesan) {
    if (!$kondisi) throw new RuntimeException($pesan);
}

$kasusTopik = [
    ['lelah', 'Aku capek banget sampai kehabisan tenaga'],
    ['cemas', 'Aku terus overthinking dan merasa cemas'],
    ['sedih', 'Aku sedih setelah ditinggalkan'],
    ['marah', 'Aku marah dan susah mengendalikan emosi'],
    ['kosong', 'Aku merasa hampa dan mati rasa'],
    ['pengembangan_diri', 'Aku bingung dan ingin memperbaiki diri'],
    ['percaya_diri', 'Aku tidak percaya diri presentasi di depan teman dan dosen'],
    ['percaya_diri', 'Aku insecure saat bicara di depan kelas'],
    ['editing_video', 'Hobi saya mengedit video, biasanya pakai CapCut'],
    ['cerita_sad_ending', 'Aku suka film pendek dengan sad ending'],
    ['drakor', 'Aku lagi maraton drakor romantis'],
    ['anime', 'Aku suka anime dan manga'],
    ['game_pixel', 'Aku tertarik bikin game pixel art'],
    ['game_3d', 'Aku mau belajar membuat game 3D'],
    ['pengembangan_aplikasi', 'Hobi saya membuat aplikasi belajar bahasa Jepang'],
    ['game', 'Biasanya aku mabar game online'],
    ['kpop', 'Aku antusias nunggu comeback BTS'],
    ['musik', 'Hobi aku belajar gitar dan nyanyi'],
    ['masak', 'Aku suka coba resep masakan baru'],
    ['travel', 'Aku pengin jalan-jalan ke Raja Ampat'],
    ['buku', 'Aku suka baca novel dan review buku'],
    ['kucing', 'Kucingku lucu banget'],
    ['anjing', 'Aku baru adopsi anak anjing'],
    ['coding', 'Aku lagi belajar coding Python'],
    ['fotografi', 'Aku suka fotografi pakai kamera HP'],
    ['sepak_bola', 'Aku suka nonton sepak bola dan futsal'],
    ['olahraga', 'Aku mulai rutin workout di rumah'],
    ['menggambar', 'Aku lagi belajar gambar digital di Ibis Paint'],
    ['film', 'Aku mau cari review film Indonesia'],
    ['makeup', 'Aku lagi belajar makeup natural'],
    ['dance', 'Aku suka latihan dance cover'],
    ['tanaman', 'Aku baru mulai merawat tanaman hias'],
];

foreach ($kasusTopik as [$slug, $pesan]) {
    $_SESSION = [];
    pastikan(isset(deteksi_topik($pesan)[$slug]), "Topik {$slug} tidak terdeteksi.");
    $popup = proses_popup($pesan);
    $slugDiharapkan = pesan_masalah_hidup($pesan) ? 'pengembangan_diri' : $slug;
    pastikan($popup !== null && $popup['slug'] === $slugDiharapkan, "Topik {$slug} tidak menghasilkan rekomendasi yang sesuai konteks.");
    pastikan(count($popup['video']) === 4, "Topik {$slug} tidak menghasilkan empat video.");
    pastikan(count(array_unique(array_column($popup['video'], 'id'))) === 4, "Topik {$slug} menghasilkan video duplikat.");
}

$kasusTopikDinamis = [
    ['astronomi', 'Aku penasaran tentang black hole di galaksi Bima Sakti.'],
    ['sejarah_dunia', 'Aku mau belajar sejarah Kerajaan Majapahit.'],
    ['sains', 'Aku ingin belajar fisika kuantum.'],
    ['teknologi_ai', 'Aku suka perkembangan kecerdasan buatan dan machine learning.'],
    ['robotik', 'Aku membuat robot Arduino dengan sensor ultrasonik.'],
    ['cetak_3d', 'Aku tertarik 3D printing dengan resin.'],
    ['hewan_lain', 'Aku memelihara kelinci dan hamster.'],
    ['perawatan_hewan', 'Aku ingin tahu perawatan kelinci dan hamster.'],
    ['yoga_meditasi', 'Aku mencoba yoga dan meditasi mindfulness.'],
    ['musik_jazz', 'Aku ingin belajar piano jazz dan improvisasi.'],
    ['musik_klasik', 'Aku suka musik klasik dan orkestra.'],
    ['baking', 'Aku suka baking kue bolu pandan.'],
    ['kopi_minuman', 'Aku belajar membuat espresso dan latte art.'],
    ['basket', 'Aku mengikuti NBA dan mendukung Lakers.'],
    ['olahraga_raket', 'Aku latihan bulu tangkis dan badminton.'],
    ['olahraga_air', 'Aku ingin belajar berenang gaya bebas.'],
    ['bela_diri', 'Aku sedang belajar taekwondo.'],
    ['otomotif', 'Aku ingin mengubah mobil bensin menjadi mobil listrik.'],
    ['keuangan_investasi', 'Aku belajar investasi Bitcoin dan cryptocurrency.'],
    ['bahasa_asing', 'Aku sedang belajar bahasa Korea.'],
    ['kerajinan_diy', 'Aku ingin belajar origami dan kerajinan kertas.'],
    ['fashion', 'Aku suka outfit vintage dan thrifting.'],
    ['desain_interior', 'Aku mendekorasi interior kamar dengan gaya Japandi.'],
    ['skincare', 'Aku mencari skincare untuk kulit berjerawat.'],
    ['tanaman_spesifik', 'Aku ingin belajar bonsai dan hidroponik.'],
    ['memancing', 'Aku mau memancing ikan lele.'],
    ['lingkungan', 'Aku tertarik pada perubahan iklim dan daur ulang.'],
    ['game_genre', 'Aku suka game FPS kompetitif.'],
    ['film_genre', 'Aku ingin menonton film sci-fi dystopian.'],
    ['outdoor', 'Aku ingin mulai camping dan hiking.'],
    ['konten_kreator', 'Aku ingin mulai podcast dan live streaming.'],
    ['fotografi_khusus', 'Aku belajar astrofotografi dan foto Milky Way.'],
    ['perbaikan_rumah', 'Aku mau belajar plumbing dan memperbaiki pipa bocor.'],
    ['filsafat', 'Aku tertarik filsafat stoikisme dan etika.'],
    ['komedi', 'Aku suka stand up comedy Indonesia.'],
    ['fiksi_genre', 'Aku suka genre fantasi dan fiksi ilmiah.'],
    ['esports', 'Aku mengikuti turnamen Valorant esports.'],
];
foreach ($kasusTopikDinamis as [$slug, $pesan]) {
    pastikan(isset(deteksi_topik($pesan)[$slug]), "Topik dinamis {$slug} tidak terdeteksi.");
    $_SESSION = [];
    pastikan(proses_popup($pesan) === null, "Topik dinamis {$slug} memakai katalog video yang tidak sesuai saat pencarian dinonaktifkan.");
}

$kasusTopikTambahan = [
    ['matematika', 'Aku belajar kalkulus integral.'],
    ['statistika_data', 'Aku ingin memahami analisis regresi dan statistik Bayesian.'],
    ['ilmu_komputer', 'Aku ingin memahami algoritma graph dan struktur data.'],
    ['cloud_devops', 'Aku deploy container Docker di Kubernetes.'],
    ['keamanan_digital', 'Aku belajar mencegah phishing dan mengaktifkan autentikasi dua faktor.'],
    ['privasi_digital', 'Aku ingin menghapus jejak digital dan mengatur privasi media sosial.'],
    ['desain_grafis', 'Aku membuat logo vektor dan identitas merek.'],
    ['arsitektur', 'Aku suka arsitektur brutalist dan bangunan art deco.'],
    ['ux_ui', 'Aku mendesain wireframe dan prototipe UX UI.'],
    ['animasi', 'Aku belajar animasi stop motion 2D.'],
    ['sinematografi', 'Aku tertarik sinematografi dan komposisi shot.'],
    ['produksi_musik', 'Aku menggunakan FL Studio untuk sound design audio.'],
    ['penulisan_lagu', 'Aku belajar songwriting dan menulis lirik.'],
    ['teater_akting', 'Aku berlatih akting panggung dan teater musikal.'],
    ['puisi', 'Aku menulis puisi bebas dan spoken word poetry.'],
    ['pendidikan_anak', 'Aku ingin memahami metode Montessori prasekolah.'],
    ['parenting', 'Bagaimana pola asuh positif untuk balita?'],
    ['karier_profesional', 'Aku latihan wawancara kerja dan menulis resume ATS.'],
    ['kewirausahaan', 'Aku menyusun business plan untuk membangun startup.'],
    ['pemasaran_digital', 'Aku belajar SEO dan email marketing.'],
    ['manajemen_proyek', 'Aku mengelola proyek dengan Scrum dan Kanban.'],
    ['produktivitas_sistem', 'Aku mencoba time blocking dan metode Getting Things Done.'],
    ['hukum_dasar', 'Aku belajar hak penyewa dan hukum kontrak.'],
    ['ekonomi_makro', 'Aku membaca tentang inflasi dan kebijakan moneter.'],
    ['geografi_gis', 'Aku belajar GIS dan sistem informasi geografis.'],
    ['budaya_dunia', 'Aku tertarik antropologi budaya dan folklor Nusantara.'],
    ['agama_perbandingan', 'Aku membaca sejarah agama dan studi perbandingan agama.'],
    ['nutrisi', 'Aku menyusun meal plan dengan makronutrien seimbang.'],
    ['ilmu_tidur', 'Aku belajar tentang ritme sirkadian dan sleep hygiene.'],
    ['kebersihan_rumah', 'Aku mencari rutinitas deep cleaning rumah.'],
    ['organisasi_rumah', 'Aku mau decluttering dan home organization.'],
    ['pertanian_permakultur', 'Aku tertarik permakultur dan urban farming.'],
    ['pengomposan', 'Aku membuat vermikompos dan bokashi.'],
    ['peternakan', 'Aku belajar beternak ayam petelur dan sapi perah.'],
    ['lari', 'Aku latihan maraton dan program lari 5K.'],
    ['bersepeda', 'Aku belajar bikepacking dan perawatan sepeda gravel.'],
    ['panjat_tebing', 'Aku tertarik bouldering dan panjat tebing.'],
    ['golf', 'Aku latihan putting dan swing golf.'],
    ['olahraga_es', 'Aku mencoba figure skating dan hoki es.'],
    ['voli', 'Aku belajar teknik servis bola voli.'],
    ['cricket_baseball', 'Aku menonton baseball dan kriket.'],
    ['motorsport', 'Aku menonton MotoGP dan balap reli.'],
    ['penerbangan', 'Aku tertarik aviasi dan lisensi pilot.'],
    ['kereta_api', 'Aku suka kereta api dan lokomotif uap.'],
    ['board_game', 'Aku main Catan dan board game modern.'],
    ['tabletop_rpg', 'Aku menyiapkan petualangan Dungeons and Dragons.'],
    ['puzzle_kubus', 'Aku berlatih speedcubing dan menyelesaikan kubus Rubik.'],
    ['model_miniatur', 'Aku merakit Gunpla dan melukis miniatur skala.'],
    ['sneaker', 'Aku koleksi sneakers retro dan belajar sneaker restoration.'],
    ['horologi', 'Aku tertarik horologi dan mekanisme jam tangan mekanis.'],
    ['filateli_numismatik', 'Aku mengoleksi perangko dan belajar numismatik koin.'],
    ['quilting_sulam', 'Aku belajar quilting dan sulam bordir.'],
    ['kerajinan_kulit', 'Aku mencoba leathercraft dan membuat dompet kulit.'],
    ['perhiasan', 'Aku membuat perhiasan resin dan belajar silversmithing.'],
    ['lebah_madu', 'Aku tertarik budidaya lebah madu dan apiculture.'],
];
foreach ($kasusTopikTambahan as [$slug, $pesan]) {
    pastikan(isset(deteksi_topik($pesan)[$slug]), "Topik tambahan {$slug} tidak terdeteksi.");
    $dataTopik = daftar_topik()[$slug];
    pastikan(!empty($dataTopik['dinamis_saja']) && !$dataTopik['video'], "Topik tambahan {$slug} seharusnya hanya memakai pencarian dinamis.");
}
$_SESSION = [];
pastikan(proses_popup('Aku belajar teknik servis bola voli.') === null, 'Topik bola voli jatuh ke katalog sepak bola yang terlalu umum.');
pastikan(buat_query_video('Nama saya Andi Rahman, aku belajar kalkulus integral.') === 'kalkulus integral', 'Kueri matematika tidak terbatas pada istilah topik yang dikenali.');
pastikan(buat_query_video('Aku membuat robot Arduino dengan sensor ultrasonik.') === 'robot arduino sensor ultrasonik', 'Kueri robotika kehilangan istilah teknis yang relevan.');

$queryGame = buat_query_video('Saya ingin membuat game pixel saja tetapi dengan ending yang sad dan emotional.');
pastikan(strpos($queryGame, 'game pixel') !== false && strpos($queryGame, 'ending sad emotional') !== false, 'Kata kunci genre spesifik tidak dipertahankan untuk pencarian video.');
$queryFilm = buat_query_video('Saya lagi bahas film psychological thriller dan sci-fi.');
pastikan($queryFilm === 'film psychological thriller sci fi', 'Pencarian film tidak menghasilkan kata kunci genre yang ringkas.');
$queryAurora = buat_query_video('Aku penasaran tentang aurora borealis di Islandia.');
pastikan($queryAurora === 'aurora borealis islandia', 'Topik aurora borealis tercampur kata pengantar.');
$queryRajut = buat_query_video('Aku tertarik belajar merajut cardigan warna pastel.');
pastikan($queryRajut === 'merajut cardigan', 'Topik merajut cardigan tercampur kata pengantar atau atribut warna.');
$queryCatur = buat_query_video('Aku ingin belajar strategi opening catur.');
pastikan($queryCatur === 'opening catur' && query_pencarian_youtube($queryCatur) === 'opening chess', 'Topik catur tidak dinormalisasi menjadi kata kunci pencarian yang cocok.');
$queryFormula = buat_query_video('Aku suka nonton Formula 1, terutama balapan di Monaco.');
pastikan($queryFormula === 'f1 balapan monaco', 'Nomor seri Formula 1 hilang dari kata kunci.');
$queryArsitektur = buat_query_video('Aku suka arsitektur brutalist dan bangunan art deco.');
pastikan($queryArsitektur === 'arsitektur brutalist art deco', 'Topik arsitektur tercampur kata umum bangunan.');
$queryVideoSad = buat_query_video('Hobiku mengedit video, aku suka tema cerita sedih.');
pastikan($queryVideoSad === 'edit sedih', 'Kata pembuka mengedit video mengaburkan tema cerita sedih.');
$queryAlienMars = buat_query_video('Saya pengen ngebikin video tentang alien dan Mars.', 'Aku suka game pixel.');
pastikan($queryAlienMars === 'alien mars', 'Kata pembuka dan topik lama mencemari pencarian alien dan Mars.');
$skorAlienMars = skor_relevansi_video('Alien Encounter on Mars - Sci-Fi Short Film', $queryAlienMars);
$skorVideoTidakTerkait = skor_relevansi_video('Cara Upload Video ke YouTube untuk Pemula', $queryAlienMars);
pastikan($skorAlienMars === 2 && $skorVideoTidakTerkait === 0, 'Peringkat hasil video tidak mengikuti topik alien dan Mars.');
$queryBurung = buat_query_video('Aku tertarik memelihara burung kenari dan belajar merawatnya.');
pastikan($queryBurung === 'burung kenari perawatan' && query_pencarian_youtube($queryBurung) === 'bird canary care', 'Kata perawatan tidak ikut memperjelas pencarian burung kenari.');
$queryKelinci = buat_query_video('Aku baru memelihara kelinci dan ingin tahu cara merawatnya.');
pastikan($queryKelinci === 'kelinci perawatan' && query_pencarian_youtube($queryKelinci) === 'rabbit care', 'Kata tanya mengaburkan pencarian perawatan kelinci.');
$queryKripto = buat_query_video('Aku baru belajar investasi cryptocurrency dan cara kerja Bitcoin.');
pastikan($queryKripto === 'investasi cryptocurrency bitcoin', 'Frasa cara kerja mengalihkan pencarian investasi Bitcoin.');
pastikan(hasil_video_relevan('How to Care for Rabbits: Daily Rabbit Care Guide', $queryKelinci), 'Panduan perawatan kelinci yang relevan ditolak.');
pastikan(!hasil_video_relevan('Rabbit Eating Tofu Pellets', $queryKelinci), 'Video pakan kelinci lolos sebagai panduan perawatan kelinci.');
$queryAstronomi = buat_query_video('Aku penasaran tentang black hole dan galaksi Bima Sakti.');
pastikan($queryAstronomi === 'black hole galaksi bima sakti' && query_pencarian_youtube($queryAstronomi) === 'black hole galaxy milky way', 'Topik astronomi tidak dinormalisasi dengan benar.');
$queryRoti = buat_query_video('Aku ingin belajar membuat roti sourdough dan starter sendiri.');
pastikan($queryRoti === 'roti sourdough starter' && query_pencarian_youtube($queryRoti) === 'bread sourdough starter', 'Kata pengantar mengaburkan pencarian roti sourdough.');
$querySelam = buat_query_video('Aku ingin mencoba scuba diving melihat terumbu karang di laut.');
pastikan($querySelam === 'scuba diving terumbu karang' && query_pencarian_youtube($querySelam) === 'scuba diving coral reef', 'Kata lokasi mengaburkan pencarian scuba diving dan terumbu karang.');
$queryInvestasi = buat_query_video('Aku mulai belajar investasi saham untuk tujuan jangka panjang.');
pastikan($queryInvestasi === 'investasi saham' && query_pencarian_youtube($queryInvestasi) === 'investing stocks', 'Keterangan tujuan investasi ikut mencemari pencarian.');
$queryBahasa = buat_query_video('Aku ingin belajar bahasa Jepang dari nol dengan cara yang seru.');
pastikan($queryBahasa === 'bahasa jepang' && query_pencarian_youtube($queryBahasa) === 'language japanese', 'Kata pengantar mengaburkan pencarian belajar bahasa Jepang.');
$queryMusikElektronik = buat_query_video('Aku tertarik bikin musik elektronik pakai Ableton dan synthesizer.');
pastikan($queryMusikElektronik === 'musik elektronik ableton synthesizer' && query_pencarian_youtube($queryMusikElektronik) === 'music electronic ableton synthesizer', 'Detail produksi musik elektronik hilang dari pencarian.');
$queryAkuarium = buat_query_video('Aku sedang menyiapkan akuarium ikan cupang di rumah.');
pastikan($queryAkuarium === 'akuarium ikan cupang' && query_pencarian_youtube($queryAkuarium) === 'aquarium fish betta', 'Keterangan lokasi mengaburkan pencarian akuarium ikan cupang.');
$queryMendaki = buat_query_video('Aku mau belajar hiking dan mendaki gunung untuk pertama kali.');
pastikan($queryMendaki === 'hiking mendaki gunung' && query_pencarian_youtube($queryMendaki) === 'hiking mountain', 'Kata pengantar mengaburkan pencarian mendaki gunung.');
$queryVintage = buat_query_video('Aku suka thrifting pakaian vintage dan mix and match outfit.');
pastikan($queryVintage === 'pakaian vintage outfit' && query_pencarian_youtube($queryVintage) === 'clothing vintage', 'Kata pengantar mengaburkan pencarian outfit vintage.');
pastikan(hasil_video_relevan('Your first hour making electronic music (Ableton Live orientation & Drum programming)', $queryMusikElektronik), 'Video produksi musik elektronik ditolak karena judul tidak mengulang semua detail query.');
pastikan(!hasil_video_relevan('Electronic music for relaxation', $queryMusikElektronik), 'Kecocokan kata musik saja meloloskan hasil tanpa Ableton atau synthesizer.');
pastikan(hasil_video_relevan('Black Hole in the Centre of the Milky Way Galaxy', $queryAstronomi), 'Video lubang hitam Bima Sakti yang sesuai ditolak.');
pastikan(!hasil_video_relevan('Supermassive Black Hole at the Heart of the Whirlpool Galaxy', $queryAstronomi), 'Video lubang hitam galaksi lain lolos sebagai topik Bima Sakti.');
$skorGameUmum = skor_relevansi_video('Cat vs Zombies Gameplay', 'game pixel sad ending');
pastikan($skorGameUmum === 0, 'Kecocokan kata game saja cukup untuk meloloskan video yang tidak spesifik.');
pastikan(hasil_video_relevan('Horse Racing 3D Android Gameplay', 'game kuda'), 'Hasil game kuda yang berbahasa Inggris tidak dikenali.');
pastikan(!hasil_video_relevan('Kuda Poni Mau Sembunyi dibawah Kursi', 'game kuda'), 'Video tentang kuda tanpa konteks game lolos pencarian game kuda.');
pastikan(hasil_video_relevan('Ending our pixel car racer game (Sad ending)', 'game pixel sad ending'), 'Game pixel dengan sad ending yang relevan ditolak.');
pastikan(!hasil_video_relevan('Roblox Hyper Realistic Ragdoll Sad Ending', 'game pixel sad ending'), 'Game sad ending tanpa pixel lolos topik game pixel sad ending.');
pastikan(hasil_video_relevan('The Most Aggressive Chess Opening', 'opening catur'), 'Hasil chess opening berbahasa Inggris tidak dikenali.');
pastikan(hasil_video_relevan('2026 Monaco Grand Prix F1 race', 'f1 balapan monaco'), 'Hasil Formula 1 Monaco tidak dikenali.');
pastikan(!hasil_video_relevan('Monaco E-Prix Formula E race', 'f1 balapan monaco'), 'Formula E keliru lolos sebagai Formula 1.');
pastikan(hasil_video_relevan('From Art Deco to Brutalism: Top Architectural Styles Explained', 'arsitektur brutalist art deco'), 'Hasil arsitektur brutalist dan art deco tidak dikenali.');
pastikan(!hasil_video_relevan("Bauhaus vs. Brutalism: What's The Difference? Architecture + Art History 101", 'arsitektur brutalist art deco'), 'Hasil arsitektur brutalist tanpa art deco lolos sebagai topik spesifik.');
pastikan(!hasil_video_relevan('Brutalist Neo-Art Deco Display Typeface', 'arsitektur brutalist art deco'), 'Video tipografi lolos sebagai topik arsitektur.');
pastikan(query_pencarian_youtube('game kuda') === 'horse game gameplay', 'Kata kunci game kuda tidak diperluas ke istilah pencarian game berbahasa Inggris.');
$queryTanpaKontak = buat_query_video('Hubungi saya 0812 3456 7890 atau user@example.com, aku suka drakor.');
pastikan($queryTanpaKontak === 'drakor', 'Kueri pencarian memuat kata kontak atau kata yang tidak dikenali sebagai topik.');
$queryInformasiPribadi = buat_query_video('Nama saya Andi Rahman, alamat saya Jalan Melati 12, aku suka drakor.');
pastikan($queryInformasiPribadi === 'drakor', 'Kata pribadi di luar kamus topik ikut masuk ke kueri pencarian.');
pastikan(buat_query_video('Nama saya Andi Rahman, alamat saya Jalan Melati 12.') === '', 'Pesan tanpa istilah topik menghasilkan kueri pencarian.');
$hasilYoutube = parse_hasil_youtube(
    '"videoRenderer":{"videoId":"HorseGame01","title":{"runs":[{"text":"Horse Game Devlog"}]}}' .
    '"shortsLockupViewModel":{"entityId":"shorts-shelf-item-HorseGame02","accessibilityText":"Pixel horse game story, 1,2 ribu x ditonton, 2 hari yang lalu - putar video Shorts"}'
);
pastikan(count($hasilYoutube) === 2, 'Hasil video atau Shorts YouTube tidak berhasil diproses.');
pastikan($hasilYoutube[0]['judul'] === 'Horse Game Devlog', 'Judul video YouTube tidak terbaca.');
pastikan($hasilYoutube[1]['judul'] === 'Pixel horse game story', 'Judul Shorts YouTube tidak dibersihkan dengan benar.');

$daftarTopik = daftar_topik();
foreach ($kasusTopik as [$slug, $pesan]) {
    foreach ($daftarTopik[$slug]['video'] as $video) {
        pastikan(preg_match('/^[\w-]{11}$/', $video['id']) === 1, "ID video topik {$slug} tidak valid.");
    }
}

$_SESSION = [];
$pertama = proses_popup('Aku capek');
$kedua = proses_popup('Aku capek');
$gabungan = array_unique(array_merge(
    array_column($pertama['video'], 'id'),
    array_column($kedua['video'], 'id')
));
pastikan(count($gabungan) === 8, 'Pilihan video burnout tidak berganti pada rekomendasi berikutnya.');

$_SESSION = ['tp_chat_popup_count' => 0, 'tp_chat_popup_next_at' => 4];
for ($giliran = 1; $giliran < 4; $giliran++) {
    pastikan(proses_popup_setelah_jeda('Aku capek') === null, 'Popup muncul sebelum jadwal sesi.');
}
$popupTerjadwal = proses_popup_setelah_jeda('Aku capek');
pastikan($popupTerjadwal !== null, 'Popup tidak muncul saat jadwal sesi tercapai.');
pastikan($_SESSION['tp_chat_popup_count'] === 0, 'Penghitung popup tidak diatur ulang setelah popup.');
pastikan($_SESSION['tp_chat_popup_next_at'] >= 2 && $_SESSION['tp_chat_popup_next_at'] <= 6, 'Jadwal popup berikutnya di luar rentang 2-6.');
$_SESSION['tp_chat_popup_count'] = 0;
$_SESSION['tp_chat_popup_next_at'] = 1;
$popupTanpaTopik = proses_popup_setelah_jeda('Hari ini aku cuma ingin ngobrol santai.', [
    ['role' => 'user', 'text' => 'Hari ini aku cuma ingin ngobrol santai.'],
]);
pastikan($popupTanpaTopik === null && $_SESSION['tp_chat_popup_count'] === 0, 'Popup yang tidak relevan terus dicoba pada setiap pesan setelah jeda.');
pastikan($_SESSION['tp_chat_popup_next_at'] >= 2 && $_SESSION['tp_chat_popup_next_at'] <= 6, 'Jadwal diatur ulang setelah pesan tanpa topik.');
$jarakBerikutnya = $_SESSION['tp_chat_popup_next_at'];
for ($giliran = 1; $giliran < $jarakBerikutnya; $giliran++) {
    pastikan(proses_popup_setelah_jeda('Aku capek') === null, 'Popup berikutnya muncul sebelum jeda selesai.');
}
pastikan(proses_popup_setelah_jeda('Aku capek') !== null, 'Popup berikutnya tidak muncul setelah jeda selesai.');

$_SESSION = ['tp_chat_popup_count' => 0, 'tp_chat_popup_next_at' => 1];
$popupKonteks = proses_popup_setelah_jeda('Iya, aku masih merasa begitu', [
    ['role' => 'user', 'text' => 'Aku merasa cemas dan terus overthinking'],
    ['role' => 'assistant', 'text' => 'Aku paham.'],
]);
pastikan($popupKonteks !== null && $popupKonteks['slug'] === 'pengembangan_diri', 'Konteks masalah emosional sebelumnya tidak memprioritaskan video motivasi.');
pastikan($_SESSION['tp_chat_popup_next_at'] >= 2, 'Popup berikutnya dijadwalkan pada balasan berturutan.');

$_SESSION = [];
$popupMulaiAplikasi = proses_popup('Iya, aku masih bingung mulai dari mana.', [
    ['role' => 'user', 'text' => 'Aku ingin membuat aplikasi belajar bahasa Jepang.'],
    ['role' => 'assistant', 'text' => 'Wah, menarik.'],
]);
pastikan($popupMulaiAplikasi !== null && $popupMulaiAplikasi['slug'] === 'pengembangan_aplikasi', 'Pertanyaan umum tentang cara memulai menggantikan konteks membuat aplikasi.');

$_SESSION = [];
$popupMinatBaru = proses_popup('Aku akhirnya menemukan hobi baru.', [
    ['role' => 'user', 'text' => 'Aku merasa hampa dan mati rasa.'],
    ['role' => 'assistant', 'text' => 'Aku mendengarkan.'],
]);
pastikan($popupMinatBaru === null, 'Topik lama dipakai untuk pesan baru yang belum menyebut minat tertentu.');

$_SESSION = [];
$popupPixelSedih = proses_popup('Saya ingin membuat game pixel saja tapi dengan ending yang sad dan emotional gitu.');
pastikan($popupPixelSedih !== null && $popupPixelSedih['slug'] === 'game_pixel_sad_ending', 'Game pixel dengan ending sedih malah memakai rekomendasi gaming umum.');
$idVideoPixelSedih = array_column(daftar_topik()['game_pixel_sad_ending']['video'], 'id');
pastikan(count(array_diff(array_column($popupPixelSedih['video'], 'id'), $idVideoPixelSedih)) === 0, 'Popup game pixel sedih memuat video di luar topik spesifiknya.');

$_SESSION = [];
$popupPixelDan3d = proses_popup('Aku suka pixel dan juga suka 3D sebenarnya.', [
    ['role' => 'user', 'text' => 'Aku ingin membuat game sendiri.'],
    ['role' => 'assistant', 'text' => 'Game seperti apa yang ingin kamu buat?'],
]);
pastikan($popupPixelDan3d !== null && $popupPixelDan3d['slug'] === 'game_pixel_3d', 'Konteks pixel dan 3D tidak menghasilkan rekomendasi gabungan.');
$semuaTopikGame = daftar_topik();
$idVideoPixel = array_column($semuaTopikGame['game_pixel']['video'], 'id');
$idVideo3d = array_column($semuaTopikGame['game_3d']['video'], 'id');
$idVideoCampuran = array_column($popupPixelDan3d['video'], 'id');
pastikan(array_intersect($idVideoCampuran, $idVideoPixel), 'Popup gabungan tidak memuat video pixel.');
pastikan(array_intersect($idVideoCampuran, $idVideo3d), 'Popup gabungan tidak memuat video 3D.');

$_SESSION = [];
pastikan(proses_popup('Aku suka pixel art dan gambar piksel.') === null, 'Topik pixel art tanpa konteks game memicu popup game.');
pastikan(proses_popup('Aku lagi main game FPS.') === null, 'Genre game yang belum dikurasi memicu rekomendasi gaming umum.');
pastikan(proses_popup('Aku suka nonton film action.') === null, 'Genre film yang belum dikurasi memicu rekomendasi film umum.');
pastikan(proses_popup('Aku tertarik bikin musik elektronik pakai Ableton dan synthesizer.') === null, 'Topik produksi musik spesifik memakai katalog musik umum yang tidak terkait.');
pastikan(proses_popup('Aku mau belajar hiking dan mendaki gunung untuk pertama kali.') === null, 'Topik hiking spesifik memakai katalog wisata umum yang tidak terkait.');
pastikan(proses_popup('Aku pengen ngebikin video tentang alien dan Mars.', [
    ['role' => 'user', 'text' => 'Aku hobi mengedit video.'],
]) === null, 'Topik video alien dan Mars mewarisi popup edit video yang tidak relevan.');

$_SESSION = [];
$popupKelas = proses_popup('Aku kurang percaya diri saat presentasi di kelas, apalagi di depan teman dan dosen.');
$popupUmum = proses_popup('Aku juga takut bicara di depan umum.');
pastikan($popupKelas !== null && $popupKelas['slug'] === 'pengembangan_diri', 'Masalah percaya diri saat presentasi tidak memprioritaskan video motivasi.');
pastikan($popupUmum !== null && $popupUmum['slug'] === 'pengembangan_diri', 'Rasa takut bicara di depan umum tidak memprioritaskan video motivasi.');

$_SESSION = [];
$riwayatPemalu = [
    ['role' => 'user', 'text' => 'Aku sudah selesai bikin proyek web dan besok mau dipresentasikan, tapi aku ga pede ngomong di depan teman-teman dan dosen.'],
    ['role' => 'assistant', 'text' => 'Kamu sudah berusaha keras menyelesaikan proyeknya.'],
    ['role' => 'user', 'text' => 'Aku masih belum berani dan jarang ngomong di depan umum.'],
    ['role' => 'assistant', 'text' => 'Aku paham kalau situasinya terasa menegangkan.'],
];
$pesanPemalu = 'Tapi aku tipe yang pemalu juga, jadi susah kalau hanya sekadar kata-kata.';
$queryPemalu = buat_query_video(teks_konteks_video($pesanPemalu, $riwayatPemalu));
pastikan(strpos($queryPemalu, 'pemalu') !== false && strpos($queryPemalu, 'ngomong') !== false, 'Konteks public speaking sebelumnya tidak memperjelas pencarian video tentang pemalu.');
pastikan(!hasil_video_relevan('Anak pemalu saat bertemu ayahnya', $queryPemalu), 'Video tentang anak pemalu bertemu ayah lolos sebagai rekomendasi public speaking.');
pastikan(hasil_video_relevan('Tips Public Speaking untuk Pemalu agar Lebih Percaya Diri', $queryPemalu), 'Video public speaking untuk orang pemalu yang relevan ditolak.');

$_SESSION = [];
$riwayatKhawatirMasaDepan = [
    ['role' => 'user', 'text' => 'Aku takut akan masa depan karena merasa tidak punya skill apa-apa.'],
    ['role' => 'assistant', 'text' => 'Rasa khawatir itu bisa terasa berat.'],
    ['role' => 'user', 'text' => 'Saya ingin ikut internship di bagian editorial. Passion saya ngedit video, namun jobdesk-nya juga bikin design poster yang mana saya belum mahir di sana.'],
    ['role' => 'assistant', 'text' => 'Kamu sedang mempertimbangkan banyak hal untuk magang.'],
];
$popupMotivasi = proses_popup('Iya, aku masih bingung soal magang.', $riwayatKhawatirMasaDepan);
$idVideoMotivasi = array_column(daftar_topik()['pengembangan_diri']['video'], 'id');
pastikan($popupMotivasi !== null && $popupMotivasi['slug'] === 'pengembangan_diri', 'Konteks takut masa depan kalah dari minat desain yang disebut belakangan.');
pastikan($popupMotivasi['judul'] === 'Video motivasi untuk menemanimu', 'Popup masalah hidup tidak diberi konteks motivasi.');
pastikan(count(array_diff(array_column($popupMotivasi['video'], 'id'), $idVideoMotivasi)) === 0, 'Popup motivasi memuat video dari topik hobi yang tidak terkait.');

$_SESSION = [];
$popupSenangEdit = proses_popup('Aku senang akhirnya mahir mengedit video.', $riwayatKhawatirMasaDepan);
pastikan($popupSenangEdit !== null && $popupSenangEdit['slug'] === 'editing_video', 'Pesan positif tentang hobi tidak memakai rekomendasi topik yang sesuai.');
pastikan(!pesan_masalah_hidup('Aku suka film sedih dengan sad ending.'), 'Tema film sedih keliru dianggap sebagai masalah hidup pribadi.');

$_SESSION = [];
$popupGabungan = proses_popup('Aku suka tema video sad ending.', [
    ['role' => 'user', 'text' => 'Hobiku mengedit video.'],
    ['role' => 'assistant', 'text' => 'Tema video seperti apa yang kamu suka?'],
]);
$topikKreatif = daftar_topik();
$idVideoKreatif = array_merge(
    array_column($topikKreatif['editing_video']['video'], 'id'),
    array_column($topikKreatif['cerita_sad_ending']['video'], 'id')
);
foreach ($idVideoKreatif as $idVideo) {
    pastikan(preg_match('/^[\w-]{11}$/', $idVideo) === 1, "ID video kreatif tidak valid: {$idVideo}");
}
pastikan($popupGabungan !== null && $popupGabungan['slug'] === 'editing_video_sad_ending', 'Tema sad ending tidak digabungkan dengan konteks hobi edit video.');
pastikan(count(array_diff(array_column($popupGabungan['video'], 'id'), $idVideoKreatif)) === 0, 'Popup gabungan memuat video di luar edit video atau sad ending.');

$_SESSION = [];
$popupTopikBaru = proses_popup('Aku merasa cemas dan terus overthinking.', [
    ['role' => 'user', 'text' => 'Hobiku mengedit video.'],
]);
pastikan($popupTopikBaru !== null && $popupTopikBaru['slug'] === 'pengembangan_diri', 'Masalah emosional baru tidak memprioritaskan video motivasi.');

for ($sesi = 0; $sesi < 20; $sesi++) {
    $_SESSION = [];
    $popup = null;
    $giliran = 0;
    while ($popup === null && $giliran < 6) {
        $giliran++;
        $popup = proses_popup_setelah_jeda('Aku capek');
    }
    pastikan($popup !== null && $giliran >= 1 && $giliran <= 6, 'Jadwal acak popup tidak berada pada 1-6 pesan.');
}

echo "Topik tests passed: topic coverage, varied videos, recent context, and randomized popup timing.\n";
