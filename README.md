# Release.It

Project Akhir Pemrograman Web. Release.It adalah ruang curhat daring untuk mahasiswa: pengguna menuliskan perasaannya, berbicara dengan chatbot **Rilis**, melepaskan tulisan yang membebani, berlatih napas, dan saling mengirim pesan semangat.

> Release.It bukan pengganti psikolog atau psikiater. Jika kamu merasa ingin mengakhiri hidup, hubungi layanan kesehatan jiwa Kemenkes di **119 ext. 8** atau **112** (darurat), atau ceritakan ke orang yang kamu percaya.

## Fitur

- **Chatbot Rilis**: menjawab dengan AI (opsional, lewat API) dan otomatis memakai balasan berbasis kata kunci jika AI tidak aktif atau gagal.
- **Lepaskan tulisan**: teks melayang dan hilang, tidak dikirim dan tidak disimpan.
- **Ruang tenang**: latihan napas 4-7-8 dengan animasi.
- **Komunitas**: ruang diskusi anonim/akun untuk membuat, mengubah, menghapus, melaporkan, bereaksi, dan membalas cerita; postingan dilaporkan ke halaman moderasi admin.
- **Pilihan video topik**: popup mencari hingga empat video YouTube berdasarkan kata kunci singkat dari topik obrolan, mencakup genre game, film, dan 92 kelompok minat tambahan seperti sains, sejarah, teknologi, seni, pekerjaan, olahraga, dan gaya hidup. Topik yang belum memiliki katalog khusus mengandalkan pencarian dinamis; jika gagal, popup dilewati daripada memakai katalog umum yang tidak cocok. Maksimal delapan kata yang cocok dengan kamus topik, dari pesan saat ini atau konteks topik langsung sebelumnya—bukan seluruh pesan atau riwayat—dikirim ke YouTube. Pencocokan otomatis masih bisa keliru mengenali kata pribadi yang kebetulan sama dengan kata kunci, jadi hindari informasi sensitif.
- **Dinding harapan**: pesan semangat anonim dengan moderasi admin, kode edit untuk mengubah atau menghapus pesan sendiri, dan pembatas kirim (anti-spam).
- **Halaman admin**: kelola konten (kutipan, video, gambar), respons chatbot, moderasi pesan, dan ganti password.
- **Deteksi kata berisiko**: dijalankan di server sebelum pesan diteruskan ke AI; menampilkan informasi bantuan nyata.

## Teknologi

PHP 8 (native, PDO), MySQL/MariaDB, HTML, CSS, JavaScript. Dijalankan dengan XAMPP atau Laragon. AI opsional: Google Gemini atau Anthropic Claude lewat API.

## Cara menjalankan

1. Salin folder proyek ke `C:\xampp\htdocs\releaseit` (nama folder menentukan alamat URL).
2. Nyalakan **Apache** dan **MySQL** di XAMPP.
3. Untuk instalasi baru, buka `http://localhost/phpmyadmin` dan **Import** `database.sql`. Database yang sudah ada tidak memerlukan perubahan skema untuk popup video.
4. Untuk penggunaan lokal, bawaan XAMPP tetap memakai user `root` dan password kosong. Untuk hosting, atur environment `RELEASEIT_ENV=production`, `RELEASEIT_DB_HOST`, `RELEASEIT_DB_NAME`, `RELEASEIT_DB_USER`, dan `RELEASEIT_DB_PASSWORD` di konfigurasi server; gunakan akun database khusus dengan kata sandi dan jangan simpan rahasia di repository.
5. Buka `http://localhost/releaseit/`.
6. Admin: `http://localhost/releaseit/admin/login.php`. Akun awal `admin` dengan password `password`. Saat password bawaan masih digunakan, halaman admin lain akan mengarahkan ke *Ganti password*.

Untuk database yang sudah ada, jalankan `database_tambahan_konten.sql` bila konten tambahannya belum tersedia. Skrip ini aman dijalankan ulang dan tidak menghapus postingan komunitas.

