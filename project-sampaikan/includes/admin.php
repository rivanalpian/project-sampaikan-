<?php
// Fungsi bersama halaman admin
require_once __DIR__ . '/auth-check.php';
$user = wajib_login('admin');

// Query dengan prepared statement
function q($sql, $param = []) {
    global $koneksi;
    $stmt = $koneksi->prepare($sql);
    $stmt->execute($param);
    $hasil = $stmt->get_result();
    return $hasil ? $hasil->fetch_all(MYSQLI_ASSOC) : [];
}
// Pindah halaman sambil membawa pesan
function kembali($url, $pesan, $tipe = 'ok') {
    $_SESSION['pesan'] = [$tipe, $pesan];
    alihkan($url);
}
function buka($judul_halaman) {
    global $user;
    $pakai_sidebar = true;
    require __DIR__ . '/header.php';
    echo '<main class="content">';
    require __DIR__ . '/topbar.php';
    if (isset($_SESSION['pesan'])) {
        [$tipe, $pesan] = $_SESSION['pesan'];
        unset($_SESSION['pesan']);
        echo '<p class="alert alert-' . $tipe . '">' . e($pesan) . '</p>';
    }
}
function tutup() {
    echo '</main>';
    require __DIR__ . '/footer.php';
}
function badge($s) {
    return '<span class="badge badge-' . strtolower($s) . '">' . e($s) . '</span>';
}
function cari_get() {
    return is_string($_GET['cari'] ?? null) ? trim($_GET['cari']) : '';
}
