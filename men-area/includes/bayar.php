<?php
define('SUDAH_BAYAR', "(status IN ('Dibayar','Selesai') OR (status='Dikirim' AND metode<>'COD'))");

function daftar_metode()
{
    return [
        'Transfer' => 'Transfer bank',
        'COD'      => 'COD (bayar di tempat)',
    ];
}

function alur_status($metode)
{
    if ($metode == 'COD') {
        return ['Menunggu', 'Dikirim', 'Selesai'];
    }
    return ['Menunggu', 'Dibayar', 'Dikirim', 'Selesai'];
}

function batalkan_pesanan($db, $id)
{
    $id = (int)$id;
    $db->query("UPDATE pesanan SET status='Batal' WHERE id=$id AND status NOT IN ('Batal','Selesai')");

    if ($db->affected_rows != 1) {
        return;
    }

    foreach ($db->query("SELECT produk_id, ukuran, qty FROM pesanan_item WHERE pesanan_id=$id") as $item) {
        $st = $db->prepare('UPDATE produk_ukuran SET stok = stok + ? WHERE produk_id=? AND ukuran=?');
        $st->bind_param('iis', $item['qty'], $item['produk_id'], $item['ukuran']);
        $st->execute();

        $pid = (int)$item['produk_id'];
        $db->query("UPDATE produk SET stok = (SELECT COALESCE(SUM(stok),0) FROM produk_ukuran WHERE produk_id=$pid) WHERE id=$pid");
    }
}

function ubah_status($db, $id, $status)
{
    $id = (int)$id;
    $pesanan = $db->query("SELECT status, metode FROM pesanan WHERE id=$id")->fetch_assoc();

    if (!$pesanan || $pesanan['status'] == 'Batal') {
        return;
    }

    if ($status == 'Batal') {
        batalkan_pesanan($db, $id);
        return;
    }

    if (in_array($status, alur_status($pesanan['metode']))) {
        $st = $db->prepare('UPDATE pesanan SET status=? WHERE id=?');
        $st->bind_param('si', $status, $id);
        $st->execute();
    }
}
