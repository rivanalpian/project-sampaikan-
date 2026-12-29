<?php
require_once __DIR__ . '/../includes/auth-check.php';

// Logout hanya lewat form POST ber-token
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    alihkan('login.php');
}
csrf_check();

$_SESSION = [];
$p = session_get_cookie_params();
setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
session_destroy();
alihkan('login.php');
