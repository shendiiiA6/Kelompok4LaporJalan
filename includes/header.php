<?php
require_once __DIR__ . '/fungsi.php';
$u = $_SESSION['user'] ?? null;
$sn = $_SERVER['SCRIPT_NAME'];
function menu_item($href, $teks, $badge = 0)
{
  global $sn;
  $aktif = substr($sn, -strlen($href)) === $href ? 'aktif' : '';
  echo '<a class="' . $aktif . '" href="' . BASE_URL . '/' . $href . '">' . e($teks)
    . ($badge > 0 ? ' <span class="nb">' . (int)$badge . '</span>' : '') . '</a>';
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($judul ?? 'JalanKu') ?> | JalanKu</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>

<body>

  <header class="top">

    <?php
    $tujuan_logo = $u
      ? beranda($u['role'])
      : 'index.php';
    ?>

    <a class="logo" href="<?= BASE_URL ?>/<?= e($tujuan_logo) ?>">
      Jalan<span>Ku</span>
    </a>

    <?php if (!$u): ?>
      <!-- Navigasi hanya untuk pengunjung -->
      <nav>
        <a href="<?= BASE_URL ?>/index.php">Beranda</a>
        <a href="<?= BASE_URL ?>/tentang.php">Tentang Kami</a>
        <a href="<?= BASE_URL ?>/cara_melapor.php">Cara Melapor</a>
        <a href="<?= BASE_URL ?>/kontak.php">Kontak</a>
        <a href="<?= BASE_URL ?>/login.php">Login</a>
        <a href="<?= BASE_URL ?>/register.php" class="btn-kecil">Daftar</a>
      </nav>
    <?php endif; ?>

  </header>

  <?php if ($u): ?>
    <div class="app">
      <aside class="side">

        <div class="sapa">
          Halo, <b><?= e($u['nama']) ?></b><br>
          <span class="kecil">
            <?= ['admin' => 'Admin Aplikasi', 'petugas' => 'Petugas Dinas PU'][$u['role']] ?? 'Masyarakat' ?>
          </span>
        </div>

        <?php if ($u['role'] === 'admin'):
          menu_item('admin/index.php', 'Dashboard Admin');
          menu_item('admin/laporan.php', 'Data Laporan');
          menu_item('admin/pengguna.php', 'Data Pengguna');
          menu_item('admin/pengaturan.php', 'Pengaturan');

        elseif ($u['role'] === 'petugas'):
          $n = (int)$koneksi->query(
            "SELECT COUNT(*) c FROM laporan WHERE status='nunggu'"
          )->fetch_assoc()['c'];

          menu_item('admin/index.php', 'Dashboard Petugas');
          menu_item('admin/laporan.php', 'Data Laporan');
          menu_item('admin/status.php', 'Kelola Status Laporan', $n);

        else:
          menu_item('dashboard.php', 'Dashboard');
          menu_item('buat_laporan.php', 'Buat Laporan');
          menu_item('laporan_saya.php', 'Laporan Saya');
          menu_item('notifikasi.php', 'Notifikasi', jml_notif($koneksi, $u['id']));
          menu_item('profil.php', 'Profil Saya');
          menu_item('ubah_password.php', 'Ubah Password');

        endif; ?>

        <a class="keluar" href="<?= BASE_URL ?>/logout.php">Logout</a>

      </aside>
    <?php endif; ?>

    <main class="wrap">

      <main class="wrap">
        <?php if (!empty($_SESSION['pesan'])): [$t, $k2] = $_SESSION['pesan'];
          unset($_SESSION['pesan']); ?>
          <div class="alert a-<?= e($k2) ?>" role="status"><?= e($t) ?></div>
        <?php endif; ?>