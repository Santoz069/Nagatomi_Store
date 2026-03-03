<?php
session_start();
include 'koneksi.php';

// Inisialisasi wishlist
if (!isset($_SESSION['wishlist'])) $_SESSION['wishlist'] = [];

// Cek parameter ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('ID produk tidak ditemukan'); window.location='produk.php';</script>";
    exit;
}

$id = intval($_GET['id']);
$query = mysqli_query($koneksi, "SELECT * FROM produk WHERE id = $id");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Produk tidak ditemukan'); window.location='produk.php';</script>";
    exit;
}

// Wishlist toggle
if (isset($_GET['wishlist'])) {
    $pid = intval($_GET['wishlist']);
    if (in_array($pid, $_SESSION['wishlist'])) {
        $_SESSION['wishlist'] = array_diff($_SESSION['wishlist'], [$pid]);
    } else {
        $_SESSION['wishlist'][] = $pid;
    }
    header("Location: detail_produk.php?id=$pid");
    exit;
}

// Ambil produk serupa
$kategori = $data['kategori'];
$produk_serupa = mysqli_query($koneksi, "SELECT * FROM produk WHERE kategori = '$kategori' AND id != $id LIMIT 4");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= $data['nama_produk'] ?> - Nagatomi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .produk-img { width: 100%; height: 400px; object-fit: cover; border-radius: 10px; }
    .produk-detail { margin-top: 30px; }
    .produk-detail h2 { font-size: 1.8rem; font-weight: 600; }
    .btn-beli { margin-top: 20px; }
    .wishlist-icon {
      position: absolute; top: 15px; right: 20px; font-size: 24px; color: red; z-index: 5;
    }
    .produk-serupa img { height: 180px; object-fit: cover; border-radius: 6px; }
    .produk-serupa .card { transition: all 0.3s ease; }
    .produk-serupa .card:hover { box-shadow: 0 6px 12px rgba(0,0,0,0.1); transform: scale(1.02); }
  </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container produk-detail position-relative">
  <div class="row">
    <div class="col-md-6">
      <a href="detail_produk.php?id=<?= $data['id'] ?>&wishlist=<?= $data['id'] ?>" class="wishlist-icon" title="Tambah ke wishlist">
        <?= in_array($data['id'], $_SESSION['wishlist']) ? '❤️' : '🤍' ?>
      </a>
      <img src="gambar/<?= $data['gambar'] ?>" class="produk-img" alt="<?= $data['nama_produk'] ?>">
    </div>
    <div class="col-md-6">
      <h2><?= $data['nama_produk'] ?></h2>
      <p class="text-primary fw-bold fs-4">Rp<?= number_format($data['harga'], 0, ',', '.') ?></p>
      <p><?= $data['deskripsi'] ?></p>
      <form action="keranjang.php" method="GET">
        <input type="hidden" name="id" value="<?= $data['id'] ?>">
        <div class="mb-3">
          <label for="jumlah" class="form-label">Jumlah</label>
          <input type="number" name="jumlah" id="jumlah" value="1" min="1" class="form-control" style="width: 120px;" required>
        </div>
        <button type="submit" class="btn btn-warning btn-beli">Masukkan ke Keranjang</button>
      </form>
    </div>
  </div>
</div>

<!-- PRODUK SERUPA -->
<div class="container mt-5">
  <h4 class="mb-3">Produk Serupa</h4>
  <div class="row produk-serupa">
    <?php while ($ps = mysqli_fetch_assoc($produk_serupa)) { ?>
      <div class="col-md-3 mb-4">
        <div class="card h-100">
          <img src="assets/images/<?= $ps['gambar'] ?>" class="card-img-top" alt="<?= $ps['nama_produk'] ?>">
          <div class="card-body">
            <h6 class="card-title"><?= $ps['nama_produk'] ?></h6>
            <p class="text-primary fw-bold">Rp<?= number_format($ps['harga'], 0, ',', '.') ?></p>
            <a href="detail_produk.php?id=<?= $ps['id'] ?>" class="btn btn-sm btn-outline-primary w-100">Lihat</a>
          </div>
        </div>
      </div>
    <?php } ?>
  </div>
</div>

<!-- FOOTER -->
<footer class="text-center mt-5 py-4 border-top text-muted">
  <p class="mb-0">© <?= date('Y') ?> Nagatomi. Semua Hak Dilindungi.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
