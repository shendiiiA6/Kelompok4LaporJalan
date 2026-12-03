<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../koneksi.php';

const DAFTAR_STATUS = ['nunggu', 'verifikasi', 'proses', 'selesai', 'tolak'];

function e($s)
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}
function pindah($url)
{
    header('Location: ' . BASE_URL . '/' . $url);
    exit;
}
function pesan($teks, $tipe = 'ok')
{
    $_SESSION['pesan'] = [$teks, $tipe];
}
function beranda($role)
{
    return in_array($role, ['admin', 'petugas'], true) ? 'admin/index.php' : 'dashboard.php';
}
function wajib_login()
{
    if (empty($_SESSION['user'])) pindah('login.php');
}
function wajib_peran($boleh)
{
    wajib_login();
    if (!in_array($_SESSION['user']['role'], $boleh, true)) pindah(beranda($_SESSION['user']['role']));
}
function wajib_admin()
{
    wajib_peran(['admin']);
}
function wajib_petugas()
{
    wajib_peran(['petugas']);
}
function wajib_staf()
{
    wajib_peran(['admin', 'petugas']);
}
function wajib_masyarakat()
{
    wajib_peran(['masyarakat']);
}

function nama_status($s)
{
    $m = ['nunggu' => 'Menunggu', 'verifikasi' => 'Diverifikasi', 'proses' => 'Diproses', 'selesai' => 'Selesai', 'tolak' => 'Ditolak'];
    return $m[$s] ?? $s;
}
function label_status($s)
{
    return '<span class="badge b-' . e($s) . '">' . e(nama_status($s)) . '</span>';
}

