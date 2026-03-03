<?php
session_start();
include 'koneksi.php';
include 'navbar.php';

// Inisialisasi wishlist jika belum ada
if (!isset($_SESSION['wishlist'])) {
  $_SESSION['wishlist'] = [];
}

// Tambah/hapus wishlist
if (isset($_GET['wishlist'])) {
  $id_produk = intval($_GET['wishlist']);
  if (in_array($id_produk, $_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = array_diff($_SESSION['wishlist'], [$id_produk]);
  } else {
    $_SESSION['wishlist'][] = $id_produk;
  }
  header("Location: produk.php");
  exit;
}

// Proses pencarian
$cari = isset($_GET['cari']) ? mysqli_real_escape_string($koneksi, $_GET['cari']) : '';
$kategori_filter = isset($_GET['kategori']) ? $_GET['kategori'] : '';

// Query produk
$query_produk = "SELECT * FROM produk WHERE 1=1";
if ($cari) $query_produk .= " AND nama_produk LIKE '%$cari%'";
if ($kategori_filter) $query_produk .= " AND kategori = '$kategori_filter'";
$query_produk .= " ORDER BY id DESC";

$produk = mysqli_query($koneksi, $query_produk);

// Ambil kategori unik
$kategori = mysqli_query($koneksi, "SELECT DISTINCT kategori FROM produk");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Katalog Produk - Nagatomi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .produk-card:hover { box-shadow: 0 6px 12px rgba(0,0,0,0.1); transform: scale(1.01); }
    .wishlist-icon { position: absolute; top: 8px; right: 10px; font-size: 20px; color: red; z-index: 10; }
    .search-bar { max-width: 500px; margin: 20px auto; }
    .filter-btn.active { background: #FFD700; color: #1F3C88; }
  </style>
</head>
<body>

<div class="container text-center">
  <h2 class="my-4">Katalog Produk</h2>
  
  <!-- Form pencarian -->
  <form method="GET" class="d-flex justify-content-center search-bar">
    <input type="text" name="cari" class="form-control me-2" placeholder="Cari produk..." value="<?= htmlspecialchars($cari) ?>">
    <button type="submit" class="btn btn-primary">Cari</button>
  </form>

  <!-- Filter kategori -->
  <div class="mb-4">
    <a href="produk.php" class="btn filter-btn <?= $kategori_filter == '' ? 'active' : '' ?>">Semua</a>
    <?php while ($kat = mysqli_fetch_assoc($kategori)) { ?>
      <a href="produk.php?kategori=<?= urlencode($kat['kategori']) ?>" class="btn filter-btn <?= $kategori_filter == $kat['kategori'] ? 'active' : '' ?>">
        <?= htmlspecialchars($kat['kategori']) ?>
      </a>
    <?php } ?>
  </div>

  <!-- Daftar produk -->
  <div class="row">
    <?php while ($p = mysqli_fetch_assoc($produk)) { ?>
      <div class="col-md-3 mb-4">
        <div class="card produk-card position-relative">
          <!-- Icon wishlist -->
          <a href="produk.php?wishlist=<?= $p['id'] ?>" class="wishlist-icon">
            <?= in_array($p['id'], $_SESSION['wishlist']) ? '❤️' : '🤍' ?>
          </a>
          <img src="assets/images/<?= $p['gambar'] ?>" class="card-img-top" alt="<?= $p['nama_produk'] ?>" style="height: 200px; object-fit: cover;">
          <div class="card-body">
            <h6 class="card-title"><?= $p['nama_produk'] ?></h6>
            <p class="text-primary fw-bold">Rp<?= number_format($p['harga'], 0, ',', '.') ?></p>
            <a href="detail_produk.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary w-100">Lihat Detail</a>
          </div>
        </div>
      </div>
    <?php } ?>
  </div>
</div>

</body>
</html>
