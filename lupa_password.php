<?php
require_once 'includes/fungsi.php';
$judul = 'Lupa Password';
$info = '';
$link = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email']);
  $st = $koneksi->prepare('SELECT 1 FROM user WHERE email_pengguna=?');
  $st->bind_param('s', $email);
  $st->execute();
  if ($st->get_result()->num_rows) {
    $token = bin2hex(random_bytes(32));
    $hash = hash('sha256', $token);
    $d = $koneksi->prepare('DELETE FROM reset_password WHERE email=?');
    $d->bind_param('s', $email);
    $d->execute();
    $i = $koneksi->prepare('INSERT INTO reset_password (email,token_hash,kedaluwarsa) VALUES (?,?,NOW() + INTERVAL 1 HOUR)');
    $i->bind_param('ss', $email, $hash);
    $i->execute();
    if (in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) $link = BASE_URL . '/reset_password.php?token=' . $token;
  }
  $info = 'Jika email terdaftar, tautan reset password akan dikirim. Tautan berlaku 1jam';
}
include 'includes/header.php';
?>
<div class="kartu sempit">
  <h1>Lupa password</h1>
  <?php if ($info): ?><div class="alert a-ok"><?= e($info) ?></div><?php endif; ?>
  <?php if ($link): ?><div class="alert a-ok">Mode lokal (belum ada pengiriman email): <a href="<?= e($link) ?>">klik di sini untuk reset password</a>.</div><?php endif; ?>
  <form method="post">
    <label>Email terdaftar<input type="email" name="email" required autofocus></label>
    <button class="btn" type="submit">Kirim tautan reset</button>
  </form>
  <p class="kecil"><a href="<?= BASE_URL ?>/login.php">Kembali ke login</a></p>
</div>
<?php include 'includes/footer.php'; ?>