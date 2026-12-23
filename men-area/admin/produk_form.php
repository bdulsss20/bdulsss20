<?php
include '_top.php';
$id = (int)($_GET['id'] ?? 0);
$p = $id ? $db->query("SELECT * FROM produk WHERE id=$id")->fetch_assoc() : ['kategori_id' => 1, 'nama' => '', 'deskripsi' => '', 'harga' => '', 'harga_coret' => 0, 'stok' => '', 'gambar' => ''];
$hapusFile = fn($f) => $f && is_file(__DIR__ . '/../uploads/' . basename($f)) && unlink(__DIR__ . '/../uploads/' . basename($f));
$galat = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !$_POST) $galat = 'Ukuran total foto melebihi batas server (post_max_size = ' . ini_get('post_max_size') . '). Kecilkan foto atau pilih lebih sedikit.';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST) {
  $g = empty($_POST['hapus_utama']) ? $p['gambar'] : '';
  $baru = []; $gagal = [];
  foreach (($_FILES['foto']['name'] ?? []) as $i => $n) { if ($n === '') continue; $f = simpan_foto($_FILES['foto']['tmp_name'][$i], $n); if ($f) $baru[] = $f; else $gagal[] = $n; }
  if ($g === '' && $baru) $g = array_shift($baru);
  if ($p['gambar'] && $g !== $p['gambar']) $hapusFile($p['gambar']);
  $uks = [];
  foreach (($_POST['ukuran'] ?? []) as $i => $lbl) { $lbl = substr(trim($lbl), 0, 20); if ($lbl !== '') $uks[strtolower($lbl)] = [$lbl, max(0, (int)($_POST['stok_uk'][$i] ?? 0))]; }
  $total = array_sum(array_column($uks, 1));
  if ($id) {
    $st = $db->prepare('UPDATE produk SET kategori_id=?,nama=?,deskripsi=?,harga=?,harga_coret=?,stok=?,gambar=? WHERE id=?');
    $st->bind_param('issiiisi', $_POST['kategori_id'], $_POST['nama'], $_POST['deskripsi'], $_POST['harga'], $_POST['harga_coret'], $total, $g, $id);
  } else {
    $st = $db->prepare('INSERT INTO produk(kategori_id,nama,deskripsi,harga,harga_coret,stok,gambar) VALUES(?,?,?,?,?,?,?)');
    $st->bind_param('issiiis', $_POST['kategori_id'], $_POST['nama'], $_POST['deskripsi'], $_POST['harga'], $_POST['harga_coret'], $total, $g); }
  $st->execute(); $pid = $id ?: $db->insert_id;
  $db->query("DELETE FROM produk_ukuran WHERE produk_id=$pid");
  foreach ($uks as [$lbl, $stk]) { $x = $db->prepare('INSERT INTO produk_ukuran(produk_id,ukuran,stok) VALUES(?,?,?)'); $x->bind_param('isi', $pid, $lbl, $stk); $x->execute(); }
  $tambah = function ($file, $ket) use ($db, $pid) { $s = $db->prepare('INSERT INTO produk_gambar(produk_id,file,keterangan) VALUES(?,?,?)'); $s->bind_param('iss', $pid, $file, $ket); $s->execute(); };
  foreach ($_POST['hapus_foto'] ?? [] as $gid) {
    $r = $db->query('SELECT file FROM produk_gambar WHERE id=' . (int)$gid . " AND produk_id=$pid")->fetch_row();
    if ($r) { $db->query('DELETE FROM produk_gambar WHERE id=' . (int)$gid); $hapusFile($r[0]); } }
  foreach ($baru as $f) $tambah($f, 'Foto');
  if (!empty($_FILES['panduan']['name'])) { $f = simpan_foto($_FILES['panduan']['tmp_name'], $_FILES['panduan']['name']);
    if ($f) { foreach ($db->query("SELECT file FROM produk_gambar WHERE produk_id=$pid AND keterangan='Ukuran'") as $o) $hapusFile($o['file']);
      $db->query("DELETE FROM produk_gambar WHERE produk_id=$pid AND keterangan='Ukuran'"); $tambah($f, 'Ukuran'); } }
  if ($g === '') {
    $r = $db->query("SELECT id, file FROM produk_gambar WHERE produk_id=$pid AND keterangan<>'Ukuran' ORDER BY id LIMIT 1")->fetch_assoc();
    if ($r) { $x = $db->prepare('UPDATE produk SET gambar=? WHERE id=?'); $x->bind_param('si', $r['file'], $pid); $x->execute(); $db->query('DELETE FROM produk_gambar WHERE id=' . $r['id']); } }
  $u = (int)($_POST['jadi_utama'] ?? 0);
  if ($u) { $r = $db->query("SELECT file FROM produk_gambar WHERE id=$u AND produk_id=$pid AND keterangan<>'Ukuran'")->fetch_row();
    if ($r) { $lama = $db->query("SELECT gambar FROM produk WHERE id=$pid")->fetch_row()[0];
      $x = $db->prepare('UPDATE produk SET gambar=? WHERE id=?'); $x->bind_param('si', $r[0], $pid); $x->execute();
      if ($lama) { $x = $db->prepare('UPDATE produk_gambar SET file=? WHERE id=?'); $x->bind_param('si', $lama, $u); $x->execute(); }
      else $db->query("DELETE FROM produk_gambar WHERE id=$u"); } }
  if (!$gagal) { header('Location: index.php?p=produk'); exit; }
  $galat = 'Produk tersimpan, tetapi foto ini gagal diunggah (harus JPG/PNG/WEBP, maksimal ' . ini_get('upload_max_filesize') . '): ' . implode(', ', $gagal);
  $id = $pid; $p = $db->query("SELECT * FROM produk WHERE id=$pid")->fetch_assoc(); } ?>
