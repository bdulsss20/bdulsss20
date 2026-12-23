<?php
require_once 'koneksi.php';

if (isset($_GET['hapus'])) {
    unset($_SESSION['cart'][$_GET['hapus']]);
    header('Location: keranjang.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['qty']) && is_array($_POST['qty'])) {
    foreach ($_POST['qty'] as $key => $q) {
        if (!isset($_SESSION['cart'][$key])) continue;
        $c = $_SESSION['cart'][$key];
        $q = min(max(0, (int)$q), stok_ukuran($db, $c['id'], $c['ukuran']));
        if ($q < 1) unset($_SESSION['cart'][$key]);
        else $_SESSION['cart'][$key]['qty'] = $q;
    }
    header('Location: keranjang.php');
    exit;
}

$judul = 'Keranjang';
include 'includes/header.php';
$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>
<?php if (!$cart): ?><div class="alert alert-light border">Keranjang masih kosong. <a href="produk.php">Mulai belanja</a></div><?php else: ?>
<form method="post"><div class="table-responsive"><table class="table align-middle"><tr><th>Produk</th><th>Ukuran</th><th>Harga</th><th style="width:100px">Jumlah</th><th>Subtotal</th><th></th></tr>
<?php foreach ($cart as $key => $c) { $p = $db->query('SELECT * FROM produk WHERE id=' . (int)$c['id'])->fetch_assoc(); if (!$p) continue; $sub = $p['harga'] * $c['qty']; $total += $sub; $mx = stok_ukuran($db, $c['id'], $c['ukuran']); ?>
<tr><td><?= e($p['nama']) ?></td><td><?= e($c['ukuran']) ?><br><small class="<?= $mx >= $c['qty'] ? 'text-success' : 'text-danger' ?>"><?= $mx >= $c['qty'] ? 'Tersedia' : ($mx > 0 ? 'Stok tinggal ' . $mx : 'Habis') ?></small></td><td><?= rp($p['harga']) ?></td>
<td><input type="number" class="form-control form-control-sm" name="qty[<?= e($key) ?>]" value="<?= $c['qty'] ?>" min="0" max="<?= $mx ?>"></td>
<td><?= rp($sub) ?></td><td><a class="text-danger" href="?hapus=<?= urlencode($key) ?>">Hapus</a></td></tr><?php } ?></table></div>
<p class="fs-5">Total: <b><?= rp($total) ?></b></p><button class="btn btn-outline-dark">Perbarui jumlah</button> <a class="btn btn-dark" href="checkout.php">Checkout</a></form><?php endif; ?>
<?php include 'includes/footer.php'; ?>
