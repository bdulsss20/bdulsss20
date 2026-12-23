<?php
require_once 'koneksi.php';
wajib_login();

$cart = $_SESSION['cart'] ?? [];
$total = 0;
$items = [];
$masalah = [];

foreach ($cart as $c) {
    $p = $db->query('SELECT * FROM produk WHERE id=' . (int)$c['id'])->fetch_assoc();
    $total += $p['harga'] * $c['qty'];
    $items[] = [$p, $c];

    $stok = stok_ukuran($db, $p['id'], $c['ukuran']);
    if ($c['qty'] > $stok) {
        $masalah[] = e($p['nama']) . ' ukuran ' . e($c['ukuran']) . ($stok > 0 ? ": stok tinggal $stok" : ': habis');
    }
}

$me = $db->query('SELECT * FROM users WHERE id=' . (int)user()['id'])->fetch_assoc();
$pilihan = daftar_metode();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $items && !$masalah && isset($pilihan[$_POST['metode'] ?? ''])) {
    $kode = 'MA' . date('ymd') . strtoupper(bin2hex(random_bytes(3)));

    $st = $db->prepare('INSERT INTO pesanan(user_id,kode,nama,telepon,alamat,metode,total) VALUES(?,?,?,?,?,?,?)');
    $st->bind_param('isssssi', $me['id'], $kode, $_POST['nama'], $_POST['telepon'], $_POST['alamat'], $_POST['metode'], $total);
    $st->execute();
    $oid = $db->insert_id;

    foreach ($items as [$p, $c]) {
        $st = $db->prepare('INSERT INTO pesanan_item(pesanan_id,produk_id,nama,harga,qty,ukuran) VALUES(?,?,?,?,?,?)');
        $st->bind_param('iisiis', $oid, $p['id'], $p['nama'], $p['harga'], $c['qty'], $c['ukuran']);
        $st->execute();

        $st = $db->prepare('UPDATE produk_ukuran SET stok = stok - ? WHERE produk_id=? AND ukuran=?');
        $st->bind_param('iis', $c['qty'], $p['id'], $c['ukuran']);
        $st->execute();

        $db->query("UPDATE produk SET stok = (SELECT COALESCE(SUM(stok),0) FROM produk_ukuran WHERE produk_id={$p['id']}) WHERE id={$p['id']}");
    }

    unset($_SESSION['cart']);
    header("Location: bayar.php?id=$oid");
    exit;
}

$judul = 'Checkout';
include 'includes/header.php';

if (!$items) {
    echo '<div class="alert alert-light border">Keranjang kosong. <a href="produk.php">Belanja dulu</a></div>';
    include 'includes/footer.php';
    exit;
}
?>

<?php if ($masalah): ?>
    <div class="alert alert-danger">
        <b>Stok tidak mencukupi:</b><br>
        <?= implode('<br>', $masalah) ?><br>
        <a href="keranjang.php">Ubah keranjang</a>
    </div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-md-7">
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Nama penerima</label>
                <input name="nama" class="form-control" value="<?= e($me['nama']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">No. WhatsApp</label>
                <input name="telepon" class="form-control" value="<?= e($me['telepon']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat lengkap</label>
                <textarea name="alamat" class="form-control" rows="3" required><?= e($me['alamat']) ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Metode pembayaran</label>
                <select name="metode" class="form-select">
                    <?php foreach ($pilihan as $nilai => $label): ?>
                        <option value="<?= $nilai ?>"><?= $label ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="btn btn-dark" <?= $masalah ? 'disabled' : '' ?>>Buat pesanan</button>
        </form>
    </div>

    <div class="col-md-5">
        <div class="card">
            <div class="card-body">
                <h6>Ringkasan</h6>
                <?php foreach ($items as [$p, $c]): ?>
                    <div class="d-flex justify-content-between small">
                        <span><?= e($p['nama']) ?> (<?= e($c['ukuran']) ?>) x<?= $c['qty'] ?></span>
                        <span><?= rp($p['harga'] * $c['qty']) ?></span>
                    </div>
                <?php endforeach; ?>
                <hr>
                <div class="d-flex justify-content-between fs-5">
                    <span>Total</span>
                    <b><?= rp($total) ?></b>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
