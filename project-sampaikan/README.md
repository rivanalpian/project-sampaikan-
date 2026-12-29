# SAMPAIKAN
Sistem Aspirasi, Masukan, Pengaduan, dan Informasi Kampus.

## Deskripsi
Platform bagi mahasiswa untuk menyampaikan aspirasi, keluhan, kritik, saran, dan pengaduan tentang lingkungan kampus, serta memantau penanganannya. Ada dua peran: admin dan mahasiswa.

## Teknologi
HTML5, CSS3 native, JavaScript vanilla, PHP native (mysqli), MySQL/MariaDB. Tanpa framework.

## Fitur
**Mahasiswa:** registrasi, login, dashboard statistik, buat pengaduan dengan nomor tiket otomatis dan bukti, riwayat dengan pencarian dan filter, detail beserta tanggapan, profil.

**Admin:** dashboard statistik, kelola pengaduan (status, tanggapan, hapus), CRUD kategori, kelola mahasiswa, kelola tanggapan, pengaturan akun.

**Keamanan:** password_hash/password_verify, session, prepared statement, htmlspecialchars, token CSRF, pembatasan role, validasi kepemilikan, validasi ekstensi/MIME/ukuran file, nama file acak.

## Struktur direktori
    project-sampaikan/
    ├── admin/       halaman admin
    ├── assets/      css, js, img, uploads
    ├── auth/        login, register, logout
    ├── config/      koneksi database
    ├── includes/    komponen bersama
    ├── mahasiswa/   halaman mahasiswa
    ├── berkas.php   akses file bukti
    ├── index.php    landing page
    └── database.sql

## Database
Tabel: users, kategori, pengaduan, tanggapan, riwayat_status (catatan perubahan status).

## Instalasi di XAMPP
1. Salin folder `project-sampaikan` ke `htdocs`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka phpMyAdmin, pilih tab Impor, lalu impor `database.sql`.
4. Sesuaikan `config/koneksi.php`. Proyek ini memakai port MySQL **3307**; bawaan XAMPP adalah **3306**.
5. Buka `http://localhost:8080/project-sampaikan/`. Jika Apache memakai port 80, hilangkan `:8080`.

## Akun demo admin
- Email (username): `admin@sampaikan.test`
- Password: `admin123`

Akun mahasiswa dibuat melalui halaman Daftar.
