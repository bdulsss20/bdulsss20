<?php
include '_top.php'; $q = $db->real_escape_string(trim($_GET['q'] ?? '')); ?>
<h4 class="mb-3">Data pelanggan</h4><form class="d-flex gap-2 mb-3"><input name="q" class="form-control" placeholder="Cari nama / email..." value="<?= e($_GET['q'] ?? '') ?>"><button class="btn btn-dark">Cari</button></form>
<div class="table-responsive"><table class="table table-bordered bg-white"><tr><th>Nama</th><th>Email</th><th>WhatsApp</th><th>Alamat</th><th>Terdaftar</th><th>Pesanan</th><th>Total belanja</th></tr>
<?php $r = $db->query("SELECT u.*, (SELECT COUNT(*) FROM pesanan WHERE user_id=u.id) jml, (SELECT COALESCE(SUM(total),0) FROM pesanan WHERE user_id=u.id AND status IN " . SUDAH_BAYAR . ") belanja FROM users u WHERE u.role='pelanggan' AND (u.nama LIKE '%$q%' OR u.email LIKE '%$q%') ORDER BY u.id DESC");
if (!$r->num_rows) echo '<tr><td colspan="7" class="text-center text-muted">Belum ada pelanggan terdaftar.</td></tr>';
foreach ($r as $x): ?><tr><td><?= e($x['nama']) ?></td><td><?= e($x['email']) ?></td><td><?= e($x['telepon']) ?></td><td class="small"><?= e($x['alamat']) ?></td><td><?= date('d M Y', strtotime($x['created_at'])) ?></td><td><?= $x['jml'] ?></td><td><?= rp($x['belanja']) ?></td></tr><?php endforeach; ?></table></div></div></body></html>
