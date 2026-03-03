<?php
session_start();
include 'koneksi.php';

// Cek login admin
if (!isset($_SESSION['username']) || $_SESSION['level'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Validasi ID pesanan
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "ID pesanan tidak ditemukan atau tidak valid.";
    exit;
}

$id_pesanan = intval($_GET['id']);

// Ambil data pesanan
$queryPesanan = mysqli_query($koneksi, "SELECT * FROM pesanan WHERE id = $id_pesanan");
if (mysqli_num_rows($queryPesanan) === 0) {
    echo "Pesanan tidak ditemukan.";
    exit;
}

$pesanan = mysqli_fetch_assoc($queryPesanan);

$queryDetail = mysqli_query($koneksi, "SELECT d.*, p.nama_produk 
                                       FROM detail_pesanan d 
                                       JOIN produk p ON d.id_produk = p.id 
                                       WHERE d.id_pesanan = $id_pesanan");

if (!$queryDetail) {
    die("Gagal mengambil detail pesanan: " . mysqli_error($koneksi));
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Detail Pesanan #<?= $id_pesanan ?> - Admin Nagatomi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
  <h3>Detail Pesanan #<?= $id_pesanan ?></h3>
  <hr>

  <h5>Data Pemesan</h5>
  <table class="table table-bordered">
    <tr><th>Nama</th><td><?= htmlspecialchars($pesanan['nama']) ?></td></tr>
    <tr><th>Alamat</th><td><?= nl2br(htmlspecialchars($pesanan['alamat'])) ?></td></tr>
    <tr><th>Telepon</th><td><?= htmlspecialchars($pesanan['telepon']) ?></td></tr>
    <tr><th>Email</th><td><?= htmlspecialchars($pesanan['email']) ?></td></tr>
    <tr><th>Tanggal</th><td><?= htmlspecialchars($pesanan['tanggal_pesan']) ?></td></tr>
    <tr><th>Status</th><td><span class="badge bg-info"><?= ucfirst(htmlspecialchars($pesanan['status'])) ?></span></td></tr>
  </table>

  <h5>Produk yang Dipesan</h5>
  <table class="table table-striped">
    <thead class="table-light">
      <tr>
        <th>Produk</th>
        <th>Jumlah</th>
        <th>Harga</th>
        <th>Subtotal</th>
      </tr>
    </thead>
    <tbody>
      <?php 
      $total = 0; 
      while ($row = mysqli_fetch_assoc($queryDetail)) :
          $subtotal = $row['jumlah'] * $row['harga'];
          $total += $subtotal;
      ?>
        <tr>
          <td><?= htmlspecialchars($row['nama_produk']) ?></td>
          <td><?= intval($row['jumlah']) ?></td>
          <td>Rp<?= number_format($row['harga'], 0, ',', '.') ?></td>
          <td>Rp<?= number_format($subtotal, 0, ',', '.') ?></td>
        </tr>
      <?php endwhile; ?>
      <tr>
        <th colspan="3" class="text-end">Total</th>
        <th>Rp<?= number_format($total, 0, ',', '.') ?></th>
      </tr>
    </tbody>
  </table>

  <div class="d-flex gap-2 mt-4">
    <a href="cetak_invoice.php?id=<?= $id_pesanan ?>" target="_blank" class="btn btn-primary">Cetak Invoice</a>
    <a href="admin_pesanan.php" class="btn btn-secondary">Kembali</a>
  </div>
</div>
</body>
</html>
