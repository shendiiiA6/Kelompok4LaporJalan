<?php
require_once '../includes/fungsi.php';
wajib_staf();
$admin = $_SESSION['user']['role'] === 'admin';
$judul = 'Data Laporan';
if ($admin && $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'hapus') {
  hapus_laporan($koneksi, (int)$_POST['id']);
  pesan('Laporan dihapus.');
  header('Location: ' . $_SERVER['REQUEST_URI']);
  exit;
}
$q = trim($_GET['q'] ?? '');
$fs = $_GET['status'] ?? '';
$data = cari_laporan($koneksi, $q, $fs);
include '../includes/header.php';
?>
<h1>Data laporan</h1>
<form class="filter" method="get">
  <label>Cari<input name="q" value="<?= e($q) ?>" placeholder="Deskripsi, alamat, wilayah, pelapor"></label>
  <label>Status<select name="status">
      <option value="">Semua</option>
      <?php foreach (DAFTAR_STATUS as $v): ?><option value="<?= $v ?>" <?= $fs === $v ? 'selected' : '' ?>><?= e(nama_status($v)) ?></option><?php endforeach; ?>
    </select></label>
  <button class="btn btn-kecil" type="submit">Terapkan</button>
</form>
<div class="tabel-box">
  <table>
    <thead>
      <tr>
        <th>Foto</th>
        <th>Laporan</th>
        <th>Lokasi</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$data->num_rows): ?><tr>
          <td colspan="5" class="kosong">Tidak ada laporan.</td>
        </tr><?php endif; ?>
      <?php while ($r = $data->fetch_assoc()): ?>
        <tr>
          <td><img class="thumb" src="<?= BASE_URL ?>/uploads/<?= e($r['foto_laporan']) ?>" alt="Foto laporan #<?= (int)$r['id_laporan'] ?>"></td>
          <td><b>#<?= (int)$r['id_laporan'] ?> <?= e($r['deskripsi_laporan']) ?></b><br><span class="kecil">oleh <?= e($r['nama_pelapor']) ?>, <?= e(date('d M Y', strtotime($r['tanggal_laporan']))) ?></span></td>
          <td><?= e($r['kelurahan_desa']) ?>, <?= e($r['kecamatan']) ?><br><span class="kecil"><?= e($r['kabupaten_kota']) ?>, <?= e($r['provinsi']) ?></span><br><a href="<?= e(link_gmaps($r)) ?>" target="_blank" rel="noopener">Google Maps</a></td>
          <td><?= label_status($r['status']) ?></td>
          <td><a class="btn btn-kecil btn-garis" href="detail.php?id=<?= (int)$r['id_laporan'] ?>">Detail</a>
            <?php if ($admin): ?><form method="post" class="inline" style="margin-top:8px" onsubmit="return confirm('Hapus laporan ini?')">
                <input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= (int)$r['id_laporan'] ?>">
                <button class="btn btn-kecil btn-bahaya" type="submit">Hapus</button>
              </form><?php endif; ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php include '../includes/footer.php'; ?>