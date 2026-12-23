<?php
include '_top.php';

$p = $_GET['p'] ?? '';
$q = $db->real_escape_string(trim($_GET['q'] ?? ''));
$semua_status = ['Menunggu', 'Dibayar', 'Dikirim', 'Selesai', 'Batal'];

if (isset($_GET['hapus'])) {
    $pid = (int)$_GET['hapus'];
    $g = $db->query("SELECT gambar FROM produk WHERE id=$pid")->fetch_row();
    if ($g && $g[0]) hapus_foto($g[0]);
    foreach ($db->query("SELECT file FROM produk_gambar WHERE produk_id=$pid") as $foto) hapus_foto($foto['file']);
    $db->query("DELETE FROM produk_ukuran WHERE produk_id=$pid");
    $db->query("DELETE FROM produk_gambar WHERE produk_id=$pid");
    $db->query("DELETE FROM produk WHERE id=$pid");
    header('Location: index.php?p=produk');
    exit;
}

if (isset($_POST['status'], $_POST['id'])) {
    ubah_status($db, $_POST['id'], $_POST['status']);
    header('Location: index.php?p=pesanan');
    exit;
}

$hitung = fn($sql) => $db->query($sql)->fetch_row()[0];
?>

<?php if ($p == 'pesanan'): ?>
    <?php
    $filter = $_GET['status'] ?? '';
    $where = '1';
    if ($q !== '') {
        $where .= " AND (kode LIKE '%$q%' OR nama LIKE '%$q%')";
    }
    if (in_array($filter, $semua_status)) {
        $where .= " AND status='$filter'";
    }
    $daftar = $db->query("SELECT * FROM pesanan WHERE $where ORDER BY id DESC");
    ?>
    <h4 class="mb-3">Daftar pesanan</h4>

    <form class="row g-2 mb-3">
        <input type="hidden" name="p" value="pesanan">
        <div class="col-md-5">
            <input name="q" class="form-control" placeholder="Cari kode / nama pembeli..." value="<?= e($_GET['q'] ?? '') ?>">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">Semua status</option>
                <?php foreach ($semua_status as $s): ?>
                    <option <?= $s == $filter ? 'selected' : '' ?>><?= $s ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-auto">
            <button class="btn btn-dark">Cari</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered bg-white align-middle">
            <tr>
                <th>Kode</th>
                <th>Pelanggan</th>
                <th>Item</th>
                <th>Total</th>
                <th>Status</th>
            </tr>

            <?php if (!$daftar->num_rows): ?>
                <tr><td colspan="5" class="text-center text-muted">Tidak ada pesanan.</td></tr>
            <?php endif; ?>

            <?php foreach ($daftar as $o): ?>
                <tr>
                    <td>
                        <?= e($o['kode']) ?><br>
                        <small class="text-muted"><?= e($o['metode']) ?></small>
                    </td>
                    <td>
                        <?= e($o['nama']) ?><br>
                        <small><?= e($o['telepon']) ?><br><?= e($o['alamat']) ?></small>
                    </td>
                    <td class="small">
                        <?php foreach ($db->query('SELECT * FROM pesanan_item WHERE pesanan_id=' . $o['id']) as $i): ?>
                            <?= e($i['nama']) ?> (<?= e($i['ukuran']) ?>) x<?= $i['qty'] ?><br>
                        <?php endforeach; ?>
                    </td>
                    <td><?= rp($o['total']) ?></td>
                    <td>
                        <?php if ($o['status'] == 'Batal'): ?>
                            <span class="badge text-bg-danger">Batal</span>
                        <?php else: ?>
                            <?php
                            $pilihan = alur_status($o['metode']);
                            if ($o['status'] != 'Selesai') {
                                $pilihan[] = 'Batal';
                            }
                            ?>
                            <form method="post">
                                <input type="hidden" name="id" value="<?= $o['id'] ?>">
                                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                    <?php foreach ($pilihan as $s): ?>
                                        <option <?= $s == $o['status'] ? 'selected' : '' ?>><?= $s ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

<?php elseif ($p == 'produk'): ?>
    <?php
    $daftar = $db->query("SELECT p.*, k.nama kat,
        (SELECT GROUP_CONCAT(CONCAT(ukuran, ': ', stok) ORDER BY id SEPARATOR ' | ') FROM produk_ukuran WHERE produk_id=p.id) ukr
        FROM produk p JOIN kategori k ON k.id=p.kategori_id
        WHERE p.nama LIKE '%$q%' ORDER BY p.id DESC");
    ?>
    <div class="d-flex justify-content-between mb-3">
        <h4>Daftar produk</h4>
        <a class="btn btn-dark" href="produk_form.php">+ Tambah produk</a>
    </div>

    <form class="d-flex gap-2 mb-3">
        <input type="hidden" name="p" value="produk">
        <input name="q" class="form-control" placeholder="Cari nama produk..." value="<?= e($_GET['q'] ?? '') ?>">
        <button class="btn btn-dark">Cari</button>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered bg-white align-middle">
            <tr>
                <th>Foto</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok (per ukuran)</th>
                <th></th>
            </tr>

            <?php if (!$daftar->num_rows): ?>
                <tr><td colspan="6" class="text-center text-muted">Belum ada produk.</td></tr>
            <?php endif; ?>

            <?php foreach ($daftar as $x): ?>
                <tr>
                    <td>
                        <?php if ($x['gambar']): ?>
                            <img src="../uploads/<?= e($x['gambar']) ?>" width="48" height="48" class="rounded" style="object-fit:cover">
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td><?= e($x['nama']) ?></td>
                    <td><?= e($x['kat']) ?></td>
                    <td><?= rp($x['harga']) ?></td>
                    <td><?= $x['stok'] ?><small class="d-block text-muted"><?= e($x['ukr'] ?? '') ?></small></td>
                    <td>
                        <a class="btn btn-sm btn-outline-dark" href="produk_form.php?id=<?= $x['id'] ?>">Edit</a>
                        <a class="btn btn-sm btn-outline-danger" href="?hapus=<?= $x['id'] ?>" onclick="return confirm('Hapus produk ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

<?php else: ?>
    <?php
    $ringkasan = [
        'Produk'                => $hitung('SELECT COUNT(*) FROM produk'),
        'Pesanan'               => $hitung('SELECT COUNT(*) FROM pesanan'),
        'Pesanan menunggu'      => $hitung("SELECT COUNT(*) FROM pesanan WHERE status='Menunggu'"),
        'Pelanggan'             => $hitung("SELECT COUNT(*) FROM users WHERE role='pelanggan'"),
        'Omzet (sudah dibayar)' => rp($hitung('SELECT COALESCE(SUM(total),0) FROM pesanan WHERE ' . SUDAH_BAYAR)),
    ];
    ?>
    <h4 class="mb-3">Dashboard</h4>

    <div class="row g-3">
        <?php foreach ($ringkasan as $label => $nilai): ?>
            <div class="col-6 col-md-4">
                <div class="card">
                    <div class="card-body">
                        <small class="text-muted"><?= $label ?></small>
                        <div class="fs-4 fw-semibold"><?= $nilai ?></div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="mt-4 d-flex gap-2 flex-wrap">
        <a class="btn btn-dark" href="?p=pesanan">Kelola pesanan</a>
        <a class="btn btn-outline-dark" href="?p=produk">Kelola produk</a>
        <a class="btn btn-outline-dark" href="laporan.php">Laporan penjualan</a>
    </div>
<?php endif; ?>

</div></body></html>
