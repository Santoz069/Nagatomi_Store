<?php
session_start();
include 'koneksi.php';

// Proteksi admin
if (!isset($_SESSION['username']) || $_SESSION['level'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Pencarian dan filter
$where = [];
if (!empty($_GET['cari'])) {
    $cari = mysqli_real_escape_string($koneksi, $_GET['cari']);
    $where[] = "(nama_produk LIKE '%$cari%' OR kategori LIKE '%$cari%')";
}
if (!empty($_GET['filter'])) {
    if ($_GET['filter'] == 'stok_habis') {
        $where[] = "stok = 0";
    } elseif ($_GET['filter'] == 'stok_sedikit') {
        $where[] = "stok <= 5 AND stok > 0";
    } elseif ($_GET['filter'] == 'harga_tertinggi') {
        $order = "ORDER BY harga DESC";
    }
}
$filter_sql = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";
$order = $order ?? "ORDER BY id DESC";

$produk = mysqli_query($koneksi, "SELECT * FROM produk $filter_sql $order");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Produk - Admin</title>
  <link rel="icon" href="favicon.png">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    body { display: flex; min-height: 100vh; font-family: 'Segoe UI', sans-serif; background-color: #f8f9fa; }
    .sidebar { width: 250px; background-color: #343a40; color: white; flex-shrink: 0; }
    .sidebar a { color: white; text-decoration: none; display: block; padding: 12px 20px; }
    .sidebar a:hover, .sidebar a.active { background-color: #495057; }
    .content { flex-grow: 1; padding: 30px; background-color: #f8f9fa; }
    .table img { max-width: 60px; border-radius: 6px; }
    .stok-habis { background-color: #dc3545 !important; color: white; }
    .stok-sedikit { background-color: #ffc107 !important; color: black; }
  </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <h4 class="text-center py-3 border-bottom border-secondary">Admin Panel</h4>
  <a href="admin.php"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a>
  <a href="admin_produk.php" class="active"><i class="fas fa-boxes me-2"></i> Produk</a>
  <a href="admin_pesanan.php"><i class="fas fa-shopping-cart me-2"></i> Pesanan</a>
  <a href="admin_user.php"><i class="fas fa-users me-2"></i> Pengguna</a>
  <a href="logout.php" onclick="return confirm('Yakin ingin logout?')"><i class="fas fa-sign-out-alt me-2"></i> Keluar</a>
</div>

<!-- Main Content -->
<div class="content">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3>📦 Kelola Produk</h3>
    <a href="tambah_produk.php" class="btn btn-primary"><i class="fas fa-plus me-1"></i> Tambah Produk</a>
  </div>

  <!-- Pencarian dan filter -->
  <form method="GET" class="row g-2 mb-4">
    <div class="col-md-4">
      <input type="text" name="cari" class="form-control" placeholder="Cari nama/kategori..." value="<?= $_GET['cari'] ?? '' ?>">
    </div>
    <div class="col-md-3">
      <select name="filter" class="form-select">
        <option value="">-- Filter --</option>
        <option value="stok_habis" <?= ($_GET['filter'] ?? '') == 'stok_habis' ? 'selected' : '' ?>>Stok Habis</option>
        <option value="stok_sedikit" <?= ($_GET['filter'] ?? '') == 'stok_sedikit' ? 'selected' : '' ?>>Stok Sedikit (<=5)</option>
        <option value="harga_tertinggi" <?= ($_GET['filter'] ?? '') == 'harga_tertinggi' ? 'selected' : '' ?>>Harga Tertinggi</option>
      </select>
    </div>
    <div class="col-md-2">
      <button class="btn btn-secondary w-100"><i class="fas fa-filter"></i> Terapkan</button>
    </div>
    <div class="col-md-3 text-end">
      <a href="export_produk_excel.php" class="btn btn-success"><i class="fas fa-file-excel"></i> Export Excel</a>
      <a href="export_produk_pdf.php" class="btn btn-danger"><i class="fas fa-file-pdf"></i> Export PDF</a>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
      <thead class="table-dark">
        <tr>
          <th>No</th>
          <th>Gambar</th>
          <th>Nama Produk</th>
          <th>Harga</th>
          <th>Stok</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = 1; while ($row = mysqli_fetch_assoc($produk)): ?>
          <?php 
            $stok_class = ($row['stok'] == 0) ? 'stok-habis' : (($row['stok'] <= 5) ? 'stok-sedikit' : '');
          ?>
          <tr class="<?= $stok_class ?>">
            <td><?= $no++ ?></td>
            <td><img src="gambar/<?= htmlspecialchars($row['gambar']) ?>" alt="Gambar Produk"></td>
            <td><?= htmlspecialchars($row['nama_produk']) ?></td>
            <td>Rp<?= number_format($row['harga'], 0, ',', '.') ?></td>
            <td><?= $row['stok'] ?></td>
            <td>
          
              <a href="edit_produk.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
              <a href="hapus_produk.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus produk ini?')"><i class="fas fa-trash-alt"></i></a>
            </td>
          </tr>
        <?php endwhile; ?>
        <?php if (mysqli_num_rows($produk) === 0): ?>
          <tr><td colspan="7" class="text-center">Tidak ada produk tersedia.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>