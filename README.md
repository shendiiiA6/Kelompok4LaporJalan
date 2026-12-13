# JalanKu: Sistem Pelaporan Jalan Rusak

Aplikasi web untuk melaporkan jalan rusak dengan foto dan lokasi Google Maps, lalu memantau penanganannya oleh Dinas PU sampai selesai. Dibangun dengan PHP Native + MySQL.

## Tech Stack

- **Frontend:** HTML5, CSS3, JavaScript (tanpa framework)
- **Backend:** PHP 8.x Native (prosedural)
- **Database:** MySQL (mysqli)

## Fitur

- **Pengguna:** membuat laporan (deskripsi, wilayah bertingkat, alamat jalan, lokasi Google Maps, foto), memantau status, notifikasi, profil
- **Admin Aplikasi:** melihat dan menghapus laporan, mengelola pengguna dan akun staf, pengaturan situs
- **Petugas Dinas PU:** mengubah status laporan (Menunggu, Diverifikasi, Diproses, Selesai, Ditolak) beserta catatan untuk pelapor
- Riwayat status dan notifikasi otomatis setiap status berubah

## Installasi

1. Clone repo ini
2. Taruh di folder `htdocs` / `www` (Laragon/XAMPP) dengan nama folder `lapor_jalan`
3. Buka phpMyAdmin, buat database baru bernama `jalanku_baru`
4. Pilih database tersebut, buka tab **Import**, pilih file `database_lengkap.sql`, lalu klik **Import**
5. Cek `koneksi.php`, pastikan `$db_name = 'jalanku_baru'` dan `BASE_URL` sesuai nama folder (`/lapor_jalan`)
6. Nyalakan Apache dan MySQL, lalu akses di browser: `http://localhost/lapor_jalan/`

Import `database_lengkap.sql` membuat 7 tabel beserta foreign key, serta akun admin dan petugas. Pengguna baru cukup mendaftar lewat halaman **Daftar**.

## Akun Default

| Peran | Email | Password |
|---|---|---|
| Admin Aplikasi | admin@jalanku.com | Admin#2026 |
| Petugas Dinas PU | petugas@jalanku.com | Petugas#2026 |

Ganti password setelah login pertama.

## Struktur Database

- `user`: akun pengguna dan peran (masyarakat, admin, petugas)
- `laporan`: data laporan dan statusnya
- `riwayat_status`: catatan setiap perubahan status
- `notifikasi`: pemberitahuan untuk pelapor
- `reset_password`, `login_gagal`, `pengaturan`: tabel pendukung

Tabel `laporan`, `riwayat_status`, dan `notifikasi` terhubung dengan foreign key (RESTRICT, CASCADE, dan SET NULL).

## Catatan

- Lupa password belum mengirim email. Di localhost, tautan reset tampil di layar.
- Dropdown wilayah dan peta membutuhkan koneksi internet.
- Folder `uploads` harus bisa ditulis agar foto laporan tersimpan.

## Tim Pengembang

- [Galang Gemilang] - [2507071010] [Ketua]
- [Rahmawati] - [2507071014]
- [Muhammad Abbas Marzuki] - [2507071022]
- [Shendi Adha Fillian] - [2507071018]