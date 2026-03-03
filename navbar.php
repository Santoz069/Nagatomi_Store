<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!-- CDN Ikon -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
  .nagatomi-navbar {
    background-color: #FFD700;
    padding: 1rem 0;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
  }

  .nagatomi-brand-title {
    font-size: 1.6rem;
    font-weight: bold;
    color: #1F3C88;
  }

  .nagatomi-subtext {
    font-size: 0.8rem;
  }

  .nav-link {
    font-weight: 500;
    margin-left: 1rem;
    color: #1F3C88 !important;
    transition: 0.3s;
    border-radius: 6px;
    padding: 6px 12px;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
  }

  .nav-link i {
    font-size: 1.4rem;
    margin-bottom: 2px;
  }

  .nav-link:hover {
    color: #333 !important;
    background-color: rgba(255, 255, 255, 0.3);
  }

  .nav-link.active {
    font-weight: bold;
    color: #1F3C88 !important;
    text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
    background-color: transparent;
  }
</style>

<nav class="navbar navbar-expand-lg navbar-light nagatomi-navbar">
  <div class="container">
    <a class="navbar-brand d-flex align-items-start flex-column" href="index.php">
      <div class="nagatomi-brand-title">Nagatomi</div>
      <div class="text-muted fw-normal nagatomi-subtext">Perlengkapan Bayi Terbaik Ada di Nagatomi</div>
      <div class="text-muted fw-normal nagatomi-subtext">Lengkap • Aman • Nyaman • Terjangkau</div>
    </a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link<?= basename($_SERVER['PHP_SELF']) == 'index.php' ? ' active' : '' ?>" href="index.php">
            <i class="fas fa-home"></i>
            Home
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link<?= basename($_SERVER['PHP_SELF']) == 'produk.php' ? ' active' : '' ?>" href="produk.php">
            <i class="fas fa-box-open"></i>
            Product
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link<?= basename($_SERVER['PHP_SELF']) == 'favorite.php' ? ' active' : '' ?>" href="favorite.php">
            <i class="fas fa-heart"></i>
            Favorite
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link<?= basename($_SERVER['PHP_SELF']) == 'keranjang.php' ? ' active' : '' ?>" href="keranjang.php">
            <i class="fas fa-bag-shopping"></i>
            Keranjang
          </a>
        </li>

        <?php if (isset($_SESSION['username'])): ?>
          <li class="nav-item">
            <a class="nav-link<?= basename($_SERVER['PHP_SELF']) == 'setting.php' ? ' active' : '' ?>" href="setting.php">
              <i class="fas fa-gear"></i>
              Setting
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-danger" href="logout.php">
              <i class="fas fa-sign-out-alt"></i>
              Logout (<?= htmlspecialchars($_SESSION['username']) ?>)
            </a>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link<?= basename($_SERVER['PHP_SELF']) == 'login.php' ? ' active' : '' ?>" href="login.php">
              <i class="fas fa-sign-in-alt"></i>
              Login
            </a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