function koordinat_gmaps($v)
{
    $pola = ['/@(-?\d+\.\d+),(-?\d+\.\d+)/', '/[?&](?:q|query|ll)=(-?\d+\.\d+)(?:,|%2C)(-?\d+\.\d+)/i', '/!3d(-?\d+\.\d+)!4d(-?\d+\.\d+)/', '/^\s*(-?\d+\.\d+)\s*,\s*(-?\d+\.\d+)\s*$/'];
    foreach ($pola as $p) if (preg_match($p, $v, $m)) return [(float)$m[1], (float)$m[2]];
    return null;
}
function gmaps_valid($v)
{
    if (koordinat_gmaps($v) && !preg_match('#^https?://#i', $v)) return true;
    return (bool)preg_match('#^https://((www\.)?google\.[a-z.]+/maps|maps\.google\.[a-z.]+|maps\.app\.goo\.gl|goo\.gl/maps)#i', $v);
}
function alamat_lengkap($r)
{
    return implode(', ', array_filter([$r['alamat_jalan'], $r['kelurahan_desa'], $r['kecamatan'], $r['kabupaten_kota'], $r['provinsi']]));
}
function link_gmaps($r)
{
    $v = $r['lokasi_gmaps'];
    if (preg_match('#^https://#i', $v) && gmaps_valid($v)) return $v;
    if ($c = koordinat_gmaps($v)) return 'https://www.google.com/maps?q=' . $c[0] . ',' . $c[1];
    return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode(alamat_lengkap($r));
}
function embed_gmaps($r)
{
    $c = koordinat_gmaps($r['lokasi_gmaps']);
    $q = $c ? $c[0] . ',' . $c[1] : rawurlencode(alamat_lengkap($r));
    return 'https://maps.google.com/maps?q=' . $q . '&z=16&output=embed';
}
function notif($k, $uid, $pesan, $idlap = null)
{
    $pesan = mb_substr($pesan, 0, 250);
    $st = $k->prepare('INSERT INTO notifikasi (id_user,id_laporan,pesan) VALUES (?,?,?)');
    $st->bind_param('iis', $uid, $idlap, $pesan);
    $st->execute();
}
function jml_notif($k, $uid)
{
    $st = $k->prepare('SELECT COUNT(*) c FROM notifikasi WHERE id_user=? AND dibaca=0');
    $st->bind_param('i', $uid);
    $st->execute();
    return (int)$st->get_result()->fetch_assoc()['c'];
}
function ubah_status($k, $id, $status, $catatan = '')
{
    if (!in_array($status, DAFTAR_STATUS, true)) return false;
    $q = $k->prepare('SELECT id_user, deskripsi_laporan FROM laporan WHERE id_laporan=?');
    $q->bind_param('i', $id);
    $q->execute();
    $row = $q->get_result()->fetch_assoc();
    if (!$row) return false;
    $st = $k->prepare('UPDATE laporan SET status=? WHERE id_laporan=?');
    $st->bind_param('si', $status, $id);
    $st->execute();
    $uid = $_SESSION['user']['id'];
    $r = $k->prepare('INSERT INTO riwayat_status (id_laporan,id_user,status,catatan) VALUES (?,?,?,?)');
    $r->bind_param('iiss', $id, $uid, $status, $catatan);
    $r->execute();
    notif($k, $row['id_user'], 'Laporan "' . mb_substr($row['deskripsi_laporan'], 0, 80) . '" kini berstatus: ' . nama_status($status) . '.', $id);
    return true;
}
function hapus_laporan($k, $id)
{
    $q = $k->prepare('SELECT foto_laporan FROM laporan WHERE id_laporan=?');
    $q->bind_param('i', $id);
    $q->execute();
    if ($r = $q->get_result()->fetch_assoc()) @unlink(__DIR__ . '/../uploads/' . basename($r['foto_laporan']));
    foreach (['riwayat_status', 'notifikasi', 'laporan'] as $t) {
        $d = $k->prepare("DELETE FROM $t WHERE id_laporan=?");
        $d->bind_param('i', $id);
        $d->execute();
    }
}
function pengaturan($k)
{
    static $c = null;
    if ($c === null) {
        $c = [];
        foreach ($k->query('SELECT kunci,nilai FROM pengaturan') as $r) $c[$r['kunci']] = $r['nilai'];
    }
    return $c;
}
function cari_laporan($k, $q, $fs)
{
    $w = ['1=1'];
    $p = [];
    $t = '';
    if ($q !== '') {
        $w[] = '(deskripsi_laporan LIKE ? OR alamat_jalan LIKE ? OR kelurahan_desa LIKE ? OR kecamatan LIKE ? OR kabupaten_kota LIKE ? OR provinsi LIKE ? OR nama_pelapor LIKE ?)';
        for ($i = 0; $i < 7; $i++) {
            $p[] = "%$q%";
            $t .= 's';
        }
    }
    if (in_array($fs, DAFTAR_STATUS, true)) {
        $w[] = 'status=?';
        $p[] = $fs;
        $t .= 's';
    }
    $st = $k->prepare('SELECT * FROM laporan WHERE ' . implode(' AND ', $w) . " ORDER BY FIELD(status,'nunggu','verifikasi','proses','selesai','tolak'), id_laporan DESC LIMIT 100");
    if ($p) $st->bind_param($t, ...$p);
    $st->execute();
    return $st->get_result();
}
function riwayat($k, $id)
{
    $st = $k->prepare('SELECT r.*, u.nama_pengguna FROM riwayat_status r JOIN user u ON u.id_pengguna=r.id_user WHERE r.id_laporan=? ORDER BY r.id');
    $st->bind_param('i', $id);
    $st->execute();
    return $st->get_result();
}
function tampil_riwayat($k, $id)
{
    $h = riwayat($k, $id);
    while ($r = $h->fetch_assoc())
        echo '<div class="tgp">' . label_status($r['status']) . ' <span class="kecil">' . e(date('d M Y H:i', strtotime($r['tanggal']))) . ' · ' . e($r['nama_pengguna']) . '</span>'
            . ($r['catatan'] !== '' ? '<br>' . nl2br(e($r['catatan'])) : '') . '</div>';
}