## Mengaktifkan AI (Opsional)

1. Buat API key (Google AI Studio untuk Gemini, atau console Anthropic untuk Claude).
2. Salin `config/ai.example.php` menjadi `config/ai.php`, lalu isi `api_key`, `provider`, dan `model`.
3. **Jangan pernah meng-upload `config/ai.php`** (sudah masuk `.gitignore`). Setiap anggota memakai key masing-masing.
4. Tanpa key, Rilis tetap berjalan dengan balasan kata kunci.

Catatan privasi: saat AI aktif, pesan pengguna dikirim ke penyedia layanan AI. Halaman chat menampilkan pemberitahuan ini.

Untuk membatasi pemakaian API, setiap sesi server dibatasi hingga 80 upaya panggilan AI. Setelahnya, chatbot tetap membalas dengan respons sederhana; memulai ulang percakapan tidak menghapus batas pemakaian AI.

Jika muncul error SSL di XAMPP, atur `curl.cainfo` di `php.ini` ke file `cacert.pem`, lalu restart Apache.

## Pencarian video dinamis

Rekomendasi video memakai hingga delapan kata yang cocok dengan kamus topik dari pesan saat ini dan, bila relevan, hingga tiga pesan pengguna sebelumnya. Konteks sebelumnya dipakai jika topiknya sama atau pesan merupakan lanjutan langsung; pesan tentang topik baru tidak mencemari pencarian. Jika pesan terbaru atau percakapan singkat sebelumnya menunjukkan masalah pribadi (misalnya takut masa depan, cemas, atau kelelahan), popup memprioritaskan katalog motivasi terkurasi daripada minat sampingan. Pesan positif yang jelas mengembalikan rekomendasi sesuai topik yang sedang dibahas. Kata lain yang tidak cocok dengan kamus, isi pesan lengkap, dan riwayat percakapan tidak dikirim ke YouTube. Kueri dinormalisasi serta disaring dari URL, email, nomor telepon, dan kata umum, lalu dikirim ke halaman pencarian publik YouTube tanpa YouTube Data API atau API key. Pencocokan otomatis tetap bisa keliru bila informasi pribadi kebetulan sama dengan kata kunci topik, jadi hindari memasukkan informasi sensitif. Judul hasil dicocokkan kembali dengan topik; genre spesifik seperti game dan film memakai pemeriksaan yang lebih ketat. Sembilan puluh dua kelompok minat tambahan memakai pencarian dinamis saja, tanpa katalog lokal generik. Server PHP harus mengaktifkan ekstensi cURL dan memiliki akses internet. Jika pencarian gagal atau hasilnya tidak dapat dibaca, katalog lokal hanya dipakai ketika topik katalog lama juga terdeteksi dan ada kecocokan isi; selain itu popup dilewati daripada menampilkan rekomendasi yang melenceng. Kegagalan pencarian dicatat pada log PHP.

## Tes integrasi lokal

Tes membuat database sementara dengan nama acak, lalu menghapusnya setelah selesai. Jalankan hanya pada MySQL/MariaDB pengembangan dengan izin membuat dan menghapus database:

```powershell
$env:RELEASEIT_RUN_INTEGRATION_TESTS = '1'
& 'C:\xampp\php\php.exe' tests\integration.php
Remove-Item Env:RELEASEIT_RUN_INTEGRATION_TESTS
```

Kredensial tes dapat diatur lewat `RELEASEIT_TEST_DB_HOST`, `RELEASEIT_TEST_DB_USER`, dan `RELEASEIT_TEST_DB_PASSWORD`. Jangan arahkan tes ini ke server produksi.

## Struktur folder

