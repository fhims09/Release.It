<?php
function daftar_topik() {
    $videoMasaDepan = [
        ['id' => '05EXD4EDqeU', 'judul' => 'Cara Mengatasi Overthinking terhadap Masa Depan', 'kanal' => 'Satu Persen - Indonesian Life School'],
        ['id' => '4tZWHH_ehG0', 'judul' => '60 Menit Obrolan Reset Diri untuk Kurangi Overthinking Masa Depan', 'kanal' => 'SUARA BERKELAS'],
        ['id' => 'VqY1fBptc2g', 'judul' => 'Kenali Pikiranmu, Kurangi Overthinking-mu', 'kanal' => 'Satu Persen - Indonesian Life School'],
        ['id' => 'DVceaaxroOM', 'judul' => 'Psikologi Overthinking: Kenapa Otak Sibuk Mencemaskan Hal yang Belum Terjadi', 'kanal' => 'Mindset Psychology Indonesia'],
        ['id' => 'IIDNjXCWrfg', 'judul' => 'Takut Masa Depan Padahal Belum Terjadi? Cara Menjinakkan Overthinking', 'kanal' => 'Filsafat Oyen'],
        ['id' => 'b6wNyugHkjU', 'judul' => '"Nanti Kerjanya Jadi Apa?" Peta Karier Mahasiswa Psikologi Islam', 'kanal' => 'Yulia Hairina'],
        ['id' => '3bgjtuLaPBM', 'judul' => 'Merasa Terjebak di Umur 20-an (Cara Mengatasi Quarter Life Crisis dan Insecure)', 'kanal' => 'Satu Persen - Indonesian Life School'],
        ['id' => 'TTiLHuhcHKU', 'judul' => 'Mengatasi Quarter Life Crisis: Langkah Efektif dari Stres ke Sukses!', 'kanal' => 'Insight Web Academy'],
    ];
    $videoCemas = [
        ['id' => 'LvagmcsCTNU', 'judul' => 'Kenapa Anak Muda Sekarang Mudah Cemas?', 'kanal' => 'dr. Tirta | Rintik Obrolan'],
        ['id' => 'BwivvpCyVAA', 'judul' => 'Anxiety Disorder dan Cara untuk Menghadapinya', 'kanal' => 'Bicarakan ID'],
        ['id' => 'HmXQmdwyoas', 'judul' => 'Tips Psikolog Terapi Anxiety', 'kanal' => 'Bicarakan ID'],
        ['id' => 'JanNgf1hKrk', 'judul' => 'Sebelum dan Sesudah Terkena Anxiety Disorder', 'kanal' => 'Bicarakan ID'],
        ['id' => 'FJf25Kj1I9M', 'judul' => 'Tanda-tanda Anxiety', 'kanal' => 'Bicarakan ID'],
        ['id' => 'A3uIr2F2Ono', 'judul' => 'Kenali Beragam Gangguan Kecemasan dan Cara Mengatasinya', 'kanal' => 'Bethsaida Hospital'],
        ['id' => '0xV-gpKYv3k', 'judul' => 'Cara Tepat Atasi Gangguan Kecemasan', 'kanal' => 'Mitra Keluarga'],
        ['id' => 'CexDxOtHvnY', 'judul' => 'Tanda Gangguan Kecemasan dan Cara Mengatasinya', 'kanal' => 'Kata Dokter'],
        ['id' => 'JYjQ_z3rGb0', 'judul' => 'Cara Mengatasi Overthinking dan Trauma', 'kanal' => 'Halodoc'],
        ['id' => 'a7fTHNqtMAk', 'judul' => 'Kenapa Kita Selalu Cemas dan Cara Biar Tetap Waras', 'kanal' => 'Rory Asyari'],
        ['id' => 'Givhp73Ojkc', 'judul' => 'Cara Menghadapi Emosi Takut dan Overthinking', 'kanal' => 'SUARA BERKELAS'],
    ];
    $videoAkademik = [
        ['id' => 'MdBUH_sAdVU', 'judul' => 'Tekanan Akademik dan Cara Mengatasinya', 'kanal' => 'Ruang Psikologi'],
        ['id' => 't4-wNZ6nJEM', 'judul' => 'Cara Mengendalikan Level Stres Saat Mengerjakan Skripsi', 'kanal' => 'Al Kholif'],
        ['id' => 'tD1ty0RAS3Y', 'judul' => '3 Tips Mengatasi Stres Saat Mengerjakan Skripsi', 'kanal' => 'Vicky Hayden Alzaini'],
        ['id' => 'q5x1SNjRQwY', 'judul' => 'Buat yang Lagi Stress..', 'kanal' => 'Raditya Dika'],
    ];
    $videoLelah = [
        ['id' => 'QhwD1mAeDuk', 'judul' => 'Sering Burnout di Kantor? Ini Cara Mengatasinya!', 'kanal' => 'RS Pondok Indah'],
        ['id' => 'aakMc6bOjdw', 'judul' => 'Apa itu Burnout?', 'kanal' => 'Neuron'],
        ['id' => 'rRIYYdoah0Q', 'judul' => 'Caraku Menghadapi Stres Sekolah/Kuliah (Burnout)', 'kanal' => 'Zahid Ibrahim'],
        ['id' => 'vD0EXlT0VdQ', 'judul' => 'Burnout Mahasiswa: Tantangan Kuliah Sambil Bekerja', 'kanal' => 'MKWU Bahasa Indonesia, Bhakti Kencana University'],
        ['id' => '6LjGzvpcNcQ', 'judul' => '5 Hack Ilmiah Menghentikan Overthinking & Stres', 'kanal' => 'Pertajam Pola Pikir'],
        ['id' => 'WRxJGz-TA44', 'judul' => 'Psikolog: Alasan Kamu Selalu Lelah Dengan Pekerjaanmu dan Hilang Jati Diri', 'kanal' => 'SUARA BERKELAS'],
        ['id' => 'cbaGOaPhqYc', 'judul' => 'Lelah Fisik, Mental dan Emosional? Waspada Burnout', 'kanal' => 'Klinik Doctor House'],
        ['id' => 'R0on0Hat2AY', 'judul' => 'Bagaimana Menghadapi Burn Out?', 'kanal' => 'Tirta PengPengPeng'],
        ['id' => 'wvDrIq0lxak', 'judul' => 'Kenapa Anak Muda Gampang Burnout dan Cara Mengatasinya', 'kanal' => 'Rory Asyari'],
        ['id' => 'uYcANpgEJPc', 'judul' => 'Kiat Sukses Hadapi Lelah dan Burnout', 'kanal' => 'Satu Persen - Indonesian Life School'],
        ['id' => 'PzltrPk0c0s', 'judul' => 'Ketahui Ciri-Ciri Burnout dan Cara Mengatasinya', 'kanal' => 'Alodokter'],
        ['id' => 'vkrWLgvri_I', 'judul' => 'Burnout: Kenapa Kamu Terus Lelah Meski Sudah Istirahat?', 'kanal' => 'dr.Emasuperr'],
    ];
    $videoSedih = [
        ['id' => 'RBXa22RA5rU', 'judul' => 'Ketika Kamu Sedih Ditinggalkan', 'kanal' => 'Satu Persen - Indonesian Life School'],
        ['id' => 'A72GOa6M5fY', 'judul' => 'Trauma dan Bekasnya: Ketika Masa Lalu Menghantui Masa Sekarang', 'kanal' => 'Bicarakan ID'],
        ['id' => 'L3IZG1IRygM', 'judul' => 'Cara Menghadapi Duka dan Kehilangan di Umur 20-an', 'kanal' => 'In Our Twenties'],
        ['id' => 'J7eEF9uWAAs', 'judul' => 'Proses Penyembuhan Diri dari Luka Batin', 'kanal' => 'SUAS Videos'],
        ['id' => 'Qb3z4Kvrj2o', 'judul' => 'Supaya Sembuh dari Trauma', 'kanal' => 'Raditya Dika'],
        ['id' => 'povytg3p8Mg', 'judul' => 'Self Healing: Menyembuhkan Luka Batin, Bukan Lari dari Kenyataan', 'kanal' => 'Nutrimax Official'],
    ];
    $videoMarah = [
        ['id' => 'inxu44q-90k', 'judul' => 'Cara Mengelola Emosi, Sakit Hati, dan Ego', 'kanal' => 'Rory Asyari'],
        ['id' => '7YmdN_9sGD8', 'judul' => 'Ternyata Begini Cara dr. Tirta Mengelola Marah', 'kanal' => 'Ruang Tunggu'],
        ['id' => '_YY03FLN3QM', 'judul' => 'Cara Mengelola Marah dalam Perspektif Psikologi', 'kanal' => 'Sabrina Anggraini'],
        ['id' => 'Re5h6QZnSVQ', 'judul' => 'Teknik Mengelola Emosi dan Pikiran dalam Menghadapi Masalah', 'kanal' => 'Pecinta dr Aisah Dahlan'],
        ['id' => 'oUDDOZZHen8', 'judul' => 'Tips Mengontrol Emosi dan Sifat Sensitif', 'kanal' => 'Satu Persen - Indonesian Life School'],
        ['id' => 'nHuXYyxGx54', 'judul' => 'Kenapa Hal Kecil Bisa Membuat Emosi Kita Meledak', 'kanal' => 'Jiemi Ardian'],
        ['id' => 'BFdhA139_tc', 'judul' => 'Cara Rahasia Menghadapi Emosi', 'kanal' => 'Jiemi Ardian'],
    ];
    $videoKosong = [
        ['id' => 'MiCch1YL4Tc', 'judul' => 'Saat Hidup Terasa Hampa dan Kosong', 'kanal' => 'Satu Persen - Indonesian Life School'],
        ['id' => 'aPfxom-N1LM', 'judul' => 'Kehilangan Jati Diri di Usia Muda? Cara Reset Diri', 'kanal' => 'SUARA BERKELAS'],
        ['id' => 'SsiE3JtmuN0', 'judul' => 'Mencari Kembali Spark yang Hilang dalam Hidup', 'kanal' => 'Ruang Tunggu'],
        ['id' => 'qGqf4ftP7eA', 'judul' => 'Cara Kembali ke Diri Sendiri Setelah Hilang Arah', 'kanal' => 'SUARA BERKELAS'],
        ['id' => 'LBBVtl3pUAc', 'judul' => 'Cara Mengenali Dirimu Sendiri', 'kanal' => 'SUARA BERKELAS'],
        ['id' => 'A7Pt8R2Fx2Q', 'judul' => 'Cara Membangun Kembali Kebiasaan Positif', 'kanal' => 'SUARA BERKELAS'],
    ];
    $videoPengembanganDiri = [
        ['id' => 'nPhKDYDBO4M', 'judul' => 'Self Healing: Proses Penyembuhan Diri dari Luka Batin', 'kanal' => 'SUAS Videos'],
        ['id' => 'THRgMRy531w', 'judul' => 'Gimana Sih Caranya Memulihkan Diri?', 'kanal' => 'Healing Room by Mental Hub Indonesia'],
        ['id' => 'U6qeW1MoK9s', 'judul' => 'Cara Menyembuhkan Luka Batin dengan Self-Healing', 'kanal' => 'Satu Persen - Indonesian Life School'],
        ['id' => 'mvCYwVs9Epw', 'judul' => 'Belajar Mengenal Diri Sendiri dan Self Healing', 'kanal' => 'Psikologi Untuk Kamu'],
        ['id' => 'LBBVtl3pUAc', 'judul' => 'Cara Mengenali Dirimu Sendiri', 'kanal' => 'SUARA BERKELAS'],
        ['id' => 'NA3HiPbdcBg', 'judul' => '4 Langkah Self Improvement Tanpa Drama', 'kanal' => 'Pemikir Tua'],
        ['id' => 'A7Pt8R2Fx2Q', 'judul' => 'Cara Membangun Kembali Kebiasaan Positif', 'kanal' => 'SUARA BERKELAS'],
        ['id' => 'SS2s37Lt4Uo', 'judul' => 'Cara Melepaskan Luka Batin untuk Kesehatan Jiwa', 'kanal' => 'Sukmadiarti Psikolog'],
        ['id' => 'kK8Jf7rzBD8', 'judul' => 'Self Healing dalam Kehidupan Sehari-hari', 'kanal' => 'Danang Baskoro, Psikolog'],
    ];
    $videoPercayaDiri = [
        ['id' => 'ztuJcAdSSpo', 'judul' => 'Kepercayaan Diri: Fondasi Utama Public Speaking', 'kanal' => 'Maya Rachma'],
        ['id' => 'PCRC2MgazCg', 'judul' => 'Public Speaking Jadi Lancar dan Meyakinkan', 'kanal' => 'SUARA BERKELAS'],
        ['id' => 'iMRoNIiCPE0', 'judul' => 'Beri 11 Menit dan Skill Public Speaking-mu Akan Naik', 'kanal' => 'Pertajam Pola Pikir'],
        ['id' => 'O69NN7Fe7sc', 'judul' => 'Cara Agar Lebih Percaya Diri saat Public Speaking', 'kanal' => 'Pini Fitriani'],
        ['id' => '_qWMbwklsUU', 'judul' => '4 Cara Berubah dari Pemalu Jadi Percaya Diri', 'kanal' => 'Rama Satya'],
        ['id' => 'WDs6n2IcBHQ', 'judul' => 'Stop Grogi: Public Speaking Biar Percaya Diri', 'kanal' => 'KaisarTV'],
        ['id' => 'JI7jvg8H0Io', 'judul' => 'Sugesti Positif Meningkatkan Percaya Diri dalam Public Speaking', 'kanal' => 'Dr. Iwan D. Gunawan'],
        ['id' => 'U2HG8MQEJvM', 'judul' => 'Cara Menghilangkan Nervous saat Public Speaking', 'kanal' => 'Maya Rachma'],
    ];
    $videoEdit = [
        ['id' => 'M1YDiirgUIc', 'judul' => 'Cara Edit Video Cinematic di CapCut', 'kanal' => 'CAH KEPUH'],
        ['id' => '5S5_-_-x3F4', 'judul' => 'Cara Edit Video Cinematic di CapCut Mobile', 'kanal' => 'Bayu Permana'],
        ['id' => 'N0njXI-iBUI', 'judul' => 'Cara Smooth Speed Ramp Cinematic di CapCut', 'kanal' => 'Aziz Pict'],
        ['id' => '9eOXQThpUm8', 'judul' => 'Cara Edit Video Cinematic Film di CapCut', 'kanal' => 'XXBAYU CODE'],
        ['id' => 'AJ9GjMaS-bk', 'judul' => 'Cara Edit Video Cinematic Best Quality di CapCut', 'kanal' => 'Bayu Permana'],
        ['id' => 'mLH9zgjpPe4', 'judul' => 'Tutorial Transisi Video yang Mulus', 'kanal' => 'Vincedi gg'],
        ['id' => 'GBqokYNf9QQ', 'judul' => 'Tutorial Edit Video CapCut untuk Pemula', 'kanal' => 'Erika Anugr'],
        ['id' => 'NBkL0fLnGFo', 'judul' => 'Tutorial Cinematic Video Editing di CapCut', 'kanal' => 'MYtakesilo'],
    ];
    $videoSadEnding = [
        ['id' => 'yrw2Ksldw-I', 'judul' => 'Papa Maafin Risa - Short Movie [Sad Story]', 'kanal' => 'Eka Gustiwana'],
        ['id' => '8NOGkJWm9Dk', 'judul' => 'Short Film: Kasih Ibu', 'kanal' => 'Rangga Kusmalendra'],
        ['id' => 'mJfrBsqVQYw', 'judul' => 'Asing - Short Movie', 'kanal' => 'ABSURD Production'],
        ['id' => 'sy_Z4uspslA', 'judul' => 'Mana Janji Ayah? - Short Movie [Sad Story]', 'kanal' => 'Eka Gustiwana'],
        ['id' => '944a7MHwicc', 'judul' => 'Akhir Untuk Kita - Short Movie', 'kanal' => 'Tsana'],
        ['id' => 's2SBP-kf0bk', 'judul' => 'Short Movie: Putus atau Terus', 'kanal' => 'Padi Entertainment'],
        ['id' => 'fS7OlYyWCCY', 'judul' => 'Film Pendek Romantis: Kembali Terluka', 'kanal' => 'SMK Bina Mandiri Depok'],
        ['id' => 'oRmAdCGePpg', 'judul' => 'Film Pendek: Bapak Sudah Pulang, Bu?', 'kanal' => 'Paniradya Kaistimewan'],
    ];
    $videoDrakor = [
        ['id' => 'Tw_kWaD7Thw', 'judul' => '15 Drama Korea Romantis yang Harus Ditonton', 'kanal' => 'UBR Entertainment'],
        ['id' => 'ne4oRIIBsTA', 'judul' => '10 Drama Korea Terbaru Juli 2026', 'kanal' => 'AMUSED'],
        ['id' => 'iV9S5mh8CSE', 'judul' => 'Rekomendasi Drama Korea Terbaru Oktober 2026', 'kanal' => 'AMUSED'],
        ['id' => 'owN-pIHdEs4', 'judul' => 'Alur Cerita Drama Korea Soundtrack', 'kanal' => 'UBR Entertainment'],
        ['id' => '1cOyusciBc4', 'judul' => '8 Drama Korea Action Terbaik 2026', 'kanal' => 'Hanakaru Official'],
        ['id' => 'jAJJ3f1G_7M', 'judul' => 'Rekomendasi Drama Korea yang Seru', 'kanal' => 'UBR Entertainment'],
        ['id' => '9bPsEY6JWHs', 'judul' => 'Rekomendasi Drama Korea Kerajaan', 'kanal' => 'Screen Loverss'],
        ['id' => 'f25XJ-cryLU', 'judul' => 'Drama Korea Sedih Terbaru', 'kanal' => 'REBORN CINEMAX'],
    ];
    $videoAnime = [
        ['id' => 'sOYAEir2vmA', 'judul' => 'Review Anime Orb: On the Movements of the Earth', 'kanal' => 'Ngelantur Indonesia'],
        ['id' => 'TQiOTDTw4cA', 'judul' => 'Review Anime Look Back', 'kanal' => 'Ngelantur Indonesia'],
        ['id' => 'wY38ELxfLaU', 'judul' => 'Anime tentang Anak yang Kembali ke Sekolah', 'kanal' => 'BakaSekaii'],
        ['id' => 'TXh0jdIOz-E', 'judul' => 'Review Anime Monster', 'kanal' => 'Ngelantur Indonesia'],
        ['id' => '04orOcZbC6M', 'judul' => 'Nonton Semua Anime Fall 2026', 'kanal' => 'Venimee'],
        ['id' => 'VoaTi19uR80', 'judul' => 'Review Anime Kaiju No. 8', 'kanal' => 'Ngelantur Indonesia'],
        ['id' => 'dc1EzrYQjf0', 'judul' => 'Nonton Semua Anime Summer 2026', 'kanal' => 'Venimee'],
    ];
    $videoGame = [
        ['id' => '3FKmge0sElg', 'judul' => '7 Game Mobile RPG yang Wajib Kamu Mainkan', 'kanal' => 'Underboard Media'],
        ['id' => 'fjkEh0gXV6g', 'judul' => 'Review Game Aniimo', 'kanal' => 'RIXPLAY ID'],
        ['id' => '5-rxnUvSBUE', 'judul' => 'Review Petit Planet: Game Cozy', 'kanal' => 'Underboard Media'],
        ['id' => '8oz8HcDamIY', 'judul' => 'Review Valorant Mobile', 'kanal' => 'Fiqi Amd'],
        ['id' => 'tFpisRfavQM', 'judul' => '7 Game dengan Unsur Indonesia', 'kanal' => 'Under Expert'],
        ['id' => 'FFuAG_UEddI', 'judul' => '10 Game Android Offline Terbaik', 'kanal' => 'Efek Revisi'],
        ['id' => 'JrvGY3CooEI', 'judul' => 'Review Game Hyper Front Mobile', 'kanal' => 'Fiqi Amd'],
        ['id' => 'WxtU-WnvzGo', 'judul' => 'Review Game di Indonesia', 'kanal' => 'Haryo Gaming'],
    ];
    $videoGamePixel = [
        ['id' => 'QK9wym71F7s', 'judul' => 'Every Pixel Art Game Has This Problem...', 'kanal' => "Barry's Dev Hell"],
        ['id' => 'jguyR4yJb1M', 'judul' => 'Next-Gen Pixel Art - Legacy Devlog #20', 'kanal' => 'aarthificial'],
        ['id' => 'qWPDsuTS5UE', 'judul' => 'My Pixel Art RPG Finally Has a Consistent Cast | Indie Game Devlog #34', 'kanal' => 'Kaz'],
        ['id' => 'm0I3TMSTHjc', 'judul' => 'Top 50 Pixel Art Games for Low-End PC', 'kanal' => 'Indie Games Hub'],
        ['id' => 'jBYRUxGmEv0', 'judul' => "Enhancing my game's pixel art! | Devlog", 'kanal' => 'Challacade'],
        ['id' => 'H2ipi8YVYlQ', 'judul' => 'PLOT: Kisah Emosional Yang Sangat Menyakitkan | Until Then', 'kanal' => 'Droomp'],
        ['id' => 'UtvDRPixEjg', 'judul' => 'We’re creating our own indie RPG game with an emotional storytelling!', 'kanal' => 'Hollowa Game'],
        ['id' => 'A98RKjh686I', 'judul' => 'An emotional story driven game', 'kanal' => 'Josiah James'],
    ];
    $videoGamePixelSadEnding = [
        ['id' => 'H2ipi8YVYlQ', 'judul' => 'PLOT: Kisah Emosional Yang Sangat Menyakitkan | Until Then', 'kanal' => 'Droomp'],
        ['id' => 'ZsQ786oVXG8', 'judul' => '7 Video Game Pixel Sedih yang Bikin Nangis', 'kanal' => 'Gamerbonk'],
        ['id' => '-T7-qEbT3dA', 'judul' => 'It Was a Very Sad Ending | Pixel Art Story Game', 'kanal' => 'pixelart 2D scary stories'],
        ['id' => 'nl1rCybwENA', 'judul' => 'Pixel Art Emotions in My Game | Devlog', 'kanal' => 'Pixel Pete - Sad Slime Games'],
        ['id' => 'T7WAx2e7Rjg', 'judul' => 'The Villain in My Game Gets Sad Sometimes', 'kanal' => 'Lost Token'],
        ['id' => '7eyNJbY61hg', 'judul' => 'A Small Game with a Heavy Heart', 'kanal' => 'Josiah James'],
        ['id' => 'f9ycr5WkPcM', 'judul' => 'Real Love Story Vibes… In a Pixel Game?!', 'kanal' => 'decod games.'],
        ['id' => 'A98RKjh686I', 'judul' => 'An Emotional Story Driven Game', 'kanal' => 'Josiah James'],
    ];
    $videoGame3d = [
        ['id' => 'rG3ZGfhmscQ', 'judul' => 'Making a 3D First Person Game in Godot | Devlog 1', 'kanal' => 'Underdog'],
        ['id' => 'gnxnmw5ryhg', 'judul' => "I'm Making Vampire Survivors but 3D | Game Devlog #1", 'kanal' => 'Vedinad'],
        ['id' => 'x9PxgaUsVR4', 'judul' => 'How to Make a Weapon in Godot in 3D', 'kanal' => 'Okay Seller official'],
        ['id' => 'rb0EhmyQ0aM', 'judul' => "He Said I Couldn't Make a 3D Game... So I Made One!", 'kanal' => 'Dani'],
        ['id' => 'VMb3qMpDojQ', 'judul' => 'How to Make Your First Video Game - Getting Started in Godot', 'kanal' => 'Playable Workshop'],
        ['id' => '1mwNrMD0Lm0', 'judul' => 'Attempting to Learn 3D Game Development in One Week', 'kanal' => 'Steven'],
    ];
    $videoMusik = [
        ['id' => '3F8JlsOG2hE', 'judul' => 'Belajar Gitar Pemula dengan Dua Chord', 'kanal' => 'Albera Channel'],
        ['id' => '7P1d8uYjZCQ', 'judul' => 'Tutorial Gitar Pemula: Sedia Aku Sebelum Hujan', 'kanal' => 'Arya Nara'],
        ['id' => 'QBFk6ekq02M', 'judul' => 'Kunci Gitar Yang Terdalam', 'kanal' => 'De Kunta'],
        ['id' => 'AmLmaxVUtcY', 'judul' => 'Belajar Gitar untuk Pemula', 'kanal' => 'Aing Lee'],
        ['id' => 'pDQM-WmdhXM', 'judul' => 'Belajar Vokal di Rumah dengan Indra Aziz', 'kanal' => 'VokalPlus by Indra Aziz'],
        ['id' => '145ZQ7tvL3c', 'judul' => 'Teknik Vokal Dasar: 7 Langkah Mudah', 'kanal' => 'VokalPlus by Indra Aziz'],
        ['id' => 'jbFzKDTwa9U', 'judul' => 'Latihan Bernyanyi untuk Penyanyi Pemula', 'kanal' => 'Singing Fun by Uci Bill'],
        ['id' => 'w44Dviy0FNc', 'judul' => '5 Langkah Mudah untuk Bernyanyi Lebih Baik', 'kanal' => 'VokalPlus by Indra Aziz'],
    ];
    $videoKpop = [
        ['id' => 'C8N_PJOTspY', 'judul' => 'Reaksi Editor Indonesia: BTS Berulah Lagi', 'kanal' => 'Tim2one - ChandraLiow'],
        ['id' => 'PwYEMNdNWLc', 'judul' => 'Reaksi Comeback EXO', 'kanal' => 'Tim2one - ChandraLiow'],
        ['id' => 'AyUtvPwIZa8', 'judul' => 'Reaksi MV LNGSHOT - Masterpiece', 'kanal' => 'Kevin Ferdiansyah'],
        ['id' => 'ka_7gnSHblw', 'judul' => 'First Time Watching NO NA', 'kanal' => 'TheBackstabbers'],
        ['id' => 'ikO7fikra20', 'judul' => 'Reaksi Comeback TXT - Angel Bite', 'kanal' => 'BROMANS'],
        ['id' => 'k3TrKa3ue0s', 'judul' => 'Reaksi BTS Comeback Live', 'kanal' => 'jennolee10'],
        ['id' => 'BkjA1j2R3-Q', 'judul' => 'Reaksi dan Review Comeback ITZY - Tunnel Vision', 'kanal' => 'ADA INFO BARU'],
        ['id' => 'gz-j4LnpkJE', 'judul' => 'KBS World Indonesian: K-Pop Song Cover Festival', 'kanal' => 'KBS WORLD Indonesian'],
    ];
    $videoMasak = [
        ['id' => 'iB5jw7h4Ork', 'judul' => 'Inspirasi Menu Masakan Rumahan untuk Seminggu', 'kanal' => 'Mona Rendra'],
        ['id' => 'hfHooXyfdDg', 'judul' => '7 Resep Masakan Rumahan Enak', 'kanal' => 'Risna di DWD'],
        ['id' => 'RMUdlfK5iJg', 'judul' => '12 Inspirasi Masakan 15 Ribuan', 'kanal' => 'tri pujis'],
        ['id' => 'CyKqXOyETsI', 'judul' => '10 Ide Kreatif Resep Menu Harian', 'kanal' => 'Rayyan Al Ghazali'],
        ['id' => 'v4_7Tm0kAFg', 'judul' => 'Masakan Sederhana yang Enak', 'kanal' => 'BISNIS IBU RUMAH TANGGA'],
        ['id' => '1H_VRJpxrSw', 'judul' => 'Menu Masakan Sehari-hari untuk Seminggu', 'kanal' => 'Ika Mardatillah'],
        ['id' => 'Vxw_JdxK6rU', 'judul' => 'Masak Kangkung dan Tahu yang Mudah', 'kanal' => 'ani elvina'],
        ['id' => 'voR0-PbmdY8', 'judul' => '9 Resep Masakan Sayur Sehari-hari', 'kanal' => 'fluffy kasih'],
    ];
    $videoTravel = [
        ['id' => 'AjVIrTwNr6g', 'judul' => '16 Tempat Wisata Jogja Terbaru dan Terpopuler', 'kanal' => 'Friska Yeni'],
        ['id' => 'OnLRUQNGWSo', 'judul' => '56 Tempat Wisata Terbaik di Indonesia', 'kanal' => 'iTrip ID'],
        ['id' => 'upr0dMY66Ao', 'judul' => 'Wisata Selfie Yogyakarta', 'kanal' => 'CNN Indonesia'],
        ['id' => 'LyLGZgV4uJc', 'judul' => 'Kelana Timur: Keindahan Banda Neira', 'kanal' => 'Kelana Saka'],
        ['id' => 'cAOPFqtQvqc', 'judul' => 'Wisata Bandung: Kuliner dan Tempat Hits', 'kanal' => 'cholis majid'],
        ['id' => '4zFE8iqhnls', 'judul' => 'Kelana Timur: Melihat Sunset Terindah di Ambon', 'kanal' => 'Kelana Saka'],
        ['id' => '6yKGF42my2E', 'judul' => 'Liburan ke Raja Ampat: Habis Berapa Duit?', 'kanal' => 'Edward Halim'],
        ['id' => 'PgrGHs0U2Zs', 'judul' => 'Surga di Timur Indonesia: Raja Ampat', 'kanal' => 'Arsal Bahtiar'],
    ];
    $videoBuku = [
        ['id' => '37veiM8T_uQ', 'judul' => '13 Rekomendasi Novel Terbaik yang Dibaca di 2025', 'kanal' => 'Rani Galuh'],
        ['id' => 'gOeSX9XPV5c', 'judul' => 'Review Buku Tersedih: A Little Life', 'kanal' => 'Gia Baca Buku'],
        ['id' => 'Oc0Dvzgsfo8', 'judul' => 'Buku Terbaik Semester Pertama 2026', 'kanal' => 'Kanaya Sophia'],
        ['id' => 'fy5rI8HSSIk', 'judul' => 'Seniman Sejati Tidak Kelaparan - Book Review', 'kanal' => 'Raditya Dika'],
        ['id' => 'Kfny5KtW0zQ', 'judul' => 'Review Buku Convenience Store Woman', 'kanal' => 'Kanaya Sophia'],
        ['id' => 'VhcvUWQCOpw', 'judul' => 'Review Novel Namaku Alam', 'kanal' => 'Podluck Podcast'],
        ['id' => 'HWnyuZoF5hc', 'judul' => 'Review Buku Laut Bercerita', 'kanal' => 'Podluck Podcast'],
        ['id' => 'IndDVeQHONo', 'judul' => 'Review Buku Kita Pergi Hari Ini', 'kanal' => 'Podluck Podcast'],
    ];
    $videoKucing = [
        ['id' => 'wf3VZoaR0fQ', 'judul' => 'Tutorial Cara Merawat Kucing untuk Pemula', 'kanal' => 'EMENG Indonesia'],
        ['id' => 'W16TkNvZIOc', 'judul' => 'Cara Merawat Kucing dari Nol', 'kanal' => 'Cat Cute Channel'],
        ['id' => 'rz8-q6hAmNM', 'judul' => 'Cara Memelihara Kucing Anggora untuk Pemula', 'kanal' => 'Hersum Animals'],
        ['id' => 'TtOVckOcD64', 'judul' => 'Tips Merawat Kucing agar Tetap Sehat', 'kanal' => 'TV Tani'],
        ['id' => 'jWUZHhGE-M0', 'judul' => 'Cara Pelihara Kucing Tanpa Pasir', 'kanal' => 'Kang Samsul'],
        ['id' => 'gK2B-mmU1tQ', 'judul' => 'Cara Merawat Kucing agar Sehat dan Bersih', 'kanal' => 'Hersum Animals'],
        ['id' => 'hKszITqoP5M', 'judul' => 'Tips Merawat Kucing Persia', 'kanal' => 'MiDon CAT'],
        ['id' => 'DG1ZRmnp8fE', 'judul' => 'Cara Merawat Kucing oleh Dokter Hewan', 'kanal' => 'Drh. Lavinta Viena'],
    ];
    $videoAnjing = [
        ['id' => 'teICX1Hi1_4', 'judul' => 'Dokter Hewan: Cara Memelihara Anjing dengan Aman', 'kanal' => 'Bobby Sant'],
        ['id' => 'wChbjQ0Jc-A', 'judul' => 'Tips Merawat Anjing Poodle', 'kanal' => 'Petshop Indonesia'],
        ['id' => 'PEYk9IkA3AM', 'judul' => 'Tips agar Anjing Tetap Aktif dan Sehat', 'kanal' => 'TV Tani'],
        ['id' => 'Zb3Wzs2FcFE', 'judul' => 'Perawatan Hewan Peliharaan Dasar: Anjing', 'kanal' => 'NParksSG'],
        ['id' => 'VROL42OprDo', 'judul' => 'Tips Merawat Anjing Adopsi Jalanan', 'kanal' => 'Santai Aja Dulu'],
        ['id' => 'Tn3lZE0rRBs', 'judul' => 'Panduan Lengkap Merawat Anak Anjing', 'kanal' => 'AnimalWised'],
        ['id' => 'dqClclFQK_E', 'judul' => 'Cara Merawat Anjing dan Kucing Senior', 'kanal' => 'Tabby Pet Care'],
        ['id' => 'utSid_SJc7M', 'judul' => 'Pentingnya Merawat Anjing', 'kanal' => 'VaniMani Lima Anak'],
    ];
    $videoCoding = [
        ['id' => 'QFLAuddS6qM', 'judul' => 'Panduan Belajar Coding untuk Pemula', 'kanal' => 'xaviera putri'],
        ['id' => 'LooycZiMn6s', 'judul' => 'Belajar Coding Web untuk Pemula', 'kanal' => 'Dea Afrizal'],
        ['id' => 'poZtdyC24P4', 'judul' => 'Belajar Dasar Pemrograman dengan Python', 'kanal' => 'Dea Afrizal'],
        ['id' => 'AHLt6eXyVQk', 'judul' => 'Apa Itu Coding? Tips Coding untuk Pemula', 'kanal' => 'Dicoding Indonesia'],
        ['id' => '5RNofOkD7lU', 'judul' => 'Cara Belajar Coding dari Nol', 'kanal' => 'Zotta'],
        ['id' => '71a2zeC71gk', 'judul' => 'Belajar Membuat Website dari Nol', 'kanal' => 'Dea Afrizal'],
        ['id' => 'pFLTy8HwRo8', 'judul' => 'Apa Itu Programming?', 'kanal' => 'Arwildo'],
        ['id' => 'TanFwAcHBqE', 'judul' => '10 Tips Melatih Logika Pemrograman', 'kanal' => 'WPU'],
    ];
    $videoAplikasi = [
        ['id' => '-uWjrvCiz7U', 'judul' => 'Flutter Pemula: Membuat Aplikasi WebView', 'kanal' => 'Riddletom Playgrounds'],
        ['id' => 'Cx12579Soxk', 'judul' => 'Tutorial Flutter: Membuat Tampilan Aplikasi', 'kanal' => 'Kuldii Project'],
        ['id' => 'FahyDpqMyHw', 'judul' => 'Cara Membuat Aplikasi Kuis dengan MIT App Inventor', 'kanal' => 'Gamesoft Official Channels'],
        ['id' => '8kpjXYNd2UY', 'judul' => 'Flutter: Membuat Project Aplikasi Pertama', 'kanal' => 'Erlangga Firmansyah'],
        ['id' => 'RuvgTj6liVw', 'judul' => 'Membuat Aplikasi Android dengan MIT App Inventor', 'kanal' => 'RAREngineer'],
        ['id' => '9g9DIntLlgg', 'judul' => 'Tutorial Membuat Aplikasi Kuis dengan Flutter', 'kanal' => 'Azhar Rivaldi'],
        ['id' => 'nq-l4iVYd9Q', 'judul' => 'Belajar Membuat Aplikasi Android dengan Android Studio', 'kanal' => 'Renan ID'],
        ['id' => 'Ni34wUi-QoY', 'judul' => 'Membuat Aplikasi Android Tanpa Coding dengan FlutterFlow', 'kanal' => 'GakCoding'],
    ];
    $videoFotografi = [
        ['id' => 'ZC8IgMelyqM', 'judul' => 'Belajar Fotografi Dasar dengan Smartphone', 'kanal' => 'Amos Pingpong'],
        ['id' => 'CXAoz5cYDvQ', 'judul' => '6 Teknik Komposisi Fotografi dengan HP', 'kanal' => 'Sofyan Pratama'],
        ['id' => '_fOCGh603ek', 'judul' => 'Tips Fotografi dan Rule of Thirds', 'kanal' => 'BSW Japan Trip'],
        ['id' => 'KknFauO-4yg', 'judul' => 'Fotografi Smartphone: Dasar Mode Manual', 'kanal' => 'Jagat Review'],
        ['id' => 'BJwWy5ac4TQ', 'judul' => 'Rahasia Video Cinematic Pakai HP', 'kanal' => 'Bayu Permana'],
        ['id' => 'KtiIfA0xKyo', 'judul' => 'Tips dan Trik Foto Keren Pakai HP', 'kanal' => 'Ezy Video Id'],
        ['id' => 'WWKTXLabpvQ', 'judul' => 'Kuasai Segitiga Exposure', 'kanal' => 'R Tech Review'],
        ['id' => 'KP0MgLxUS8c', 'judul' => '5 Tips Memotret Menggunakan HP', 'kanal' => 'Martha Suherman'],
    ];
    $videoBola = [
        ['id' => 'HCKLVqrZzAM', 'judul' => 'Cara Memprediksi Pertandingan Sepak Bola', 'kanal' => 'BincangBola'],
        ['id' => 'U3X4MwLGino', 'judul' => '5 Kesalahan Pesepak Bola Pemula', 'kanal' => 'HRC Football Academy'],
        ['id' => 'Qquo-fa8FjM', 'judul' => 'Review Bola Sepak', 'kanal' => 'Jnr Soccer'],
        ['id' => 'pmx9uryBFLY', 'judul' => '10 Cara Menendang Bola yang Harus Dikuasai', 'kanal' => 'HRC Football Academy'],
        ['id' => 'dKTEGNyMM2M', 'judul' => '5 Rekomendasi Bola Sepak', 'kanal' => 'Teknofans'],
        ['id' => 'I-IRh9diFt8', 'judul' => 'Nilai Pemain Indonesia di 2026', 'kanal' => 'Sobat Skor'],
        ['id' => 'caK7Wz-ns-Q', 'judul' => 'Cerita Bola Indonesia', 'kanal' => 'CERITA BOLA INDONESIA'],
    ];
    $videoWorkout = [
        ['id' => 'S1WTM_9CqKQ', 'judul' => '10 Menit Latihan di Rumah Tanpa Alat untuk Pemula', 'kanal' => 'PHS Fitness'],
        ['id' => 'J77b3paMeQY', 'judul' => '20 Menit Full Body Workout untuk Pemula', 'kanal' => 'SKWAD Fitness'],
        ['id' => 'vSThNlE1snE', 'judul' => 'Senam Aerobik 15 Menit untuk Pemula', 'kanal' => 'BodyFit By Bagus'],
        ['id' => 'pi5WhX24uS4', 'judul' => 'Stretching Full Body 10 Menit', 'kanal' => 'SKWAD Fitness'],
        ['id' => 'oa_JF0mVl24', 'judul' => 'Olahraga di Rumah Tanpa Ribet ke Gym', 'kanal' => 'SKWAD Fitness'],
        ['id' => 'JHmTr6tOW2w', 'judul' => '30 Menit Full Body Workout untuk Pemula', 'kanal' => 'SKWAD Fitness'],
        ['id' => '5KQKCB5P0UM', 'judul' => 'Latihan Total Tubuh Tanpa Beban', 'kanal' => 'SKWAD Fitness'],
        ['id' => 'X2Wn3tfVlnU', 'judul' => 'Panduan Bodyweight Workout di Rumah', 'kanal' => 'Grind King'],
    ];
    $videoGambar = [
        ['id' => 'JhlQ62gO6Oc', 'judul' => 'Tutorial Menggambar di Ibis Paint X', 'kanal' => 'Shumi Shumikea'],
        ['id' => '0FF5IoW2DII', 'judul' => 'Tahapan Belajar Menggambar Anime', 'kanal' => 'Arthantu Ikrar'],
        ['id' => 'JBSAZmUsENk', 'judul' => 'Tutorial Menggambar Rambut untuk Pemula', 'kanal' => 'Eviberryy'],
        ['id' => 'MHXCqWGEQvY', 'judul' => 'Latihan Menggambar', 'kanal' => 'Riana Terbalik'],
        ['id' => 't_Y33DmaJsE', 'judul' => 'Tahapan Belajar Menggambar Anime', 'kanal' => 'Riana Terbalik'],
        ['id' => '-_hSdzlgfzk', 'judul' => 'Baru Mulai Menggambar?', 'kanal' => 'mibambakso'],
        ['id' => 'nUmFEeD6Zog', 'judul' => 'Belajar Menggambar Selama 10 Hari', 'kanal' => 'Caveine'],
        ['id' => 'bSgBZriPyqk', 'judul' => 'Dasar Digital Art: Painting dan Render', 'kanal' => 'Enkalophi'],
    ];
    $videoFilm = [
        ['id' => 'SvQLbWY-3Io', 'judul' => 'Review Film Ayah Aku Mau Cerita', 'kanal' => 'Pancarona muvi'],
        ['id' => 'szyZ85GMQBU', 'judul' => 'Review Film 1 Kakak 7 Ponakan', 'kanal' => 'Ngelantur Indonesia'],
        ['id' => '0DibuLwIVmI', 'judul' => 'Alur Cerita Film Operasi Mapenduma Papua', 'kanal' => 'SANTUY MOVIE'],
        ['id' => '4pDMblKdxB8', 'judul' => 'Alur Cerita Film Secrets', 'kanal' => 'jaksa film 2'],
        ['id' => 'Aszz8Q9V1pE', 'judul' => 'Review Film Terbaru yang Menegangkan', 'kanal' => 'Saqahayang Movie'],
        ['id' => 'iBOHFPoVb04', 'judul' => 'Review Film 4 Musim Pertiwi', 'kanal' => 'Dailyscreen'],
        ['id' => 'jorrg-OHRZs', 'judul' => 'Film Indonesia di Festival Internasional', 'kanal' => 'Sensasi Trends'],
        ['id' => 'sUhRo3vUmlk', 'judul' => 'Review Film Komedi Indonesia', 'kanal' => 'Sensasi Trends'],
    ];
    $videoMakeup = [
        ['id' => 'EvIWh43vSdE', 'judul' => 'Tutorial Makeup untuk Pemula', 'kanal' => 'nafa mualifah'],
        ['id' => 'Fryh9iH-w9Y', 'judul' => 'Belajar Makeup Step by Step untuk Pemula', 'kanal' => 'Ijfina Amalia'],
        ['id' => 'BgGrcm8JLTU', 'judul' => 'Tutorial Makeup Pemula dengan 5 Produk', 'kanal' => 'Glow With Inkaa'],
        ['id' => 'BiaBjrmca-Q', 'judul' => 'Tutorial Clean Makeup untuk Pemula', 'kanal' => 'Paohilda makeup artist'],
        ['id' => '2DNx-sOncyU', 'judul' => 'Tutorial dan Tips Makeup', 'kanal' => 'Willy Puspita'],
        ['id' => 'R8kAyTsXg3w', 'judul' => 'Belajar Makeup Natural untuk Pemula', 'kanal' => 'Eni Maharani'],
        ['id' => 'yOcPAsk21hY', 'judul' => 'Tips Makeup agar Terlihat Flawless', 'kanal' => 'christina immanuel'],
        ['id' => 'HBzuht5dxz8', 'judul' => 'Tutorial Makeup Daily Anti Luntur', 'kanal' => 'Paohilda makeup artist'],
    ];
    $videoDance = [
        ['id' => 'Wf9_cKlRwXY', 'judul' => 'Hearts2Hearts - Rude Dance Tutorial', 'kanal' => 'meysiancovers'],
        ['id' => '2e_7XBmpw14', 'judul' => 'Fifty Fifty - Cupid Dance Cover', 'kanal' => 'CHAERIN'],
        ['id' => '65dhcqu2icc', 'judul' => 'Tutorial Tari Hearts2Hearts Rude', 'kanal' => 'Singsinging'],
        ['id' => '_oE8qZ-a8VU', 'judul' => 'Dance Cover dan Tutorial Tari', 'kanal' => 'Azizah MRDS'],
        ['id' => 'XpQpwLLj8nY', 'judul' => 'Babymonster - Psycho Dance Tutorial', 'kanal' => 'meysiancovers'],
        ['id' => 'bDDkP7jhfEk', 'judul' => 'Hearts2Hearts - Rude Dance Tutorial Step by Step', 'kanal' => 'meysiancovers'],
        ['id' => 'tXzluuXtzok', 'judul' => 'Hearts2Hearts Lemon Tang Dance Tutorial', 'kanal' => 'DanceVerse'],
        ['id' => 'RBJUP6bdshg', 'judul' => 'Babymonster Choom Dance Tutorial', 'kanal' => 'Dance Cover'],
    ];
    $videoTanaman = [
        ['id' => 'yVyUtoagQtw', 'judul' => 'Tips Merawat Tanaman Hias untuk Pemula', 'kanal' => 'SofiaTanhis'],
        ['id' => 'P0rEQAno1Uc', 'judul' => 'Cara agar Tanaman Hias Tumbuh Subur', 'kanal' => 'Erna Garden'],
        ['id' => 'EMeyTCQPvlg', 'judul' => '7 Tips Merawat Tanaman Hias Indoor', 'kanal' => 'SofiaTanhis'],
        ['id' => 'eXti7Z5S4TQ', 'judul' => 'Cara Merawat Tanaman Hias Daun dan Bunga', 'kanal' => 'Mama Celin'],
        ['id' => 'KfCl_WrL59I', 'judul' => 'Cara Merawat Sukulen agar Tidak Busuk', 'kanal' => 'SYAHRI FLOW'],
        ['id' => 'fEuyoPp2_wg', 'judul' => 'Cara Menanam dan Merawat Bunga Krisan', 'kanal' => 'Kebun Indra Tarigan'],
        ['id' => 'XbUz28n60II', 'judul' => 'Tips Merawat Tanaman Hias untuk Pemula', 'kanal' => 'Agrozine ID'],
        ['id' => 'kXXUlNMJA0M', 'judul' => 'Panduan Menanam dan Merawat Bunga Mawar', 'kanal' => 'Kebun Indra Tarigan'],
    ];
    $videoRelasi = [
        ['id' => 'cftXqv2m-YM', 'judul' => 'Berani Keluar dari Hubungan Toksik: Kenali Tanda dan Mulai Pulih', 'kanal' => 'Rory Asyari'],
        ['id' => 'IdXPq_vi0X4', 'judul' => 'Waspada Kesepian: Dampaknya dan Cara Memahaminya', 'kanal' => 'SUARA BERKELAS'],
        ['id' => 'CqNeqEEcH6A', 'judul' => 'Bukan Jomblo! Alasan Sebenarnya Kenapa Lo Kesepian', 'kanal' => 'Satu Persen - Indonesian Life School'],
        ['id' => 'RBXa22RA5rU', 'judul' => 'Ketika Kamu Sedih Ditinggalkan (Keluar dari Kesedihan)', 'kanal' => 'Satu Persen - Indonesian Life School'],
    ];

    $topik = [
        'masa_depan' => ['judul' => 'Memikirkan masa depan', 'ikon' => '🧭',
            'sapaan' => 'Sepertinya akhir-akhir ini kamu banyak memikirkan masa depan. Mungkin video ini bisa menemanimu sejenak.',
            'video' => $videoMasaDepan,
            'kata' => ['masa depan', 'kedepannya', 'ke depannya', 'mau jadi apa', 'karier', 'karir', 'setelah lulus', 'lulus nanti', 'bingung arah', 'tujuan hidup', 'cita-cita', 'pengangguran', 'cari kerja', 'dapat kerja']],
        'percaya_diri' => ['judul' => 'Percaya diri dan berbicara di depan umum', 'ikon' => '🎤',
            'sapaan' => 'Tampil atau berbicara di depan orang lain bisa terasa menegangkan. Semoga video ini memberi ide yang relevan untuk membangun rasa percaya dirimu.',
            'video' => $videoPercayaDiri,
            'kata' => ['percaya diri', 'kepercayaan diri', 'pede', 'minder', 'insecure', 'pemalu', 'malu berbicara', 'presentasi', 'dipresentasikan', 'public speaking', 'berbicara di depan umum', 'bicara di depan umum', 'ngomong di depan umum', 'berbicara di depan orang banyak', 'tampil di depan', 'berbicara di kelas', 'bicara di kelas', 'bicara di depan kelas', 'ngomong di depan kelas', 'takut dinilai', 'takut bicara', 'takut ngomong', 'grogi presentasi', 'gugup presentasi', 'maju ke depan kelas', 'menjawab pertanyaan di kelas']],
        'editing_video' => ['judul' => 'Belajar mengedit video', 'ikon' => '🎬',
            'sapaan' => 'Kamu lagi cerita soal mengedit video. Mungkin salah satu tutorial ini bisa jadi inspirasi buat editanmu.',
            'video' => $videoEdit,
            'kata' => ['edit video', 'mengedit video', 'editing video', 'ngedit video', 'editor video', 'video editor', 'capcut', 'premiere pro', 'after effects', 'davinci resolve', 'color grading', 'transisi video', 'efek video', 'aplikasi edit video']],
        'cerita_sad_ending' => ['judul' => 'Film pendek dan cerita sad ending', 'ikon' => '🎞️',
            'sapaan' => 'Kamu lagi tertarik dengan cerita yang berakhir sedih. Ini beberapa film pendek yang mungkin sesuai dengan seleramu.',
            'video' => $videoSadEnding,
            'kata' => ['sad ending', 'ending sedih', 'endingnya sedih', 'akhir cerita sedih', 'berakhir sedih', 'cerita sedih', 'cerita sad ending', 'film sad ending', 'film pendek sedih', 'short film sad ending', 'short movie sad', 'film baper', 'cerita baper', 'video sedih', 'film sedih', 'kisah sedih', 'film tragis', 'ending', 'sad', 'emotional']],
        'editing_video_sad_ending' => ['judul' => 'Edit video bertema sad ending', 'ikon' => '🎬',
            'sapaan' => 'Kamu membahas edit video dan tema sad ending. Ada tutorial edit cinematic serta film pendek bernuansa sedih yang mungkin nyambung.',
            'video' => array_merge($videoEdit, $videoSadEnding),
            'kata' => []],
        'akademik' => ['judul' => 'Tekanan kuliah dan tugas', 'ikon' => '📚',
            'sapaan' => 'Tekanan kuliah bisa menumpuk sampai terasa menyesakkan. Mungkin video ini membantu kamu mengambil jeda.',
            'video' => $videoAkademik,
            'kata' => ['skripsi', 'tugas', 'deadline', 'dosen', 'ujian', 'ipk', 'revisi', 'sidang', 'kuliah', 'semester', 'praktikum', 'nilai']],
        'relasi' => ['judul' => 'Hubungan dan kesepian', 'ikon' => '🤝',
            'sapaan' => 'Hubungan dengan orang terdekat bisa terasa rumit. Aku tetap di sini untuk mendengarkan ceritamu.',
            'video' => $videoRelasi,
            'kata' => ['pacar', 'putus', 'mantan', 'teman', 'sahabat', 'keluarga', 'orang tua', 'ortu', 'kesepian', 'sendirian', 'ditinggal', 'dikhianati', 'toxic']],
        'cemas' => ['judul' => 'Cemas dan overthinking', 'ikon' => '🌀',
            'sapaan' => 'Pikiran yang terus berputar memang melelahkan. Mungkin video ini bisa menemanimu sebentar.',
            'video' => $videoCemas,
            'kata' => ['cemas', 'overthinking', 'panik', 'takut', 'khawatir', 'gelisah', 'deg-degan', 'gugup', 'insomnia', 'susah tidur', 'anxiety', 'kepikiran terus', 'takut gagal']],
        'lelah' => ['judul' => 'Lelah dan kehabisan tenaga', 'ikon' => '🔋',
            'sapaan' => 'Kamu terdengar sudah menanggung banyak. Istirahat itu bagian dari berjuang.',
            'video' => $videoLelah,
            'kata' => ['capek', 'lelah', 'burnout', 'kewalahan', 'letih', 'jenuh', 'stres', 'stress', 'tidak semangat', 'gak semangat', 'nggak semangat', 'malas', 'males', 'kehabisan tenaga', 'tidak punya energi', 'nggak punya energi']],
        'sedih' => ['judul' => 'Sedih dan kehilangan', 'ikon' => '🌧️',
            'sapaan' => 'Rasa sedih itu nyata dan boleh dirasakan. Kamu boleh cerita lebih banyak kalau mau.',
            'video' => $videoSedih,
            'kata' => ['sedih', 'menangis', 'nangis', 'kecewa', 'kehilangan', 'patah hati', 'berduka', 'terluka', 'duka', 'ditinggalkan']],
        'marah' => ['judul' => 'Marah dan mengelola emosi', 'ikon' => '🌋',
            'sapaan' => 'Rasa marah bisa terasa kuat. Mungkin video ini bisa menemanimu memahami emosi itu dengan lebih tenang.',
            'video' => $videoMarah,
            'kata' => ['marah', 'amarah', 'emosi', 'kesal', 'kesel', 'jengkel', 'tersinggung', 'frustrasi', 'sakit hati', 'meledak', 'mengendalikan emosi', 'mengontrol emosi']],
        'kosong' => ['judul' => 'Merasa hampa dan kehilangan arah', 'ikon' => '🌫️',
            'sapaan' => 'Merasa hampa atau kehilangan arah bisa melelahkan. Kamu tidak perlu mencari semua jawabannya sekaligus.',
            'video' => $videoKosong,
            'kata' => ['hampa', 'kosong', 'mati rasa', 'kehilangan arah', 'hilang arah', 'kehilangan jati diri', 'hilang jati diri', 'tidak punya tujuan', 'nggak punya tujuan', 'gak punya tujuan']],
        'keuangan' => ['judul' => 'Beban keuangan', 'ikon' => '💸',
            'sapaan' => 'Urusan biaya bisa membebani pikiran. Aku bisa menemanimu mencari langkah kecil yang terasa mungkin.',
            'video' => $videoPengembanganDiri,
            'kata' => ['uang', 'biaya', 'ukt', 'utang', 'hutang', 'ekonomi', 'bayar kuliah', 'beasiswa', 'keuangan', 'kiriman']],
        'harga_diri' => ['judul' => 'Merasa tidak cukup baik', 'ikon' => '🪞',
            'sapaan' => 'Merasa tidak cukup itu berat, dan itu tidak mendefinisikan dirimu.',
            'video' => $videoPengembanganDiri,
            'kata' => ['tidak berguna', 'gak berguna', 'nggak berguna', 'gagal', 'bodoh', 'tidak cukup', 'dibanding-bandingkan']],
        'pengembangan_diri' => ['judul' => 'Mencari langkah untuk diri sendiri', 'ikon' => '✨',
            'sapaan' => 'Kita bisa mulai dari satu langkah kecil. Mungkin video ini bisa memberi sudut pandang baru.',
            'video' => $videoPengembanganDiri,
            'kata' => ['masalah hidup', 'beban hidup', 'hidup terasa berat', 'bingung', 'masalah', 'tertekan', 'butuh motivasi', 'butuh semangat', 'bingung harus apa', 'tidak tahu harus apa', 'nggak tahu harus apa', 'gak tahu harus apa', 'ingin berubah', 'memperbaiki diri', 'self improvement', 'kehilangan motivasi', 'hilang motivasi', 'stuck']],
        'drakor' => ['judul' => 'Drakor dan drama Korea', 'ikon' => '📺',
            'sapaan' => 'Asyik, kamu lagi bahas drakor! Ini beberapa rekomendasi dan ulasan drama Korea buat lanjut ngobrol.',
            'video' => $videoDrakor,
            'kata' => ['drakor', 'drama korea', 'k-drama', 'kdrama', 'nonton drakor', 'rekomendasi drakor', 'aktor korea', 'aktris korea', 'ost drakor']],
        'anime' => ['judul' => 'Anime dan manga', 'ikon' => '🌸',
            'sapaan' => 'Seru juga bahas anime. Ini beberapa ulasan dan rekomendasi yang bisa jadi bahan obrolan.',
            'video' => $videoAnime,
            'kata' => ['anime', 'manga', 'otaku', 'wibu', 'anime jepang', 'nonton anime', 'rekomendasi anime', 'season anime']],
        'game' => ['judul' => 'Game dan gaming', 'ikon' => '🎮',
            'sapaan' => 'Ngobrolin game memang seru. Coba lihat beberapa review dan rekomendasi game ini.',
            'video' => $videoGame,
            'kata' => ['game', 'gaming', 'gamer', 'mabar', 'main game', 'gameplay', 'mobile legends', 'mlbb', 'free fire', 'pubg', 'valorant', 'minecraft', 'roblox', 'genshin impact', 'game pc', 'game mobile']],
        'game_pixel' => ['judul' => 'Game pixel art', 'ikon' => '🕹️',
            'sapaan' => 'Kamu lagi membahas game bergaya pixel art. Ini video yang lebih dekat dengan gaya visual dan pengembangan game pixel.',
            'video' => $videoGamePixel,
            'kata' => ['pixel art game', 'pixel game', 'game pixel', 'game piksel', 'pixel art', 'pixel', 'piksel']],
        'game_pixel_sad_ending' => ['judul' => 'Game pixel dengan cerita emosional', 'ikon' => '🎮',
            'sapaan' => 'Ini beberapa game pixel dan devlog dengan cerita emosional yang lebih dekat dengan ide sad ending yang kamu ceritakan.',
            'video' => $videoGamePixelSadEnding,
            'kata' => []],
        'game_3d' => ['judul' => 'Game 3D dan pengembangannya', 'ikon' => '🎮',
            'sapaan' => 'Kamu juga membahas game 3D. Ini beberapa devlog dan panduan yang fokus ke pengembangan game 3D.',
            'video' => $videoGame3d,
            'kata' => ['game 3d', '3d game', '3d game development', 'pengembangan game 3d', '3d']],
        'game_pixel_3d' => ['judul' => 'Game pixel dan 3D', 'ikon' => '🎮',
            'sapaan' => 'Karena kamu menyebut game pixel dan 3D, rekomendasi ini mencampurkan keduanya.',
            'video' => array_merge(array_slice($videoGamePixel, 0, 2), array_slice($videoGame3d, 0, 2)),
            'kata' => []],
        'kpop' => ['judul' => 'K-Pop dan idol Korea', 'ikon' => '🎤',
            'sapaan' => 'Wah, bahas K-Pop! Ini beberapa reaksi dan kabar comeback buat nemenin obrolan.',
            'video' => $videoKpop,
            'kata' => ['kpop', 'k-pop', 'bts', 'blackpink', 'exo', 'txt', 'bias', 'idol korea', 'comeback', 'girl group', 'boy group', 'konser kpop', 'fanmeeting']],
        'musik' => ['judul' => 'Musik, gitar, dan vokal', 'ikon' => '🎵',
            'sapaan' => 'Musik memang punya banyak cerita. Mungkin video gitar atau vokal ini cocok buat minatmu.',
            'video' => $videoMusik,
            'kata' => ['musik', 'lagu', 'gitar', 'bernyanyi', 'nyanyi', 'vokal', 'alat musik', 'main gitar', 'belajar gitar', 'belajar nyanyi', 'cover lagu', 'chord gitar', 'piano']],
        'masak' => ['judul' => 'Masak dan resep', 'ikon' => '🍳',
            'sapaan' => 'Ngomongin makanan jadi bikin lapar. Ini beberapa resep dan ide masakan yang bisa dicoba.',
            'video' => $videoMasak,
            'kata' => ['masak', 'memasak', 'masakan', 'resep', 'cooking', 'makanan', 'menu harian', 'masak bareng', 'bikin kue', 'baking']],
        'travel' => ['judul' => 'Travel dan tempat wisata', 'ikon' => '🧳',
            'sapaan' => 'Asyik, kamu lagi bahas jalan-jalan. Ini beberapa destinasi dan cerita perjalanan di Indonesia.',
            'video' => $videoTravel,
            'kata' => ['traveling', 'travelling', 'travel', 'jalan-jalan', 'jalan jalan', 'liburan', 'wisata', 'backpacker', 'destinasi', 'pantai', 'gunung', 'hiking', 'travel vlog', 'trip', 'raja ampat']],
        'buku' => ['judul' => 'Buku dan novel', 'ikon' => '📚',
            'sapaan' => 'Seru kalau ketemu buku yang bikin kepikiran. Ini beberapa review dan rekomendasi bacaan.',
            'video' => $videoBuku,
            'kata' => ['baca buku', 'membaca buku', 'novel', 'booktok', 'buku favorit', 'rekomendasi buku', 'review buku', 'komik', 'baca novel', 'literasi']],
        'kucing' => ['judul' => 'Kucing dan perawatannya', 'ikon' => '🐱',
            'sapaan' => 'Kucing memang punya tingkah yang bikin gemas. Ini beberapa tips merawat mereka.',
            'video' => $videoKucing,
            'kata' => ['kucing', 'oyen', 'anak kucing', 'kitten', 'kucingku', 'pelihara kucing']],
        'anjing' => ['judul' => 'Anjing dan perawatannya', 'ikon' => '🐶',
            'sapaan' => 'Anjing bisa jadi teman yang menyenangkan. Ini beberapa panduan perawatan yang mungkin berguna.',
            'video' => $videoAnjing,
            'kata' => ['anjing', 'anak anjing', 'anjingku', 'puppy', 'pelihara anjing', 'adopsi anjing']],
        'coding' => ['judul' => 'Coding dan pemrograman', 'ikon' => '💻',
            'sapaan' => 'Ngoding itu seru, apalagi saat hasilnya mulai jalan. Ini panduan dan tips yang bisa kamu intip.',
            'video' => $videoCoding,
            'kata' => ['coding', 'ngoding', 'pemrograman', 'programming', 'programmer', 'python', 'javascript', 'html', 'css', 'buat website', 'belajar website', 'developer']],
        'pengembangan_aplikasi' => ['judul' => 'Membuat aplikasi', 'ikon' => '📱',
            'sapaan' => 'Kamu lagi membahas ide membuat aplikasi. Ini beberapa tutorial untuk mulai mencoba dari Flutter, Android Studio, atau cara no-code.',
            'video' => $videoAplikasi,
            'kata' => ['aplikasi', 'app', 'buat aplikasi', 'membuat aplikasi', 'bikin aplikasi', 'mengembangkan aplikasi', 'aplikasi android', 'aplikasi mobile', 'aplikasi web', 'app development', 'mobile app', 'mobile development', 'ide aplikasi', 'flutter', 'flutterflow', 'android studio', 'app inventor']],
        'fotografi' => ['judul' => 'Fotografi dan videografi', 'ikon' => '📷',
            'sapaan' => 'Menangkap momen dengan cara sendiri itu menyenangkan. Ini beberapa tips foto dan video pakai kamera atau HP.',
            'video' => $videoFotografi,
            'kata' => ['fotografi', 'fotografer', 'fotografi hp', 'kamera', 'memotret', 'ambil foto', 'videografi', 'foto-foto', 'komposisi foto', 'kamera hp']],
        'sepak_bola' => ['judul' => 'Sepak bola dan futsal', 'ikon' => '⚽',
            'sapaan' => 'Seru bahas bola! Ini beberapa tips bermain dan obrolan seputar sepak bola.',
            'video' => $videoBola,
            'kata' => ['sepak bola', 'bola', 'futsal', 'timnas', 'persib', 'persija', 'piala dunia', 'ronaldo', 'messi', 'pesepak bola', 'soccer']],
        'olahraga' => ['judul' => 'Olahraga dan kebugaran', 'ikon' => '🏃',
            'sapaan' => 'Mantap, kamu lagi bahas olahraga. Ini beberapa latihan ringan yang bisa jadi inspirasi.',
            'video' => $videoWorkout,
            'kata' => ['olahraga', 'workout', 'fitness', 'gym', 'lari', 'jogging', 'senam', 'stretching', 'push up', 'angkat beban', 'latihan fisik']],
        'menggambar' => ['judul' => 'Menggambar dan seni digital', 'ikon' => '🎨',
            'sapaan' => 'Keren, kamu suka berkarya. Ini beberapa tutorial menggambar dan seni digital.',
            'video' => $videoGambar,
            'kata' => ['menggambar', 'gambar digital', 'digital art', 'sketsa', 'melukis', 'ilustrasi', 'ibis paint', 'painting', 'belajar gambar']],
        'film' => ['judul' => 'Film dan ulasan layar lebar', 'ikon' => '🎥',
            'sapaan' => 'Asyik bahas film. Ini beberapa review dan cerita film yang bisa jadi tontonan berikutnya.',
            'video' => $videoFilm,
            'kata' => ['review film', 'film indonesia', 'film horor', 'film action', 'film komedi', 'film bioskop', 'nonton film', 'movie review', 'short film', 'short movie', 'film pendek']],
        'makeup' => ['judul' => 'Makeup dan kecantikan', 'ikon' => '💄',
            'sapaan' => 'Seru bahas makeup dan gaya. Ini beberapa tutorial dari yang simpel sampai natural.',
            'video' => $videoMakeup,
            'kata' => ['makeup', 'make up', 'dandan', 'dandanin', 'kosmetik', 'skincare', 'riasan', 'tutorial makeup']],
        'dance' => ['judul' => 'Dance dan koreografi', 'ikon' => '💃',
            'sapaan' => 'Asyik, kamu lagi bahas dance. Ini beberapa tutorial dan dance cover buat inspirasi gerakan.',
            'video' => $videoDance,
            'kata' => ['dance', 'menari', 'tari', 'koreografi', 'dance cover', 'dance tutorial', 'belajar dance', 'cover dance']],
        'tanaman' => ['judul' => 'Tanaman dan berkebun', 'ikon' => '🪴',
            'sapaan' => 'Merawat tanaman bisa jadi kegiatan yang menenangkan. Ini beberapa tips menanam dan merawat tanaman.',
            'video' => $videoTanaman,
            'kata' => ['tanaman', 'tanaman hias', 'berkebun', 'menanam', 'kebun', 'sukulen', 'bunga mawar', 'bunga krisan', 'tanaman indoor']],
    ];
    $topikDinamis = [
        'astronomi' => ['judul' => 'Astronomi dan luar angkasa',
            'kata' => ['astronomi', 'astronomy', 'planet', 'bintang', 'galaksi', 'bima sakti', 'luar angkasa', 'black hole', 'lubang hitam', 'tata surya', 'komet', 'aurora', 'borealis', 'islandia', 'alien', 'mars']],
        'sejarah_dunia' => ['judul' => 'Sejarah dan peradaban',
            'kata' => ['sejarah', 'history', 'kerajaan', 'peradaban', 'arkeologi', 'majapahit', 'romawi kuno', 'mesir kuno', 'dinasti', 'sejarah dunia']],
        'sains' => ['judul' => 'Sains dan ilmu pengetahuan',
            'kata' => ['sains', 'science', 'fisika', 'physics', 'kimia', 'chemistry', 'biologi', 'biology', 'kuantum', 'eksperimen ilmiah']],
        'teknologi_ai' => ['judul' => 'AI dan teknologi baru',
            'kata' => ['kecerdasan buatan', 'artificial intelligence', 'machine learning', 'deep learning', 'neural network', 'ai generatif', 'generative ai']],
        'robotik' => ['judul' => 'Robotika dan elektronika',
            'kata' => ['robot', 'robotika', 'robotics', 'arduino', 'sensor', 'sensor ultrasonik', 'ultrasonik', 'mikrokontroler', 'raspberry pi', 'elektronika', 'rangkaian elektronik']],
        'cetak_3d' => ['judul' => '3D printing dan desain objek',
            'kata' => ['3d printing', '3d print', 'cetak 3d', 'printer 3d', 'resin printing', 'desain 3d', 'blender 3d']],
        'hewan_lain' => ['judul' => 'Hewan peliharaan dan satwa',
            'kata' => ['kelinci', 'rabbit', 'hamster', 'burung kenari', 'burung peliharaan', 'ikan cupang', 'akuarium', 'aquarium', 'reptil', 'kura-kura', 'ular peliharaan', 'landak mini']],
        'perawatan_hewan' => ['judul' => 'Perawatan hewan',
            'kata' => ['perawatan kelinci', 'perawatan hamster', 'perawatan burung', 'grooming hewan', 'grooming kucing', 'grooming anjing', 'dokter hewan', 'hewan sakit', 'merawat', 'merawatnya']],
        'yoga_meditasi' => ['judul' => 'Yoga dan meditasi',
            'kata' => ['yoga', 'meditasi', 'mindfulness', 'pilates', 'fleksibilitas tubuh', 'relaksasi terpandu']],
        'musik_jazz' => ['judul' => 'Jazz dan piano',
            'kata' => ['jazz', 'piano jazz', 'jazz piano', 'improvisasi jazz', 'chord jazz', 'jazz guitar']],
        'musik_klasik' => ['judul' => 'Musik klasik dan orkestra',
            'kata' => ['musik klasik', 'classical music', 'orkestra', 'symphony', 'biola', 'violin', 'komposer klasik']],
        'baking' => ['judul' => 'Baking dan kue',
            'kata' => ['baking', 'memanggang kue', 'kue', 'bolu', 'pastry', 'dessert', 'cake', 'roti sourdough', 'sourdough starter', 'starter sendiri', 'kue pandan']],
        'kopi_minuman' => ['judul' => 'Kopi dan minuman',
            'kata' => ['kopi', 'coffee', 'espresso', 'barista', 'latte art', 'teh', 'matcha', 'manual brew', 'kopi susu']],
        'basket' => ['judul' => 'Basket dan NBA',
            'kata' => ['basket', 'basketball', 'nba', 'lakers', 'warriors', 'michael jordan', 'bola basket']],
        'olahraga_raket' => ['judul' => 'Badminton dan tenis',
            'kata' => ['badminton', 'bulu tangkis', 'tenis', 'tennis', 'padel', 'table tennis', 'pingpong']],
        'olahraga_air' => ['judul' => 'Renang dan olahraga air',
            'kata' => ['berenang', 'renang', 'swimming', 'gaya bebas', 'selancar', 'surfing', 'snorkeling', 'polo air', 'scuba diving', 'terumbu karang', 'coral reef']],
        'bela_diri' => ['judul' => 'Seni bela diri',
            'kata' => ['bela diri', 'martial arts', 'karate', 'taekwondo', 'tinju', 'boxing', 'muay thai', 'jiu jitsu', 'pencak silat']],
        'otomotif' => ['judul' => 'Mobil, motor, dan otomotif',
            'kata' => ['otomotif', 'mobil listrik', 'electric vehicle', 'mobil hybrid', 'konversi mobil', 'motor', 'motorcycle', 'modifikasi mobil', 'servis mobil']],
        'keuangan_investasi' => ['judul' => 'Investasi dan keuangan',
            'kata' => ['investasi', 'saham', 'reksadana', 'obligasi', 'cryptocurrency', 'bitcoin', 'ethereum', 'blockchain', 'anggaran bulanan', 'budgeting']],
        'bahasa_asing' => ['judul' => 'Belajar bahasa asing',
            'kata' => ['belajar bahasa', 'bahasa korea', 'bahasa jepang', 'bahasa inggris', 'bahasa mandarin', 'bahasa prancis', 'bahasa spanyol', 'korean language', 'english learning']],
        'kerajinan_diy' => ['judul' => 'Kerajinan tangan dan DIY',
            'kata' => ['origami', 'kerajinan tangan', 'paper craft', 'crochet', 'merajut', 'merajut cardigan', 'cardigan', 'menjahit', 'sewing', 'woodworking', 'pottery', 'keramik', 'diy craft']],
        'fashion' => ['judul' => 'Fashion dan gaya berpakaian',
            'kata' => ['fashion', 'thrifting', 'outfit', 'pakaian', 'vintage', 'vintage clothing', 'mix and match outfit', 'gaya berpakaian', 'streetwear', 'ootd']],
        'desain_interior' => ['judul' => 'Desain interior dan dekorasi',
            'kata' => ['desain interior', 'interior design', 'dekorasi rumah', 'home decor', 'japandi', 'desain kamar', 'room makeover', 'furniture']],
        'arsitektur' => ['judul' => 'Arsitektur dan gaya bangunan',
            'kata' => ['arsitektur', 'architecture', 'brutalist', 'brutalism', 'art deco', 'architectural style']],
        'skincare' => ['judul' => 'Skincare dan perawatan kulit',
            'kata' => ['skincare', 'perawatan kulit', 'kulit berjerawat', 'acne care', 'sunscreen', 'skin care routine', 'jerawat']],
        'tanaman_spesifik' => ['judul' => 'Tanaman khusus dan hidroponik',
            'kata' => ['bonsai', 'anggrek', 'orchid', 'hidroponik', 'hydroponics', 'aquaponics', 'tanaman karnivora', 'terrarium']],
        'memancing' => ['judul' => 'Memancing dan ikan',
            'kata' => ['memancing', 'mancing', 'fishing', 'ikan lele', 'umpan pancing', 'teknik casting', 'kolam pancing']],
        'lingkungan' => ['judul' => 'Lingkungan dan perubahan iklim',
            'kata' => ['perubahan iklim', 'climate change', 'pemanasan global', 'global warming', 'lingkungan hidup', 'daur ulang', 'recycling', 'sustainability']],
        'game_genre' => ['judul' => 'Genre game spesifik',
            'kata' => ['game fps', 'game rpg', 'game racing', 'game balap', 'game horror', 'game horor', 'game strategi', 'game cozy', 'game simulation', 'game puzzle']],
        'film_genre' => ['judul' => 'Genre film spesifik',
            'kata' => ['film action', 'film horor', 'film sci-fi', 'film thriller', 'film psychological thriller', 'psychological thriller', 'sci-fi', 'film romantis', 'film dokumenter', 'film fantasi', 'film dystopian']],
        'outdoor' => ['judul' => 'Camping dan kegiatan alam',
            'kata' => ['camping', 'berkemah', 'backpacking', 'hiking', 'mendaki gunung', 'survival di alam', 'camping gear', 'pendakian']],
        'konten_kreator' => ['judul' => 'Podcast dan kreasi konten',
            'kata' => ['podcast', 'live streaming', 'streamer', 'content creator', 'youtuber', 'vlogging', 'bikin konten', 'siaran langsung']],
        'fotografi_khusus' => ['judul' => 'Astrofotografi dan fotografi alam',
            'kata' => ['astrofotografi', 'astrophotography', 'foto milky way', 'fotografi satwa', 'wildlife photography', 'fotografi makro', 'macro photography']],
        'perbaikan_rumah' => ['judul' => 'Perbaikan rumah dan keterampilan praktis',
            'kata' => ['perbaikan rumah', 'home repair', 'plumbing', 'pipa bocor', 'pertukangan', 'carpentry', 'renovasi rumah', 'perbaiki keran']],
        'filsafat' => ['judul' => 'Filsafat dan pemikiran',
            'kata' => ['filsafat', 'philosophy', 'eksistensialisme', 'etika', 'stoikisme', 'stoicism', 'logika']],
        'komedi' => ['judul' => 'Komedi dan stand-up',
            'kata' => ['stand up comedy', 'komedi tunggal', 'sketsa komedi', 'comedy sketch', 'improvisasi komedi']],
        'fiksi_genre' => ['judul' => 'Genre buku dan fiksi',
            'kata' => ['fantasi', 'fantasy novel', 'science fiction novel', 'novel horor', 'mystery novel', 'romance novel', 'fiksi ilmiah']],
        'esports' => ['judul' => 'Esports dan kompetisi game',
            'kata' => ['esports', 'e-sports', 'turnamen game', 'kompetisi game', 'valorant tournament', 'mobile legends tournament']],
        'matematika' => ['judul' => 'Matematika dan kalkulus',
            'kata' => ['matematika', 'mathematics', 'kalkulus', 'integral', 'aljabar linear', 'trigonometri', 'persamaan diferensial', 'geometri analitik']],
        'statistika_data' => ['judul' => 'Statistika dan analisis data',
            'kata' => ['statistika', 'statistik bayesian', 'analisis regresi', 'regresi linear', 'data analytics', 'visualisasi data', 'hypothesis testing']],
        'ilmu_komputer' => ['judul' => 'Ilmu komputer dan algoritma',
            'kata' => ['ilmu komputer', 'computer science', 'algoritma graph', 'struktur data', 'operating system', 'compiler design', 'teori komputasi']],
        'cloud_devops' => ['judul' => 'Cloud computing dan DevOps',
            'kata' => ['cloud computing', 'devops', 'docker', 'kubernetes', 'terraform', 'continuous integration', 'ci/cd', 'infrastruktur cloud']],
        'keamanan_digital' => ['judul' => 'Keamanan akun dan siber defensif',
            'kata' => ['keamanan siber', 'cybersecurity', 'mencegah phishing', 'autentikasi dua faktor', 'two factor authentication', 'password manager', 'keamanan akun']],
        'privasi_digital' => ['judul' => 'Privasi dan jejak digital',
            'kata' => ['privasi digital', 'digital privacy', 'jejak digital', 'pengaturan privasi', 'perlindungan data pribadi', 'data privacy', 'privasi media sosial']],
        'desain_grafis' => ['judul' => 'Desain grafis dan identitas visual',
            'kata' => ['desain grafis', 'graphic design', 'desain logo', 'logo vektor', 'identitas merek', 'brand identity', 'tipografi']],
        'ux_ui' => ['judul' => 'Desain UX dan UI',
            'kata' => ['ux design', 'ui design', 'desain ux', 'desain ui', 'wireframe', 'prototipe ux', 'usability testing', 'user experience']],
        'animasi' => ['judul' => 'Animasi 2D, 3D, dan stop motion',
            'kata' => ['animasi 2d', 'animasi 3d', '2d animation', '3d animation', 'stop motion', 'character rigging', 'animasi karakter']],
        'sinematografi' => ['judul' => 'Sinematografi dan pembuatan film',
            'kata' => ['sinematografi', 'cinematography', 'film making', 'filmmaking', 'komposisi shot', 'pencahayaan film', 'camera movement']],
        'produksi_musik' => ['judul' => 'Produksi dan rekaman musik',
            'kata' => ['produksi musik', 'music production', 'musik elektronik', 'electronic music production', 'fl studio', 'ableton', 'ableton live', 'pro tools', 'synthesizer', 'rekaman multitrack', 'sound design audio']],
        'penulisan_lagu' => ['judul' => 'Menulis lagu dan lirik',
            'kata' => ['penulisan lagu', 'songwriting', 'menulis lirik', 'lyric writing', 'song structure', 'menciptakan lagu']],
        'teater_akting' => ['judul' => 'Teater dan seni peran',
            'kata' => ['teater', 'theatre acting', 'akting panggung', 'seni peran', 'metode akting', 'teater musikal', 'improvisasi panggung']],
        'puisi' => ['judul' => 'Puisi dan spoken word',
            'kata' => ['puisi', 'poetry writing', 'menulis puisi', 'spoken word poetry', 'sajak', 'poetry slam']],
        'pendidikan_anak' => ['judul' => 'Pendidikan usia dini',
            'kata' => ['pendidikan usia dini', 'early childhood education', 'montessori', 'prasekolah', 'preschool learning', 'kurikulum paud', 'permainan edukatif anak']],
        'parenting' => ['judul' => 'Pengasuhan dan perkembangan anak',
            'kata' => ['parenting', 'pola asuh', 'mengasuh balita', 'positive parenting', 'perkembangan anak', 'tantrum balita', 'gentle parenting']],
        'karier_profesional' => ['judul' => 'Karier dan kesiapan kerja',
            'kata' => ['resume ats', 'curriculum vitae', 'wawancara kerja', 'job interview', 'career coaching', 'negosiasi gaji', 'portofolio profesional']],
        'kewirausahaan' => ['judul' => 'Kewirausahaan dan startup',
            'kata' => ['kewirausahaan', 'entrepreneurship', 'business plan', 'membangun startup', 'startup founder', 'validasi ide bisnis', 'model bisnis']],
        'pemasaran_digital' => ['judul' => 'Pemasaran digital',
            'kata' => ['digital marketing', 'pemasaran digital', 'seo', 'email marketing', 'social media marketing', 'content marketing', 'iklan digital']],
        'manajemen_proyek' => ['judul' => 'Manajemen proyek dan metode kerja',
            'kata' => ['manajemen proyek', 'project management', 'scrum', 'metode scrum', 'scrum framework', 'kanban', 'kanban board', 'agile project', 'project planning']],
        'produktivitas_sistem' => ['judul' => 'Sistem produktivitas dan pengelolaan waktu',
            'kata' => ['time blocking', 'getting things done', 'metode gtd', 'personal knowledge management', 'second brain', 'sistem produktivitas', 'mengelola waktu']],
        'hukum_dasar' => ['judul' => 'Hukum dan hak sehari-hari',
            'kata' => ['hukum kontrak', 'contract law', 'hak penyewa', 'tenant rights', 'hukum tata negara', 'constitutional law', 'dasar-dasar hukum']],
        'ekonomi_makro' => ['judul' => 'Ekonomi makro dan kebijakan',
            'kata' => ['macroeconomics', 'ekonomi makro', 'inflasi', 'kebijakan moneter', 'bank sentral', 'suku bunga acuan', 'microeconomics']],
        'geografi_gis' => ['judul' => 'Geografi dan sistem informasi geografis',
            'kata' => ['geografi', 'geography', 'kartografi', 'cartography', 'sistem informasi geografis', 'geographic information systems', 'pemetaan gis']],
        'budaya_dunia' => ['judul' => 'Budaya dan tradisi dunia',
            'kata' => ['antropologi budaya', 'cultural anthropology', 'folklor nusantara', 'tradisi daerah', 'budaya dunia', 'world cultures', 'festival tradisional']],
        'agama_perbandingan' => ['judul' => 'Sejarah dan studi perbandingan agama',
            'kata' => ['sejarah agama', 'comparative religion', 'studi agama', 'religious studies', 'sejarah kepercayaan', 'teologi dasar', 'spiritualitas']],
        'nutrisi' => ['judul' => 'Nutrisi dan perencanaan makanan',
            'kata' => ['ilmu nutrisi', 'nutrition science', 'makronutrien', 'macronutrients', 'meal planning', 'sports nutrition', 'gizi seimbang']],
        'ilmu_tidur' => ['judul' => 'Ilmu tidur dan ritme sirkadian',
            'kata' => ['ilmu tidur', 'sleep science', 'ritme sirkadian', 'circadian rhythm', 'sleep hygiene', 'kebiasaan tidur sehat', 'siklus tidur']],
        'kebersihan_rumah' => ['judul' => 'Kebersihan dan perawatan rumah',
            'kata' => ['deep cleaning rumah', 'rutinitas bersih-bersih', 'home cleaning routine', 'membersihkan rumah', 'perawatan rumah tangga', 'cleaning hacks']],
        'organisasi_rumah' => ['judul' => 'Organisasi dan penataan rumah',
            'kata' => ['home organization', 'decluttering', 'menata rumah', 'organisasi rumah', 'penataan lemari', 'storage solutions', 'minimalist home organization']],
        'pertanian_permakultur' => ['judul' => 'Pertanian kota dan permakultur',
            'kata' => ['permakultur', 'permaculture', 'urban farming', 'pertanian kota', 'kebun sayur produktif', 'vertical farming', 'regenerative agriculture']],
        'pengomposan' => ['judul' => 'Kompos dan pengolahan sampah organik',
            'kata' => ['pengomposan', 'composting', 'vermikompos', 'vermicomposting', 'bokashi', 'sampah organik', 'komposter rumah']],
        'peternakan' => ['judul' => 'Peternakan dan budidaya ternak',
            'kata' => ['peternakan', 'beternak ayam', 'ayam petelur', 'sapi perah', 'livestock farming', 'poultry farming', 'budidaya kambing']],
        'lari' => ['judul' => 'Lari dan latihan maraton',
            'kata' => ['latihan lari', 'running form', 'marathon training', 'program lari 5k', 'lari jarak jauh', 'half marathon training', 'teknik berlari']],
        'bersepeda' => ['judul' => 'Bersepeda dan perawatan sepeda',
            'kata' => ['bersepeda', 'road cycling', 'mountain biking', 'bikepacking', 'perawatan sepeda', 'bike maintenance', 'sepeda gravel']],
        'panjat_tebing' => ['judul' => 'Panjat tebing dan bouldering',
            'kata' => ['panjat tebing', 'rock climbing', 'bouldering', 'sport climbing', 'climbing technique', 'lead climbing', 'climbing gym']],
        'golf' => ['judul' => 'Golf dan teknik permainan',
            'kata' => ['golf', 'golf swing', 'teknik putting', 'putting drill', 'golf putting', 'golf short game', 'latihan golf']],
        'olahraga_es' => ['judul' => 'Olahraga musim dingin dan es',
            'kata' => ['hoki es', 'ice hockey', 'figure skating', 'ice skating', 'skiing', 'snowboarding', 'curling sport']],
        'voli' => ['judul' => 'Bola voli dan teknik permainan',
            'kata' => ['bola voli', 'volleyball', 'teknik servis voli', 'volleyball serving', 'volleyball setting', 'voli pantai', 'beach volleyball']],
        'cricket_baseball' => ['judul' => 'Cricket dan baseball',
            'kata' => ['cricket', 'kriket', 'baseball', 'bisbol', 'pitching mechanics', 'batting practice', 'aturan baseball']],
        'motorsport' => ['judul' => 'Balap motor dan motorsport',
            'kata' => ['motogp', 'balap reli', 'rally racing', 'nascar', 'formula e', 'formula 1', 'f1', 'balapan', 'monaco', 'motorsport', 'balap motor']],
        'penerbangan' => ['judul' => 'Penerbangan dan aviasi',
            'kata' => ['penerbangan', 'aviation', 'aviasi', 'lisensi pilot', 'pilot training', 'aircraft engineering', 'glider flying']],
        'kereta_api' => ['judul' => 'Kereta api dan perkeretaapian',
            'kata' => ['kereta api', 'lokomotif', 'railway', 'trainspotting', 'railfan', 'railway engineering', 'kereta uap']],
        'board_game' => ['judul' => 'Board game dan permainan meja',
            'kata' => ['board game', 'permainan papan', 'board game modern', 'catan', 'boardgame design', 'tabletop board game', 'catur', 'chess', 'opening catur', 'chess opening', 'review board game']],
        'tabletop_rpg' => ['judul' => 'Tabletop role-playing game',
            'kata' => ['tabletop rpg', 'dungeons and dragons', 'dungeons & dragons', 'pathfinder rpg', 'role playing game tabletop', 'dnd campaign', 'game master dnd']],
        'puzzle_kubus' => ['judul' => 'Puzzle, kubus Rubik, dan speedcubing',
            'kata' => ['speedcubing', 'rubik cube', 'kubus rubik', 'jigsaw puzzle', 'teka-teki logika', 'escape room puzzle', 'puzzle mekanik']],
        'model_miniatur' => ['judul' => 'Model kit dan miniatur',
            'kata' => ['gunpla', 'model kit', 'scale model kit', 'melukis miniatur', 'miniature painting', 'kereta model', 'merakit miniatur']],
        'sneaker' => ['judul' => 'Sneaker dan koleksi sepatu',
            'kata' => ['sneaker culture', 'koleksi sneakers', 'sneaker restoration', 'perawatan sneakers', 'sneakerhead', 'sepatu limited edition']],
        'horologi' => ['judul' => 'Horologi dan jam tangan mekanis',
            'kata' => ['horologi', 'horology', 'jam tangan mekanis', 'mechanical watch', 'watchmaking', 'automatic watch movement', 'servis jam tangan']],
        'filateli_numismatik' => ['judul' => 'Filateli dan numismatik',
            'kata' => ['filateli', 'philately', 'koleksi perangko', 'numismatik', 'numismatics', 'koleksi koin', 'coin collecting']],
        'quilting_sulam' => ['judul' => 'Quilting, sulam, dan bordir',
            'kata' => ['quilting', 'patchwork quilt', 'sulam bordir', 'embroidery', 'cross stitch', 'menyulam kain', 'quilting tutorial']],
        'kerajinan_kulit' => ['judul' => 'Kerajinan kulit',
            'kata' => ['kerajinan kulit', 'leathercraft', 'leather working', 'membuat dompet kulit', 'leather tooling', 'handmade leather wallet']],
        'perhiasan' => ['judul' => 'Membuat perhiasan dan aksesori',
            'kata' => ['membuat perhiasan', 'jewelry making', 'silversmithing', 'resin jewelry', 'merangkai manik-manik', 'pembuatan aksesori']],
        'lebah_madu' => ['judul' => 'Budidaya lebah dan madu',
            'kata' => ['budidaya lebah', 'lebah madu', 'beekeeping', 'apiculture', 'peternakan lebah', 'mengelola sarang lebah']],
    ];
    foreach ($topikDinamis as $slug => $data) {
        $topik[$slug] = $data + [
            'ikon' => '🔎',
            'sapaan' => 'Aku mencari video yang khusus membahas topik ini.',
            'video' => [],
            'dinamis_saja' => true,
        ];
    }
    return $topik;
}

