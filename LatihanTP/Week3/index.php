<?php
session_start();

if (!isset($_SESSION['login']) && isset($_COOKIE['user_login'])) {
  $_SESSION['login'] = true;
  $_SESSION['username'] = $_COOKIE['user_login'];
}

$is_login = isset($_SESSION['login']);
?>

<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Manajemen Sepatu</title>
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
    crossorigin="anonymous" />
  <link rel="stylesheet" href="style.css" />
</head>

<body class="bg-light d-flex flex-column min-vh-100">
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container d-flex justify-content-between">
      <a class="navbar-brand fw-bold" href="#">Zidan Shoes</a>
      <div>
        <button
          class="btn btn-outline-warning btn-sm me-2"
          data-bs-toggle="modal"
          data-bs-target="#wishlistModal"
          onclick="tampilkanWishlist()">
          Wishlist (<span id="wishlist-count">0</span>)
        </button>
        <button id="btn-theme" class="btn btn-outline-light btn-sm">
          Mode Gelap
        </button>
        <?php if ($is_login): ?>
          <span class="text-white me-2">Halo, <?= $_SESSION['username']; ?>!</span>
          <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        <?php else: ?>
          <a href="login.php" class="btn btn-warning btn-sm">Login</a>
        <?php endif; ?>
      </div>
    </div>
  </nav>

  <div
    class="modal fade"
    id="wishlistModal"
    tabindex="-1"
    aria-labelledby="wishlistModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="wishlistModalLabel">
            Daftar Wishlist Saya
          </h5>
          <button
            type="button"
            class="btn-close"
            data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <ul class="list-group" id="daftar-wishlist"></ul>
        </div>
        <div class="modal-footer">
          <button
            type="button"
            class="btn btn-secondary"
            data-bs-dismiss="modal">
            Tutup
          </button>
          <button
            type="button"
            class="btn btn-danger"
            onclick="hapusWishlist()">
            Hapus Wishlist
          </button>
        </div>
      </div>
    </div>
  </div>

  <div class="position-relative mb-5" style="height: 50vh">
    <img
      src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSUGkD5bZV7wnbxw-J9y19pdNZYiGgx589XUA&s"
      class="w-100 h-100 object-fit-cover"
      alt="" />
    <div
      class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-50"></div>
    <div
      class="position-absolute top-50 start-50 translate-middle text-center text-white w-100 px-3">
      <h1 class="fw-bold display-5">Sistem Manajemen Sepatu</h1>
      <p class="lead mb-0">Jual Beli Sepatu Second Original</p>
    </div>
  </div>

  <main class="container mb-5 flex-grow-1">
    <div class="row g-3 mb-5">
      <div class="col-12 col-md-4">
        <div class="card bg-primary text-white shadow-sm border-0 h-100">
          <div class="card-body text-center">
            <h5 class="card-title">Total Produk</h5>
            <h2 class="fw-bold mb-0">2</h2>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-4">
        <div class="card bg-success text-white shadow-sm border-0 h-100">
          <div class="card-body text-center">
            <h5 class="card-title">Stok Tersedia</h5>
            <h2 class="fw-bold mb-0">39</h2>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-4">
        <div class="card bg-warning text-white shadow-sm border-0 h-100">
          <div class="card-body text-center">
            <h5 class="card-title">Kategori</h5>
            <h2 class="fw-bold mb-0">2</h2>
          </div>
        </div>
      </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="mb-0">Daftar Sepatu</h2>
    </div>

    <div class="row g-4">
      <div class="col-12 col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm border-0">
          <img
            src="https://i.pinimg.com/736x/57/12/d3/5712d32258b96e1674b259929786d85a.jpg"
            class="card-img-top"
            alt="Sepatu Padel"
            style="height: 200px; object-fit: cover" />
          <div class="card-body d-flex flex-column">
            <h5 class="card-title fw-bold">Sepatu Padel Adidas</h5>
            <p class="card-text text-muted mb-1">Kategori: Formal</p>
            <p class="card-text mb-2 stok-text">
              Stok: <strong class="stok-angka">0</strong> Pasang
            </p>
            <h5 class="text-danger mb-3">Rp 3.500.000</h5>
            <div class="d-flex justify-content-between mt-auto">
              <button class="btn btn-primary w-50 me-2 tombol-beli">
                Beli
              </button>
              <button class="btn btn-outline-danger w-50 tombol-wishlist">
                Wishlist
              </button>
            </div>
          </div>
        </div>
      </div>

      <div class="col-12 col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm border-0">
          <img
            src="https://down-id.img.susercontent.com/file/8ee34f903f0e35596403267073f749ea@resize_w450_nl.webp"
            class="card-img-top"
            alt="Sepatu Sneakers"
            style="height: 200px; object-fit: cover" />
          <div class="card-body d-flex flex-column">
            <h5 class="card-title fw-bold">Sepatu Futsal Mercurial</h5>
            <p class="card-text text-muted mb-1">Kategori: Kasual</p>
            <p class="card-text mb-2 stok-text">
              Stok: <strong class="stok-angka">15</strong> Pasang
            </p>
            <h5 class="text-success mb-3">Rp 2.000.000</h5>
            <div class="d-flex justify-content-between mt-auto">
              <button class="btn btn-primary w-50 me-2 tombol-beli">
                Beli
              </button>
              <button class="btn btn-outline-danger w-50 tombol-wishlist">
                Wishlist
              </button>
            </div>
          </div>
        </div>
      </div>

      <div class="col-12 col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm border-0">
          <img
            src="https://i.pinimg.com/736x/d1/dd/e6/d1dde63f7ff63a89d967dc7878c7f8b8.jpg"
            class="card-img-top"
            alt="Nike Air Jordan"
            style="height: 200px; object-fit: cover" />
          <div class="card-body d-flex flex-column">
            <h5 class="card-title fw-bold">Sepatu Basket KOBE 5</h5>
            <p class="card-text text-muted mb-1">Kategori: Sporty</p>
            <p class="card-text mb-2 stok-text">
              Stok: <strong class="stok-angka">3</strong> Pasang
            </p>
            <h5 class="text-warning mb-3">Rp 2.700.000</h5>
            <div class="d-flex justify-content-between mt-auto">
              <button class="btn btn-primary w-50 me-2 tombol-beli">
                Beli
              </button>
              <button class="btn btn-outline-danger w-50 tombol-wishlist">
                Wishlist
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <footer class="bg-dark text-white text-center py-4">
    <div class="container">
      <p class="mb-0">Terserah</p>
    </div>
  </footer>

  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"></script>

  <script src="script.js"></script>
</body>

</html>