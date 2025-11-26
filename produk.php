<?php require 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action']==='add'){
    $nama = $_POST['NamaProduk'];
    $harga = (float)$_POST['Harga'];
    $stok = (int)$_POST['Stok'];
    $stmt = $mysqli->prepare("INSERT INTO produk (NamaProduk, Harga, Stok) VALUES (?, ?, ?)");
    $stmt->bind_param('sdi', $nama, $harga, $stok);
    $stmt->execute();
    header('Location: produk.php'); exit;
}

if (isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    $mysqli->query("DELETE FROM produk WHERE ProdukID = $id");
    header('Location: produk.php'); exit;
}

$prods = $mysqli->query('SELECT * FROM produk ORDER BY ProdukID DESC');
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Produk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="bg-light">
  <nav class="navbar navbar-dark" style="background:linear-gradient(90deg,#0d6efd,#0b5ed7);"><div class="container"><a class="navbar-brand" href="index.php">POS UMKM</a></div></nav>
  <main class="container my-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <h4>Produk</h4>
        <form method="post" class="row g-2 align-items-end mb-3">
          <input type="hidden" name="action" value="add">
          <div class="col"><input name="NamaProduk" placeholder="Nama Produk" required class="form-control"></div>
          <div class="col"><input name="Harga" type="number" step="0.01" placeholder="Harga" required class="form-control"></div>
          <div class="col"><input name="Stok" type="number" placeholder="Stok" required class="form-control"></div>
          <div class="col-auto"><button type="submit" class="btn btn-primary">Tambah</button></div>
        </form>

        <div class="table-responsive">
          <table class="table table-striped">
            <thead><tr><th>ID</th><th>Nama</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php while($r = $prods->fetch_object()): ?>
              <tr>
                <td><?= $r->ProdukID ?></td>
                <td><?= htmlspecialchars($r->NamaProduk) ?></td>
                <td>Rp <?= number_format($r->Harga,0,',','.') ?></td>
                <td><?= $r->Stok ?></td>
                <td><a href="?delete=<?= $r->ProdukID ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">Hapus</a></td>
              </tr>
            <?php endwhile; ?>
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
