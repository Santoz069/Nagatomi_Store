<?php
include 'koneksi.php';

if (!isset($_GET['id'])) {
    echo "ID pesanan tidak ditemukan.";
    exit;
}

$id = $_GET['id'];
$pesanan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM pesanan WHERE id = $id"));
$detail = mysqli_query($koneksi, "SELECT pd.*, p.nama as nama_produk FROM pesanan_detail pd 
                                  JOIN produk p ON pd.id_produk = p.id 
                                  WHERE pd.id_pesanan = $id");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Invoice #<?= $id ?></title>
  <style>
    body { font-family: Arial, sans-serif; margin: 40px; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #ccc; padding: 8px; }
    th { background: #f0f0f0; }
    h2 { margin-bottom: 5px; }
    .total { text-align: right; font-weight: bold; }
  </style>
</head>
<body onload="window.print()">

  <h2>Nagatomi - Invoice Pesanan</h2>
  <p><strong>ID Pesanan:</strong> #<?= $id ?></p>
  <p><strong>Tanggal:</strong> <?= $pesanan['tanggal'] ?></p>
  <p><strong>Nama:</strong> <?= htmlspecialchars($pesanan['nama']) ?></p>
  <p><strong>Alamat:</strong> <?= htmlspecialchars($pesanan['alamat']) ?></p>
  <p><strong>Telepon:</strong> <?= $pesanan['telepon'] ?></p>
  <p><strong>Email:</strong> <?= $pesanan['email'] ?></p>
  <p><strong>Status:</strong> <?= ucfirst($pesanan['status']) ?></p>

  <h4>Detail Produk:</h4>
  <table>
    <tr>
      <th>Produk</th>
      <th>Jumlah</th>
      <th>Harga</th>
      <th>Subtotal</th>
    </tr>
    <?php $total = 0; while ($row = mysqli_fetch_assoc($detail)) : 
      $subtotal = $row['jumlah'] * $row['harga'];
      $total += $subtotal;
    ?>
    <tr>
      <td><?= $row['nama_produk'] ?></td>
      <td><?= $row['jumlah'] ?></td>
      <td>Rp<?= number_format($row['harga'], 0, ',', '.') ?></td>
      <td>Rp<?= number_format($subtotal, 0, ',', '.') ?></td>
    </tr>
    <?php endwhile; ?>
    <tr>
      <td colspan="3" class="total">Total</td>
      <td>Rp<?= number_format($total, 0, ',', '.') ?></td>
    </tr>
  </table>

  <p style="margin-top: 30px;">Terima kasih telah berbelanja di Nagatomi Store.</p>
</body>
</html>
