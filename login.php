<?php
require_once 'includes/fungsi.php';
$judul = 'Masuk';
$err = '';
const MAKS_EMAIL = 5;    // maksimal gagal per email
const MAKS_IP    = 20;   // maksimal gagal per alamat IP
const JENDELA    = 15;   // menit

function hitung_gagal($koneksi, $kolom, $nilai)
{
    $st = $koneksi->prepare("SELECT COUNT(*) c, TIMESTAMPDIFF(SECOND, MIN(waktu), NOW()) umur FROM login_gagal WHERE $kolom=? AND waktu > NOW() - INTERVAL " . JENDELA . " MINUTE");
    $st->bind_param('s', $nilai);
    $st->execute();
    return $st->get_result()->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $g_email = hitung_gagal($koneksi, 'email', $email);
    $g_ip = hitung_gagal($koneksi, 'ip', $ip);

    if ($g_email['c'] >= MAKS_EMAIL || $g_ip['c'] >= MAKS_IP) {
        $umur = $g_email['c'] >= MAKS_EMAIL ? $g_email['umur'] : $g_ip['umur'];
        $sisa = max(1, (int)ceil((JENDELA * 60 - $umur) / 60));
        $err = "Terlalu banyak percobaan gagal. Coba lagi sekitar $sisa menit.";
    } else {
        $st = $koneksi->prepare('SELECT * FROM user WHERE email_pengguna=?');
        $st->bind_param('s', $email);
        $st->execute();
        $row = $st->get_result()->fetch_assoc();
        if ($row && password_verify($_POST['password'], $row['password'])) {
            $h = $koneksi->prepare('DELETE FROM login_gagal WHERE email=?');
            $h->bind_param('s', $email);
            $h->execute();
            session_regenerate_id(true);
            $_SESSION['user'] = ['id' => $row['id_pengguna'], 'nama' => $row['nama_pengguna'], 'role' => $row['role']];
            pindah(beranda($row['role']));
        }
        $i = $koneksi->prepare('INSERT INTO login_gagal (email, ip, waktu) VALUES (?,?,NOW())');
        $e2 = substr($email, 0, 50);
        $i->bind_param('ss', $e2, $ip);
        $i->execute();
        $sisa_coba = MAKS_EMAIL - ($g_email['c'] + 1);
        $err = 'Email atau kata sandi salah.' . ($sisa_coba > 0 ? " Sisa percobaan: $sisa_coba." : ' Akses dikunci sementara.');
    }
}
include 'includes/header.php';
?>
<div class="kartu sempit">
    <h1>Masuk</h1>
    <?php if ($err): ?><div class="alert a-err"><?= e($err) ?></div><?php endif; ?>
    <form method="post">
        <label>Email<input type="email" name="email" required autofocus></label>
        <label>Kata sandi<input type="password" name="password" required></label>
        <button class="btn" type="submit">Masuk</button>
    </form>
    <p class="kecil"><a href="<?= BASE_URL ?>/lupa_password.php">Lupa password?</a></p>
    <p class="kecil">Belum punya akun? <a href="<?= BASE_URL ?>/register.php">Daftar</a></p>
</div>
<?php include 'includes/footer.php'; ?>