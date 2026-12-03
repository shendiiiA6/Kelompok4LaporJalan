<?php
require_once 'includes/fungsi.php';
wajib_login();
$judul = 'Profil Saya';
$uid = $_SESSION['user']['id'];
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama = trim($_POST['nama']);
  $hp = trim($_POST['hp']);
  $al = trim($_POST['alamat']);
  if ($nama === '') $err = 'Nama wajib diisi.';
  elseif (!preg_match('/^[0-9]{8,15}$/', $hp)) $err = 'No. HP harus 8–15 angka.';
  else {
    $st = $koneksi->prepare('UPDATE user SET nama_pengguna=?, no_hp=?, alamat=? WHERE id_pengguna=?');
    $st->bind_param('sssi', $nama, $hp, $al, $uid);
    $st->execute();
    $_SESSION['user']['nama'] = $nama;
    pesan('Profil diperbarui.');
    pindah('profil.php');
  }
}
$q = $koneksi->prepare('SELECT * FROM user WHERE id_pengguna=?');
$q->bind_param('i', $uid);
$q->execute();
$p = $q->get_result()->fetch_assoc();
include 'includes/header.php';
?>
<div class="kartu sempit" style="margin-left:0">
  <h1>Profil saya</h1>
  <?php if ($err): ?><div class="alert a-err"><?= e($err) ?></div><?php endif; ?>
  <form method="post">
    <label>Email<input value="<?= e($p['email_pengguna']) ?>" disabled></label>
    <label>Nama lengkap<input name="nama" value="<?= e($p['nama_pengguna']) ?>" required></label>
    <label>No. HP<input name="hp" inputmode="numeric" value="<?= e($p['no_hp']) ?>" required></label>
    <label>Alamat<textarea name="alamat" rows="2"><?= e($p['alamat']) ?></textarea></label>
    <button class="btn" type="submit">Simpan perubahan</button>
  </form>
</div>
<?php include 'includes/footer.php'; ?>