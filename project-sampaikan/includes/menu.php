<?php
// Menggambar sidebar. Dipakai oleh sidebar admin dan mahasiswa.
function ikon($nama) {
    $path = [
        'dashboard' => 'M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z',
        'tambah'    => 'M12 5v14M5 12h14',
        'daftar'    => 'M8 6h12M8 12h12M8 18h12M4 6h.01M4 12h.01M4 18h.01',
        'kategori'  => 'M4 5h6l2 3h8v11H4z',
        'orang'     => 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM5 20c1-4 4-5 7-5s6 1 7 5',
        'pesan'     => 'M4 5h16v11H9l-5 4z',
        'atur'      => 'M4 7h9M17 7h3M4 17h3M11 17h9M15 5v4M9 15v4',
        'keluar'    => 'M10 5H5v14h5M14 8l4 4-4 4M18 12H9',
    ];
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="' . $path[$nama] . '"/></svg>';
}

function tampilkan_sidebar($menu) {
    $halaman = basename($_SERVER['SCRIPT_NAME']);
    if ($halaman === 'detail-pengaduan.php') $halaman = in_array('riwayat.php', array_column($menu, 0)) ? 'riwayat.php' : 'pengaduan.php';
    echo '<aside class="sidebar"><a class="brand" href="dashboard.php">SAMPAIKAN</a>';
    foreach ($menu as [$file, $label, $ikon]) {
        $aktif = $halaman === $file ? ' aktif' : '';
        echo '<a class="menu' . $aktif . '" href="' . $file . '">' . ikon($ikon) . e($label) . '</a>';
    }
    echo '<form method="post" action="../auth/logout.php">' . csrf_field()
       . '<button class="menu" type="submit">' . ikon('keluar') . 'Logout</button></form></aside>';
}