function deteksi_topik($teks) {
    $t = mb_strtolower((string)$teks);
    $hasil = [];
    foreach (daftar_topik() as $slug => $data) {
        $jumlah = 0;
        foreach ($data['kata'] as $kata) {
            if (preg_match('/(?<![\p{L}\p{N}])' . preg_quote($kata, '/') . '(?![\p{L}\p{N}])/u', $t)) $jumlah++;
        }
        if ($jumlah) $hasil[$slug] = $jumlah;
    }
    return $hasil;
}

function pesan_lanjutan_topik($pesan) {
    $t = mb_strtolower(trim((string)$pesan));
    return preg_match('/^(?:iya|ya|betul|bener|benar|nah|hmm)\b/u', $t)
        || preg_match('/(?<![\p{L}\p{N}])(?:yang tadi|soal itu|tentang itu|mulai dari mana|harus mulai dari mana|gimana cara mulai|bagaimana cara mulai|cara memulainya|lanjut(?:in)?)(?![\p{L}\p{N}])/u', $t);
}

function buat_query_video($pesan, $teksSebelumnya = '') {
    $stopword = [
        'aku', 'saya', 'kamu', 'anda', 'dia', 'kami', 'kita', 'mereka', 'nya', 'ku', 'mu',
        'ini', 'itu', 'yang', 'dan', 'atau', 'tapi', 'tetapi', 'dengan', 'untuk', 'dari',
        'ke', 'di', 'pada', 'sama', 'juga', 'sih', 'dong', 'deh', 'banget', 'nih', 'kan',
        'kok', 'lah', 'aja', 'saja', 'sebenarnya', 'sebenernya', 'kayak', 'seperti', 'gitu',
        'begitu', 'adalah', 'ada', 'ingin', 'mau', 'pengen', 'pengin', 'membuat', 'bikin',
        'ngebikin', 'buat', 'mencoba', 'video', 'hobiku', 'hobimu', 'hobinya', 'tema',
        'cerita', 'kurang', 'saat', 'penasaran', 'tertarik', 'belajar', 'warna', 'pastel',
        'terutama', 'jajanan', 'coba', 'sedang', 'lagi', 'baru', 'merasa', 'punya',
        'pun', 'suka', 'hobi', 'tentang', 'biasanya', 'sering', 'kadang', 'lebih',
        'paling', 'cari', 'mencari', 'iya', 'ya', 'masih', 'tadi', 'soal', 'mulai',
        'mana', 'bahas', 'dibahas', 'apa', 'kenapa', 'bagaimana', 'gimana', 'sangat',
        'akhirnya', 'tolong', 'please', 'nonton', 'menonton', 'main', 'mabar',
        'gameplay', 'memelihara', 'melihat', 'menyiapkan',
        'tujuan', 'jangka', 'panjang', 'sendiri', 'pakai', 'nol', 'cara', 'seru',
        'pertama', 'kali', 'thrifting', 'mix', 'match', 'depan', 'teman', 'dosen', 'lucu', 'bingung',
        'the', 'and', 'for', 'with', 'that', 'this', 'what', 'how', 'very', 'really',
        'like', 'love', 'want', 'make', 'making', 'about', 'some',
    ];
    $ambilKata = function ($teks) use ($stopword) {
        $teks = mb_strtolower((string)$teks);
        $teks = preg_replace('~https?://\S+|www\.\S+~iu', ' ', $teks);
        $teks = preg_replace('/[\p{L}\p{N}._%+-]+@[\p{L}\p{N}.-]+\.[a-z]{2,}/iu', ' ', $teks);
        $teks = preg_replace('/\+?\d[\d\s().-]{7,}\d/u', ' ', $teks);

        $cocok = [];
        foreach (daftar_topik() as $data) {
            foreach ($data['kata'] as $frasa) {
                $pola = '/(?<![\p{L}\p{N}])' . preg_quote($frasa, '/') . '(?![\p{L}\p{N}])/iu';
                if (preg_match_all($pola, $teks, $hasil, PREG_OFFSET_CAPTURE)) {
                    foreach ($hasil[0] as $temuan) {
                        $cocok[] = ['offset' => $temuan[1], 'panjang' => strlen($temuan[0]), 'frasa' => $frasa];
                    }
                }
            }
        }
        usort($cocok, function ($a, $b) {
            if ($a['offset'] !== $b['offset']) return $a['offset'] <=> $b['offset'];
            return $b['panjang'] <=> $a['panjang'];
        });

        $kataQuery = [];
        foreach ($cocok as $temuan) {
            $frasa = preg_replace('/(?<![\p{L}\p{N}])formula\s+1(?![\p{L}\p{N}])/iu', 'f1', $temuan['frasa']);
            $bagian = preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower($frasa), -1, PREG_SPLIT_NO_EMPTY);
            foreach ($bagian as $kata) {
                if (in_array($kata, $stopword, true) || ctype_digit($kata)) continue;
                if (mb_strlen($kata) > 4) {
                    $kata = preg_replace('/(?:nya|ku|mu)$/u', '', $kata);
                }
                if (in_array($kata, ['mengedit', 'ngedit', 'editing'], true)) $kata = 'edit';
                if (in_array($kata, ['merawat', 'merawatnya'], true)) $kata = 'perawatan';
                if (mb_strlen($kata) < 3 && !in_array($kata, ['2d', '3d', 'ai', 'f1', 'fi', 'fps', 'rpg', 'rts', 'vr'], true)) continue;
                if (!in_array($kata, $kataQuery, true)) $kataQuery[] = $kata;
                if (count($kataQuery) >= 8) break 2;
            }
        }
        return $kataQuery;
    };

    $kata = $ambilKata($pesan);
    if (!$kata && trim((string)$teksSebelumnya) !== '') {
        $kata = array_values(array_unique(array_merge($kata, $ambilKata($teksSebelumnya))));
    }
    return implode(' ', array_slice($kata, 0, 8));
}

