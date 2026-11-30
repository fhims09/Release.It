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
    ];
    $videoRelasi = [
        ['id' => 'cftXqv2m-YM', 'judul' => 'Berani Keluar dari Hubungan Toksik: Kenali Tanda dan Mulai Pulih', 'kanal' => 'Rory Asyari'],
        ['id' => 'IdXPq_vi0X4', 'judul' => 'Waspada Kesepian: Dampaknya dan Cara Memahaminya', 'kanal' => 'SUARA BERKELAS'],
        ['id' => 'CqNeqEEcH6A', 'judul' => 'Bukan Jomblo! Alasan Sebenarnya Kenapa Lo Kesepian', 'kanal' => 'Satu Persen - Indonesian Life School'],
        ['id' => 'RBXa22RA5rU', 'judul' => 'Ketika Kamu Sedih Ditinggalkan (Keluar dari Kesedihan)', 'kanal' => 'Satu Persen - Indonesian Life School'],
    ];

    return [
        'masa_depan' => ['judul' => 'Memikirkan masa depan', 'ikon' => '🧭',
            'sapaan' => 'Sepertinya akhir-akhir ini kamu banyak memikirkan masa depan. Mungkin video ini bisa menemanimu sejenak.',
            'video' => $videoMasaDepan,
            'kata' => ['masa depan', 'kedepannya', 'ke depannya', 'mau jadi apa', 'karier', 'karir', 'setelah lulus', 'lulus nanti', 'bingung arah', 'tujuan hidup', 'cita-cita', 'pengangguran', 'cari kerja', 'dapat kerja']],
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
            'kata' => ['cemas', 'overthinking', 'panik', 'takut', 'khawatir', 'gelisah', 'deg-degan', 'gugup', 'insomnia', 'susah tidur']],
        'lelah' => ['judul' => 'Lelah dan kehabisan tenaga', 'ikon' => '🔋',
            'sapaan' => 'Kamu terdengar sudah menanggung banyak. Istirahat itu bagian dari berjuang.',
            'video' => $videoLelah,
            'kata' => ['capek', 'lelah', 'burnout', 'kewalahan', 'letih', 'jenuh', 'stres', 'stress', 'tidak semangat', 'gak semangat', 'nggak semangat', 'malas', 'males']],
        'sedih' => ['judul' => 'Sedih dan kehilangan', 'ikon' => '🌧️',
            'sapaan' => 'Rasa sedih itu nyata dan boleh dirasakan. Kamu boleh cerita lebih banyak kalau mau.',
            'video' => [],
            'kata' => ['sedih', 'menangis', 'nangis', 'kecewa', 'kehilangan', 'patah hati', 'berduka', 'terluka', 'hampa', 'kosong']],
        'keuangan' => ['judul' => 'Beban keuangan', 'ikon' => '💸',
            'sapaan' => 'Urusan biaya bisa membebani pikiran. Aku bisa menemanimu mencari langkah kecil yang terasa mungkin.',
            'video' => [],
            'kata' => ['uang', 'biaya', 'ukt', 'utang', 'hutang', 'ekonomi', 'bayar kuliah', 'beasiswa', 'keuangan', 'kiriman']],
        'harga_diri' => ['judul' => 'Merasa tidak cukup baik', 'ikon' => '🪞',
            'sapaan' => 'Merasa tidak cukup itu berat, dan itu tidak mendefinisikan dirimu.',
            'video' => [],
            'kata' => ['minder', 'insecure', 'tidak berguna', 'gak berguna', 'nggak berguna', 'gagal', 'bodoh', 'tidak cukup', 'tidak percaya diri', 'dibanding-bandingkan']],
    ];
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

function proses_popup($pesan) {
    $topik = deteksi_topik($pesan);
    if (!$topik) return null;

    arsort($topik);
    $semua = daftar_topik();
    foreach (array_keys($topik) as $slug) {
        $data = $semua[$slug];
        if (count($data['video']) < 4) continue;

        $video = $data['video'];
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
            'judul' => $data['judul'],
            'ikon' => $data['ikon'],
            'sapaan' => $data['sapaan'],
            'video' => $pilihan,
        ];
    }
    return null;
}

function proses_popup_setelah_jeda($pesan) {
    $_SESSION['tp_chat_popup_count'] = ($_SESSION['tp_chat_popup_count'] ?? 0) + 1;
    if ($_SESSION['tp_chat_popup_count'] < 3) return null;

    $popup = proses_popup($pesan);
    if ($popup !== null) $_SESSION['tp_chat_popup_count'] = 0;
    return $popup;
}
