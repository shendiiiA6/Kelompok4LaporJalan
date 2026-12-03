<?php
require_once 'includes/fungsi.php';
$judul = 'Tentang Kami';
$p = pengaturan($koneksi);
include 'includes/header.php';
?>
<h1>Tentang kami</h1>
<div class="kartu">
  <p><?= nl2br(e($p['tentang'] ?? '')) ?></p>
</div>
<div class="cards" style="margin-top:18px">
  <div class="kartu"><b>Cepat</b>Lapor dengan foto dan lokasi GPS.</div>
  <div class="kartu"><b>Transparan</b>Status laporan dapat dipantau.</div>
  <div class="kartu"><b>Terpetakan</b>Sebaran kerusakan tampil di peta.</div>
</div>
<?php include 'includes/footer.php'; ?>