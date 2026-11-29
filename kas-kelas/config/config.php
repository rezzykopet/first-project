<?php
declare(strict_types=1);
session_start();

define('APP_NAME', 'Kas Kelas');
define('BASE_URL', '/kas-kelas');
define('UPLOAD_DIR', dirname(__DIR__) . '/storage/proofs/');
define('QR_DIR', dirname(__DIR__) . '/storage/qris/');
define('MAX_UPLOAD_SIZE', 3 * 1024 * 1024);

date_default_timezone_set('Asia/Jakarta');

$db_host = 'localhost';
$db_name = 'kas_kelas';
$db_user = 'root';
$db_pass = '';

try {
    $pdo = new PDO(
        "mysql:host={$db_host};dbname={$db_name};charset=utf8mb4",
        $db_user,
        $db_pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Koneksi database gagal. Periksa config/config.php dan pastikan database kas_kelas sudah diimpor.');
}
