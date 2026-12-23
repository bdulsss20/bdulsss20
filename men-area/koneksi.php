<?php
session_start();
ob_start();
require_once __DIR__ . '/config.php';

$db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($db->connect_error) die('Koneksi database gagal: ' . $db->connect_error);
$db->set_charset('utf8mb4');


function rp($n){ return 'Rp ' . number_format($n, 0, ',', '.'); }
function e($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
function user(){ return $_SESSION['user'] ?? null; }
function aset($f){ return file_exists(__DIR__ . '/assets/img/' . $f) ? 'assets/img/' . $f : ''; }


function wajib_login($role = null){
  $u = user();
  if (!$u || ($role && $u['role'] != $role)) {
    header('Location: ' . ($role ? '../' : '') . 'login.php?next=' . urlencode(basename($_SERVER['PHP_SELF']))); exit; } }


function simpan_foto($tmp, $nama){
  $ext = strtolower(pathinfo($nama, PATHINFO_EXTENSION));
  if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp']) || !$tmp || !@getimagesize($tmp)) return '';
  $f = uniqid() . '.' . $ext;
  return move_uploaded_file($tmp, __DIR__ . '/uploads/' . $f) ? $f : ''; }


function stok_ukuran($db, $pid, $uk){
  $st = $db->prepare('SELECT stok FROM produk_ukuran WHERE produk_id=? AND ukuran=?'); $st->bind_param('is', $pid, $uk); $st->execute();
  $r = $st->get_result()->fetch_row(); return $r ? (int)$r[0] : 0; }

require_once __DIR__ . '/includes/bayar.php';
require_once __DIR__ . '/includes/komponen.php';


foreach ($_SESSION['cart'] ?? [] as $key => $c)
  if (!$db->query('SELECT 1 FROM produk WHERE id=' . (int)$c['id'])->num_rows) unset($_SESSION['cart'][$key]);
