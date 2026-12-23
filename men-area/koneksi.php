<?php
session_start();
ob_start();
require_once __DIR__ . '/config.php';

$db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
if ($db->connect_error) {
  http_response_code(500);
  die('Koneksi database gagal: ' . htmlspecialchars($db->connect_error) . '. Pastikan database "' . DB_NAME . '" sudah dibuat dan di-import dari database.sql.');
}
$db->set_charset('utf8mb4');
$db->query("SET time_zone = '+07:00'");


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

function hapus_foto($f){
  if (!$f) return;
  $path = __DIR__ . '/uploads/' . basename($f);
  if (is_file($path)) @unlink($path); }


function stok_ukuran($db, $pid, $uk){
  $st = $db->prepare('SELECT stok FROM produk_ukuran WHERE produk_id=? AND ukuran=?'); $st->bind_param('is', $pid, $uk); $st->execute();
  $r = $st->get_result()->fetch_row(); return $r ? (int)$r[0] : 0; }

require_once __DIR__ . '/includes/bayar.php';
require_once __DIR__ . '/includes/komponen.php';


foreach ($_SESSION['cart'] ?? [] as $key => $c)
  if (!$db->query('SELECT 1 FROM produk WHERE id=' . (int)$c['id'])->num_rows) unset($_SESSION['cart'][$key]);