function teks_konteks_video($pesan, $riwayat = []) {
    $bagian = [(string)$pesan];
    if (!is_array($riwayat)) return implode(' ', $bagian);

    $sebelumnya = [];
    foreach (array_reverse(array_slice($riwayat, -10)) as $item) {
        if (!is_array($item) || ($item['role'] ?? '') !== 'user') continue;
        $teks = trim((string)($item['text'] ?? ''));
        if ($teks !== '') $sebelumnya[] = $teks;
        if (count($sebelumnya) >= 3) break;
    }

    $topikSaatIni = deteksi_topik($pesan);
    if (!$topikSaatIni) {
        if (pesan_lanjutan_topik($pesan) && $sebelumnya) $bagian[] = $sebelumnya[0];
        return implode(' ', $bagian);
    }

    $jumlahKonteks = 0;
    foreach ($sebelumnya as $teks) {
        if (!array_intersect_key($topikSaatIni, deteksi_topik($teks))) continue;
        $bagian[] = $teks;
        if (++$jumlahKonteks >= 3) break;
    }
    return implode(' ', $bagian);
}

function pesan_masalah_hidup($pesan) {
    $teks = mb_strtolower(trim((string)$pesan));
    $pola = [
        '/(?<![\p{L}\p{N}])(?:aku|saya|diriku|hidupku)\s+(?:(?:lagi|sedang|merasa|terus)\s+)?(?:cemas|overthinking|khawatir|panik|sedih|menangis|nangis|kecewa|capek|lelah|burnout|stres|stress|kewalahan|hampa|kosong|mati rasa|tertekan|terpuruk|down|kesepian|sendirian|putus asa|minder|insecure|pemalu|marah)(?![\p{L}\p{N}])/u',
        '/(?<![\p{L}\p{N}])(?:aku|saya)\s+(?:tipe\s+yang\s+)?(?:tidak percaya diri|kurang percaya diri|nggak pede|gak pede|ga pede|pemalu|minder|insecure)(?![\p{L}\p{N}])/u',
        '/(?<![\p{L}\p{N}])(?:takut|cemas|khawatir|bingung)\b.{0,80}\b(?:masa depan|skill|kemampuan|keahlian|gagal|kerja|karier|karir|presentasi|bicara|ngomong)(?![\p{L}\p{N}])/u',
        '/(?<![\p{L}\p{N}])(?:aku|saya)\b.{0,60}\b(?:tidak|nggak|gak|ga|belum)\s+(?:punya|memiliki|menguasai|mahir)\b.{0,40}\b(?:skill|kemampuan|keahlian|masa depan|kerja|karier|karir)(?![\p{L}\p{N}])/u',
        '/(?<![\p{L}\p{N}])(?:aku|saya)\b.{0,60}\b(?:belum mahir|belum berani|takut|khawatir|cemas)\b.{0,60}\b(?:desain|design|poster|skill|kemampuan|keahlian|masa depan|kerja|karier|karir|presentasi|bicara|ngomong)(?![\p{L}\p{N}])/u',
        '/(?<![\p{L}\p{N}])(?:aku|saya)\b.{0,220}\b(?:belum mahir|belum berani)(?![\p{L}\p{N}])/u',
        '/(?<![\p{L}\p{N}])(?:aku|saya)\b.{0,80}\b(?:tidak cukup baik|tidak berguna|nggak berguna|gak berguna|ga berguna|gagal|belum mahir|belum bisa|kehilangan|ditinggalkan|dikhianati|putus asa)(?![\p{L}\p{N}])/u',
        '/(?<![\p{L}\p{N}])(?:masalah hidup|beban hidup|hidup terasa berat|hidupku terasa berat|tekanan kuliah|tertekan kuliah|masalah keuangan|masalah biaya|butuh motivasi|butuh semangat|kehilangan motivasi|hilang motivasi|takut akan masa depan|takut masa depan|tidak tahu harus apa|nggak tahu harus apa|gak tahu harus apa)(?![\p{L}\p{N}])/u',
        '/(?<![\p{L}\p{N}])(?:tapi|namun|meski|walau)\b.{0,40}\b(?:takut|cemas|khawatir|panik|sedih|capek|lelah|burnout|stres|stress|kewalahan|hampa|kosong|putus asa|minder|insecure)(?![\p{L}\p{N}])/u',
    ];
    foreach ($pola as $regex) {
        if (preg_match($regex, $teks)) return true;
    }
    return false;
}

