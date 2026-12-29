<?php
// Session, keamanan, dan pembatasan akses
ini_set('session.use_strict_mode', '1');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
require_once __DIR__ . '/../config/koneksi.php';

// Amankan teks sebelum ditampilkan (cegah XSS)
function e($teks) {
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

// Ambil data POST berupa teks
function input($nama) {
    return isset($_POST[$nama]) && is_string($_POST[$nama]) ? $_POST[$nama] : '';
}

function alihkan($tujuan) {
    header('Location: ' . $tujuan);
    exit;
}

// Token CSRF: memastikan form dikirim dari website kita sendiri
function csrf_field() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}

function csrf_check() {
    // Jika kiriman melebihi post_max_size, PHP mengosongkan $_POST
    if (empty($_POST) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        http_response_code(413);
        exit('File terlalu besar. Maksimal 2 MB. Kembali lalu pilih file yang lebih kecil.');
    }
    if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], input('csrf'))) {
        http_response_code(403);
        exit('Sesi form tidak valid. Muat ulang halaman lalu coba lagi.');
    }
}

// Pengguna yang sudah login diarahkan ke dashboard miliknya
function alihkan_jika_login() {
    if (isset($_SESSION['user_id'])) {
        alihkan('../' . $_SESSION['role'] . '/dashboard.php');
    }
}

// Lindungi halaman sesuai role ('admin' atau 'mahasiswa')
function wajib_login($role) {
    global $koneksi;
    if (!isset($_SESSION['user_id'])) {
        alihkan('../auth/login.php');
    }
    // Cek ulang ke database: akun masih ada dan aktif
    $stmt = $koneksi->prepare('SELECT id, nama_lengkap, role, status_akun FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->get_result()->fetch_assoc();

    if (!$user || $user['status_akun'] !== 'aktif') {
        $_SESSION = [];
        alihkan('../auth/login.php');
    }
    if ($user['role'] !== $role) {
        http_response_code(403);
        exit('Akses ditolak.');
    }
    return $user;
}
