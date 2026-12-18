<?php
if (is_file(__DIR__ . '/../config.php')) { require __DIR__ . '/../config.php'; }
if (!defined('DB_DRIVER')) { define('DB_DRIVER', 'sqlite'); }

function h($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function db(): PDO {
    static $pdo = null;
    if ($pdo) { return $pdo; }
    if (DB_DRIVER === 'mysql') {
        $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS);
    } else {
        $dir = __DIR__ . '/../data';
        if (!is_dir($dir)) { mkdir($dir, 0775, true); }
        $pdo = new PDO('sqlite:' . $dir . '/khs.sqlite');
    }
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    seed($pdo);
    return $pdo;
}

function seed(PDO $pdo): void {
    $auto = DB_DRIVER === 'mysql' ? 'INT AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
    $pdo->exec("CREATE TABLE IF NOT EXISTS courses (id $auto, kode VARCHAR(10), nama VARCHAR(80), sks INT, nilai VARCHAR(2), bobot DECIMAL(2,1), semester INT, tahun INT)");
    if ((int)$pdo->query('SELECT COUNT(*) FROM courses')->fetchColumn() > 0) { return; }
    $st = $pdo->prepare('INSERT INTO courses (kode, nama, sks, nilai, bobot, semester, tahun) VALUES (?,?,?,?,?,?,?)');
    foreach (require __DIR__ . '/seed.php' as $row) { $st->execute($row); }
}
