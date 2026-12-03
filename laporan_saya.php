<?php
require_once 'includes/fungsi.php';
wajib_masyarakat();
$judul = 'Laporan Saya';
$uid = $_SESSION['user']['id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'batal') {
  $id = (int)$_POST['id'];
  $c = $koneksi->prepare("SELECT 1 FROM laporan WHERE id_laporan=? AND id_user=? AND status='nunggu'");
  $c->bind_param('ii', $id, $uid);
  $c->execute();
  if ($c->get_result()->num_rows) {
    hapus_laporan($koneksi, $id);
    pesan('Laporan dibatalkan.');
  } else pesan('Laporan yang sudah diproses tidak bisa dibatalkan.', 'err');
  pindah('laporan_saya.php');
}
$st = $koneksi->prepare('SELECT * FROM laporan WHERE id_user=? ORDER BY id_laporan DESC');
$st->bind_param('i', $uid);
$st->execute();
$data = $st->get_result();
$langkah = ['nunggu' => 'Menunggu', 'verifikasi' => 'Diverifikasi', 'proses' => 'Diproses', 'selesai' => 'Selesai'];
include 'includes/header.php';
?>
<div class="judul-bar">
  <h1>Laporan saya</h1><a class="btn" href="<?= BASE_URL ?>/buat_laporan.php">Buat laporan baru</a>
</div>
<?php if (!$data->num_rows): ?><div class="kartu kosong">Belum ada laporan.</div><?php endif; ?>
<?php while ($r = $data->fetch_assoc()): $posisi = array_search($r['status'], array_keys($langkah), true); ?>
  <div class="kartu detail" style="margin-bottom:16px">
    <div class="dua">
      <a href="<?= BASE_URL ?>/uploads/<?= e($r['foto_laporan']) ?>" target="_blank"><img src="<?= BASE_URL ?>/uploads/<?= e($r['foto_laporan']) ?>" alt="Foto <?= e($r['deskripsi_laporan']) ?>"></a>
      <div>
        <div class="baris"><?= label_status($r['status']) ?></div>
        <h2>#<?= (int)$r['id_laporan'] ?> <?= e($r['deskripsi_laporan']) ?></h2>
        <p><?= nl2br(e($r['deskripsi_kerusakan'])) ?></p>
        <p class="kecil"><?= e(alamat_lengkap($r)) ?><br><a href="<?= e(link_gmaps($r)) ?>" target="_blank" rel="noopener">Lihat di Google Maps</a> · Dilaporkan <?= e(date('d M Y', strtotime($r['tanggal_laporan']))) ?></p>
        <?php if ($r['status'] === 'tolak'): ?><div class="alert a-err">Laporan ditolak. Lihat catatan petugas di bawah.</div>
        <?php else: $i = 0; ?><ol class="step"><?php foreach ($langkah as $nama): ?><li class="<?= $i < $posisi ? 'done' : ($i === $posisi ? 'now' : '') ?>"><?= e($nama) ?></li><?php $i++;
                                                                                                                                                                                endforeach; ?></ol><?php endif; ?>
        <?php tampil_riwayat($koneksi, $r['id_laporan']); ?>
        <?php if ($r['status'] === 'nunggu'): ?>
          <form method="post" onsubmit="return confirm('Batalkan laporan ini?')">
            <input type="hidden" name="aksi" value="batal"><input type="hidden" name="id" value="<?= (int)$r['id_laporan'] ?>">
            <button class="btn btn-kecil btn-bahaya" type="submit">Batalkan laporan</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
<?php endwhile; ?>
<?php include 'includes/footer.php'; ?>