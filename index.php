<?php require 'db.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>POS UMKM - Menu</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body class="bg-light">
  <nav class="navbar navbar-expand-lg navbar-dark" style="background:linear-gradient(90deg,#0d6efd,#0b5ed7);">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">POS UMKM</a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="kasir.php">Kasir</a></li>
          <li class="nav-item"><a class="nav-link" href="produk.php">Produk</a></li>
          <li class="nav-item"><a class="nav-link" href="pelanggan.php">Pelanggan</a></li>
           <li class="nav-item"><a class="nav-link" href="login.php">login</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <main class="container py-5">
    <div class="card shadow-sm rounded-4">
      <div class="card-body">
        <h1 class="h3 mb-3">Selamat datang di Aplikasi Kasir UMKM</h1>
        <p class="text-muted">Gunakan menu di atas untuk membuka kasir, kelola produk, dan pelanggan.</p>
        <div class="row">
          <div class="col-md-4 mb-3">
            <div class="card h-100 border-0 shadow-sm">
              <div class="card-body">
                <h5 class="card-title">Transaksi Cepat</h5>
                <p class="card-text">Buka halaman kasir untuk melakukan penjualan dengan cepat.</p>
                <a href="kasir.php" class="btn btn-primary">Buka Kasir</a>
              </div>
            </div>
          </div>
          <div class="col-md-4 mb-3">
            <div class="card h-100 border-0 shadow-sm">
              <div class="card-body">
                <h5 class="card-title">Kelola Produk</h5>
                <p class="card-text">Tambah, edit, dan hapus produk. Pantau stok real-time.</p>
                <a href="produk.php" class="btn btn-outline-primary">Produk</a>
              </div>
            </div>
          </div>
          <div class="col-md-4 mb-3">
            <div class="card h-100 border-0 shadow-sm">
              <div class="card-body">
                <h5 class="card-title">Pelanggan</h5>
                <p class="card-text">Simpan data pelanggan untuk riwayat transaksi.</p>
                <a href="pelanggan.php" class="btn btn-outline-primary">Pelanggan</a>
              </div>
            </div>
          </div>
          <a href="history.php" class="btn">Riwayat Transaksi</a>
        </div>

        <hr>
        <p class="small text-muted mb-0">ERD disertakan: <code>assets/erd.png</code></p>
      </div>
    </div>
  </main>

  <footer class="text-center py-3 text-muted small">POS UMKM • Blue Modern Theme</footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
