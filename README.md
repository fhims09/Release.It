# Release.It

Project Akhir Pemrograman Web. Release.It adalah ruang curhat daring untuk mahasiswa: pengguna menuliskan perasaannya, berbicara dengan chatbot **Rilis**, melepaskan tulisan yang membebani, berlatih napas, dan saling mengirim pesan semangat.

> Release.It bukan pengganti psikolog atau psikiater. Jika kamu merasa ingin mengakhiri hidup, hubungi layanan kesehatan jiwa Kemenkes di **119 ext. 8** atau **112** (darurat), atau ceritakan ke orang yang kamu percaya.

## Fitur

- **Chatbot Rilis**: menjawab dengan AI (opsional, lewat API) dan otomatis memakai balasan berbasis kata kunci jika AI tidak aktif atau gagal.
- **Lepaskan tulisan**: teks melayang dan hilang, tidak dikirim dan tidak disimpan.
- **Ruang tenang**: latihan napas 4-7-8 dengan animasi.
- **Komunitas**: ruang diskusi anonim/akun untuk membuat, mengubah, menghapus, melaporkan, bereaksi, dan membalas cerita; postingan dilaporkan ke halaman moderasi admin.
- **Pilihan video topik**: setiap chat yang cocok dengan topik tertentu dapat menampilkan satu video YouTube acak dari daftar yang dikurasi di kode. Rilis menghindari video terakhir untuk topik yang sama, tetapi sesekali bisa mengulang.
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

## Mengaktifkan AI (opsional)

1. Buat API key (Google AI Studio untuk Gemini, atau console Anthropic untuk Claude).
2. Salin `config/ai.example.php` menjadi `config/ai.php`, lalu isi `api_key`, `provider`, dan `model`.
3. **Jangan pernah meng-upload `config/ai.php`** (sudah masuk `.gitignore`). Setiap anggota memakai key masing-masing.
4. Tanpa key, Rilis tetap berjalan dengan balasan kata kunci.

Catatan privasi: saat AI aktif, pesan pengguna dikirim ke penyedia layanan AI. Halaman chat menampilkan pemberitahuan ini.

Jika muncul error SSL di XAMPP, atur `curl.cainfo` di `php.ini` ke file `cacert.pem`, lalu restart Apache.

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

- **Faris**: tampilan, `assets/style.css`, `assets/app.js`, `index.php`, `napas.php`.
- **Fahim**: `database.sql`, `config/`, `chat.php`, `dinding.php`, `pesanku.php`, `admin/`.
