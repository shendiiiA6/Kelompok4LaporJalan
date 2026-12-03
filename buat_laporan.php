<?php
require_once 'includes/fungsi.php';
wajib_masyarakat();
$judul = 'Buat Laporan';
$err = [];
$v = fn($k) => e($_POST[$k] ?? '');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $d = [];
  $_POST['provinsi'] = 'Lampung';
  foreach (['deskripsi_laporan' => 150, 'deskripsi_kerusakan' => 5000, 'provinsi' => 80, 'kabupaten' => 80, 'kecamatan' => 80, 'kelurahan' => 80, 'alamat_jalan' => 255, 'lokasi_gmaps' => 500] as $k => $max) {
    $d[$k] = trim($_POST[$k] ?? '');
    if ($d[$k] === '') $err[] = 'Semua kolom wajib diisi (' . str_replace('_', ' ', $k) . ' kosong).';
    elseif (mb_strlen($d[$k]) > $max) $err[] = 'Isian ' . str_replace('_', ' ', $k) . ' terlalu panjang.';
  }
  if ($d['lokasi_gmaps'] !== '' && !gmaps_valid($d['lokasi_gmaps'])) $err[] = 'Lokasi Google Maps harus berupa tautan Google Maps atau koordinat (contoh: -8.170000, 113.700000).';

  $f = $_FILES['foto'] ?? null;
  $nama_file = '';
  if (!$f || $f['error'] !== UPLOAD_ERR_OK) $err[] = 'Foto bukti wajib diunggah.';
  elseif ($f['size'] > 2 * 1024 * 1024) $err[] = 'Ukuran foto maksimal 2 MB.';
  else {
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][mime_content_type($f['tmp_name'])] ?? null;
    if (!$ext) $err[] = 'Format foto harus JPG, PNG, atau WEBP.';
    else $nama_file = bin2hex(random_bytes(8)) . '.' . $ext;
  }
  if (!$err && !move_uploaded_file($f['tmp_name'], __DIR__ . '/uploads/' . $nama_file))
    $err[] = 'Foto gagal disimpan. Pastikan folder uploads ada dan bisa ditulis.';
  if (!$err) {
    $st = $koneksi->prepare("INSERT INTO laporan (id_user,nama_pelapor,deskripsi_laporan,deskripsi_kerusakan,provinsi,kabupaten_kota,kecamatan,kelurahan_desa,alamat_jalan,lokasi_gmaps,foto_laporan,status,tanggal_laporan) VALUES (?,?,?,?,?,?,?,?,?,?,?,'nunggu',CURDATE())");
    $st->bind_param('i' . str_repeat('s', 10), $_SESSION['user']['id'], $_SESSION['user']['nama'], $d['deskripsi_laporan'], $d['deskripsi_kerusakan'], $d['provinsi'], $d['kabupaten'], $d['kecamatan'], $d['kelurahan'], $d['alamat_jalan'], $d['lokasi_gmaps'], $nama_file);
    $st->execute();
    pesan('Laporan terkirim. Pantau statusnya di Laporan Saya.');
    pindah('laporan_saya.php');
  }
}
include 'includes/header.php';
?>
<div class="kartu">
  <h1>Buat laporan jalan rusak</h1>
  <?php foreach (array_unique($err) as $x): ?><div class="alert a-err"><?= e($x) ?></div><?php endforeach; ?>
  <form method="post" enctype="multipart/form-data">
    <label>Deskripsi laporan (ringkas)<input name="deskripsi_laporan" maxlength="150" placeholder="Contoh: Lubang besar di depan pasar" value="<?= $v('deskripsi_laporan') ?>" required></label>
    <label>Deskripsi kerusakan<textarea name="deskripsi_kerusakan" rows="3" placeholder="Jelaskan ukuran, kedalaman, dan bahayanya" required><?= $v('deskripsi_kerusakan') ?></textarea></label>
    <div class="dua">
      <label>Wilayah<input id="provinsi" name="provinsi" value="Lampung" readonly></label>
      <label>Kabupaten/Kota<select id="kabupaten" name="kabupaten" required>
          <option value="">Memuat...</option>
        </select></label>
      <label>Kecamatan<select id="kecamatan" name="kecamatan" required disabled>
          <option value="">Pilih kabupaten/kota dulu</option>
        </select></label>
      <label>Kelurahan/Desa<select id="kelurahan" name="kelurahan" required disabled>
          <option value="">Pilih kecamatan dulu</option>
        </select></label>
    </div>
    <label>Alamat jalan<input id="alamat_jalan" name="alamat_jalan" maxlength="255" placeholder="Nama jalan, nomor, patokan" value="<?= $v('alamat_jalan') ?>" required></label>
    <label>Lokasi Google Maps (tautan atau koordinat)
      <input id="gmaps" name="lokasi_gmaps" maxlength="500" placeholder="Tempel tautan Google Maps atau ketik: -8.170000, 113.700000" value="<?= $v('lokasi_gmaps') ?>" required></label>
    <div class="aksi" style="margin:0 0 10px">
      <button type="button" class="btn btn-garis btn-kecil" id="b-cari">Cari alamat di Google Maps</button>
      <button type="button" class="btn btn-garis btn-kecil" id="b-gps">Gunakan lokasi saya</button>
      <button type="button" class="btn btn-garis btn-kecil" id="b-lihat">Tampilkan di peta</button>
    </div>
    <p class="kecil">Cara: klik "Cari alamat", klik kanan titik jalan rusak di Google Maps, pilih angka koordinat (atau Bagikan → Salin link), lalu tempel di kolom di atas.</p>
    <iframe id="pratinjau" title="Pratinjau lokasi" style="width:100%;height:280px;border:2px solid var(--navy);border-radius:12px;margin-bottom:14px" loading="lazy"></iframe>
    <label>Foto bukti kerusakan (JPG/PNG/WEBP, maks. 2 MB)<input type="file" name="foto" accept="image/*" required></label>
    <button class="btn" type="submit">Kirim laporan</button>
  </form>
