-- =====================================================================
-- DATABASE JalanKu (dibaca oleh setup.php). Akun admin/petugas dibuat dari file .env.
-- PERINGATAN: tabel dengan nama sama DIHAPUS lalu dibuat ulang.
-- Foreign key: laporan->user (RESTRICT), riwayat_status->laporan (CASCADE),
--              riwayat_status->user (SET NULL), notifikasi->user (CASCADE), notifikasi->laporan (SET NULL)
-- =====================================================================
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS `foto_laporan`;
DROP TABLE IF EXISTS `riwayat_status`, `notifikasi`, `reset_password`, `login_gagal`, `pengaturan`, `laporan`, `user`;

CREATE TABLE `user` (
  `id_pengguna` INT NOT NULL AUTO_INCREMENT,
  `nama_pengguna` VARCHAR(50) NOT NULL,
  `email_pengguna` VARCHAR(50) NOT NULL,
  `password` VARCHAR(100) NOT NULL,
  `no_hp` VARCHAR(15) NOT NULL,
  `alamat` TEXT NOT NULL,
  `role` ENUM('masyarakat','admin','petugas') NOT NULL DEFAULT 'masyarakat',
  PRIMARY KEY (`id_pengguna`),
  UNIQUE KEY `uq_email` (`email_pengguna`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `laporan` (
  `id_laporan` INT NOT NULL AUTO_INCREMENT,
  `id_user` INT NOT NULL,
  `nama_pelapor` VARCHAR(100) NOT NULL,
  `deskripsi_laporan` VARCHAR(150) NOT NULL,
  `deskripsi_kerusakan` TEXT NOT NULL,
  `provinsi` VARCHAR(80) NOT NULL,
  `kabupaten_kota` VARCHAR(80) NOT NULL,
  `kecamatan` VARCHAR(80) NOT NULL,
  `kelurahan_desa` VARCHAR(80) NOT NULL,
  `alamat_jalan` VARCHAR(255) NOT NULL,
  `lokasi_gmaps` VARCHAR(500) NOT NULL,
  `foto_laporan` VARCHAR(255) NOT NULL,
  `status` ENUM('nunggu','verifikasi','proses','selesai','tolak') NOT NULL DEFAULT 'nunggu',
  `tanggal_laporan` DATE NOT NULL,
  PRIMARY KEY (`id_laporan`),
  KEY `idx_user` (`id_user`),
  KEY `idx_status` (`status`),
  CONSTRAINT `fk_laporan_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_pengguna`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `riwayat_status` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `id_laporan` INT NOT NULL,
  `id_user` INT NULL,
  `status` ENUM('nunggu','verifikasi','proses','selesai','tolak') NOT NULL,
  `catatan` TEXT NOT NULL,
  `tanggal` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_lap` (`id_laporan`),
  KEY `idx_riwayat_user` (`id_user`),
  CONSTRAINT `fk_riwayat_laporan` FOREIGN KEY (`id_laporan`) REFERENCES `laporan` (`id_laporan`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_riwayat_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_pengguna`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `notifikasi` (
  `id_notif` INT NOT NULL AUTO_INCREMENT,
  `id_user` INT NOT NULL,
  `id_laporan` INT NULL,
  `pesan` VARCHAR(255) NOT NULL,
  `dibaca` TINYINT NOT NULL DEFAULT 0,
  `tanggal` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_notif`),
  KEY `idx_user` (`id_user`,`dibaca`),
  KEY `idx_notif_laporan` (`id_laporan`),
  CONSTRAINT `fk_notif_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_pengguna`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_notif_laporan` FOREIGN KEY (`id_laporan`) REFERENCES `laporan` (`id_laporan`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `reset_password` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(50) NOT NULL,
  `token_hash` CHAR(64) NOT NULL,
  `kedaluwarsa` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_token` (`token_hash`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `login_gagal` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(50) NOT NULL,
  `ip` VARCHAR(45) NOT NULL,
  `waktu` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_email_waktu` (`email`,`waktu`),
  KEY `idx_ip_waktu` (`ip`,`waktu`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `pengaturan` (
  `kunci` VARCHAR(50) NOT NULL,
  `nilai` TEXT NOT NULL,
  PRIMARY KEY (`kunci`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `pengaturan` (`kunci`,`nilai`) VALUES
('nama_situs','JalanKu'),
('tentang','JalanKu adalah sistem pelaporan jalan rusak yang menghubungkan masyarakat dengan Dinas Pekerjaan Umum. Setiap laporan dilengkapi foto dan lokasi Google Maps, lalu diproses petugas sampai selesai.'),
('kontak_email','info@jalanku.example'),
('kontak_telp','0800-0000-0000'),
('kontak_alamat','Alamat kantor/instansi (ubah di menu Pengaturan)'),
('jam_layanan','Senin–Jumat, 08.00–16.00');

SET FOREIGN_KEY_CHECKS=1;

-- =====================================================================
-- Akun bawaan (supaya aplikasi langsung bisa dicoba tanpa setup.php)
-- Admin Aplikasi : admin@jalanku.com   / Admin#2026
-- Petugas PU     : petugas@jalanku.com / Petugas#2026
-- Akun masyarakat tidak dibuat di sini: daftar sendiri lewat halaman Daftar.
-- Ganti kata sandi setelah login pertama.
-- =====================================================================
INSERT INTO `user` (`nama_pengguna`,`email_pengguna`,`password`,`no_hp`,`alamat`,`role`) VALUES
('Admin JalanKu','admin@jalanku.com','$2b$12$7DT366VlvnvC.cyg0of2KOckc1r7fR7ba2In/3nhaPRiL5H1mYoV6','080000000000','Kantor Admin','admin'),
('Petugas Dinas PU','petugas@jalanku.com','$2b$12$gIhkko/cAM7dKnsmX62RHu/jL6z6z3aiam7x0k8Ug8gQzf2JOqD9O','081100000000','Dinas Pekerjaan Umum','petugas');
