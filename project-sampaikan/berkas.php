<?php
// Menampilkan file bukti hanya untuk pemilik laporan atau admin
require_once __DIR__ . '/includes/auth-check.php';
if (!isset($_SESSION['user_id'])) alihkan('auth/login.php');

// Akun yang sudah dinonaktifkan tidak boleh membuka berkas
$stmt = $koneksi->prepare("SELECT id FROM users WHERE id = ? AND status_akun = 'aktif'");
$stmt->execute([$_SESSION['user_id']]);
if (!$stmt->get_result()->fetch_row()) {
    $_SESSION = [];
    alihkan('auth/login.php');
}

$stmt = $koneksi->prepare('SELECT user_id, bukti_file FROM pengaduan WHERE id = ?');
$stmt->execute([(int) ($_GET['id'] ?? 0)]);
$p = $stmt->get_result()->fetch_assoc();

$boleh = $p && ($_SESSION['role'] === 'admin' || $p['user_id'] == $_SESSION['user_id']);
$path = $boleh && $p['bukti_file'] ? __DIR__ . '/assets/uploads/pengaduan/' . basename($p['bukti_file']) : '';
if (!$path || !is_file($path)) {
    http_response_code(404);
    exit('File tidak ditemukan.');
}
header('Content-Type: ' . (new finfo(FILEINFO_MIME_TYPE))->file($path));
header('X-Content-Type-Options: nosniff');
readfile($path);
