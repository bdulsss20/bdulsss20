<?php
require_once __DIR__ . '/../koneksi.php';
$u = user(); $judul = $judul ?? NAMA_TOKO;
$jml = array_sum(array_column($_SESSION['cart'] ?? [], 'qty'));
$kats = $db->query('SELECT * FROM kategori ORDER BY id'); $laman = basename($_SERVER['PHP_SELF']);
$aktif = fn($f) => $laman == $f ? ' active' : ''; ?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($judul) ?> | <?= NAMA_TOKO ?></title>
<link rel="stylesheet" href="assets/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/icons/bootstrap-icons.min.css">
<link rel="stylesheet" href="assets/css/style.css"></head>
<?php $depan = $laman == 'index.php'; $ke = $depan ? '' : 'index.php'; ?>
<body<?= $depan ? ' data-bs-spy="scroll" data-bs-target="#menu" data-bs-smooth-scroll="true" tabindex="0"' : '' ?>>

<nav class="navbar navbar-expand-lg bg-dark navbar-dark sticky-top"><div class="container">
<a class="navbar-brand fw-bold" href="index.php"><?= NAMA_TOKO ?></a>
<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="menu">
<ul class="navbar-nav me-auto">
<?php foreach (['beranda' => 'Beranda', 'produk' => 'Produk', 'tentang' => 'Tentang', 'lokasi' => 'Lokasi', 'bantuan' => 'Bantuan'] as $id => $teks): ?>
<li class="nav-item"><a class="nav-link" href="<?= "$ke#$id" ?>"><?= $teks ?></a></li>
<?php endforeach; ?>
</ul>
<form class="d-flex my-2 my-lg-0 me-lg-3" action="produk.php">
<input class="form-control form-control-sm me-1" name="q" placeholder="Cari produk..." value="<?= e($_GET['q'] ?? '') ?>">
<button class="btn btn-outline-light btn-sm"><i class="bi bi-search"></i></button></form>
<a class="btn btn-outline-light btn-sm me-2" href="keranjang.php"><i class="bi bi-cart"></i> Keranjang (<?= $jml ?>)</a>
<?php if ($u): ?><div class="dropdown d-inline-block">
<a class="btn btn-light btn-sm dropdown-toggle" href="#" data-bs-toggle="dropdown"><?= e(explode(' ', $u['nama'])[0]) ?></a>
<ul class="dropdown-menu dropdown-menu-end">
<?php if ($u['role'] == 'admin'): ?><li><a class="dropdown-item" href="admin/index.php">Dashboard admin</a></li><?php endif; ?>
<li><a class="dropdown-item" href="pesanan.php">Pesanan saya</a></li>
<li><a class="dropdown-item" href="profil.php">Profil saya</a></li>
<li><a class="dropdown-item" href="logout.php">Keluar</a></li></ul></div>
<?php else: ?><a class="btn btn-light btn-sm me-1" href="login.php">Masuk</a><a class="btn btn-outline-light btn-sm" href="register.php">Daftar</a><?php endif; ?>
</div></div></nav>

<main class="<?= $depan ? '' : 'container py-4' ?>">
<?php if (!$depan): ?><h3 class="mb-3"><?= e($judul) ?></h3><?php endif; ?>
