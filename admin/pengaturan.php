<?php
require_once '../includes/fungsi.php';
wajib_admin();
$judul = 'Pengaturan';
$kolom = ['nama_situs' => 'Nama situs', 'tentang' => 'Tentang kami', 'kontak_email' => 'Email kontak', 'kontak_telp' => 'Telepon', 'kontak_alamat' => 'Alamat', 'jam_layanan' => 'Jam layanan'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $s = $koneksi->prepare('INSERT INTO pengaturan (kunci,nilai) VALUES (?,?) ON DUPLICATE KEY UPDATE nilai=VALUES(nilai)');
  foreach ($kolom as $k => $_) {
    $v = trim($_POST[$k] ?? '');
    $s->bind_param('ss', $k, $v);
    $s->execute();
  }
  pesan('Pengaturan disimpan.');
  header('Location: pengaturan.php');
  exit;
}
$p = pengaturan($koneksi);
include '../includes/header.php';
?>
<h1>Pengaturan</h1>
<form method="post" class="kartu">
  <?php foreach ($kolom as $k => $label): ?>
    <label><?= e($label) ?>
      <?php if ($k === 'tentang' || $k === 'kontak_alamat'): ?><textarea name="<?= $k ?>" rows="3"><?= e($p[$k] ?? '') ?></textarea>
      <?php else: ?><input name="<?= $k ?>" value="<?= e($p[$k] ?? '') ?>"><?php endif; ?></label>
  <?php endforeach; ?>
  <button class="btn" type="submit">Simpan pengaturan</button>
</form>
<p><a href="<?= BASE_URL ?>/ubah_password.php">Ubah password akun saya</a></p>
<?php include '../includes/footer.php'; ?>