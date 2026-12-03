<?php
require_once 'includes/fungsi.php';
wajib_login();
$judul = 'Ubah Password';
$uid = $_SESSION['user']['id'];
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $q = $koneksi->prepare('SELECT password FROM user WHERE id_pengguna=?');
  $q->bind_param('i', $uid);
  $q->execute();
  $hash = $q->get_result()->fetch_assoc()['password'];
  if (!password_verify($_POST['lama'], $hash)) $err = 'Kata sandi lama salah.';
  elseif (strlen($_POST['baru']) < 6) $err = 'Kata sandi baru minimal 6 karakter.';
  elseif ($_POST['baru'] !== $_POST['ulang']) $err = 'Konfirmasi kata sandi tidak sama.';
  else {
    $h = password_hash($_POST['baru'], PASSWORD_DEFAULT);
    $u = $koneksi->prepare('UPDATE user SET password=? WHERE id_pengguna=?');
    $u->bind_param('si', $h, $uid);
    $u->execute();
    pesan('Kata sandi berhasil diubah.');
    pindah(beranda($_SESSION['user']['role']));
  }
}
include 'includes/header.php';
?>
<div class="kartu sempit" style="margin-left:0">
  <h1>Ubah password</h1>
  <?php if ($err): ?><div class="alert a-err"><?= e($err) ?></div><?php endif; ?>
  <form method="post">
    <label>Kata sandi lama<input type="password" name="lama" required></label>
    <label>Kata sandi baru<input type="password" name="baru" minlength="6" required></label>
    <label>Ulangi kata sandi baru<input type="password" name="ulang" minlength="6" required></label>
    <button class="btn" type="submit">Simpan</button>
  </form>
</div>
<?php include 'includes/footer.php'; ?>