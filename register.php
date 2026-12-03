<?php
require_once 'includes/fungsi.php';
$judul = 'Daftar';
$err = [];
$f = ['nama' => '', 'email' => '', 'hp' => '', 'alamat' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $f = ['nama' => trim($_POST['nama']), 'email' => trim($_POST['email']), 'hp' => trim($_POST['hp']), 'alamat' => trim($_POST['alamat'])];
  $pass = $_POST['password'];
  if ($f['nama'] === '') $err[] = 'Nama wajib diisi.';
  if (!filter_var($f['email'], FILTER_VALIDATE_EMAIL)) $err[] = 'Format email tidak valid.';
  if (!preg_match('/^[0-9]{8,15}$/', $f['hp'])) $err[] = 'No. HP harus 8–15 angka.';
  if (strlen($pass) < 6) $err[] = 'Kata sandi minimal 6 karakter.';
  if (!$err) {
    $cek = $koneksi->prepare('SELECT 1 FROM user WHERE email_pengguna=?');
    $cek->bind_param('s', $f['email']);
    $cek->execute();
    if ($cek->get_result()->num_rows) $err[] = 'Email sudah terdaftar. Silakan masuk.';
  }
  if (!$err) {
    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $st = $koneksi->prepare("INSERT INTO user (nama_pengguna,email_pengguna,password,no_hp,alamat,role) VALUES (?,?,?,?,?,'masyarakat')");
    $st->bind_param('sssss', $f['nama'], $f['email'], $hash, $f['hp'], $f['alamat']);
    $st->execute();
    pesan('Akun berhasil dibuat. Silakan masuk.');
    pindah('login.php');
  }
}
include 'includes/header.php';
?>
<div class="kartu sempit">
  <h1>Buat akun</h1>
  <?php foreach ($err as $x): ?><div class="alert a-err"><?= e($x) ?></div><?php endforeach; ?>
  <form method="post">
    <label>Nama lengkap<input name="nama" value="<?= e($f['nama']) ?>" required></label>
    <label>Email<input type="email" name="email" value="<?= e($f['email']) ?>" required></label>
    <label>No. HP<input name="hp" inputmode="numeric" value="<?= e($f['hp']) ?>" placeholder="08123456789" required></label>
    <label>Alamat<textarea name="alamat" rows="2" required><?= e($f['alamat']) ?></textarea></label>
    <label>Kata sandi<input type="password" name="password" minlength="6" required></label>
    <button class="btn" type="submit">Daftar</button>
  </form>
  <p class="kecil">Sudah punya akun? <a href="<?= BASE_URL ?>/login.php">Masuk</a></p>
</div>
<?php include 'includes/footer.php'; ?>