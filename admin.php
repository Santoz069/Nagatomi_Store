<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['level'] !== 'admin') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin - Nagatomi</title>
  <link rel="icon" type="image/png" href="favicon.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      display: flex;
      min-height: 100vh;
      font-family: 'Segoe UI', sans-serif;
      background-color: #f8f9fa;
    }
    .sidebar {
      width: 250px;
      background-color: #343a40;
      color: white;
      flex-shrink: 0;
    }
    .sidebar a {
      color: white;
      text-decoration: none;
      display: block;
      padding: 12px 20px;
    }
    .sidebar a:hover, .sidebar a.active {
      background-color: #495057;
    }
    .content {
      flex-grow: 1;
      padding: 30px;
      background-color: #f8f9fa;
    }
    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
    .card-icon {
      font-size: 2rem;
      color: #0d6efd;
    }
    #clock {
      font-size: 1rem;
      font-weight: 600;
      color: #555;
    }
    footer {
      margin-top: 40px;
      font-size: 0.9rem;
      color: #777;
    }
  </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <h4 class="text-center py-3 border-bottom border-secondary">Admin Panel</h4>
  <a href="admin.php" class="<?= basename($_SERVER['PHP_SELF']) == 'admin.php' ? 'active' : '' ?>"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a>
  <a href="admin_produk.php" class="<?= basename($_SERVER['PHP_SELF']) == 'admin_produk.php' ? 'active' : '' ?>"><i class="fas fa-boxes me-2"></i> Produk</a>
  <a href="admin_pesanan.php" class="<?= basename($_SERVER['PHP_SELF']) == 'admin_pesanan.php' ? 'active' : '' ?>"><i class="fas fa-shopping-cart me-2"></i> Pesanan</a>
  <a href="admin_user.php" class="<?= basename($_SERVER['PHP_SELF']) == 'admin_user.php' ? 'active' : '' ?>"><i class="fas fa-users me-2"></i> Pengguna</a>
  <a href="logout.php" onclick="return confirm('Yakin ingin logout?')"><i class="fas fa-sign-out-alt me-2"></i> Keluar</a>
</div>

<!-- Main Content -->
<div class="content">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Selamat Datang, <?= htmlspecialchars($_SESSION['username']) ?></h2>
    <div id="clock"></div>
  </div>

  <div class="row">
    <!-- Total Produk -->
    <div class="col-md-4 mb-4">
      <div class="card p-3">
        <div class="d-flex align-items-center">
          <div class="card-icon me-3"><i class="fas fa-box"></i></div>
          <div>
            <h6>Total Produk</h6>
            <h5>
              <?php
              $q1 = mysqli_query($koneksi, "SELECT COUNT(*) FROM produk");
              echo number_format(mysqli_fetch_row($q1)[0], 0, ',', '.');
              ?>
            </h5>
          </div>
        </div>
      </div>
    </div>

    <!-- Total Pesanan -->
    <div class="col-md-4 mb-4">
      <div class="card p-3">
        <div class="d-flex align-items-center">
          <div class="card-icon me-3"><i class="fas fa-shopping-cart"></i></div>
          <div>
            <h6>Total Pesanan</h6>
            <h5>
              <?php
              $q2 = mysqli_query($koneksi, "SELECT COUNT(*) FROM pesanan");
              echo number_format(mysqli_fetch_row($q2)[0], 0, ',', '.');
              ?>
            </h5>
          </div>
        </div>
      </div>
    </div>

    <!-- Total Pengguna -->
    <div class="col-md-4 mb-4">
      <div class="card p-3">
        <div class="d-flex align-items-center">
          <div class="card-icon me-3"><i class="fas fa-users"></i></div>
          <div>
            <h6>Total Pengguna</h6>
            <h5>
              <?php
              $q3 = mysqli_query($koneksi, "SELECT COUNT(*) FROM users");
              echo number_format(mysqli_fetch_row($q3)[0], 0, ',', '.');
              ?>
            </h5>
          </div>
        </div>
      </div>
    </div>

    <!-- Produk Habis -->
    <div class="col-md-4 mb-4">
      <div class="card p-3">
        <div class="d-flex align-items-center">
          <div class="card-icon me-3 text-danger"><i class="fas fa-exclamation-triangle"></i></div>
          <div>
            <h6>Produk Habis</h6>
            <h5>
              <?php
              $q4 = mysqli_query($koneksi, "SELECT COUNT(*) FROM produk WHERE stok = 0");
              echo number_format(mysqli_fetch_row($q4)[0], 0, ',', '.');
              ?>
            </h5>
          </div>
        </div>
      </div>
    </div>

    <!-- Total Pendapatan -->
    <div class="col-md-4 mb-4">
      <div class="card p-3">
        <div class="d-flex align-items-center">
          <div class="card-icon me-3 text-success"><i class="fas fa-money-bill-wave"></i></div>
          <div>
            <h6>Total Pendapatan</h6>
            <h5>
              <?php
              $q5 = mysqli_query($koneksi, "SELECT SUM(total_bayar) as total FROM pembayaran");
              if ($q5 && $row = mysqli_fetch_assoc($q5)) {
                  $total = $row['total'] ?? 0;
                  echo "Rp " . number_format($total, 0, ',', '.');
              } else {
                  echo "Rp 0";
              }
              ?>
            </h5>
          </div>
        </div>
      </div>
    </div>

  </div>

  <!-- Footer -->
  <footer class="text-center">
    &copy; <?= date('Y') ?> Nagatomi E-Commerce. All rights reserved.
  </footer>
</div>

<script>
  function updateClock() {
    const now = new Date();
    const jam = now.getHours().toString().padStart(2, '0');
    const menit = now.getMinutes().toString().padStart(2, '0');
    const detik = now.getSeconds().toString().padStart(2, '0');
    document.getElementById('clock').textContent = `${jam}:${menit}:${detik}`;
  }
  setInterval(updateClock, 1000);
  updateClock();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
