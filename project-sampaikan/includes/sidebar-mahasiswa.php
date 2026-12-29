<?php
require_once __DIR__ . '/menu.php';
tampilkan_sidebar([
    ['dashboard.php', 'Dashboard', 'dashboard'],
    ['buat-pengaduan.php', 'Buat Pengaduan', 'tambah'],
    ['riwayat.php', 'Riwayat Pengaduan', 'daftar'],
    ['profil.php', 'Profil Saya', 'orang'],
]);
