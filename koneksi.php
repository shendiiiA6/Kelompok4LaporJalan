<?php
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'jalanku_baru';

define('BASE_URL', '/lapor_jalan');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $koneksi = new mysqli($db_host, $db_user, $db_pass, $db_name);
    $koneksi->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    die('Koneksi database gagal: ' . htmlspecialchars($e->getMessage()));
}