function konteks_masalah_hidup($pesan, $riwayat = []) {
    if (pesan_masalah_hidup($pesan)) return true;

    $teks = mb_strtolower(trim((string)$pesan));
    if (preg_match('/(?<![\p{L}\p{N}])(?:aku|saya)\s+(?:(?:lagi|sedang|akhirnya)\s+)?(?:senang|bahagia|gembira|lega|bersyukur|bangga|antusias|semangat|optimis)(?![\p{L}\p{N}])/u', $teks)) {
        return false;
    }
    if (!is_array($riwayat) || !pesan_lanjutan_topik($pesan)) return false;

    foreach (array_reverse(array_slice($riwayat, -10)) as $item) {
        if (!is_array($item) || ($item['role'] ?? '') !== 'user') continue;
        return pesan_masalah_hidup($item['text'] ?? '');
    }
    return false;
}

function parse_hasil_youtube($html) {
    $video = [];
    $polaVideo = '/"videoRenderer":\{"videoId":"([\w-]{11})".{0,8000}?"title":\{"runs":\[\{"text":"((?:\\\\.|[^"\\\\])*)"/s';
    if (preg_match_all($polaVideo, $html, $hasil, PREG_SET_ORDER)) {
        foreach ($hasil as $item) {
            $judul = json_decode('"' . $item[2] . '"');
            if (!is_string($judul) || trim($judul) === '') continue;
            $video[$item[1]] = ['id' => $item[1], 'judul' => $judul, 'kanal' => 'YouTube'];
        }
    }

    $polaShorts = '/"shortsLockupViewModel":\{"entityId":"shorts-shelf-item-([\w-]{11})","accessibilityText":"((?:\\\\.|[^"\\\\])*)"/s';
    if (preg_match_all($polaShorts, $html, $hasil, PREG_SET_ORDER)) {
        foreach ($hasil as $item) {
            $judul = json_decode('"' . $item[2] . '"');
            if (!is_string($judul)) continue;
            $judul = preg_replace('/,\s*[\d.,]+\s*(?:rb|jt|ribu|juta|k)\s*x\s*ditonton.*$/iu', '', $judul);
            $judul = preg_replace('/\s+-\s+putar video Shorts.*$/iu', '', $judul);
            if (trim($judul) === '') continue;
            $video[$item[1]] = ['id' => $item[1], 'judul' => trim($judul), 'kanal' => 'YouTube'];
        }
    }
    return array_values($video);
}