<h4 class="mb-3"><?= $id ? 'Edit' : 'Tambah' ?> produk</h4><?php if ($galat) echo '<div class="alert alert-danger" style="max-width:600px">' . e($galat) . '</div>'; ?>
<form method="post" action="produk_form.php<?= $id ? "?id=$id" : '' ?>" enctype="multipart/form-data" class="card card-body" style="max-width:600px">
<label class="form-label">Kategori</label><select name="kategori_id" class="form-select mb-2"><?php foreach ($db->query('SELECT * FROM kategori') as $k) echo "<option value='{$k['id']}'" . ($k['id'] == $p['kategori_id'] ? ' selected' : '') . '>' . e($k['nama']) . '</option>'; ?></select>
<label class="form-label">Nama produk</label><input name="nama" class="form-control mb-2" value="<?= e($p['nama']) ?>" required>
<label class="form-label">Deskripsi</label><textarea name="deskripsi" class="form-control mb-2" rows="5" placeholder="Contoh: Bahan cotton combed 24s, model oversize, cuci terbalik"><?= e($p['deskripsi']) ?></textarea>
<label class="form-label">Harga</label><input type="number" name="harga" class="form-control mb-2" value="<?= $p['harga'] ?>" required>
<label class="form-label">Harga coret (0 jika tidak diskon)</label><input type="number" name="harga_coret" class="form-control mb-2" value="<?= $p['harga_coret'] ?>">
<?php $rows = $id ? $db->query("SELECT ukuran, stok FROM produk_ukuran WHERE produk_id=$id ORDER BY id")->fetch_all(MYSQLI_ASSOC) : array_map(fn($u) => ['ukuran' => $u, 'stok' => 0], ['S', 'M', 'L', 'XL', 'XXL']);
while (count($rows) < 8) $rows[] = ['ukuran' => '', 'stok' => '']; ?>
<label class="form-label">Ukuran dan stok</label><p class="small text-muted mb-1">Isi stok tiap ukuran. Stok 0 = ukuran tampil <b>Habis</b>. Kosongkan nama ukuran yang tidak dipakai. Topi/tas: isi "All Size". Sandal: isi 39, 40, dst.</p>
<div class="row g-2 mb-3"><?php foreach ($rows as $r): ?><div class="col-6"><div class="input-group"><input name="ukuran[]" class="form-control" placeholder="Ukuran" value="<?= e($r['ukuran']) ?>"><input type="number" min="0" name="stok_uk[]" class="form-control" placeholder="Stok" value="<?= e($r['stok']) ?>"></div></div><?php endforeach; ?></div>
<label class="form-label">Foto produk <small class="text-muted">(boleh pilih banyak sekaligus, foto pertama jadi foto utama)</small></label><input type="file" name="foto[]" id="foto" class="form-control mb-1" accept="image/png,image/jpeg,image/webp" multiple>
<p class="small text-muted mb-1">Bisa ditambah berkali-kali. Klik &times; untuk membatalkan satu foto.</p><div id="pratinjau" class="d-flex flex-wrap gap-2 mb-3"></div>
<label class="form-label">Panduan ukuran <small class="text-muted">(gambar tabel ukuran, opsional)</small></label><input type="file" name="panduan" class="form-control mb-2" accept="image/*">
<?php if ($id): $ex = $db->query("SELECT * FROM produk_gambar WHERE produk_id=$id ORDER BY (keterangan='Ukuran'), id");
if ($p['gambar'] || $ex->num_rows): ?><p class="small mb-1">Foto tersimpan (centang untuk menghapus):</p><div class="d-flex flex-wrap gap-3 mb-2">
<?php if ($p['gambar']) echo '<label class="small text-center"><img src="../uploads/' . e($p['gambar']) . '" width="70" height="70" style="object-fit:cover" class="rounded border d-block"><input type="checkbox" name="hapus_utama" value="1"> Hapus (utama)</label>';
foreach ($ex as $x) echo '<div class="small text-center"><img src="../uploads/' . e($x['file']) . '" width="70" height="70" style="object-fit:cover" class="rounded border d-block"><label class="d-block"><input type="checkbox" name="hapus_foto[]" value="' . $x['id'] . '"> Hapus ' . ($x['keterangan'] == 'Ukuran' ? 'panduan' : '') . '</label>'
  . ($x['keterangan'] == 'Ukuran' ? '' : '<label class="d-block"><input type="radio" name="jadi_utama" value="' . $x['id'] . '"> Jadi utama</label>') . '</div>'; ?></div><?php endif; endif; ?>
<button class="btn btn-dark mt-2">Simpan</button></form></div>
<script>
const inp = document.getElementById('foto'), box = document.getElementById('pratinjau'); let daftar = [];
function gambarUlang() {
  const dt = new DataTransfer(); daftar.forEach(f => dt.items.add(f)); inp.files = dt.files; box.innerHTML = '';
  daftar.forEach((f, i) => { const d = document.createElement('div'); d.className = 'position-relative';
    d.innerHTML = '<img width="70" height="70" style="object-fit:cover" class="rounded border"><button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 py-0 px-1">&times;</button>';
    d.querySelector('img').src = URL.createObjectURL(f); d.querySelector('button').onclick = () => { daftar.splice(i, 1); gambarUlang(); }; box.appendChild(d); });
}
inp.addEventListener('change', () => { daftar = daftar.concat([...inp.files]); gambarUlang(); });
</script></body></html>
