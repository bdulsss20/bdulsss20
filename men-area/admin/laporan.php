<?php
require_once '../koneksi.php'; wajib_login('admin');
$alur = ['Menunggu', 'Dibayar', 'Dikirim', 'Selesai', 'Batal'];
$dari = preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['dari'] ?? '') ? $_GET['dari'] : date('Y-m-01');
$sampai = preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['sampai'] ?? '') ? $_GET['sampai'] : date('Y-m-d');
$sf = $_GET['status'] ?? 'terbayar';
$cond = $sf == 'semua' ? '1' : (in_array($sf, $alur) ? "status='$sf'" : SUDAH_BAYAR);
$w = "DATE(created_at) BETWEEN '$dari' AND '$sampai' AND $cond";
$rows = $db->query("SELECT * FROM pesanan WHERE $w ORDER BY created_at");
$tot = $db->query("SELECT COUNT(*), COALESCE(SUM(total),0) FROM pesanan WHERE $w")->fetch_row();
$top = $db->query("SELECT nama, SUM(qty) q, SUM(qty*harga) t FROM pesanan_item WHERE pesanan_id IN (SELECT id FROM pesanan WHERE $w) GROUP BY nama ORDER BY q DESC LIMIT 10");
$ket = ['terbayar' => 'Sudah dibayar', 'semua' => 'Semua status'][$sf] ?? $sf;
if (($_GET['export'] ?? '') == 'excel') {
  header('Content-Type: application/vnd.ms-excel; charset=utf-8'); header('Content-Disposition: attachment; filename="laporan-penjualan-' . $dari . '_sd_' . $sampai . '.xls"');
  echo "\xEF\xBB\xBF<html><head><meta charset='utf-8'></head><body><table border='1'><tr><th colspan='7'>LAPORAN PENJUALAN MEN AREA</th></tr><tr><td colspan='7'>Periode: $dari s/d $sampai | Status: " . e($ket) . '</td></tr>';
  echo '<tr><th>No</th><th>Kode</th><th>Tanggal</th><th>Pelanggan</th><th>Metode</th><th>Status</th><th>Total (Rp)</th></tr>'; $no = 0;
  foreach ($rows as $r) { $no++; echo "<tr><td>$no</td><td>" . e($r['kode']) . "</td><td>{$r['created_at']}</td><td>" . e($r['nama']) . '</td><td>' . e($r['metode']) . "</td><td>{$r['status']}</td><td>{$r['total']}</td></tr>"; }
  echo "<tr><th colspan='6'>TOTAL ({$tot[0]} pesanan)</th><th>{$tot[1]}</th></tr></table></body></html>"; exit; }
include '_top.php'; ?>
<div class="d-print-none"><h4 class="mb-3">Laporan penjualan</h4>
<form class="row g-2 mb-3"><div class="col-md-3"><label class="form-label small">Dari tanggal</label><input type="date" name="dari" class="form-control" value="<?= $dari ?>"></div>
<div class="col-md-3"><label class="form-label small">Sampai tanggal</label><input type="date" name="sampai" class="form-control" value="<?= $sampai ?>"></div>
<div class="col-md-3"><label class="form-label small">Status</label><select name="status" class="form-select"><option value="terbayar">Sudah dibayar</option><option value="semua" <?= $sf == 'semua' ? 'selected' : '' ?>>Semua status</option>
<?php foreach ($alur as $s) echo '<option' . ($s == $sf ? ' selected' : '') . ">$s</option>"; ?></select></div>
<div class="col-md-3 d-flex align-items-end gap-2"><button class="btn btn-dark">Tampilkan</button>
<a class="btn btn-success" href="?<?= e(http_build_query(['dari' => $dari, 'sampai' => $sampai, 'status' => $sf, 'export' => 'excel'])) ?>">Excel</a>
<button type="button" class="btn btn-danger" onclick="window.print()">PDF / Cetak</button></div></form></div>
<div class="bg-white p-4 border"><div class="text-center mb-3"><h4 class="fw-bold mb-0">LAPORAN PENJUALAN MEN AREA</h4><small><?= ALAMAT ?></small><br>
<small>Periode <?= date('d M Y', strtotime($dari)) ?> s/d <?= date('d M Y', strtotime($sampai)) ?> &bull; <?= e($ket) ?></small></div>
<div class="row g-3 mb-3"><div class="col-6"><div class="border p-3"><small class="text-muted">Jumlah pesanan</small><div class="fs-4 fw-semibold"><?= $tot[0] ?></div></div></div>
<div class="col-6"><div class="border p-3"><small class="text-muted">Total penjualan</small><div class="fs-4 fw-semibold"><?= rp($tot[1]) ?></div></div></div></div>
<table class="table table-bordered table-sm"><tr><th>No</th><th>Kode</th><th>Tanggal</th><th>Pelanggan</th><th>Metode</th><th>Status</th><th class="text-end">Total</th></tr>
<?php $no = 0; foreach ($rows as $r) { $no++; ?><tr><td><?= $no ?></td><td><?= e($r['kode']) ?></td><td><?= date('d/m/Y H:i', strtotime($r['created_at'])) ?></td><td><?= e($r['nama']) ?></td><td><?= e($r['metode']) ?></td><td><?= $r['status'] ?></td><td class="text-end"><?= rp($r['total']) ?></td></tr><?php }
if (!$no) echo '<tr><td colspan="7" class="text-center text-muted">Tidak ada data pada periode ini.</td></tr>'; ?>
<tr><th colspan="6" class="text-end">TOTAL</th><th class="text-end"><?= rp($tot[1]) ?></th></tr></table>
<h6 class="mt-4">Produk terlaris</h6><table class="table table-bordered table-sm"><tr><th>Produk</th><th>Terjual</th><th class="text-end">Nilai penjualan</th></tr>
<?php $ada = false; foreach ($top as $t) { $ada = true; ?><tr><td><?= e($t['nama']) ?></td><td><?= $t['q'] ?></td><td class="text-end"><?= rp($t['t']) ?></td></tr><?php }
if (!$ada) echo '<tr><td colspan="3" class="text-center text-muted">Tidak ada data.</td></tr>'; ?></table></div></div></body></html>
