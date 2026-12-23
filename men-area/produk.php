<?php
require_once 'koneksi.php'; $judul = 'Katalog Produk';
$q = trim($_GET['q'] ?? ''); $k = (int)($_GET['k'] ?? 0); $min = max(0, (int)($_GET['min'] ?? 0)); $max = max(0, (int)($_GET['max'] ?? 0));
$ada = isset($_GET['ada']); $urut = $_GET['urut'] ?? 'baru'; $per = 12;

$w = '1'; $qe = $db->real_escape_string($q);
if ($q !== '') $w .= " AND nama LIKE '%$qe%'";
if ($k)   $w .= " AND kategori_id=$k";
if ($min) $w .= " AND harga>=$min";
if ($max) $w .= " AND harga<=$max";
if ($ada) $w .= ' AND stok>0';
$urutan = ['baru' => 'id DESC', 'murah' => 'harga ASC', 'mahal' => 'harga DESC', 'diskon' => 'CASE WHEN harga_coret>harga THEN (harga_coret-harga)/harga_coret ELSE 0 END DESC'][$urut] ?? 'id DESC';

$total = $db->query("SELECT COUNT(*) FROM produk WHERE $w")->fetch_row()[0];
$jmlHal = max(1, ceil($total / $per)); $hal = min($jmlHal, max(1, (int)($_GET['hal'] ?? 1)));
$r = $db->query("SELECT * FROM produk WHERE $w ORDER BY $urutan LIMIT $per OFFSET " . (($hal - 1) * $per));
$link = fn($h) => '?' . http_build_query(array_merge($_GET, ['hal' => $h]));
include 'includes/header.php'; ?>
<div class="row g-4">
<div class="col-lg-3"><form class="card card-body" method="get"><h6 class="fw-bold mb-3"><i class="bi bi-funnel me-1"></i>Filter produk</h6>
<label class="form-label small">Cari nama</label><input name="q" class="form-control mb-2" value="<?= e($q) ?>" placeholder="Contoh: kaos">
<label class="form-label small">Kategori</label><select name="k" class="form-select mb-2"><option value="0">Semua kategori</option>
<?php foreach ($db->query('SELECT k.*, (SELECT COUNT(*) FROM produk WHERE kategori_id=k.id) jml FROM kategori k ORDER BY k.id') as $kt) echo "<option value='{$kt['id']}'" . ($kt['id'] == $k ? ' selected' : '') . '>' . e($kt['nama']) . " ({$kt['jml']})</option>"; ?></select>
<label class="form-label small">Rentang harga (Rp)</label><div class="input-group mb-2"><input type="number" name="min" class="form-control" placeholder="Min" value="<?= $min ?: '' ?>"><input type="number" name="max" class="form-control" placeholder="Max" value="<?= $max ?: '' ?>"></div>
<div class="form-check mb-2"><input type="checkbox" class="form-check-input" id="ada" name="ada" <?= $ada ? 'checked' : '' ?>><label class="form-check-label small" for="ada">Hanya yang stoknya tersedia</label></div>
<label class="form-label small">Urutkan</label><select name="urut" class="form-select mb-3"><?php foreach (['baru' => 'Terbaru', 'murah' => 'Harga terendah', 'mahal' => 'Harga tertinggi', 'diskon' => 'Diskon terbesar'] as $v => $t) echo "<option value='$v'" . ($v == $urut ? ' selected' : '') . ">$t</option>"; ?></select>
<button class="btn btn-dark w-100 mb-2">Terapkan</button><a class="btn btn-outline-dark w-100" href="produk.php">Reset</a></form></div>

<div class="col-lg-9"><p class="text-muted small">Menampilkan <?= $r->num_rows ?> dari <b><?= $total ?></b> produk<?= $q !== '' ? ' untuk "' . e($q) . '"' : '' ?></p>
<div class="row g-3"><?php if ($r->num_rows) foreach ($r as $p) echo kartu($p, 'col-6 col-md-4');
else echo '<div class="col-12"><div class="alert alert-light border">Produk tidak ditemukan. Coba ubah kata kunci atau <a href="produk.php">reset filter</a>.</div></div>'; ?></div>
<?php if ($jmlHal > 1): ?><nav class="mt-4"><ul class="pagination justify-content-center">
<li class="page-item <?= $hal <= 1 ? 'disabled' : '' ?>"><a class="page-link" href="<?= $link($hal - 1) ?>">&laquo;</a></li>
<?php for ($i = 1; $i <= $jmlHal; $i++) echo '<li class="page-item' . ($i == $hal ? ' active' : '') . '"><a class="page-link" href="' . $link($i) . '">' . $i . '</a></li>'; ?>
<li class="page-item <?= $hal >= $jmlHal ? 'disabled' : '' ?>"><a class="page-link" href="<?= $link($hal + 1) ?>">&raquo;</a></li></ul></nav><?php endif; ?></div></div>
<?php include 'includes/footer.php'; ?>
