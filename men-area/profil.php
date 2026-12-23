<?php
require_once 'koneksi.php'; wajib_login(); $uid = (int)user()['id']; $ok = ''; $err = '';
$me = $db->query("SELECT * FROM users WHERE id=$uid")->fetch_assoc();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $baru = $_POST['password_baru'] ?? '';
  if ($baru !== '' && !password_verify($_POST['password_lama'] ?? '', $me['password'])) $err = 'Password lama salah.';
  elseif ($baru !== '' && strlen($baru) < 6) $err = 'Password baru minimal 6 karakter.';
  else {
    $st = $db->prepare('UPDATE users SET nama=?, telepon=?, alamat=? WHERE id=?'); $st->bind_param('sssi', $_POST['nama'], $_POST['telepon'], $_POST['alamat'], $uid); $st->execute();
    if ($baru !== '') { $h = password_hash($baru, PASSWORD_DEFAULT); $st = $db->prepare('UPDATE users SET password=? WHERE id=?'); $st->bind_param('si', $h, $uid); $st->execute(); }
    $_SESSION['user']['nama'] = $_POST['nama']; $ok = 'Profil berhasil diperbarui.';
    $me = $db->query("SELECT * FROM users WHERE id=$uid")->fetch_assoc(); } }
$judul = 'Profil'; include 'includes/header.php'; ?>
<div class="row justify-content-center"><div class="col-md-6"><div class="card"><div class="card-body p-4"><h4 class="mb-3">Profil saya</h4>
<?php if ($ok) echo "<div class='alert alert-success'>$ok</div>"; if ($err) echo "<div class='alert alert-danger'>$err</div>"; ?>
<form method="post"><label class="form-label">Email</label><input class="form-control mb-2" value="<?= e($me['email']) ?>" disabled>
<label class="form-label">Nama lengkap</label><input name="nama" class="form-control mb-2" value="<?= e($me['nama']) ?>" required>
<label class="form-label">No. WhatsApp</label><input name="telepon" class="form-control mb-2" value="<?= e($me['telepon']) ?>" required>
<label class="form-label">Alamat</label><textarea name="alamat" class="form-control mb-3" rows="3" required><?= e($me['alamat']) ?></textarea>
<h6>Ganti password (opsional)</h6><input type="password" name="password_lama" class="form-control mb-2" placeholder="Password lama">
<input type="password" name="password_baru" class="form-control mb-3" placeholder="Password baru (min. 6 karakter)"><button class="btn btn-dark">Simpan perubahan</button></form></div></div></div></div>
<?php include 'includes/footer.php'; ?>