function skor_relevansi_video($judul, $query) {
    $sinonim = [
        'alien' => ['alien', 'ufo', 'extraterrestrial', 'makhluk luar angkasa'],
        'mars' => ['mars', 'planet merah'],
        'kuda' => ['kuda', 'horse', 'horses'],
        'pixel' => ['pixel', 'piksel'],
        'sad' => ['sad', 'sedih'],
        'sedih' => ['sedih', 'sad'],
        'ending' => ['ending', 'end'],
        'drakor' => ['drakor', 'drama korea', 'k-drama', 'kdrama', 'korean drama'],
        'romantis' => ['romantis', 'romantic', 'romance'],
        'misteri' => ['misteri', 'mystery'],
        'aurora' => ['aurora', 'northern lights'],
        'borealis' => ['borealis', 'northern lights'],
        'islandia' => ['islandia', 'iceland'],
        'merajut' => ['merajut', 'knit', 'knitting'],
        'cardigan' => ['cardigan'],
        'pastel' => ['pastel'],
        'catur' => ['catur', 'chess'],
        'strategi' => ['strategi', 'strategy'],
        'opening' => ['opening'],
        'formula' => ['formula', 'f1', 'formula one'],
        'f1' => ['f1', 'formula 1', 'formula one'],
        'balapan' => ['balapan', 'race', 'racing'],
        'monaco' => ['monaco'],
        'arsitektur' => ['arsitektur', 'architecture', 'architectural'],
        'kapal' => ['kapal', 'submarine'],
        'selam' => ['selam', 'submarine'],
        'laut' => ['laut', 'sea', 'ocean'],
        'dalam' => ['dalam', 'deep'],
        'brutalist' => ['brutalist', 'brutalism'],
        'art' => ['art'],
        'deco' => ['deco'],
        'pottery' => ['pottery', 'keramik', 'ceramic'],
        'keramik' => ['keramik', 'ceramic', 'pottery'],
        'korea' => ['korea', 'korean'],
        'tteokbokki' => ['tteokbokki'],
        'percaya' => ['percaya', 'confidence', 'self'],
        'diri' => ['diri', 'confidence', 'self'],
        'pede' => ['pede', 'confidence', 'self'],
        'pemalu' => ['pemalu', 'shy', 'shyness'],
        'presentasi' => ['presentasi', 'presentasikan', 'presentation'],
        'ngomong' => ['ngomong', 'speaking', 'speak'],
        'umum' => ['umum', 'public'],
        'bicara' => ['bicara', 'speaking', 'speak'],
        'kelas' => ['kelas', 'classroom', 'class'],
        'edit' => ['edit', 'editing', 'editor'],
        'resep' => ['resep', 'recipe'],
        'burung' => ['burung', 'bird', 'birds'],
        'kenari' => ['kenari', 'canary'],
        'galaksi' => ['galaksi', 'galaxy'],
        'bima' => ['bima', 'milky way'],
        'sakti' => ['sakti', 'milky way'],
        'roti' => ['roti', 'bread'],
        'sourdough' => ['sourdough'],
        'scuba' => ['scuba'],
        'diving' => ['diving', 'dive'],
        'terumbu' => ['terumbu', 'coral'],
        'karang' => ['karang', 'reef'],
        'investasi' => ['investasi', 'investing', 'investment'],
        'saham' => ['saham', 'stock', 'stocks'],
        'bahasa' => ['bahasa', 'language'],
        'jepang' => ['jepang', 'japanese', 'japan'],
        'musik' => ['musik', 'music'],
        'elektronik' => ['elektronik', 'electronic'],
        'ableton' => ['ableton'],
        'synthesizer' => ['synthesizer', 'synth'],
        'akuarium' => ['akuarium', 'aquarium'],
        'ikan' => ['ikan', 'fish'],
        'cupang' => ['cupang', 'betta'],
        'mendaki' => ['mendaki', 'hiking'],
        'gunung' => ['gunung', 'mountain'],
        'vintage' => ['vintage'],
        'outfit' => ['outfit', 'clothing'],
        'pakaian' => ['pakaian', 'clothing'],
        'capek' => ['capek', 'burnout', 'tired', 'exhausted'],
        'kehabisan' => ['kehabisan', 'exhausted'],
        'tenaga' => ['tenaga', 'energy'],
        'bicara' => ['bicara', 'speaking', 'speak'],
        'takut' => ['takut', 'nervous', 'afraid'],
        'kucing' => ['kucing', 'cat', 'cats'],
        'anjing' => ['anjing', 'dog', 'dogs'],
        'kelinci' => ['kelinci', 'rabbit', 'bunny'],
        'aplikasi' => ['aplikasi', 'app', 'application', 'applications'],
        'perawatan' => ['perawatan', 'merawat', 'care', 'caring', 'grooming'],
    ];
    $kataUmum = ['game', 'games', 'gaming', 'film', 'movie', 'movies', 'video', 'play',
        'gameplay', 'online', 'offline', 'mobile', 'pc', 'android', 'review'];
    $judul = mb_strtolower((string)$judul);
    $kata = preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower((string)$query), -1, PREG_SPLIT_NO_EMPTY);
    $skor = 0;
    foreach (array_unique($kata) as $item) {
        if (in_array($item, $kataUmum, true)) continue;
        $varian = $sinonim[$item] ?? [$item];
        foreach ($varian as $padanan) {
            if (preg_match('/(?<![\p{L}\p{N}])' . preg_quote($padanan, '/') . '(?![\p{L}\p{N}])/u', $judul)) {
                $skor++;
                break;
            }
        }
    }
    return $skor;
}

