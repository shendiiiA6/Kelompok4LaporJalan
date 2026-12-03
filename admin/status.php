<?php
require_once '../includes/fungsi.php';
wajib_petugas();   // status laporan hanya diubah oleh Petugas Dinas PU
$judul = 'Kelola Status Laporan';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = (int)$_POST['id'];
  if (ubah_status($koneksi, $id, $_POST['status'] ?? '', trim($_POST['catatan'] ?? ''))) pesan('Status laporan #' . $id . ' diperbarui. Pelapor mendapat notifikasi.');
  else pesan('Perubahan gagal disimpan.', 'err');
  header('Location: ' . $_SERVER['REQUEST_URI']);
  exit;
}
$fs = $_GET['status'] ?? '';
$data = cari_laporan($koneksi, '', $fs);
include '../includes/header.php';
?>
<h1>Kelola status laporan</h1>
<form class="filter" method="get">
  <label>Tampilkan<select name="status" onchange="this.form.submit()">
      <option value="">Semua status</option>
      <?php foreach (DAFTAR_STATUS as $v): ?><option value="<?= $v ?>" <?= $fs === $v ? 'selected' : '' ?>><?= e(nama_status($v)) ?></option><?php endforeach; ?>
    </select></label>
</form>
<?php if (!$data->num_rows): ?><div class="kartu kosong">Tidak ada laporan.</div><?php endif; ?>
<?php while ($r = $data->fetch_assoc()): ?>
  <div class="kartu detail" style="margin-bottom:16px">
    <div class="dua">
      <a href="<?= BASE_URL ?>/uploads/<?= e($r['foto_laporan']) ?>" target="_blank"><img src="<?= BASE_URL ?>/uploads/<?= e($r['foto_laporan']) ?>" alt="Foto laporan #<?= (int)$r['id_laporan'] ?>"></a>
      <div>
        <div class="baris"><?= label_status($r['status']) ?></div>
        <h2>#<?= (int)$r['id_laporan'] ?> <?= e($r['deskripsi_laporan']) ?></h2>
        <p><?= nl2br(e($r['deskripsi_kerusakan'])) ?></p>
        <p class="kecil"><?= e(alamat_lengkap($r)) ?><br><a href="<?= e(link_gmaps($r)) ?>" target="_blank" rel="noopener">Buka di Google Maps</a> · <a href="detail.php?id=<?= (int)$r['id_laporan'] ?>">Detail dan riwayat</a></p>
        <form method="post">
          <input type="hidden" name="id" value="<?= (int)$r['id_laporan'] ?>">
          <label>Status baru<select name="status"><?php foreach (DAFTAR_STATUS as $v): ?><option value="<?= $v ?>" <?= $v === $r['status'] ? 'selected' : '' ?>><?= e(nama_status($v)) ?></option><?php endforeach; ?></select></label>
          <label>Catatan untuk pelapor (opsional, misalnya alasan penolakan)<textarea class="kecilt" name="catatan" rows="2"></textarea></label>
          <button class="btn btn-kecil" type="submit">Simpan status</button>
        </form>
      </div>
    </div>
  </div>
<?php endwhile; ?>
<?php include '../includes/footer.php'; ?>