</div>
<script>
  var API = 'https://www.emsifa.com/api-wilayah-indonesia/api/';
  var S = ['provinsi', 'kabupaten', 'kecamatan', 'kelurahan'].map(function(i) {
    return document.getElementById(i);
  });
  var JUDUL = ['Provinsi', 'Kabupaten/Kota', 'Kecamatan', 'Kelurahan/Desa'];
  var URLS = ['provinces.json', 'regencies/', 'districts/', 'villages/'];

  function kata(s) {
    return s.toLowerCase().replace(/(^|\s)\S/g, function(c) {
      return c.toUpperCase();
    });
  }

  function isi(i, list) {
    var sel = S[i];
    sel.innerHTML = '<option value="">Pilih ' + JUDUL[i] + '</option>';
    list.forEach(function(x) {
      var o = document.createElement('option');
      o.value = o.textContent = kata(x.name);
      o.dataset.id = x.id;
      sel.appendChild(o);
    });
    sel.disabled = false;
  }

  function reset(dari) {
    for (var j = dari; j < 4; j++) {
      S[j].innerHTML = '<option value="">Pilih tingkat sebelumnya dulu</option>';
      S[j].disabled = true;
    }
  }

  function muat(i, idInduk) {
    fetch(API + (i === 0 ? URLS[0] : URLS[i] + idInduk + '.json')).then(function(r) {
        return r.json();
      })
      .then(function(l) {
        isi(i, l);
      }).catch(manual);
  }

  function manual() {
    S.forEach(function(sel, i) {
      var t = document.createElement('input');
      t.name = sel.name;
      t.required = true;
      t.placeholder = JUDUL[i] + ' (ketik manual)';
      sel.parentNode.replaceChild(t, sel);
    });
  }
  S.forEach(function(sel, i) {
    sel.addEventListener('change', function() {
      reset(i + 1);
      var o = sel.options[sel.selectedIndex];
      if (i < 3 && o && o.dataset.id) muat(i + 1, o.dataset.id);
    });
  });
  muat(1, '18');

  function nilai(n) {
    var e = document.querySelector('[name=' + n + ']');
    return e ? e.value : '';
  }

  function alamat() {
    return [document.getElementById('alamat_jalan').value, nilai('kelurahan'), nilai('kecamatan'), nilai('kabupaten'), nilai('provinsi')].filter(Boolean).join(', ');
  }

  function koordinat(v) {
    var p = [/@(-?\d+\.\d+),(-?\d+\.\d+)/, /[?&](?:q|query|ll)=(-?\d+\.\d+)(?:,|%2C)(-?\d+\.\d+)/i, /!3d(-?\d+\.\d+)!4d(-?\d+\.\d+)/, /^\s*(-?\d+\.\d+)\s*,\s*(-?\d+\.\d+)\s*$/];
    for (var i = 0; i < p.length; i++) {
      var m = v.match(p[i]);
      if (m) return m[1] + ',' + m[2];
    }
    return null;
  }
  //menampilkan pratinjau lokasi di Google Maps, melihat lokasi berdasarkan alamat, dan membuka Google Maps untuk mencari alamat secara langsung.
  function lihat() {
    var q = koordinat(document.getElementById('gmaps').value) || alamat();
    if (q) document.getElementById('pratinjau').src = 'https://maps.google.com/maps?q=' + encodeURIComponent(q) + '&z=16&output=embed';
  }
  document.getElementById('b-lihat').onclick = lihat;
  document.getElementById('b-cari').onclick = function() {
    window.open('https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(alamat() || 'Indonesia'), '_blank', 'noopener');
  };
  //mengambil koordinat lokasi pengguna menggunakan GPS browser
  document.getElementById('b-gps').onclick = function() {
    if (!navigator.geolocation) {
      alert('Browser tidak mendukung GPS.');
      return;
    }
    navigator.geolocation.getCurrentPosition(function(p) {
      document.getElementById('gmaps').value = p.coords.latitude.toFixed(6) + ', ' + p.coords.longitude.toFixed(6);
      lihat();
    }, function() {
      alert('Izin lokasi ditolak atau gagal. Isi manual dari Google Maps.');
    });
  };
</script>
<?php include 'includes/footer.php'; ?>