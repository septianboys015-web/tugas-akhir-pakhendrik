<?php
require 'db.php';
header('Content-Type: application/json');
$input = json_decode(file_get_contents('php://input'), true);
if (!$input) { http_response_code(400); echo json_encode(['error'=>'Invalid input']); exit; }
$pelangganId = isset($input['pelangganId']) && $input['pelangganId']!=='' ? (int)$input['pelangganId'] : null;
$items = $input['items'] ?? [];
$payment = isset($input['pembayaran']) ? (float)$input['pembayaran'] : 0.0;

if (!is_array($items) || count($items)===0){ http_response_code(400); echo json_encode(['error'=>'Cart kosong']); exit; }

$mysqli->begin_transaction();
try{
    $ids = array_map(function($i){ return (int)$i['produkId']; }, $items);
    $ids_list = implode(',', $ids);
    $rows = [];
    $res = $mysqli->query("SELECT ProdukID, Harga, Stok FROM produk WHERE ProdukID IN ($ids_list) FOR UPDATE");
    while($r = $res->fetch_object()) $rows[$r->ProdukID] = $r;

    $total = 0;
    foreach($items as $it){
        $pid = (int)$it['produkId']; $qty = (int)$it['qty'];
        if (!isset($rows[$pid])) throw new Exception('Produk tidak ditemukan: '.$pid);
        if ($rows[$pid]->Stok < $qty) throw new Exception('Stok tidak cukup untuk produk: '.$pid);
        $total += $rows[$pid]->Harga * $qty;
    }

    if ($payment < $total) throw new Exception('Pembayaran kurang');
    $kembalian = $payment - $total;

    $stmt = $mysqli->prepare('INSERT INTO penjualan (TanggalPenjualan, TotalHarga, PelangganID, Pembayaran, Kembalian, Status) VALUES (NOW(), ?, ?, ?, ?, ?)');
    $status = 'lunas';
    $stmt->bind_param('iddds', $total, $pelangganId, $payment, $kembalian, $status);
    $stmt->execute();
    $penjualanId = $mysqli->insert_id;

    $ins = $mysqli->prepare('INSERT INTO detailpenjualan (PenjualanID, ProdukID, JumlahProduk, Subtotal) VALUES (?,?,?,?)');
    $upd = $mysqli->prepare('UPDATE produk SET Stok = Stok - ? WHERE ProdukID = ?');
    foreach($items as $it){
        $pid = (int)$it['produkId']; $qty = (int)$it['qty'];
        $price = $rows[$pid]->Harga;
        $subtotal = $price * $qty;
        $ins->bind_param('iiid', $penjualanId, $pid, $qty, $subtotal);
        $ins->execute();
        $upd->bind_param('ii', $qty, $pid);
        $upd->execute();
    }

    $mysqli->commit();
    echo json_encode(['success'=>true,'penjualanId'=>$penjualanId,'total'=>$total,'kembalian'=>$kembalian]);
} catch(Exception $e){
    $mysqli->rollback();
    http_response_code(400);
    echo json_encode(['error'=>$e->getMessage()]);
}
