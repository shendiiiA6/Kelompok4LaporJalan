<?php
require_once '../includes/fungsi.php';
wajib_admin();
$judul = 'Data Pengguna';
$saya = (int)$_SESSION['user']['id'];
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    if ($aksi === 'tambah') {
        $n = trim($_POST['nama']);
        $em = trim($_POST['email']);
        $hp = trim($_POST['hp']);
        $ro = $_POST['role'] ?? '';
        if ($n === '' || !filter_var($em, FILTER_VALIDATE_EMAIL) || !preg_match('/^[0-9]{8,15}$/', $hp) || strlen($_POST['password']) < 6 || !in_array($ro, ['admin', 'petugas'], true)) pesan('Data akun staf tidak valid (email, HP 8–15 angka, sandi min. 6).', 'err');
        else {
            $c = $koneksi->prepare('SELECT 1 FROM user WHERE email_pengguna=?');
            $c->bind_param('s', $em);
            $c->execute();
            if ($c->get_result()->num_rows) pesan('Email sudah terdaftar.', 'err');
            else {
                $h = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $al = '-';
                $s = $koneksi->prepare('INSERT INTO user (nama_pengguna,email_pengguna,password,no_hp,alamat,role) VALUES (?,?,?,?,?,?)');
                $s->bind_param('ssssss', $n, $em, $h, $hp, $al, $ro);
                $s->execute();
                pesan('Akun staf ditambahkan.');
            }
        }
    } elseif ($id === $saya) pesan('Anda tidak bisa mengubah atau menghapus akun sendiri di sini.', 'err');
    elseif ($aksi === 'role' && in_array($_POST['role'], ['masyarakat', 'admin', 'petugas'], true)) {
        $s = $koneksi->prepare('UPDATE user SET role=? WHERE id_pengguna=?');
        $s->bind_param('si', $_POST['role'], $id);
        $s->execute();
        pesan('Peran pengguna diperbarui.');
    } elseif ($aksi === 'hapus') {
        $c = $koneksi->prepare('SELECT COUNT(*) c FROM laporan WHERE id_user=?');
        $c->bind_param('i', $id);
        $c->execute();
        if ($c->get_result()->fetch_assoc()['c'] > 0) pesan('Pengguna punya laporan, tidak bisa dihapus.', 'err');
        else {
            foreach (['notifikasi' => 'id_user', 'user' => 'id_pengguna'] as $t => $col) {
                $d = $koneksi->prepare("DELETE FROM $t WHERE $col=?");
                $d->bind_param('i', $id);
                $d->execute();
            }
            pesan('Pengguna dihapus.');
        }
    }
    header('Location: pengguna.php');
    exit;
}
$data = $koneksi->query('SELECT u.*, (SELECT COUNT(*) FROM laporan l WHERE l.id_user=u.id_pengguna) jml FROM user u ORDER BY u.id_pengguna');
include '../includes/header.php';
?>
<h1>Data pengguna</h1>
<form method="post" class="kartu" style="margin-bottom:18px"><input type="hidden" name="aksi" value="tambah">
    <b>Tambah akun staf</b>
    <div class="filter" style="margin-top:10px">
        <label>Nama<input name="nama" required></label><label>Email<input type="email" name="email" required></label>
        <label>No. HP<input name="hp" inputmode="numeric" required></label><label>Kata sandi<input type="password" name="password" minlength="6" required></label>
        <label>Peran<select name="role">
                <option value="petugas">Petugas Dinas PU</option>
                <option value="admin">Admin Aplikasi</option>
            </select></label>
        <button class="btn btn-kecil" type="submit">Tambah</button>
    </div>
</form>
<div class="tabel-box">
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>No. HP</th>
                <th>Laporan</th>
                <th>Peran</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($r = $data->fetch_assoc()): $diri = (int)$r['id_pengguna'] === $saya; ?>
                <tr>
                    <td><b><?= e($r['nama_pengguna']) ?></b><?= $diri ? ' <span class="kecil">(Anda)</span>' : '' ?></td>
                    <td><?= e($r['email_pengguna']) ?></td>
                    <td><?= e($r['no_hp']) ?></td>
                    <td><?= (int)$r['jml'] ?></td>
                    <td><?= e($r['role']) ?></td>
                    <td><?php if (!$diri): ?>
                            <form method="post" class="inline"><input type="hidden" name="aksi" value="role"><input type="hidden" name="id" value="<?= (int)$r['id_pengguna'] ?>">
                                <select name="role" aria-label="Peran"><?php foreach (['masyarakat', 'petugas', 'admin'] as $ro): ?><option value="<?= $ro ?>" <?= $r['role'] === $ro ? 'selected' : '' ?>><?= $ro ?></option><?php endforeach; ?></select>
                                <button class="btn btn-kecil" type="submit">Simpan</button>
                            </form>
                            <form method="post" class="inline" onsubmit="return confirm('Hapus pengguna ini?')"><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= (int)$r['id_pengguna'] ?>">
                                <button class="btn btn-kecil btn-bahaya" type="submit">Hapus</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php include '../includes/footer.php'; ?>