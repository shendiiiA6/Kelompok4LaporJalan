<?php
require_once 'includes/fungsi.php';
wajib_masyarakat();
$judul = 'Notifikasi';
$uid = $_SESSION['user']['id'];
$st = $koneksi->prepare('SELECT * FROM notifikasi WHERE id_user=? ORDER BY id_notif DESC LIMIT 50');
$st->bind_param('i', $uid);
$st->execute();
$data = $st->get_result()->fetch_all(MYSQLI_ASSOC);
$u = $koneksi->prepare('UPDATE notifikasi SET dibaca=1 WHERE id_user=?');
$u->bind_param('i', $uid);
$u->execute();
include 'includes/header.php';
?>
<h1>Notifikasi</h1>
<div class="kartu" style="padding:0;overflow:hidden">
  <?php if (!$data): ?><div class="notif kosong">Belum ada notifikasi.</div><?php endif; ?>
  <?php foreach ($data as $n): ?>
    <div class="notif <?= $n['dibaca'] ? '' : 'baru' ?>"><?= e($n['pesan']) ?><br><span class="kecil"><?= e(date('d M Y H:i', strtotime($n['tanggal']))) ?></span></div>
  <?php endforeach; ?>
</div>
<?php include 'includes/footer.php'; ?>