-- Database SAMPAIKAN (Tahap 2)
CREATE DATABASE IF NOT EXISTS db_sampaikan
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_sampaikan;

-- Akun admin dan mahasiswa
CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_lengkap VARCHAR(100) NOT NULL,
  nim VARCHAR(20) NULL UNIQUE,          -- NULL untuk admin
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,       -- hasil password_hash()
  no_hp VARCHAR(20) NULL,
  fakultas VARCHAR(100) NULL,
  program_studi VARCHAR(100) NULL,
  angkatan YEAR NULL,
  jenis_kelamin ENUM('Laki-laki','Perempuan') NULL,
  alamat TEXT NULL,
  foto_profil VARCHAR(255) NULL,
  role ENUM('admin','mahasiswa') NOT NULL DEFAULT 'mahasiswa',
  status_akun ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS kategori (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(100) NOT NULL UNIQUE,
  deskripsi TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pengaduan (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nomor_tiket VARCHAR(20) NOT NULL UNIQUE,   -- SMP-20261226-0001
  user_id INT UNSIGNED NOT NULL,
  kategori_id INT UNSIGNED NOT NULL,
  judul VARCHAR(150) NOT NULL,
  tanggal_kejadian DATE NOT NULL,
  lokasi_kejadian VARCHAR(150) NOT NULL,
  kronologi TEXT NOT NULL,
  harapan_solusi TEXT NOT NULL,
  bukti_file VARCHAR(255) NULL,
  status ENUM('Pending','Diproses','Selesai') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tanggapan (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  pengaduan_id INT UNSIGNED NOT NULL,
  admin_id INT UNSIGNED NOT NULL,
  isi_tanggapan TEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (pengaduan_id) REFERENCES pengaduan(id) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Catatan perubahan status, untuk menampilkan perkembangan laporan
CREATE TABLE IF NOT EXISTS riwayat_status (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  pengaduan_id INT UNSIGNED NOT NULL,
  status ENUM('Pending','Diproses','Selesai') NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (pengaduan_id) REFERENCES pengaduan(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Kategori awal
INSERT IGNORE INTO kategori (nama_kategori) VALUES
('Akademik dan Perkuliahan'),
('Fasilitas dan Sarana Prasarana'),
('Pelayanan Administrasi'),
('Keuangan dan Pembayaran'),
('Dosen dan Tenaga Kependidikan'),
('Lingkungan dan Keamanan Kampus'),
('Kemahasiswaan'),
('Lainnya');

-- Akun demo admin (password: admin123)
INSERT IGNORE INTO users (nama_lengkap, email, password, role) VALUES
('Administrator', 'admin@sampaikan.test', '$2y$10$eixdI8Lz0eHyLOo.oeDIPOV7NAi6/FlgI75bB7e/5i8ix6Fsta.g6', 'admin');
