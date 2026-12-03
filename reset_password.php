<?php
require_once 'includes/fungsi.php';
$judul = 'Reset Password';
$err = '';
$token = $_GET['token'] ?? $_POST['token'] ?? '';
$st = $koneksi->prepare('SELECT email FROM reset_password WHERE token_hash=? AND kedaluwarsa>NOW()');
$h = hash('sha256', $token);
$st->bind_param('s', $h);
$st->execute();
$row = $st->get_result()->fetch_assoc();
if ($row && $_SERVER['REQUEST_METHOD'] === 'POST') {
  if (strlen($_POST['password']) < 6) $err = 'Kata sandi minimal 6 karakter.';
  elseif ($_POST['password'] !== $_POST['ulang']) $err = 'Konfirmasi kata sandi tidak sama.';
  else {
    $hp = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $u = $koneksi->prepare('UPDATE user SET password=? WHERE email_pengguna=?');
    $u->bind_param('ss', $hp, $row['email']);
    $u->execute();
    foreach (['reset_password', 'login_gagal'] as $t) {
      $d = $koneksi->prepare("DELETE FROM $t WHERE email=?");
      $d->bind_param('s', $row['email']);
      $d->execute();
    }
    pesan('Kata sandi berhasil diubah. Silakan masuk.');
    pindah('login.php');
  }
}
include 'includes/header.php';
?>
<div class="kartu sempit">
  <h1>Reset password</h1>
  <?php if (!$row): ?>
    <div class="alert a-err">Tautan tidak valid atau sudah kedaluwarsa.</div>
    <a href="<?= BASE_URL ?>/lupa_password.php">Minta tautan baru</a>
  <?php else: ?>
    <?php if ($err): ?><div class="alert a-err"><?= e($err) ?></div><?php endif; ?>
    <form method="post">
      <input type="hidden" name="token" value="<?= e($token) ?>">
      <label>Kata sandi baru<input type="password" name="password" minlength="6" required></label>
      <label>Ulangi kata sandi<input type="password" name="ulang" minlength="6" required></label>
      <button class="btn" type="submit">Simpan</button>
    </form>
  <?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>