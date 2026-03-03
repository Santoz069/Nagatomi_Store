<?php 
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
include 'koneksi.php'; 
include 'navbar.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Nagatomi - Toko Peralatan Bayi</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="color-scheme" content="light dark">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body, h1, h2, h3, h4, h5, h6, p {
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Segoe UI', 'Roboto', sans-serif;
      background-color: #FDFDFD;
      color: #222;
      line-height: 1.6;
    }

    .hero {
      position: relative;
      background: url('assets/images/banner.jpg') no-repeat center center;
      background-size: cover;
      height: 420px;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: white;
    }

    .hero::after {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.5);
    }

    .hero > div {
      position: relative;
      z-index: 2;
    }

    .hero h1 {
      font-size: 3rem;
      font-weight: 700;
      text-shadow: 1px 1px 4px rgba(0,0,0,0.4);
    }

    .hero p {
      font-size: 1.2rem;
      margin-top: 10px;
    }

    .hero a.btn {
      margin-top: 20px;
      font-weight: bold;
      background-color: #FFD700;
      border: none;
      color: #1F3C88;
    }

    .hero a.btn:hover {
      background-color: #FFC107;
      color: white;
    }

    .filter-btn {
      margin: 6px;
      padding: 6px 18px;
      border-radius: 30px;
      font-size: 0.9rem;
      border: 1px solid #5EBEC4;
      background-color: white;
      color: #5EBEC4;
      transition: all 0.3s;
      cursor: pointer;
    }

    .filter-btn:hover, .filter-btn.active {
      background-color: #FFD700;
      color: #1F3C88;
      border-color: #FFD700;
    }

    .card.produk-card {
      border: none;
      border-radius: 10px;
      transition: all 0.3s ease;
      background-color: #FFFFFF;
    }

    .card.produk-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 16px rgba(0,0,0,0.1);
    }

    .produk-card img {
      height: 200px;
      object-fit: cover;
      border-top-left-radius: 10px;
      border-top-right-radius: 10px;
    }

    .card-body {
      padding: 16px;
    }

    .card-title {
      font-size: 1rem;
      font-weight: 600;
      margin-bottom: 6px;
      color: #1F3C88;
    }

    .newsletter {
      background-color: #1F3C88;
      color: white;
      padding: 30px 0;
      margin-top: 50px;
      text-align: center;
    }

    .newsletter h5 {
      font-weight: bold;
    }

    .newsletter input {
      border-radius: 0;
      padding: 8px;
    }

    .newsletter button {
      padding: 8px 20px;
      border-radius: 0;
      font-weight: 500;
      background-color: #FFD700;
      border: none;
      color: #1F3C88;
    }

    .newsletter button:hover {
      background-color: #FFC107;
      color: white;
    }

    footer {
      background-color: #f8f9fa;
      border-top: 1px solid #ddd;
      padding: 15px 0;
      text-align: center;
      font-size: 0.9rem;
      color: #1F3C88;
    }
   .toast-logout {
      position: fixed;
      top: 20px;
      right: 20px;
      background-color:rgb(128, 134, 136); 
      color: white;
      padding: 12px 20px;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      z-index: 9999;
      font-size: 14px;
      animation: fadeOut 0.5s ease-in-out 4.5s forwards;
    }
      @keyframes fadeOut {
        to {
          opacity: 0;
          transform: translateX(-20px);
        }
      }
</style>
</head>
<body>
  <?php if (isset($_SESSION['logout_success'])): ?>
    <div id="logoutToast" class="toast-logout">
      <?= $_SESSION['logout_success']; ?>
      </div>
      <?php unset($_SESSION['logout_success']); ?>
  <?php endif; ?>

<!-- HERO -->
<div class="hero">
  <div>
    <div class="p-4 text-center rounded shadow-sm" style="background: #F9F9F9;">
      <h5 class="mb-2 text-primary fw-bold">🔥 Promo Spesial Bulan Ini!</h5>
      <p class="mb-0 text-muted">Diskon hingga 30% untuk produk pilihan. Buruan sebelum kehabisan!</p>
    </div>
  </div>
</div>

<!-- FILTER PRODUK -->
<div class="container text-center my-4">
  <button class="filter-btn active">Semua</button>
  <button class="filter-btn">Pakaian</button>
  <button class="filter-btn">Botol Susu</button>
  <button class="filter-btn">Popok</button>
  <button class="filter-btn">Mainan</button>
</div>

<!-- PRODUK TERBARU -->
<div class="container py-4">
  <h3 class="text-center mb-4">Produk Terbaru</h3>
  <div class="row">
    <?php
    $query = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY id DESC LIMIT 8");
    while ($data = mysqli_fetch_assoc($query)) {
    ?>
      <div class="col-md-3 mb-4 produk-item" data-kategori="<?= strtolower($data['kategori']) ?>">
        <div class="card produk-card shadow-sm h-100">
          <img src="assets/images/<?= $data['gambar'] ?>" class="card-img-top" alt="<?= $data['nama_produk'] ?>">
          <div class="card-body">
            <h6 class="card-title"><?= $data['nama_produk'] ?></h6>
            <p class="text-primary fw-bold">Rp<?= number_format($data['harga'], 0, ',', '.') ?></p>
            <a href="detail_produk.php?id=<?= $data['id'] ?>" class="btn btn-sm btn-outline-primary w-100">Lihat Detail</a>
          </div>
        </div>
      </div>
    <?php } ?>
  </div>
</div>

<!-- NEWSLETTER -->
<div class="newsletter">
  <div class="container">
    <h5>Berlangganan Newsletter</h5>
    <p>Dapatkan info promo dan produk terbaru langsung ke email Anda</p>
    <form class="row g-2 justify-content-center">
      <div class="col-md-4">
        <input type="email" class="form-control" placeholder="Masukkan email Anda">
      </div>
      <div class="col-auto">
        <button type="submit" class="btn">Berlangganan</button>
      </div>
    </form>
  </div>
</div>

<!-- FOOTER -->
<footer>
  <p class="mb-0">© <?= date('Y') ?> Nagatomi. Semua Hak Dilindungi.</p>
</footer>

<!-- JS Bootstrap + Filter -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const buttons = document.querySelectorAll('.filter-btn');
  const produkItems = document.querySelectorAll('.produk-item');

  buttons.forEach(btn => {
    btn.addEventListener('click', () => {
      const kategori = btn.textContent.toLowerCase();
      produkItems.forEach(item => {
        if (kategori === 'semua' || item.dataset.kategori === kategori) {
          item.style.display = 'block';
        } else {
          item.style.display = 'none';
        }
      });

      buttons.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
    });
  });
  setTimeout(() => {
    const toast = document.getElementById("logoutToast");
    if (toast) toast.remove();
  }, 5000);
</script>
</body>
</html>
