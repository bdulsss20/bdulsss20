<?php $judul = 'Daftar'; include 'includes/header.php'; $err = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $st = $db->prepare('SELECT id FROM users WHERE email=?'); $st->bind_param('s', $_POST['email']); $st->execute();
  if ($st->get_result()->num_rows) $err = 'Email sudah terdaftar.';
  elseif (strlen($_POST['password']) < 6) $err = 'Password minimal 6 karakter.';
  elseif ($_POST['password'] != $_POST['ulang']) $err = 'Konfirmasi password tidak sama.';
  else {
    $h = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $st = $db->prepare("INSERT INTO users(nama,email,telepon,alamat,password,role) VALUES(?,?,?,?,?,'pelanggan')");
    $st->bind_param('sssss', $_POST['nama'], $_POST['email'], $_POST['telepon'], $_POST['alamat'], $h); $st->execute();
    session_regenerate_id(true);
    $_SESSION['user'] = ['id' => $db->insert_id, 'nama' => $_POST['nama'], 'role' => 'pelanggan'];
    header('Location: index.php'); exit; } } ?>
<div class="row justify-content-center"><div class="col-md-6"><div class="card shadow-sm"><div class="card-body p-4">
<h4 class="mb-3">Daftar akun pelanggan</h4><?php if ($err) echo "<div class='alert alert-danger'>$err</div>"; ?>
<form method="post"><div class="row g-3">
<div class="col-12"><label class="form-label">Nama lengkap</label><input name="nama" class="form-control" required></div>
<div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
<div class="col-md-6"><label class="form-label">No. WhatsApp</label><input name="telepon" class="form-control" required></div>
<div class="col-12"><label class="form-label">Alamat pengiriman</label><textarea name="alamat" class="form-control" rows="2" required></textarea></div>
<div class="col-md-6"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
<div class="col-md-6"><label class="form-label">Ulangi password</label><input type="password" name="ulang" class="form-control" required></div>
<div class="col-12"><button class="btn btn-dark w-100">Daftar</button></div></div></form>
<p class="small mt-3 mb-0">Sudah punya akun? <a href="login.php">Masuk</a></p></div></div></div></div>
<?php include 'includes/footer.php'; ?>