function hasil_video_relevan($judul, $query) {
    $kataJenis = ['game', 'games', 'gaming', 'gameplay', 'film', 'movie', 'movies', 'arsitektur', 'architecture'];
    $kata = preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower((string)$query), -1, PREG_SPLIT_NO_EMPTY);
    $topik = array_values(array_diff(array_unique($kata), $kataJenis));
    if (!$topik) return false;
    $skor = skor_relevansi_video($judul, implode(' ', $topik));
    $topikSpesifik = array_intersect($kata, ['game', 'games', 'gaming', 'gameplay', 'film', 'movie', 'movies',
        'arsitektur', 'architecture', 'formula', 'f1']);
    $minimumSkor = count($topik);
    if (!$topikSpesifik) {
        $minimumSkor = min($minimumSkor, max(2, (int)ceil(count($topik) * 0.6)));
    }
    if ($skor < $minimumSkor) return false;

    $judul = mb_strtolower((string)$judul);
    if (array_intersect($kata, ['bima', 'sakti'])
        && skor_relevansi_video($judul, 'bima sakti') === 0) {
        return false;
    }
    if (in_array('perawatan', $kata, true)
        && skor_relevansi_video($judul, 'perawatan') === 0) {
        return false;
    }
    if (array_intersect($kata, ['game', 'games', 'gaming', 'gameplay'])
        && !preg_match('/(?<![\p{L}\p{N}])(?:game|games|gaming|gameplay|permainan|roblox|minecraft)(?![\p{L}\p{N}])/u', $judul)) {
        return false;
    }
    if (array_intersect($kata, ['film', 'movie', 'movies'])
        && !preg_match('/(?<![\p{L}\p{N}])(?:film|movie|movies|trailer)(?![\p{L}\p{N}])/u', $judul)) {
        return false;
    }
    if (array_intersect($kata, ['arsitektur', 'architecture'])
        && !preg_match('/(?<![\p{L}\p{N}])(?:architecture|architectural|building|buildings|house|houses|hotel|resort|museum|tower|structure)(?![\p{L}\p{N}])/u', $judul)) {
        return false;
    }
    return true;
}

