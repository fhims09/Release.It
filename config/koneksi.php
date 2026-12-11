<?php
// Sesuaikan dengan XAMPP/Laragon kalian
$env = static function ($nama, $bawaan) {
    $nilai = getenv($nama);
    return $nilai === false ? $bawaan : $nilai;
};

$host = $env('RELEASEIT_DB_HOST', 'localhost');
$db = $env('RELEASEIT_DB_NAME', 'releaseit');
$user = $env('RELEASEIT_DB_USER', 'root');
$pass = $env('RELEASEIT_DB_PASSWORD', '');
$lingkungan = strtolower($env('RELEASEIT_ENV', 'development'));

if ($lingkungan === 'production' && ($user === 'root' || $pass === '')) {
    error_log('Release.It production database configuration must use a non-root account and a password.');
    http_response_code(500);
    exit('Konfigurasi database produksi belum aman. Atur kredensial database pada environment server.');
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    require_once __DIR__ . '/../includes/komunitas_db.php';
    init_komunitas_db($pdo);
} catch (PDOException $e) {
    error_log('Release.It database connection failed: ' . $e->getMessage());
    http_response_code(500);
    exit('Koneksi database gagal. Periksa konfigurasi server dan pastikan database sudah disiapkan.');
}

function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function csrf_field() {
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}
function cek_csrf($isJson = false) {
    $token = $_POST['csrf'] ?? ($_SERVER['HTTP_X_CSRF'] ?? '');
    if ($token === '' || !hash_equals($_SESSION['csrf'] ?? '', $token)) {
        http_response_code(400);
        if ($isJson || (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['sukses' => false, 'pesan' => 'Sesi kedaluwarsa. Muat ulang halaman lalu coba lagi.'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        die('Permintaan tidak valid. Muat ulang halaman.');
    }
}
function kunci_sesi_klien() {
    if (empty($_SESSION['kunci_klien'])) {
        $_SESSION['kunci_klien'] = bin2hex(random_bytes(16));
    }
    return hash('sha256', $_SESSION['kunci_klien'] . '|' . ($_SERVER['REMOTE_ADDR'] ?? 'local'));
}
function migrasi_harapan_sekali($pdo) {
    if (!empty($_SESSION['harapan_migrasi_v1_selesai'])) return;
    $kolom = $pdo->query("SHOW COLUMNS FROM pesan_harapan")->fetchAll(PDO::FETCH_COLUMN);
    if (!in_array('reaksi_peluk', $kolom, true)) {
        $pdo->exec("ALTER TABLE pesan_harapan ADD COLUMN reaksi_peluk INT NOT NULL DEFAULT 0");
    }
    $pdo->exec("CREATE TABLE IF NOT EXISTS pesan_harapan_peluk (
        id INT AUTO_INCREMENT PRIMARY KEY,
        id_pesan INT NOT NULL,
        kunci_sesi VARCHAR(64) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uq_peluk (id_pesan, kunci_sesi),
        FOREIGN KEY (id_pesan) REFERENCES pesan_harapan(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $_SESSION['harapan_migrasi_v1_selesai'] = true;
}
function migrasi_komunitas_sekali($pdo) {
    if (!empty($_SESSION['komunitas_migrasi_v2_selesai'])) return;
    $kolom = $pdo->query("SHOW COLUMNS FROM komunitas_post")->fetchAll(PDO::FETCH_COLUMN);
    if (!in_array('status', $kolom, true)) {
        $pdo->exec("ALTER TABLE komunitas_post ADD COLUMN status ENUM('publik','tersembunyi') NOT NULL DEFAULT 'publik'");
    }
    if (!in_array('is_example', $kolom, true)) {
        $pdo->exec("ALTER TABLE komunitas_post ADD COLUMN is_example TINYINT(1) NOT NULL DEFAULT 0");
    }
    $indeks = $pdo->query("SHOW INDEX FROM komunitas_post")->fetchAll(PDO::FETCH_COLUMN, 2);
    if (!in_array('idx_status_waktu', $indeks, true)) {
        $pdo->exec("ALTER TABLE komunitas_post ADD INDEX idx_status_waktu (status, created_at)");
    }
    if (!in_array('idx_status_topik_waktu', $indeks, true)) {
        $pdo->exec("ALTER TABLE komunitas_post ADD INDEX idx_status_topik_waktu (status, id_topik, created_at)");
    }
    $pdo->exec("CREATE TABLE IF NOT EXISTS komunitas_laporan (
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $_SESSION['komunitas_migrasi_v2_selesai'] = true;
}
function youtube_id($url) {
    return preg_match('~(?:v=|youtu\.be/|embed/)([\w-]{11})~', $url, $m) ? $m[1] : null;
}
function tampil_konten($k) {
    if ($k['tipe'] === 'kutipan') return '<blockquote class="kartu">' . e($k['isi']) . '</blockquote>';
    if ($k['tipe'] === 'gambar')  return '<figure class="kartu"><img src="' . e($k['isi']) . '" alt="Gambar penenang" loading="lazy"></figure>';
    $id = youtube_id($k['isi']);
    return $id ? '<div class="kartu video"><iframe src="https://www.youtube-nocookie.com/embed/' . e($id) . '" title="Video penenang" allowfullscreen loading="lazy"></iframe></div>' : '';
}
