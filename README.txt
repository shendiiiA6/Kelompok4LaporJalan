CARA MENJALANKAN (Laragon / XAMPP)
1. Taruh folder "lapor_jalan" di D:\laragon\www\ (atau htdocs). Hapus folder lama dulu agar tidak tercampur.
2. phpMyAdmin > tab SQL > tempel seluruh isi database_baru.sql > Kirim.
   (File ini MENGHAPUS tabel lama dan membuat semua tabel baru. Hanya perlu file ini.)
3. Cek koneksi.php (host, user, password, BASE_URL).
4. Buka http://localhost/lapor_jalan/
AKUN BAWAAN (ganti setelah login)
- Admin aplikasi : admin@jalanku.com   / Admin#2026
- Petugas PU     : petugas@jalanku.com / Petugas#2026
CATATAN
- Dropdown provinsi-kelurahan memakai API wilayah Indonesia (butuh internet). Jika gagal, otomatis berubah jadi isian teks.
- Lupa password: tautan reset hanya tampil di layar jika diakses dari localhost.