function query_pencarian_youtube($query) {
    if (preg_match('/(?<![\p{L}\p{N}])(?:game|games|gaming)(?![\p{L}\p{N}])/u', mb_strtolower((string)$query))
        && preg_match('/(?<![\p{L}\p{N}])kuda(?![\p{L}\p{N}])/u', mb_strtolower((string)$query))) {
        return 'horse game gameplay';
    }
    $sinonimPencarian = [
        'bima sakti' => 'milky way',
        'terumbu karang' => 'coral reef',
        'burung' => 'bird',
        'kenari' => 'canary',
        'kelinci' => 'rabbit',
        'galaksi' => 'galaxy',
        'perawatan' => 'care',
        'roti' => 'bread',
        'pakaian' => 'clothing',
        'outfit' => 'clothing',
        'investasi' => 'investing',
        'saham' => 'stocks',
        'bahasa' => 'language',
        'jepang' => 'japanese',
        'musik' => 'music',
        'elektronik' => 'electronic',
        'akuarium' => 'aquarium',
        'ikan' => 'fish',
        'cupang' => 'betta',
        'mendaki' => 'hiking',
        'gunung' => 'mountain',
        'catur' => 'chess',
        'merajut' => 'knitting',
        'arsitektur' => 'architecture',
        'pemalu' => 'shy',
        'pede' => 'confidence',
        'presentasi' => 'presentation',
        'dipresentasikan' => 'presentation',
        'ngomong' => 'speaking',
        'bicara' => 'speaking',
        'umum' => 'public',
    ];
    foreach ($sinonimPencarian as $kata => $padanan) {
        $query = preg_replace('/(?<![\p{L}\p{N}])' . preg_quote($kata, '/') . '(?![\p{L}\p{N}])/iu', $padanan, $query);
    }
    $kata = preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower($query), -1, PREG_SPLIT_NO_EMPTY);
    return implode(' ', array_unique($kata));
}

