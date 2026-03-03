<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['level'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Ubah status pesanan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ubah_status'])) {
    $id = intval($_POST['id']);
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);
    $cek = mysqli_query($koneksi, "SELECT id FROM pesanan WHERE id = $id");
    if (mysqli_num_rows($cek)) {
        mysqli_query($koneksi, "UPDATE pesanan SET status = '$status' WHERE id = $id");
        $_SESSION['pesan_sukses'] = "Status pesanan #$id berhasil diperbarui.";
    } else {
        $_SESSION['pesan_sukses'] = "Pesanan tidak ditemukan.";
    }
    header("Location: admin_pesanan.php");
    exit;
}

// Filter data
$where = [];
if (!empty($_GET['tanggal'])) {
    $tanggal = mysqli_real_escape_string($koneksi, $_GET['tanggal']);
    $where[] = "DATE(p.tanggal_pesan) = '$tanggal'";
}
if (!empty($_GET['status'])) {
    $status = mysqli_real_escape_string($koneksi, $_GET['status']);
    $where[] = "p.status = '$status'";
}
$filter = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

$pesanan_query = "
    SELECT p.*, COALESCE(u.nama, u.username, '-') AS nama_user 
    FROM pesanan p 
    LEFT JOIN users u ON p.user_id = u.id 
    $filter
    ORDER BY p.tanggal_pesan DESC
";
$pesanan = mysqli_query($koneksi, $pesanan_query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Pesanan - Admin</title>
  <link rel="icon" href="favicon.png">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
    .badge.pending { background-color: #ffc107; }
    .badge.selesai { background-color: #198754; }
    .badge.dibatalkan { background-color: #dc3545; }
  </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <h4 class="text-center py-3 border-bottom border-secondary">Admin Panel</h4>
  <a href="admin.php"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a>
  <a href="admin_produk.php"><i class="fas fa-boxes me-2"></i> Produk</a>
  <a href="admin_pesanan.php" class="active"><i class="fas fa-shopping-cart me-2"></i> Pesanan</a>
  <a href="admin_user.php"><i class="fas fa-users me-2"></i> Pengguna</a>
  <a href="logout.php" onclick="return confirm('Yakin ingin logout?')"><i class="fas fa-sign-out-alt me-2"></i> Keluar</a>
</div>

<!-- Main Content -->
<div class="content">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3>🧾 Kelola Pesanan</h3>
  </div>

  <?php if (isset($_SESSION['pesan_sukses'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <?= $_SESSION['pesan_sukses']; unset($_SESSION['pesan_sukses']); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <!-- Filter -->
  <form method="GET" class="row mb-3 g-2">
    <div class="col-md-3">
      <input type="date" name="tanggal" value="<?= $_GET['tanggal'] ?? '' ?>" class="form-control">
    </div>
    <div class="col-md-3">
      <select name="status" class="form-select">
        <option value="">Semua Status</option>
        <option value="pending" <?= ($_GET['status'] ?? '') == 'pending' ? 'selected' : '' ?>>Pending</option>
        <option value="selesai" <?= ($_GET['status'] ?? '') == 'selesai' ? 'selected' : '' ?>>Selesai</option>
        <option value="dibatalkan" <?= ($_GET['status'] ?? '') == 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
      </select>
    </div>
    <div class="col-md-2">
      <button class="btn btn-primary w-100"><i class="fas fa-filter me-1"></i> Filter</button>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
      <thead class="table-dark">
        <tr>
          <th>No</th>
          <th>Nama</th>
          <th>Tanggal</th>
          <th>Alamat</th>
          <th>Telepon</th>
          <th>Email</th>
          <th>Total</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = 1; while ($row = mysqli_fetch_assoc($pesanan)): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= htmlspecialchars($row['nama_user']) ?></td>
          <td><?= $row['tanggal_pesan'] ?></td>
          <td><?= htmlspecialchars($row['alamat'] ?? '-') ?></td>
          <td><?= htmlspecialchars($row['telepon'] ?? '-') ?></td>
          <td><?= htmlspecialchars($row['email'] ?? '-') ?></td>
          <td>Rp<?= number_format($row['total'], 0, ',', '.') ?></td>
          <td><span class="badge <?= strtolower($row['status']) ?>"><?= ucfirst($row['status']) ?></span></td>
          <td>
            <form method="POST" class="d-flex gap-2 flex-wrap">
              <input type="hidden" name="id" value="<?= $row['id'] ?>">
              <select name="status" class="form-select form-select-sm w-auto">
                <option value="pending" <?= $row['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                <option value="selesai" <?= $row['status'] === 'selesai' ? 'selected' : '' ?>>Selesai</option>
                <option value="dibatalkan" <?= $row['status'] === 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
              </select>
              <button type="submit" name="ubah_status" class="btn btn-sm btn-primary">Ubah</button>
              <a href="admin_detail_pesanan.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-info text-white">Detail</a>
            </form>
          </td>
        </tr>
        <?php endwhile; ?>
        <?php if (mysqli_num_rows($pesanan) === 0): ?>
          <tr><td colspan="9" class="text-center">Tidak ada data pesanan.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
