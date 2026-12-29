<?php
// Koneksi database SAMPAIKAN

date_default_timezone_set('Asia/Makassar'); // WITA

$db_host = '127.0.0.1';
$db_port = 3307;          // port MySQL di XAMPP Anda
$db_user = 'root';
$db_pass = '';            // bawaan XAMPP: kosong
$db_name = 'db_sampaikan';

// Ubah error mysqli menjadi exception agar bisa ditangkap
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $koneksi = new mysqli($db_host, $db_user, $db_pass, $db_name, $db_port);
    $koneksi->set_charset('utf8mb4');
    $koneksi->query("SET time_zone = '+08:00'");
} catch (mysqli_sql_exception $e) {
    // Detail error dicatat di log, tidak ditampilkan ke pengunjung
    error_log('Koneksi database gagal: ' . $e->getMessage());
    http_response_code(500);
    exit('Koneksi database gagal. Pastikan MySQL di XAMPP sudah berjalan.');
}
