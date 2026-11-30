<?php
if (getenv('RELEASEIT_RUN_INTEGRATION_TESTS') !== '1') {
    fwrite(STDERR, "Set RELEASEIT_RUN_INTEGRATION_TESTS=1 to run these tests against a temporary database.\n");
    exit(2);
}

$root = dirname(__DIR__);
$host = getenv('RELEASEIT_TEST_DB_HOST') ?: 'localhost';
$user = getenv('RELEASEIT_TEST_DB_USER') ?: 'root';
$password = getenv('RELEASEIT_TEST_DB_PASSWORD');
if ($password === false) $password = '';
$testDb = 'releaseit_test_' . bin2hex(random_bytes(6));
$rootPdo = new PDO("mysql:host={$host};charset=utf8mb4", $user, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);
$created = false;

try {
    $rootPdo->exec("CREATE DATABASE `{$testDb}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $created = true;
    $pdo = new PDO("mysql:host={$host};dbname={$testDb};charset=utf8mb4", $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    $schema = file_get_contents($root . DIRECTORY_SEPARATOR . 'database.sql');
    $schema = preg_replace('/(^|\s)--[^\r\n]*/m', '$1', $schema);
    $schema = preg_replace('/CREATE DATABASE IF NOT EXISTS releaseit[^;]*;|USE releaseit;/i', '', $schema);
    foreach (preg_split('/;\s*(?:\r?\n|$)/', $schema) as $statement) {
        if (trim($statement) !== '') $pdo->exec($statement);
    }

    $pdo->exec("INSERT INTO komunitas_post (id_topik, nama_pengirim, is_anonim, judul, isi, status, is_example)
        VALUES (1, 'Pejuang Skripsi', 1, 'Cerita lama', 'Postingan pengguna harus tetap ada.', 'publik', 0)");
    $migration = str_replace('USE releaseit;', '', file_get_contents($root . DIRECTORY_SEPARATOR . 'database_tambahan_konten.sql'));
    foreach (explode(';', $migration) as $statement) {
        if (trim($statement) !== '') $pdo->exec($statement);
    }
    $firstRun = [
        (int)$pdo->query('SELECT COUNT(*) FROM konten')->fetchColumn(),
        (int)$pdo->query('SELECT COUNT(*) FROM komunitas_post')->fetchColumn(),
    ];
    foreach (explode(';', $migration) as $statement) {
        if (trim($statement) !== '') $pdo->exec($statement);
    }
    $secondRun = [
        (int)$pdo->query('SELECT COUNT(*) FROM konten')->fetchColumn(),
        (int)$pdo->query('SELECT COUNT(*) FROM komunitas_post')->fetchColumn(),
    ];
    $legacyPost = (int)$pdo->query("SELECT COUNT(*) FROM komunitas_post WHERE nama_pengirim = 'Pejuang Skripsi'")->fetchColumn();
    if ($firstRun !== $secondRun || $legacyPost !== 1) {
        throw new RuntimeException('Content migration is not repeat-safe or removed an existing post.');
    }

    $insertPost = $pdo->prepare("INSERT INTO komunitas_post (id_topik, nama_pengirim, is_anonim, judul, isi)
        VALUES (1, ?, 1, ?, ?)");
    for ($i = 1; $i <= 21; $i++) {
        $insertPost->execute(["Anonim {$i}", "Cerita {$i}", "Isi cerita {$i}"]);
    }

    putenv('RELEASEIT_DB_HOST=' . $host);
    putenv('RELEASEIT_DB_NAME=' . $testDb);
    putenv('RELEASEIT_DB_USER=' . $user);
    putenv('RELEASEIT_DB_PASSWORD=' . $password);
    putenv('RELEASEIT_ENV=development');
    chdir($root);
    $_GET = ['halaman' => '1'];
    $_SERVER['REQUEST_METHOD'] = 'GET';
    $_SERVER['SCRIPT_FILENAME'] = $root . DIRECTORY_SEPARATOR . 'komunitas.php';
    $_SERVER['SCRIPT_NAME'] = '/komunitas.php';
    $_SERVER['PHP_SELF'] = '/komunitas.php';
    $_SERVER['HTTP_HOST'] = 'localhost';
    $_SERVER['REQUEST_URI'] = '/komunitas.php?halaman=1';

    ob_start();
    include $root . DIRECTORY_SEPARATOR . 'komunitas.php';
    $html = ob_get_clean();
    $jumlahKartu = substr_count($html, 'class="kartu kartu-post-komunitas"');
    if ($jumlahKartu !== 20 || strpos($html, 'Halaman 1 dari 2') === false
        || strpos($html, 'href="?halaman=2"') === false) {
        throw new RuntimeException("Community pagination failed: {$jumlahKartu} posts on first page.");
    }

    echo "Integration checks passed: migration is repeat-safe, existing posts remain, and the community feed paginates.\n";
} finally {
    if ($created) $rootPdo->exec("DROP DATABASE `{$testDb}`");
}
