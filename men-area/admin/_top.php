<?php
require_once __DIR__ . '/../koneksi.php'; wajib_login('admin'); ?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Men Area</title>
<link href="../assets/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="../assets/icons/bootstrap-icons.min.css">
<script defer src="../assets/js/bootstrap.bundle.min.js"></script></head><body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark d-print-none"><div class="container"><a class="navbar-brand fw-bold" href="index.php">ADMIN MEN AREA</a>
<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#am"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="am"><div class="navbar-nav ms-auto">
<a class="nav-link" href="index.php">Dashboard</a><a class="nav-link" href="kategori.php">Kategori</a><a class="nav-link" href="index.php?p=produk">Produk</a><a class="nav-link" href="index.php?p=pesanan">Pesanan</a>
<a class="nav-link" href="pelanggan.php">Pelanggan</a><a class="nav-link" href="laporan.php">Laporan</a><a class="nav-link" href="../index.php">Lihat toko</a><a class="nav-link" href="../logout.php">Keluar</a></div></div></div></nav><div class="container py-4">
