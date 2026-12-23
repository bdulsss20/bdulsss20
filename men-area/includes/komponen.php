<?php


function gambar($p){
  if ($p['gambar']) return '<img src="uploads/' . e($p['gambar']) . '" class="foto card-img-top" alt="' . e($p['nama']) . '">';
  return '<div class="foto card-img-top bg-light d-flex align-items-center justify-content-center text-muted">Belum ada foto</div>'; }


function persen_diskon($p){ return $p['harga_coret'] > $p['harga'] ? round(($p['harga_coret'] - $p['harga']) / $p['harga_coret'] * 100) : 0; }


function kartu($p, $kolom = 'col-6 col-md-3'){
  $d = persen_diskon($p);
  return '<div class="' . $kolom . '"><div class="card h-100">' . gambar($p) . '<div class="card-body d-flex flex-column">'
    . '<h6 class="card-title">' . e($p['nama']) . '</h6><p class="mb-2"><b>' . rp($p['harga']) . '</b>'
    . ($d ? ' <s class="small text-muted">' . rp($p['harga_coret']) . '</s> <span class="badge text-bg-danger">-' . $d . '%</span>' : '')
    . ($p['stok'] <= 0 ? ' <span class="badge text-bg-secondary">Habis</span>' : '') . '</p>'
    . '<a class="btn btn-dark btn-sm mt-auto" href="detail.php?id=' . $p['id'] . '">Lihat detail</a></div></div></div>'; }
