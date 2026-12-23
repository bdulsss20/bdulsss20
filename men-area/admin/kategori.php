<?php
include '_top.php'; $pesan = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $id = (int)$_POST['id']; $nama = trim($_POST['nama']);
  if ($nama !== '') { if ($id) { $st = $db->prepare('UPDATE kategori SET nama=? WHERE id=?'); $st->bind_param('si', $nama, $id); } else { $st = $db->prepare('INSERT INTO kategori(nama) VALUES(?)'); $st->bind_param('s', $nama); } $st->execute(); }
  header('Location: kategori.php'); exit; }
if (isset($_GET['hapus'])) { $h = (int)$_GET['hapus'];
  if ($db->query("SELECT COUNT(*) FROM produk WHERE kategori_id=$h")->fetch_row()[0] > 0) $pesan = 'Kategori tidak bisa dihapus karena masih dipakai produk.';
  else { $db->query("DELETE FROM kategori WHERE id=$h"); header('Location: kategori.php'); exit; } }
$edit = isset($_GET['edit']) ? $db->query('SELECT * FROM kategori WHERE id=' . (int)$_GET['edit'])->fetch_assoc() : null; ?>
<h4 class="mb-3">Kategori produk</h4><?php if ($pesan) echo "<div class='alert alert-danger'>$pesan</div>"; ?>
<form method="post" class="row g-2 mb-4" style="max-width:520px"><input type="hidden" name="id" value="<?= $edit['id'] ?? 0 ?>">
<div class="col"><input name="nama" class="form-control" placeholder="Nama kategori, contoh: Kaos" value="<?= e($edit['nama'] ?? '') ?>" required></div>
<div class="col-auto"><button class="btn btn-dark"><?= $edit ? 'Simpan perubahan' : '+ Tambah' ?></button><?php if ($edit) echo ' <a class="btn btn-outline-dark" href="kategori.php">Batal</a>'; ?></div></form>
<table class="table table-bordered bg-white" style="max-width:620px"><tr><th>Kategori</th><th>Jumlah produk</th><th></th></tr>
<?php foreach ($db->query('SELECT k.*, (SELECT COUNT(*) FROM produk WHERE kategori_id=k.id) jml FROM kategori k ORDER BY k.id') as $k): ?>
<tr><td><?= e($k['nama']) ?></td><td><?= $k['jml'] ?></td><td><a class="btn btn-sm btn-outline-dark" href="?edit=<?= $k['id'] ?>">Edit</a> <a class="btn btn-sm btn-outline-danger" href="?hapus=<?= $k['id'] ?>" onclick="return confirm('Hapus kategori ini?')">Hapus</a></td></tr><?php endforeach; ?></table></div></body></html>
