<?php require 'db.php';
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['NamaPelanggan'])){
  $n = $_POST['NamaPelanggan']; $a = $_POST['Alamat']; $t = $_POST['NomorTelepon'];
  $stmt = $mysqli->prepare('INSERT INTO pelanggan (NamaPelanggan, Alamat, NomorTelepon) VALUES (?,?,?)');
  $stmt->bind_param('sss', $n,$a,$t); $stmt->execute(); header('Location: pelanggan.php'); exit;
}
if (isset($_GET['delete'])){ $id=(int)$_GET['delete']; $mysqli->query("DELETE FROM pelanggan WHERE PelangganID=$id"); header('Location: pelanggan.php'); exit; }
$rs = $mysqli->query('SELECT * FROM pelanggan ORDER BY PelangganID DESC');
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Pelanggan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="bg-light">
  <nav class="navbar navbar-dark" style="background:linear-gradient(90deg,#0d6efd,#0b5ed7);"><div class="container"><a class="navbar-brand" href="index.php">POS UMKM</a></div></nav>
  <main class="container my-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <h4>Pelanggan</h4>
        <form method="post" class="row g-2 align-items-end mb-3">
          <div class="col"><input name="NamaPelanggan" placeholder="Nama" required class="form-control"></div>
          <div class="col"><input name="NomorTelepon" placeholder="No. Telepon" class="form-control"></div>
          <div class="col"><input name="Alamat" placeholder="Alamat" class="form-control"></div>
          <div class="col-auto"><button type="submit" class="btn btn-primary">Tambah</button></div>
        </form>

        <div class="table-responsive">
          <table class="table table-hover">
            <thead><tr><th>ID</th><th>Nama</th><th>Telp</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php while($p = $rs->fetch_object()): ?>
              <tr>
                <td><?= $p->PelangganID ?></td>
                <td><?= htmlspecialchars($p->NamaPelanggan) ?></td>
                <td><?= htmlspecialchars($p->NomorTelepon) ?></td>
                <td><a href="?delete=<?= $p->PelangganID ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">Hapus</a></td>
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
