<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu.'); window.location='login.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];
$id_pesanan = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_pesanan === 0) {
    echo "❌ ID pesanan tidak valid.";
    exit;
}

$queryPesanan = mysqli_query($koneksi, "SELECT * FROM pesanan WHERE id = '$id_pesanan' AND user_id = '$user_id'");
$pesanan = mysqli_fetch_assoc($queryPesanan);
if (!$pesanan) {
    echo "❌ Data pesanan tidak ditemukan atau bukan milik Anda.";
    exit;
}

$tanggal = date('d-m-Y', strtotime($pesanan['waktu_dibuat']));
$jam     = date('H:i:s', strtotime($pesanan['waktu_dibuat']));

$queryDetail = "
    SELECT p.nama_produk, d.jumlah, 
           COALESCE(d.harga, p.harga) AS harga
    FROM detail_pesanan d
    JOIN produk p ON d.id_produk = p.id
    WHERE d.id_pesanan = $id_pesanan
";
$result = mysqli_query($koneksi, $queryDetail);

// Email (opsional)
$subject = "Konfirmasi Pesanan #$id_pesanan - Nagatomi";
$message = "Hai {$pesanan['nama']},\n\nPesanan Anda telah berhasil dilakukan.\nTotal: Rp " . number_format($pesanan['total'], 0, ',', '.') . "\n\nTerima kasih telah belanja di Nagatomi.";
$headers = "From: admin@nagatomi.com\r\n";
// mail($pesanan['email'], $subject, $message, $headers);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout Berhasil</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
        .container { background: #fff; padding: 20px; border-radius: 10px; max-width: 700px; margin: auto; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
        h2 { color: #28a745; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f0f0f0; }
        .total-row { font-weight: bold; }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            margin-top: 10px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        .btn-secondary { background-color: #ccc; color: #000; }
        .btn-primary { background-color: #28a745; color: #fff; }
    </style>
</head>
<body>
<div class="container">
    <h2>✅ Checkout Berhasil</h2>
    <p>Terima kasih, <strong><?= htmlspecialchars($pesanan['nama']) ?></strong>. Pesanan Anda telah kami terima.</p>

    <div><strong>ID Pesanan:</strong> #<?= $pesanan['id'] ?></div>
    <div><strong>Tanggal:</strong> <?= $tanggal ?> - <strong>Jam:</strong> <?= $jam ?></div>
    <div><strong>Status:</strong> <?= ucfirst(htmlspecialchars($pesanan['status'])) ?></div>
    <div><strong>Email:</strong> <?= htmlspecialchars($pesanan['email']) ?></div>
    <div><strong>Telepon:</strong> <?= htmlspecialchars($pesanan['telepon']) ?></div>
    <div><strong>Alamat:</strong><br><?= nl2br(htmlspecialchars($pesanan['alamat'])) ?></div>

    <h3 style="margin-top:30px;">🛍️ Rincian Produk:</h3>
    <table>
        <thead>
            <tr><th>Produk</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th></tr>
        </thead>
        <tbody>
        <?php 
        $total = 0;
        while ($row = mysqli_fetch_assoc($result)) {
            $subtotal = $row['harga'] * $row['jumlah'];
            $total += $subtotal;
        ?>
            <tr>
                <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                <td><?= (int)$row['jumlah'] ?></td>
                <td>Rp<?= number_format($row['harga'], 0, ',', '.') ?></td>
                <td>Rp<?= number_format($subtotal, 0, ',', '.') ?></td>
            </tr>
        <?php } ?>
            <tr class="total-row">
                <td colspan="3">Total</td>
                <td>Rp<?= number_format($total, 0, ',', '.') ?></td>
            </tr>
        </tbody>
    </table>

    <div style="margin-top: 30px;">
        <a href="index.php" class="btn btn-secondary">🏠 Kembali ke Beranda</a>
        <a href="keranjang.php" class="btn btn-primary">🛒 Lihat Pesanan Lain</a>
    </div>
</div>
</body>
</html>
