<?php require 'db.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$sale_res = $mysqli->query("SELECT * FROM penjualan WHERE PenjualanID=$id");
if (!$sale_res) { echo 'Penjualan tidak ditemukan'; exit; }
$sale = $sale_res->fetch_object();
$details = $mysqli->query("SELECT d.*, p.NamaProduk FROM detailpenjualan d JOIN produk p ON d.ProdukID=p.ProdukID WHERE d.PenjualanID=$id");
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Struk #<?= $id ?></title></head>
<body onload="window.print()">
  <h3>Struk Penjualan #<?= $id ?></h3>
  <div>Tanggal: <?= $sale->TanggalPenjualan ?></div>
  <table>
    <thead><tr><th>Produk</th><th>Qty</th><th>Subtotal</th></tr></thead>
    <tbody>
    <?php while($d = $details->fetch_object()): ?>
      <tr><td><?= htmlspecialchars($d->NamaProduk) ?></td><td><?= $d->JumlahProduk ?></td><td><?= number_format($d->Subtotal,2) ?></td></tr>
    <?php endwhile; ?>
    </tbody>
  </table>
  <div>Total: <?= number_format($sale->TotalHarga,2) ?></div>
  <div>Bayar: <?= number_format($sale->Pembayaran,2) ?></div>
  <div>Kembalian: <?= number_format($sale->Kembalian,2) ?></div>
</body></html>
