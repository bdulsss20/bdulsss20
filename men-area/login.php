<?php $judul = 'Masuk'; include 'includes/header.php'; $err = '';
$next = $_GET['next'] ?? $_POST['next'] ?? ''; if (!preg_match('/^[a-z_]+\.php$/', $next)) $next = 'index.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $st = $db->prepare('SELECT * FROM users WHERE email=?'); $st->bind_param('s', $_POST['email']); $st->execute();
  $a = $st->get_result()->fetch_assoc();
  if ($a && password_verify($_POST['password'], $a['password'])) {
    session_regenerate_id(true);
    $_SESSION['user'] = ['id' => $a['id'], 'nama' => $a['nama'], 'role' => $a['role']];
    header('Location: ' . ($a['role'] == 'admin' ? 'admin/index.php' : $next)); exit; }
  $err = 'Email atau password salah.'; } ?>
<div class="row justify-content-center"><div class="col-md-5"><div class="card shadow-sm"><div class="card-body p-4">
<h4 class="mb-3">Masuk</h4><?php if ($err) echo "<div class='alert alert-danger'>$err</div>"; ?>
<form method="post"><input type="hidden" name="next" value="<?= e($next) ?>">
<div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
<div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
<button class="btn btn-dark w-100">Masuk</button></form>
<p class="small mt-3 mb-0">Belum punya akun? <a href="register.php">Daftar sekarang</a></p></div></div></div></div>
<?php include 'includes/footer.php'; ?>