function cari_video_youtube($query) {
    if (trim((string)$query) === '') return null;
    if (defined('TOPIK_DISABLE_DYNAMIC_SEARCH') && TOPIK_DISABLE_DYNAMIC_SEARCH) return null;
    if (!function_exists('curl_init')) {
        error_log('Pencarian video YouTube gagal: ekstensi cURL PHP tidak tersedia.');
        return null;
    }
    $queryPencarian = query_pencarian_youtube($query);
    $kataPencarian = preg_split('/\s+/u', trim($queryPencarian), -1, PREG_SPLIT_NO_EMPTY);
    $topikSpesifik = preg_match('/(?<![\p{L}\p{N}])(?:game|games|gaming|gameplay|film|movie|movies|arsitektur|architecture)(?![\p{L}\p{N}])/u', mb_strtolower((string)$query));
    if (!$topikSpesifik && count($kataPencarian) > 3) {
        $queryPencarian = implode(' ', array_slice($kataPencarian, 0, 3));
    }
    $parameter = http_build_query(['search_query' => mb_substr($queryPencarian, 0, 120), 'hl' => 'id', 'gl' => 'ID']);
    $ch = curl_init('https://www.youtube.com/results?' . $parameter);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 8,
        CURLOPT_CONNECTTIMEOUT => 4,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/131.0.0.0 Safari/537.36',
        CURLOPT_HTTPHEADER => ['Accept-Language: id-ID,id;q=0.9,en;q=0.8'],
    ]);
    $res = curl_exec($ch);
    $kode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = $res === false ? curl_error($ch) : '';
    curl_close($ch);
    if ($res === false) {
        error_log('Pencarian YouTube gagal: ' . $error);
        return null;
    }
    if ($kode !== 200) {
        error_log('Pencarian YouTube mengembalikan HTTP ' . $kode . '.');
        return null;
    }

    $video = array_values(array_filter(parse_hasil_youtube($res), function ($item) use ($query) {
        return hasil_video_relevan($item['judul'], $query);
    }));
    if (count($video) < 2) return null;

    $slug = 'youtube_' . substr(hash('sha256', mb_strtolower($query)), 0, 16);
    $terakhir = $_SESSION['tp_video_riwayat'][$slug] ?? [];
    $tersedia = array_values(array_filter($video, function ($item) use ($terakhir) {
        return !in_array($item['id'], $terakhir, true);
    }));
    shuffle($tersedia);
    if (count($tersedia) < 4) {
        $tersedia = $video;
        shuffle($tersedia);
    }
    usort($tersedia, function ($a, $b) use ($query) {
        return skor_relevansi_video($b['judul'], $query) - skor_relevansi_video($a['judul'], $query);
    });
    $pilihan = array_slice($tersedia, 0, 4);
    $_SESSION['tp_video_riwayat'][$slug] = array_column($pilihan, 'id');

    return [
        'slug' => $slug,
        'judul' => 'Video yang sesuai dengan topikmu',
        'ikon' => '🎬',
        'sapaan' => 'Aku carikan beberapa video yang nyambung dengan topik obrolanmu.',
        'video' => $pilihan,
    ];
}

function query_video_spesifik($query) {
    $umum = ['game', 'games', 'gaming', 'film', 'movie', 'movies', 'video', 'play',
        'online', 'offline', 'mobile', 'pc', 'android', 'indonesia', 'review'];
    $kata = preg_split('/\s+/u', mb_strtolower(trim((string)$query)), -1, PREG_SPLIT_NO_EMPTY);
    return count(array_diff($kata, $umum)) > 0;
}

function proses_popup($pesan, $riwayat = []) {
    $topik = deteksi_topik($pesan);
    $masalahHidup = konteks_masalah_hidup($pesan, $riwayat);
    $topikSebelumnya = [];
    $teksSebelumnya = '';
    if (is_array($riwayat)) {
        foreach (array_reverse(array_slice($riwayat, -6)) as $pesanSebelumnya) {
            if (!is_array($pesanSebelumnya) || ($pesanSebelumnya['role'] ?? '') !== 'user') continue;
            $teksSebelumnya = (string)($pesanSebelumnya['text'] ?? '');
            $topikSebelumnya = deteksi_topik($teksSebelumnya);
            break;
        }
    }

    $gameDisebut = isset($topik['game']) || isset($topikSebelumnya['game']);
    $pixelDisebut = isset($topik['game_pixel']) || isset($topikSebelumnya['game_pixel']);
    $game3dDisebut = isset($topik['game_3d']) || isset($topikSebelumnya['game_3d']);
    if (!$gameDisebut) {
        unset($topik['game_pixel'], $topik['game_3d']);
    }
    $sadEndingDisebut = preg_match(
        '/(?<![\p{L}\p{N}])(?:sad\s+ending|sad\s+end|ending(?:nya)?\s+(?:yang\s+)?(?:sad|sedih|emotional|emosional|tragis)|(?:emotional|emosional)\s+ending)(?![\p{L}\p{N}])/u',
        mb_strtolower($pesan . ' ' . $teksSebelumnya)
    );
    if ($gameDisebut && $pixelDisebut && $sadEndingDisebut) {
        $topik = ['game_pixel_sad_ending' => 1];
    } elseif ($gameDisebut && $pixelDisebut && $game3dDisebut) {
        $topik = ['game_pixel_3d' => 1];
    } elseif ($gameDisebut && $pixelDisebut) {
        $topik = ['game_pixel' => 1];
    } elseif ($gameDisebut && $game3dDisebut) {
        $topik = ['game_3d' => 1];
    } else {
        $topikKreatif = array_unique(array_merge(
            array_intersect(['editing_video', 'cerita_sad_ending'], array_keys($topik)),
            array_intersect(['editing_video', 'cerita_sad_ending'], array_keys($topikSebelumnya))
        ));
        if (count($topikKreatif) === 2) {
            $topik = ['editing_video_sad_ending' => 1];
        } else {
            $topikSpesifik = $topik;
            unset($topikSpesifik['pengembangan_diri']);
            if (isset($topik['pengembangan_diri']) && $topikSpesifik) {
                $topik = $topikSpesifik;
            }
            if ((!$topik || (count($topik) === 1 && isset($topik['pengembangan_diri'])))
                && $topikSebelumnya && pesan_lanjutan_topik($pesan)) {
                $topik = $topikSebelumnya;
            }
        }
    }

    if ($masalahHidup) $topik = ['pengembangan_diri' => 2];
    $queryVideo = $masalahHidup ? '' : buat_query_video(teks_konteks_video($pesan, $riwayat));
    $popupDinamis = $masalahHidup ? null : cari_video_youtube($queryVideo);
    if ($popupDinamis !== null) return $popupDinamis;
    if (query_video_spesifik($queryVideo)) {
        unset($topik['game'], $topik['film']);
    }

    $semua = daftar_topik();
    $adaTopikDinamisSaja = false;
    $adaTopikKatalogKuat = false;
    foreach (array_keys($topik) as $slug) {
        if (!empty($semua[$slug]['dinamis_saja'])) {
            $adaTopikDinamisSaja = true;
        } elseif (count($semua[$slug]['video']) >= 4 && $topik[$slug] >= 2) {
            $adaTopikKatalogKuat = true;
        }
    }
    if ($adaTopikDinamisSaja && !$adaTopikKatalogKuat) return null;
    if (!$topik) return null;

    arsort($topik);
    $queryTokens = preg_split('/\s+/u', trim($queryVideo), -1, PREG_SPLIT_NO_EMPTY);
    $kataUmum = ['game', 'games', 'gaming', 'film', 'movie', 'movies', 'video', 'play',
        'online', 'offline', 'mobile', 'pc', 'android', 'review'];
    $kataSpesifikQuery = array_diff($queryTokens, $kataUmum);
    foreach (array_keys($topik) as $slug) {
        $data = $semua[$slug];
        if (count($data['video']) < 4) continue;

        $video = $data['video'];
        if ($kataSpesifikQuery) {
            $adaKecocokanKatalog = false;
            foreach ($video as $item) {
                if (skor_relevansi_video($item['judul'], $queryVideo) > 0) {
                    $adaKecocokanKatalog = true;
                    break;
                }
            }
            if (!$adaKecocokanKatalog) continue;
        }
        $terakhir = $_SESSION['tp_video_riwayat'][$slug] ?? [];
        $tersedia = array_values(array_filter($video, function ($item) use ($terakhir) {
            return !in_array($item['id'], $terakhir, true);
        }));
        shuffle($tersedia);
        if (count($tersedia) < 4) {
            $sisa = array_values(array_filter($video, function ($item) use ($tersedia) {
                foreach ($tersedia as $pilihan) {
                    if ($pilihan['id'] === $item['id']) return false;
                }
                return true;
            }));
            shuffle($sisa);
            $tersedia = array_merge($tersedia, $sisa);
        }
        $pilihan = array_slice($tersedia, 0, 4);
        $_SESSION['tp_video_riwayat'][$slug] = array_column($pilihan, 'id');

        return [
            'slug' => $slug,
            'judul' => $masalahHidup ? 'Video motivasi untuk menemanimu' : $data['judul'],
            'ikon' => $data['ikon'],
            'sapaan' => $masalahHidup
                ? 'Kamu sedang menghadapi sesuatu yang berat. Semoga video ini memberi sedikit semangat.'
                : $data['sapaan'],
            'video' => $pilihan,
        ];
    }
    return null;
}

function proses_popup_setelah_jeda($pesan, $riwayat = []) {
    $_SESSION['tp_chat_popup_count'] = ($_SESSION['tp_chat_popup_count'] ?? 0) + 1;
    if (!isset($_SESSION['tp_chat_popup_next_at'])) {
        $_SESSION['tp_chat_popup_next_at'] = random_int(1, 6);
    }
    if ($_SESSION['tp_chat_popup_count'] < $_SESSION['tp_chat_popup_next_at']) return null;

    $popup = proses_popup($pesan, $riwayat);
    $_SESSION['tp_chat_popup_count'] = 0;
    $_SESSION['tp_chat_popup_next_at'] = random_int(2, 6);
    return $popup;
}
