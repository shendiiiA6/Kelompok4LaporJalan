# JalanKu: Sistem Pelaporan Jalan Rusak

**Lapor Cepat, Jalan Selamat.**

JalanKu adalah aplikasi web yang memudahkan masyarakat melaporkan kerusakan jalan lengkap dengan foto, alamat bertingkat, dan lokasi Google Maps. Laporan ditindaklanjuti oleh petugas Dinas Pekerjaan Umum (PU), dan pelapor dapat memantau statusnya sampai selesai.

## Daftar Isi

1. [Fitur](#fitur)
2. [Aktor dan Hak Akses](#aktor-dan-hak-akses)
3. [Alur Sistem](#alur-sistem)
4. [Teknologi](#teknologi)
5. [Struktur Folder](#struktur-folder)
6. [Instalasi](#instalasi)
7. [Akun Bawaan](#akun-bawaan)
8. [Struktur Database](#struktur-database)
9. [Keamanan](#keamanan)
10. [Keterbatasan](#keterbatasan)
11. [Tim Pengembang](#tim-pengembang)

## Fitur

**Halaman publik:** Beranda, Tentang Kami, Cara Melapor, Kontak, Login, dan Daftar.

**Autentikasi:** Login, registrasi akun, lupa password, reset password, dan logout.

**Dashboard masyarakat**
- Dashboard ringkasan laporan per status
- Buat laporan: deskripsi laporan, deskripsi kerusakan, provinsi, kabupaten/kota, kecamatan, kelurahan/desa, alamat jalan, lokasi Google Maps, dan foto bukti
- Laporan Saya: tahapan status dan riwayat catatan petugas, serta pembatalan laporan yang masih berstatus Menunggu
- Notifikasi perubahan status
- Profil Saya dan Ubah Password

**Dashboard admin dan petugas**
- Dashboard dengan statistik laporan
- Data Laporan: pencarian, filter status, dan halaman detail dengan peta lokasi
- Kelola Status Laporan (petugas Dinas PU)
- Data Pengguna: ubah peran, tambah akun staf, dan hapus (admin aplikasi)
- Pengaturan konten situs (admin aplikasi)

**Status laporan:** Menunggu, Diverifikasi, Diproses, Selesai, dan Ditolak. Setiap perubahan status dilakukan oleh petugas Dinas PU, tercatat sebagai riwayat, dan memicu notifikasi ke pelapor.

## Aktor dan Hak Akses

| Aktor | Peran di database | Hak akses utama |
|---|---|---|
| Pengguna (masyarakat) | `masyarakat` | Membuat dan memantau laporan, notifikasi, profil |
| Admin Aplikasi | `admin` | Melihat dan menghapus laporan, kelola pengguna dan staf, pengaturan situs |
| Petugas Dinas PU | `petugas` | Melihat laporan dan mengubah status laporan beserta catatannya |

Pengunjung yang belum login hanya dapat membuka halaman publik, mendaftar, atau masuk.

## Alur Sistem

1. Pengguna mendaftar dan login.
2. Pengguna mengisi form laporan dan mengunggah foto. Status awal: **Menunggu**.
3. Petugas Dinas PU memeriksa laporan, lalu mengubah status menjadi **Diverifikasi** atau **Ditolak** (disertai alasan).
4. Laporan yang diverifikasi dikerjakan: status **Diproses**, kemudian **Selesai**.
5. Setiap perubahan status mengirim notifikasi ke pelapor dan tampil di riwayat laporan.

## Teknologi

| Bagian | Teknologi |
|---|---|
| Bahasa | PHP 8 (minimal 7.4), tanpa framework |
| Database | MySQL 8 (MySQLi, prepared statement) |
| Server | Apache lewat Laragon atau XAMPP |
| Tampilan | HTML, CSS buatan sendiri (`css/style.css`), JavaScript |
| Font | Inter dan Space Grotesk (Google Fonts) |
| Peta | Pratinjau Google Maps (iframe) |
| Data wilayah | API wilayah Indonesia dari emsifa (butuh internet) |

## Struktur Folder

```
lapor_jalan/
├── .env                  # konfigurasi dan akun awal (jangan dibagikan)
├── .env.example          # contoh .env tanpa kata sandi
├── .htaccess             # blokir akses ke .env dan file .sql
├── setup.php             # setup sekali jalan (hapus setelah sukses)
├── koneksi.php           # koneksi database (membaca .env)
├── database_baru.sql     # struktur tabel
├── index.php             # beranda
├── tentang.php  cara_melapor.php  kontak.php
├── login.php  register.php  logout.php
├── lupa_password.php  reset_password.php
├── dashboard.php  buat_laporan.php  laporan_saya.php
├── notifikasi.php  profil.php  ubah_password.php
├── admin/                # dashboard admin dan petugas
│   ├── index.php  laporan.php  detail.php
│   ├── status.php  pengguna.php  pengaturan.php
├── includes/             # fungsi.php, header.php, footer.php, env.php
├── css/style.css
└── uploads/              # foto bukti laporan
```

## Instalasi

### Prasyarat
- Laragon (atau XAMPP) dengan PHP 8 dan MySQL
- Koneksi internet, untuk font, data wilayah, dan peta

### Langkah

1. **Salin proyek.** Letakkan folder `lapor_jalan` di `D:\laragon\www\` (Laragon) atau `htdocs` (XAMPP).
2. **Atur `.env`.** File ini tersembunyi di Windows, jadi aktifkan *Hidden items* di Explorer. Sesuaikan isinya:
   ```env
   DB_HOST=localhost
   DB_USER=root
   DB_PASS=
   DB_NAME=lapor_jalan
   APP_BASE_URL=/lapor_jalan

   ADMIN_NAMA=Admin JalanKu
   ADMIN_EMAIL=admin@jalanku.com
   ADMIN_PASSWORD=ganti_dengan_sandi_anda
   ADMIN_HP=080000000000

   PETUGAS_NAMA=Petugas Dinas PU
   PETUGAS_EMAIL=petugas@jalanku.com
   PETUGAS_PASSWORD=ganti_dengan_sandi_anda
   PETUGAS_HP=081100000000
   ```
3. **Nyalakan server.** Klik **Start All** di Laragon.
4. **Jalankan setup.** Buka `http://localhost/lapor_jalan/setup.php` lalu klik **Jalankan setup**. Langkah ini membuat database, semua tabel, serta akun admin dan petugas dari `.env`.
5. **Hapus `setup.php`** setelah berhasil.
6. **Buka aplikasi** di `http://localhost/lapor_jalan/`.

> **Perhatian:** setup menghapus dan membuat ulang tabel dengan nama yang sama, sehingga data lama pada tabel tersebut hilang. Setup hanya bisa dijalankan dari localhost dan terkunci setelah sukses (`setup.lock`). Untuk mengulang, hapus `setup.lock`.

### Instalasi manual (tanpa `setup.php`)
Jalankan `database_baru.sql` di phpMyAdmin pada database yang sudah dipilih, lalu daftarkan akun lewat aplikasi. Untuk menjadikannya staf, ubah kolom `role` di tabel `user` menjadi `admin` atau `petugas`.

## Akun Bawaan

Akun dibuat dari nilai di `.env`. Contoh nilai awal pada berkas contoh:

| Peran | Email | Kata sandi |
|---|---|---|
| Admin Aplikasi | Email dari Adminnya | sesuai `ADMIN_PASSWORD` |
| Petugas Dinas PU | Email dari Petugasnya | sesuai `PETUGAS_PASSWORD` |

Ganti kata sandi bawaan sebelum aplikasi dipakai di luar komputer sendiri (menu **Ubah Password**).

## Struktur Database

| Tabel | Fungsi |
|---|---|
| `user` | Akun pengguna, staf, dan peran |
| `laporan` | Data laporan: deskripsi, wilayah, alamat jalan, lokasi Google Maps, foto, dan status |
| `riwayat_status` | Catatan setiap perubahan status oleh petugas |
| `notifikasi` | Notifikasi untuk pengguna |
| `reset_password` | Token reset password (disimpan sebagai hash, berlaku 1 jam) |
| `login_gagal` | Pencatatan percobaan login gagal untuk pembatasan |
| `pengaturan` | Teks Tentang Kami dan data kontak yang bisa diubah admin |

## Keamanan

- Kata sandi disimpan dengan hash bcrypt (`password_hash`)
- Seluruh query memakai prepared statement
- Seluruh keluaran HTML di-escape (`htmlspecialchars`)
- Login dibatasi: 5 kali gagal per email atau 20 kali per IP dalam 15 menit
- Session diperbarui setelah login (`session_regenerate_id`), dan setiap halaman dilindungi pengecekan peran
- Unggah foto dibatasi JPG, PNG, atau WEBP maksimal 2 MB, dicek dari isi file, dan diberi nama acak
- Eksekusi PHP di folder `uploads` diblokir
- Berkas `.env` dan `.sql` tidak dapat dibuka lewat browser

## Keterbatasan

- Fitur **lupa password** belum mengirim email. Tautan reset hanya ditampilkan di layar bila diakses dari localhost. Untuk penggunaan online, sambungkan pengiriman email (SMTP).
- Lokasi diisi dengan menempel tautan atau koordinat Google Maps. Memilih titik langsung di peta belum tersedia.
- Dropdown wilayah memerlukan internet. Jika API gagal, kolom berubah menjadi isian teks.
- Belum ada perlindungan CSRF dan batas waktu sesi otomatis.

## Tim Pengembang

| Nama | NPM | Peran |
|---|---|---|
| [Galang Gemilang] | [2507071010] | [Ketua] |
| [Rahmawati] | [2507071014] | [Anggota] |
| [Muhammad Abbas Marzuki] | [2507071022] | [Anggota] |
| [Shendi Adha Fillian] | [2507071018] | [Anggota] |
