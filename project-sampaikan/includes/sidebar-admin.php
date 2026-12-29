<?php
require_once __DIR__ . '/menu.php';
tampilkan_sidebar([
    ['dashboard.php', 'Dashboard', 'dashboard'],
    ['pengaduan.php', 'Data Pengaduan', 'daftar'],
    ['kategori.php', 'Kategori Pengaduan', 'kategori'],
    ['mahasiswa.php', 'Data Mahasiswa', 'orang'],
    ['tanggapan.php', 'Tanggapan', 'pesan'],
    ['pengaturan.php', 'Pengaturan', 'atur'],
]);
