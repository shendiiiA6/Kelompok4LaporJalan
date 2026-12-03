<?php
require_once '../includes/fungsi.php';
wajib_staf();
$petugas = $_SESSION['user']['role'] === 'petugas';
$judul = $petugas ? 'Dashboard Petugas' : 'Dashboard Admin';
$hit = array_fill_keys(DAFTAR_STATUS, 0);
foreach ($koneksi->query('SELECT status, COUNT(*) c FROM laporan GROUP BY status') as $h) $hit[$h['status']] = (int)$h['c'];
$total = array_sum($hit);
$user = (int)$koneksi->query("SELECT COUNT(*) c FROM user WHERE role='masyarakat'")->fetch_assoc()['c'];
$terbaru = $koneksi->query('SELECT * FROM laporan ORDER BY id_laporan DESC LIMIT 6');
include '../includes/header.php';
?>
<h1><?= e($judul) ?></h1>
<div class="cards">
  <a href="laporan.php">
    <div class="kartu"><b><?= $total ?></b>Total laporan</div>
  </a>
  <?php foreach (DAFTAR_STATUS as $s): ?><a href="laporan.php?status=<?= $s ?>">
      <div class="kartu"><b><?= $hit[$s] ?></b><?= e(nama_status($s)) ?></div>
    </a><?php endforeach; ?>
  <?php if (!$petugas): ?><a href="pengguna.php">
      <div class="kartu"><b><?= $user ?></b>Pengguna</div>
    </a><?php endif; ?>
</div>
<?php if ($petugas): ?><p>Ada <b><?= $hit['nunggu'] ?></b> laporan menunggu. <a class="btn btn-kecil" href="status.php">Kelola status laporan</a></p><?php endif; ?>
<h2>Laporan terbaru</h2>
<div class="tabel-box">
  <table>
    <thead>
      <tr>
        <th>Laporan</th>
        <th>Pelapor</th>
        <th>Lokasi</th>
        <th>Status</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$terbaru->num_rows): ?><tr>
          <td colspan="5" class="kosong">Belum ada laporan.</td>
        </tr><?php endif; ?>
      <?php while ($r = $terbaru->fetch_assoc()): ?>
        <tr>
          <td><b>#<?= (int)$r['id_laporan'] ?> <?= e($r['deskripsi_laporan']) ?></b></td>
          <td><?= e($r['nama_pelapor']) ?></td>
          <td><?= e($r['kelurahan_desa']) ?>, <?= e($r['kecamatan']) ?></td>
          <td><?= label_status($r['status']) ?></td>
          <td><a href="detail.php?id=<?= (int)$r['id_laporan'] ?>">Detail</a></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<p style="margin-top:16px"><a href="<?= BASE_URL ?>/ubah_password.php">Ubah password akun saya</a></p>
<?php include '../includes/footer.php'; ?>