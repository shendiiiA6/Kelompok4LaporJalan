<?php
require_once 'includes/fungsi.php';
require_once 'includes/fungsi.php';


//langsung menuju dashboard sesuai role
if (!empty($_SESSION['user'])) {
  pindah(beranda($_SESSION['user']['role']));
}
$judul = 'Beranda';
$s = $koneksi->query("SELECT COUNT(*) total, COALESCE(SUM(status='selesai'),0) selesai, COALESCE(SUM(status='proses'),0) proses FROM laporan")->fetch_assoc();
include 'includes/header.php';
$u = $_SESSION['user'] ?? null;
?>
<section class="hero">
  <h1>Lihat jalan rusak?<br>Laporkan dalam satu menit.</h1>
  <p>Isi alamat, tandai lokasi di Google Maps, unggah foto, lalu pantau sampai jalan diperbaiki oleh Dinas PU.</p>
  <div class="aksi">
    <?php if ($u): ?>
      <a class="btn" href="<?= BASE_URL ?>/<?= $u['role'] === 'masyarakat' ? 'buat_laporan.php' : beranda($u['role']) ?>"><?= $u['role'] === 'masyarakat' ? 'Buat laporan' : 'Buka dashboard' ?></a>
    <?php else: ?>
      <a class="btn" href="<?= BASE_URL ?>/register.php">Daftar dan lapor</a>
      <a class="btn btn-garis" href="<?= BASE_URL ?>/login.php">Saya sudah punya akun</a>
    <?php endif; ?>
    <a class="btn btn-garis" href="<?= BASE_URL ?>/cara_melapor.php">Cara melapor</a>
  </div>
</section>
<div class="cards">
  <div class="kartu"><b><?= (int)$s['total'] ?></b>Laporan masuk</div>
  <div class="kartu"><b><?= (int)$s['proses'] ?></b>Sedang diproses</div>
  <div class="kartu"><b><?= (int)$s['selesai'] ?></b>Sudah selesai</div>
</div>
<?php include 'includes/footer.php'; ?>
