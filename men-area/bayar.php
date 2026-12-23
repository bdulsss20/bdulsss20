<?php
require_once 'koneksi.php';
wajib_login();

$id = (int)($_GET['id'] ?? 0);
$uid = (int)user()['id'];
$o = $db->query("SELECT * FROM pesanan WHERE id=$id AND user_id=$uid")->fetch_assoc();

if (!$o) {
    header('Location: pesanan.php');
    exit;
}

$pesan_wa = urlencode('Halo Men Area, saya sudah transfer untuk pesanan ' . $o['kode']);

$judul = 'Pembayaran';
include 'includes/header.php';
?>

<div class="mx-auto" style="max-width:460px">
    <div class="card mb-3">
        <div class="card-body text-center">
            <div class="small text-muted">Kode pesanan</div>
            <h5><?= e($o['kode']) ?></h5>
            <div class="small text-muted"><?= e($o['metode']) ?></div>
            <div class="fs-2 fw-bold mb-3"><?= rp($o['total']) ?></div>

            <?php if ($o['status'] == 'Batal'): ?>
                <div class="alert alert-danger mb-0">Pesanan dibatalkan.</div>

            <?php elseif ($o['status'] != 'Menunggu'): ?>
                <div class="alert alert-success mb-0">Status pesanan: <b><?= e($o['status']) ?></b></div>

            <?php elseif ($o['metode'] == 'COD'): ?>
                <div class="alert alert-secondary mb-0">Bayar tunai saat barang tiba.</div>

            <?php else: ?>
                <div class="border rounded p-3 mb-3">
                    <div class="small text-muted">Transfer ke rekening</div>
                    <div class="fw-bold"><?= e(BANK_NAMA) ?></div>
                    <div class="fs-4"><?= e(BANK_REKENING) ?></div>
                    <div>a.n. <?= e(BANK_PEMILIK) ?></div>
                </div>
                <p class="small text-muted">Setelah transfer, kirim bukti lewat WhatsApp. Admin akan mengubah status pesanan.</p>
                <a class="btn btn-success" href="https://wa.me/<?= WA_NOMOR ?>?text=<?= $pesan_wa ?>" target="_blank">Kirim bukti transfer</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="text-center">
        <a class="btn btn-outline-dark" href="pesanan.php">Lihat pesanan saya</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