```
releaseit/
├── index.php          halaman chat
├── chat.php           endpoint chatbot (JSON)
├── napas.php          latihan napas
├── dinding.php        dinding harapan (Create, Read)
├── komunitas.php      komunitas (Create, Read, Update, Delete)
├── pesanku.php        ubah/hapus pesan via kode (Update, Delete)
├── admin/             login, konten, respons bot, moderasi, ganti password
├── config/            koneksi.php, ai.example.php
├── includes/          header, footer, auth
├── assets/            style.css, app.js, img/
├── tests/             tes integrasi migrasi dan pagination
└── database.sql
```

## Database

```mermaid
erDiagram
    MOOD ||--o{ KONTEN : "memiliki"
    MOOD ||--o{ PESAN_HARAPAN : "untuk"
    MOOD ||--o{ RESPONS_BOT : "melampirkan"
    MOOD { int id string nama }
    KONTEN { int id enum tipe text isi int id_mood }
    PESAN_HARAPAN { int id string isi int id_mood string kode_edit enum status }
    RESPONS_BOT { int id string kata_kunci text balasan int id_mood }
    ADMIN { int id string username string password }
    LOGIN_GAGAL { int id string ip datetime waktu }
    PENGGUNA ||--o{ KOMUNITAS_POST : "menulis"
    KOMUNITAS_TOPIK ||--o{ KOMUNITAS_POST : "mengelompokkan"
    KOMUNITAS_POST ||--o{ KOMUNITAS_BALASAN : "memiliki"
    KOMUNITAS_POST ||--o{ KOMUNITAS_REAKSI : "memiliki"
    KOMUNITAS_POST ||--o{ KOMUNITAS_LAPORAN : "dilaporkan"
    PENGGUNA { int id string username string nama string password }
    KOMUNITAS_TOPIK { int id string nama string slug text deskripsi }
    KOMUNITAS_POST { int id int id_topik int id_pengguna text judul text isi enum status }
    KOMUNITAS_BALASAN { int id int id_post int id_pengguna text isi }
    KOMUNITAS_REAKSI { int id int id_post string tipe string kunci_sesi }
    KOMUNITAS_LAPORAN { int id int id_post int id_pengguna text alasan enum status }
```

## Peta CRUD

| Modul | Create | Read | Update | Delete |
|---|---|---|---|---|
| Dinding harapan | `dinding.php` | `dinding.php` | `pesanku.php` | `pesanku.php` |
| Konten | `admin/konten_form.php` | `admin/index.php` | `admin/konten_form.php` | `admin/index.php` |
| Respons bot | `admin/bot_form.php` | `admin/bot.php` | `admin/bot_form.php` | `admin/bot.php` |
| Moderasi pesan | - | `admin/pesan.php` | setujui pesan | hapus pesan |
| Komunitas | `komunitas.php` | `komunitas.php` | edit postingan sendiri | hapus postingan sendiri |
| Moderasi komunitas | laporkan postingan | `admin/komunitas.php` | sembunyikan/publikan | hapus postingan |
| Password admin | - | - | `admin/password.php` | - |

## Keamanan dan etika

- PDO prepared statements, output di-escape, token CSRF pada semua form.
- Password admin di-hash (`password_hash`), login dibatasi 5 percobaan gagal per 15 menit per IP.
- Akun pengguna memakai password minimal 8 karakter, dibatasi percobaan login, dan session diregenerasi saat login/daftar.
- Pesan dinding harapan harus disetujui admin sebelum tampil; ada pembatas kirim dan kolom jebakan anti-bot.
- Isi obrolan tidak disimpan di server; hitungan topik sementara di sesi dipakai untuk menentukan rekomendasi video. API key hanya dipakai di server.
- Deteksi kata berisiko ada di kode, bukan di database, sehingga tidak bisa terhapus lewat admin.

## Anggota kelompok

- Fahim Shadan Alcyzaq (25076039)
- Farish Perliawan Hendry (25076040)

## Pembagian tugas

- **Fahim**: tampilan, `assets/style.css`, `assets/app.js`, `index.php`, `napas.php`.
- **Farish**: `database.sql`, `config/`, `chat.php`, `dinding.php`, `pesanku.php`, `admin/`.
    