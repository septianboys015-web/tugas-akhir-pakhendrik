<?php require 'db.php';
$prods = $mysqli->query('SELECT ProdukID, NamaProduk, Harga, Stok FROM produk');
$pel = $mysqli->query('SELECT PelangganID, NamaPelanggan FROM pelanggan');
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Kasir</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body class="bg-light">
  <nav class="navbar navbar-expand-lg navbar-dark" style="background:linear-gradient(90deg,#0d6efd,#0b5ed7);">
    <div class="container">
      <a class="navbar-brand" href="index.php">POS UMKM</a>
    </div>
  </nav>

  <main class="container my-4">
    <div class="row g-3">
      <div class="col-lg-8">
        <div class="card shadow-sm">
          <div class="card-header bg-white">
            <h5 class="mb-0">Produk</h5>
          </div>
          <div class="card-body">
            <div class="row row-cols-1 row-cols-md-2 g-3" id="product-list">
              <?php while($p = $prods->fetch_object()): ?>
                <div class="col">
                  <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                      <div class="d-flex justify-content-between align-items-start">
                        <h6 class="card-title mb-1"><?= htmlspecialchars($p->NamaProduk) ?></h6>
                        <span class="badge bg-info text-dark">Stok: <?= $p->Stok ?></span>
                      </div>
                      <p class="mb-2 text-primary fw-bold">Rp <?= number_format($p->Harga,0,',','.') ?></p>
                      <div class="mt-auto">
                        <button class="btn btn-sm btn-primary add-btn" data-id="<?= $p->ProdukID ?>" data-name="<?= htmlspecialchars($p->NamaProduk) ?>" data-price="<?= $p->Harga ?>" data-stok="<?= $p->Stok ?>">Tambah</button>
                      </div>
                    </div>
                  </div>
                </div>
              <?php endwhile; ?>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="card shadow-sm">
          <div class="card-header bg-white">
            <h5 class="mb-0">Keranjang</h5>
          </div>
          <div class="card-body">
            <div id="cart-items" class="mb-3"></div>
            <div class="d-flex justify-content-between align-items-center mb-3">
              <div>Total:</div>
              <div class="fw-bold">Rp <span id="total">0</span></div>
            </div>
            <div class="mb-2">
              <label class="form-label">Pelanggan</label>
              <select id="pelanggan" class="form-select">
                <option value="">(Walk-in)</option>
                <?php while($c = $pel->fetch_object()): ?>
                  <option value="<?= $c->PelangganID ?>"><?= htmlspecialchars($c->NamaPelanggan) ?></option>
                <?php endwhile; ?>
              </select>
            </div>
            <div class="mb-2">
              <label class="form-label">Bayar</label>
              <input id="bayar" type="number" step="0.01" class="form-control">
            </div>
            <button id="checkout" class="btn btn-success w-100">Checkout</button>
          </div>
        </div>

        <div class="mt-3 text-center small text-muted">Tip: klik produk untuk ditambah ke keranjang</div>
      </div>
    </div>
  </main>

  <script src="assets/script.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
