<?php
require_once 'includes/fungsi.php';
$judul = 'Cara Melapor';
include 'includes/header.php';
?>
<h1>Cara melapor</h1>
<ol class="langkah">
  <li><b>Daftar dan masuk</b>Buat akun gratis, lalu login.</li>
  <li><b>Buat laporan</b>Isi deskripsi laporan dan deskripsi kerusakan.</li>
  <li><b>Isi alamat dan lokasi</b>Pilih provinsi sampai kelurahan/desa, tulis alamat jalan, lalu tandai lokasi lewat Google Maps.</li>
  <li><b>Unggah foto bukti</b>Sertakan foto kerusakan yang jelas.</li>
  <li><b>Tunggu tindak lanjut petugas</b>Petugas Dinas PU memverifikasi, memproses, dan menyelesaikan laporan.</li>
  <li><b>Pantau statusnya</b>Lihat perkembangan di Laporan Saya dan terima notifikasi.</li>
</ol>
<div class="aksi"><a class="btn" href="<?= BASE_URL ?>/<?= empty($_SESSION['user']) ? 'register.php' : 'buat_laporan.php' ?>">Mulai melapor</a></div>
<?php include 'includes/footer.php'; ?>