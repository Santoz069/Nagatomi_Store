<?php
session_start();
include 'koneksi.php';
include 'navbar.php';

// Pastikan session wishlist tersedia
if (!isset($_SESSION['wishlist'])) {
  $_SESSION['wishlist'] = [];
}

// Ambil daftar id produk dalam wishlist
$wishlist_ids = $_SESSION['wishlist'];

// Query produk berdasarkan id di wishlist
$produk = [];
if (!empty($wishlist_ids)) {
  $id_list = implode(',', array_map('intval', $wishlist_ids));
  $produk = mysqli_query($koneksi, "SELECT * FROM produk WHERE id IN ($id_list)");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Wishlist Saya - Nagatomi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .produk-card:hover { box-shadow: 0 6px 12px rgba(0,0,0,0.1); transform: scale(1.01); }
    .wishlist-icon { position: absolute; top: 8px; right: 10px; font-size: 20px; color: red; z-index: 10; }
  </style>
</head>
<body>

<div class="container py-4">
  <h2 class="mb-4 text-center">❤️ Favorite</h2>

  <?php if (empty($wishlist_ids)) { ?>
    <div class="alert alert-warning text-center">
      Wishlist Anda masih kosong.<br>
      Ayo <a href="produk.php">tambahkan produk favorit</a> sekarang!
    </div>
  <?php } else { ?>
    <div class="row">
      <?php while ($p = mysqli_fetch_assoc($produk)) { ?>
        <div class="col-md-3 mb-4">
          <div class="card produk-card position-relative">
            <a href="produk.php?wishlist=<?= $p['id'] ?>" class="wishlist-icon" title="Hapus dari wishlist">❤️</a>
            <img src="assets/images/<?= $p['gambar'] ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
            <div class="card-body">
              <h6 class="card-title"><?= $p['nama_produk'] ?></h6>
              <p class="text-primary fw-bold">Rp<?= number_format($p['harga'], 0, ',', '.') ?></p>
              <a href="detail_produk.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary w-100">Lihat Detail</a>
            </div>
          </div>
        </div>
      <?php } ?>
    </div>
  <?php } ?>
</div>

</body>
</html>
