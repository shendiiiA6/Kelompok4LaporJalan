<?php
require_once 'includes/fungsi.php';
wajib_masyarakat();
$judul = 'Dashboard';
$uid = $_SESSION['user']['id'];
$hit = array_fill_keys(DAFTAR_STATUS, 0);
$st = $koneksi->prepare('SELECT status, COUNT(*) c FROM laporan WHERE id_user=? GROUP BY status');
$st->bind_param('i', $uid);
$st->execute();
foreach ($st->get_result() as $h) $hit[$h['status']] = (int)$h['c'];
$t = $koneksi->prepare('SELECT * FROM laporan WHERE id_user=? ORDER BY id_laporan DESC LIMIT 5');
$t->bind_param('i', $uid);
$t->execute();
$terbaru = $t->get_result();
include 'includes/header.php';
?>
<div class="judul-bar">
  <h1>Dashboard</h1><a class="btn" href="<?= BASE_URL ?>/buat_laporan.php">Buat laporan baru</a>
</div>
<div class="cards">
  <div class="kartu"><b><?= array_sum($hit) ?></b>Total laporan</div>
  <?php foreach (DAFTAR_STATUS as $s): ?><div class="kartu"><b><?= $hit[$s] ?></b><?= e(nama_status($s)) ?></div><?php endforeach; ?>
  <a href="<?= BASE_URL ?>/notifikasi.php">
    <div class="kartu"><b><?= jml_notif($koneksi, $uid) ?></b>Notifikasi baru</div>
  </a>
</div>
<h2>Laporan terbaru</h2>
<div class="tabel-box">
  <table>
    <thead>
      <tr>
        <th>Laporan</th>
        <th>Lokasi</th>
        <th>Tanggal</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$terbaru->num_rows): ?><tr>
          <td colspan="4" class="kosong">Belum ada laporan. <a href="<?= BASE_URL ?>/buat_laporan.php">Buat laporan pertama Anda.</a></td>
        </tr><?php endif; ?>
      <?php while ($r = $terbaru->fetch_assoc()): ?>
        <tr>
          <td><b><?= e($r['deskripsi_laporan']) ?></b></td>
          <td><?= e($r['kelurahan_desa']) ?>, <?= e($r['kecamatan']) ?></td>
          <td><?= e(date('d M Y', strtotime($r['tanggal_laporan']))) ?></td>
          <td><?= label_status($r['status']) ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<p><a href="<?= BASE_URL ?>/laporan_saya.php">Lihat semua laporan saya</a></p>
<?php include 'includes/footer.php'; ?>