<?php
require_once 'koneksi.php';
$p = $db->query('SELECT * FROM produk WHERE id=' . (int)($_GET['id'] ?? 0))->fetch_assoc();
if (!$p) { header('Location: produk.php'); exit; }
$ukr = $db->query("SELECT * FROM produk_ukuran WHERE produk_id={$p['id']} ORDER BY id")->fetch_all(MYSQLI_ASSOC); $err = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $uk = $_POST['ukuran'] ?? ''; $ada = null; foreach ($ukr as $x) if ($x['ukuran'] === $uk) $ada = $x;
  if (!$ada || $ada['stok'] < 1) $err = 'Ukuran yang dipilih tidak tersedia.';
  else { $key = $p['id'] . '-' . $uk;
    $_SESSION['cart'][$key] = ['id' => $p['id'], 'ukuran' => $uk, 'qty' => min($ada['stok'], ($_SESSION['cart'][$key]['qty'] ?? 0) + max(1, (int)($_POST['qty'] ?? 1)))];
    header('Location: ' . (($_POST['aksi'] ?? '') == 'beli' ? 'checkout.php' : 'keranjang.php')); exit; } }

$judul = $p['nama']; $diskon = persen_diskon($p);
$kategori = $db->query("SELECT nama FROM kategori WHERE id={$p['kategori_id']}")->fetch_row();
$kat = $kategori[0] ?? '';
$slides = []; if ($p['gambar']) $slides[] = [$p['gambar'], ''];
foreach ($db->query("SELECT * FROM produk_gambar WHERE produk_id={$p['id']} ORDER BY (keterangan='Ukuran'), id") as $g) $slides[] = [$g['file'], $g['keterangan'] == 'Ukuran' ? 'Panduan ukuran' : ''];
$serupa = $db->query("SELECT * FROM produk WHERE kategori_id={$p['kategori_id']} AND id<>{$p['id']} ORDER BY id DESC LIMIT 4");
include 'includes/header.php'; ?>
<div class="row g-4 g-lg-5">
<div class="col-lg-6">
<?php if (!$slides): ?><div class="galeri-utama"><?= gambar($p) ?></div><?php else: ?>
<div id="fotoProduk" class="carousel slide galeri-utama"><div class="carousel-inner">
<?php foreach ($slides as $i => $sl): ?><div class="carousel-item <?= $i ? '' : 'active' ?>"><img src="uploads/<?= e($sl[0]) ?>" alt="<?= e($p['nama']) ?>">
<?php if ($sl[1]) echo '<span class="badge text-bg-dark position-absolute bottom-0 start-0 m-3">' . $sl[1] . '</span>'; ?></div><?php endforeach; ?></div>
<?php if (count($slides) > 1): ?><button class="carousel-control-prev" type="button" data-bs-target="#fotoProduk" data-bs-slide="prev"><span class="carousel-control-prev-icon bg-dark rounded-circle p-2"></span></button>
<button class="carousel-control-next" type="button" data-bs-target="#fotoProduk" data-bs-slide="next"><span class="carousel-control-next-icon bg-dark rounded-circle p-2"></span></button><?php endif; ?></div>
<?php if (count($slides) > 1): ?><div class="d-flex gap-2 mt-3 flex-wrap"><?php foreach ($slides as $i => $sl): ?><img class="thumb" src="uploads/<?= e($sl[0]) ?>" data-bs-target="#fotoProduk" data-bs-slide-to="<?= $i ?>" alt=""><?php endforeach; ?></div><?php endif; endif; ?></div>

<div class="col-lg-6"><span class="text-uppercase small text-muted"><?= e($kat) ?></span>
<h2 class="fw-bold"><?= e($p['nama']) ?></h2>
<p class="fs-3 fw-bold my-2"><?= rp($p['harga']) ?><?php if ($diskon) echo ' <s class="text-muted fs-6 fw-normal">' . rp($p['harga_coret']) . '</s><span class="badge-diskon">Hemat ' . $diskon . '%</span>'; ?></p>
<p class="text-muted"><?= nl2br(e($p['deskripsi'])) ?></p><hr>
<?php if ($err) echo '<div class="alert alert-danger">' . $err . '</div>';
$tersedia = array_values(array_filter($ukr, fn($x) => $x['stok'] > 0));
if ($tersedia): $pertama = $tersedia[0]['ukuran']; ?>
<form method="post" style="max-width:520px"><label class="form-label fw-semibold">Pilih ukuran</label><div class="row g-2 mb-2 ukuran-pilih">
<?php foreach ($ukr as $i => $x): $ok = $x['stok'] > 0; ?><div class="col-4 col-sm-3">
<input type="radio" class="btn-check" name="ukuran" id="uk<?= $i ?>" value="<?= e($x['ukuran']) ?>" data-stok="<?= $x['stok'] ?>" <?= $ok ? '' : 'disabled' ?> <?= $x['ukuran'] === $pertama ? 'checked' : '' ?>>
<label class="btn btn-outline-dark w-100 py-2" for="uk<?= $i ?>"><?= e($x['ukuran']) ?><br><small class="<?= $ok ? 'text-success' : 'text-danger' ?>"><?= $ok ? 'Tersedia' : 'Habis' ?></small></label></div><?php endforeach; ?></div>
<p class="small text-muted" id="infoStok"></p>
<div class="row g-2"><div class="col-4"><label class="form-label">Jumlah</label><input type="number" id="qty" name="qty" value="1" min="1" class="form-control"></div></div>
<div class="row g-2 mt-1"><div class="col-6"><button name="aksi" value="keranjang" class="btn btn-outline-dark w-100">+ Keranjang</button></div>
<div class="col-6"><button name="aksi" value="beli" class="btn btn-dark w-100">Pesan sekarang</button></div></div></form>
<script>const rs = document.querySelectorAll('input[name=ukuran]'), info = document.getElementById('infoStok'), qty = document.getElementById('qty');
function upd() { const r = document.querySelector('input[name=ukuran]:checked'); if (!r) return; const s = +r.dataset.stok; info.textContent = 'Ukuran ' + r.value + ' tersedia, sisa ' + s + ' pcs'; qty.max = s; if (+qty.value > s) qty.value = s; }
rs.forEach(r => r.addEventListener('change', upd)); upd();</script>
<?php else: ?><div class="alert alert-secondary">Semua ukuran sedang <b>habis</b>.<?php if ($ukr) echo '<br>' . implode(' &bull; ', array_map(fn($x) => e($x['ukuran']) . ': Habis', $ukr)); ?></div><?php endif; ?>
<a class="btn btn-sm btn-outline-success mt-3" href="https://wa.me/<?= WA_NOMOR ?>?text=Halo, saya mau tanya produk <?= urlencode($p['nama']) ?>" target="_blank"><i class="bi bi-whatsapp me-1"></i>Tanya admin tentang produk ini</a></div></div>

<?php if ($serupa->num_rows): ?><section class="mt-5"><?= '<h5>Produk serupa</h5>' ?><div class="row g-3"><?php foreach ($serupa as $s) echo kartu($s); ?></div></section><?php endif; ?>
<?php include 'includes/footer.php'; ?>
