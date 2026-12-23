<?php
require_once 'koneksi.php';
wajib_login();

$uid = (int)user()['id'];
$daftar = $db->query("SELECT * FROM pesanan WHERE user_id=$uid ORDER BY id DESC");
$warna = [
    'Menunggu' => 'warning',
    'Dibayar'  => 'info',
    'Dikirim'  => 'primary',
    'Selesai'  => 'success',
    'Batal'    => 'danger',
];

$judul = 'Pesanan Saya';
include 'includes/header.php';
?>

<?php if (!$daftar->num_rows): ?>
    <div class="alert alert-light border">Belum ada pesanan. <a href="produk.php">Mulai belanja</a></div>
<?php endif; ?>

<?php foreach ($daftar as $o): ?>
    <?php
    $alur = alur_status($o['metode']);
    $persen = (array_search($o['status'], $alur) + 1) / count($alur) * 100;
    ?>
    <div class="card mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between">
                <b><?= e($o['kode']) ?></b>
                <span class="badge text-bg-<?= $warna[$o['status']] ?>"><?= $o['status'] ?></span>
            </div>
            <small class="text-muted"><?= date('d M Y H:i', strtotime($o['created_at'])) ?> &bull; <?= e($o['metode']) ?></small>

            <?php if ($o['status'] != 'Batal'): ?>
                <div class="progress my-2" style="height:6px">
                    <div class="progress-bar bg-dark" style="width:<?= $persen ?>%"></div>
                </div>
                <div class="d-flex justify-content-between small text-muted mb-2">
                    <?php foreach ($alur as $s): ?>
                        <span class="<?= $s == $o['status'] ? 'fw-bold text-dark' : '' ?>"><?= $s ?></span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php foreach ($db->query('SELECT * FROM pesanan_item WHERE pesanan_id=' . $o['id']) as $i): ?>
                <div class="small border-top py-1"><?= e($i['nama']) ?> (<?= e($i['ukuran']) ?>) x<?= $i['qty'] ?></div>
            <?php endforeach; ?>

            <div class="mt-2 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span>Total: <b><?= rp($o['total']) ?></b></span>
                <?php if ($o['status'] == 'Menunggu'): ?>
                    <a class="btn btn-sm btn-success" href="bayar.php?id=<?= $o['id'] ?>"><?= $o['metode'] == 'COD' ? 'Detail' : 'Bayar sekarang' ?></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<?php include 'includes/footer.php'; ?>
