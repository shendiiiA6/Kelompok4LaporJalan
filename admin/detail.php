<?php
require_once '../includes/fungsi.php';
wajib_staf();
$judul = 'Detail Laporan';
$id = (int)($_GET['id'] ?? 0);
$q = $koneksi->prepare('SELECT * FROM laporan WHERE id_laporan=?');
$q->bind_param('i', $id);
$q->execute();
$r = $q->get_result()->fetch_assoc();
if (!$r) {
  pesan('Laporan tidak ditemukan.', 'err');
  pindah('admin/laporan.php');
}
include '../includes/header.php';
?>
<div class="judul-bar">
  <h1>Laporan #<?= (int)$r['id_laporan'] ?></h1><a class="btn btn-garis" href="laporan.php">Kembali</a>
</div>
<div class="kartu detail">
  <div class="dua">
    <a href="<?= BASE_URL ?>/uploads/<?= e($r['foto_laporan']) ?>" target="_blank"><img src="<?= BASE_URL ?>/uploads/<?= e($r['foto_laporan']) ?>" alt="Foto laporan"></a>
    <div>
      <div class="baris"><?= label_status($r['status']) ?></div>
      <h2><?= e($r['deskripsi_laporan']) ?></h2>
      <p><b>Deskripsi kerusakan</b><br><?= nl2br(e($r['deskripsi_kerusakan'])) ?></p>
      <p class="kecil">Pelapor: <?= e($r['nama_pelapor']) ?> · <?= e(date('d M Y', strtotime($r['tanggal_laporan']))) ?><br>
        Alamat: <?= e(alamat_lengkap($r)) ?><br><a href="<?= e(link_gmaps($r)) ?>" target="_blank" rel="noopener">Buka di Google Maps</a></p>
      <?php if ($_SESSION['user']['role'] === 'petugas'): ?><a class="btn btn-kecil" href="status.php?status=<?= e($r['status']) ?>">Kelola status</a><?php endif; ?>
    </div>
  </div>
  <iframe title="Lokasi laporan" src="<?= e(embed_gmaps($r)) ?>" style="width:100%;height:300px;border:2px solid var(--navy);border-radius:12px;margin-top:16px" loading="lazy"></iframe>
</div>
<h2 style="margin-top:22px">Riwayat status</h2>
<?php tampil_riwayat($koneksi, $id); ?>
<?php include '../includes/footer.php'; ?>