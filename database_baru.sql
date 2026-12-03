-- =====================================================================
-- DATABASE BARU JalanKu (menggantikan SEMUA file .sql sebelumnya)
-- PERINGATAN: file ini MENGHAPUS tabel lama lalu membuat ulang. Data lama hilang.
-- Cara pakai: pilih database di phpMyAdmin > tab SQL > tempel seluruh isi file ini > Kirim.
-- =====================================================================
-- Tabel dibuat di database yang sedang DIPILIH di phpMyAdmin (pilih databasenya dulu sebelum Import/SQL).

SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS `foto_laporan`;
DROP TABLE IF EXISTS `riwayat_status`, `notifikasi`, `reset_password`, `login_gagal`, `pengaturan`, `laporan`, `user`;

CREATE TABLE `user` (
  `id_pengguna` int NOT NULL AUTO_INCREMENT,
  `nama_pengguna` varchar(50) NOT NULL,
  `email_pengguna` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `no_hp` varchar(15) NOT NULL,
  `alamat` text NOT NULL,
  `role` enum('masyarakat','admin','petugas') NOT NULL DEFAULT 'masyarakat',
  PRIMARY KEY (`id_pengguna`),
  UNIQUE KEY `uq_email` (`email_pengguna`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `laporan` (
  `id_laporan` int NOT NULL AUTO_INCREMENT,
  `id_user` int NOT NULL,
  `nama_pelapor` varchar(100) NOT NULL,
  `deskripsi_laporan` varchar(150) NOT NULL,
  `deskripsi_kerusakan` text NOT NULL,
  `provinsi` varchar(80) NOT NULL,
  `kabupaten_kota` varchar(80) NOT NULL,
  `kecamatan` varchar(80) NOT NULL,
  `kelurahan_desa` varchar(80) NOT NULL,
  `alamat_jalan` varchar(255) NOT NULL,
  `lokasi_gmaps` varchar(500) NOT NULL,
  `foto_laporan` varchar(255) NOT NULL,
  `status` enum('nunggu','verifikasi','proses','selesai','tolak') NOT NULL DEFAULT 'nunggu',
  `tanggal_laporan` date NOT NULL,
  PRIMARY KEY (`id_laporan`),
  KEY `idx_user` (`id_user`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `riwayat_status` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_laporan` int NOT NULL,
  `id_user` int NOT NULL,
  `status` enum('nunggu','verifikasi','proses','selesai','tolak') NOT NULL,
  `catatan` text NOT NULL,
  `tanggal` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_lap` (`id_laporan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `notifikasi` (
  `id_notif` int NOT NULL AUTO_INCREMENT,
  `id_user` int NOT NULL,
  `id_laporan` int NULL,
  `pesan` varchar(255) NOT NULL,
  `dibaca` tinyint NOT NULL DEFAULT 0,
  `tanggal` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_notif`),
  KEY `idx_user` (`id_user`,`dibaca`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `reset_password` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(50) NOT NULL,
  `token_hash` char(64) NOT NULL,
  `kedaluwarsa` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_token` (`token_hash`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `login_gagal` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(50) NOT NULL,
  `ip` varchar(45) NOT NULL,
  `waktu` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_email_waktu` (`email`,`waktu`),
  KEY `idx_ip_waktu` (`ip`,`waktu`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `pengaturan` (
  `kunci` varchar(50) NOT NULL,
  `nilai` text NOT NULL,
  PRIMARY KEY (`kunci`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `pengaturan` (`kunci`,`nilai`) VALUES
('nama_situs','JalanKu'),
('tentang','JalanKu adalah sistem pelaporan jalan rusak yang menghubungkan masyarakat dengan Dinas Pekerjaan Umum. Setiap laporan dilengkapi foto dan lokasi Google Maps, lalu diproses petugas sampai selesai.'),
('kontak_email','info@jalanku.example'),
('kontak_telp','0800-0000-0000'),
('kontak_alamat','Alamat kantor/instansi (ubah di menu Pengaturan)'),
('jam_layanan','Senin–Jumat, 08.00–16.00');

-- Akun bawaan (SEGERA ganti kata sandinya setelah login):
-- Admin aplikasi : admin@jalanku.com   / Admin#2026
-- Petugas PU     : petugas@jalanku.com / Petugas#2026
INSERT INTO `user` (`nama_pengguna`,`email_pengguna`,`password`,`no_hp`,`alamat`,`role`) VALUES
('Admin JalanKu','admin@jalanku.com','$2b$12$7DT366VlvnvC.cyg0of2KOckc1r7fR7ba2In/3nhaPRiL5H1mYoV6','080000000000','Kantor Admin','admin'),
('Petugas Dinas PU','petugas@jalanku.com','$2b$12$gIhkko/cAM7dKnsmX62RHu/jL6z6z3aiam7x0k8Ug8gQzf2JOqD9O','081100000000','Dinas Pekerjaan Umum','petugas');

SET FOREIGN_KEY_CHECKS=1;
