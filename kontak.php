<?php
require_once 'includes/fungsi.php';
$judul = 'Kontak'; $p = pengaturan($koneksi);
include 'includes/header.php';
?>
<h1>Kontak</h1>
<div class="kartu">
  <p><b>Email</b><br><?= e($p['kontak_email'] ?? '-') ?></p>
  <p><b>Telepon</b><br><?= e($p['kontak_telp'] ?? '-') ?></p>
  <p><b>Alamat</b><br><?= nl2br(e($p['kontak_alamat'] ?? '-')) ?></p>
  <p><b>Jam layanan</b><br><?= e($p['jam_layanan'] ?? '-') ?></p>
</div>
<?php include 'includes/footer.php'; ?>
