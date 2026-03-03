<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username']) || empty($_SESSION['keranjang'])) {
    echo "<script>alert('Anda harus login dan memiliki item di keranjang'); window.location='produk.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil nama user
$result_user = mysqli_query($koneksi, "SELECT nama FROM users WHERE id = $user_id LIMIT 1");
$data_user = mysqli_fetch_assoc($result_user);
$nama_pengguna = (!empty($data_user['nama'])) ? $data_user['nama'] : $_SESSION['username'];

// Ambil metode pembayaran aktif
$metode = mysqli_query($koneksi, "SELECT * FROM metode_pembayaran WHERE is_aktif = 1");

// Hitung total
$total = 0;
foreach ($_SESSION['keranjang'] as $id_produk => $jumlah) {
    $result = mysqli_query($koneksi, "SELECT harga FROM produk WHERE id = " . intval($id_produk));
    $produk = mysqli_fetch_assoc($result);
    if ($produk) {
        $total += $produk['harga'] * $jumlah;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Checkout - Nagatomi</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .instruksi-box {
      background: #f8f9fa;
      border: 1px solid #dee2e6;
      padding: 15px;
      margin-top: 15px;
      display: none;
    }
    footer {
      background-color: #f8f9fa;
      text-align: center;
      padding: 15px 0;
      font-size: 0.9rem;
      color: #777;
      border-top: 1px solid #ddd;
      margin-top: 60px;
    }
  </style>
</head>
<body>

<div class="container py-4">
  <h3 class="mb-4">🧾 Checkout</h3>
  <form method="POST" action="simpan_checkout.php" enctype="multipart/form-data">
    <!-- DATA DIRI -->
    <div class="mb-3">
      <label class="form-label">Nama Lengkap</label>
      <input type="text" name="nama" class="form-control" required minlength="3" value="<?= htmlspecialchars($nama_pengguna) ?>">
    </div>
    <div class="mb-3">
      <label class="form-label">Alamat Lengkap</label>
      <textarea name="alamat" class="form-control" required minlength="5" placeholder="Contoh: Jl. Mawar No. 10, Semarang"></textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">No. Telepon</label>
      <input type="text" name="telepon" class="form-control" required pattern="^\d{8,15}$" placeholder="081234567890">
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" required placeholder="nama@email.com">
    </div>

    <!-- METODE PEMBAYARAN -->
    <div class="mb-3">
      <label class="form-label">Metode Pembayaran</label>
      <?php if (mysqli_num_rows($metode) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($metode)): ?>
          <div class="form-check mb-2">
            <input class="form-check-input" type="radio" name="metode_id"
              value="<?= $row['id'] ?>"
              id="metode_<?= $row['id'] ?>"
              data-instruksi="<?= htmlspecialchars($row['instruksi']) ?>"
              data-tipe="<?= $row['tipe'] ?>"
              required>
            <label class="form-check-label" for="metode_<?= $row['id'] ?>">
              <?= $row['nama_metode'] ?>
              <?php if ($row['bank']): ?>
              <small class="d-block text-muted ms-4">
                Bank: <?= $row['bank'] ?><br>
                No: <?= $row['nomor_rekening'] ?><br>
                a.n: <?= $row['atas_nama'] ?>
              </small>
              <?php endif; ?>
            </label>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <div class="alert alert-danger">Belum ada metode pembayaran tersedia.</div>
      <?php endif; ?>
    </div>

    <!-- INSTRUKSI PEMBAYARAN -->
    <div id="instruksi" class="instruksi-box"></div>

    <!-- QRIS -->
    <div id="qris-box" class="instruksi-box text-center">
      <img src="uploads/qris.png" alt="QRIS" style="max-width: 220px;">
      <p class="text-muted mt-2">Scan QR dengan aplikasi e-wallet Anda.</p>
    </div>

    <!-- Upload Bukti Transfer -->
    <div id="bukti-box" class="instruksi-box">
      <label class="form-label">Upload Bukti Transfer</label>
      <input type="file" name="bukti_transfer" class="form-control" accept="image/*" required>
      <div class="form-text">Wajib untuk metode transfer bank.</div>
    </div>

    <!-- TOTAL -->
    <div class="mt-4">
      <strong>Total Pembayaran: Rp<?= number_format($total, 0, ',', '.') ?></strong>
    </div>

    <button type="submit" class="btn btn-primary mt-3">🛒 Proses Pesanan & Bayar</button>
  </form>
</div>

<!-- FOOTER -->
<footer>
  <p class="mb-0">© <?= date('Y') ?> Nagatomi. Semua Hak Dilindungi.</p>
</footer>

<!-- SCRIPT -->
<script>
  const radios = document.querySelectorAll('input[name="metode_id"]');
  const instruksi = document.getElementById('instruksi');
  const qrisBox = document.getElementById('qris-box');
  const buktiBox = document.getElementById('bukti-box');

  radios.forEach(radio => {
    radio.addEventListener('change', () => {
      const tipe = radio.getAttribute('data-tipe');
      const isi = radio.getAttribute('data-instruksi');

      instruksi.style.display = 'block';
      instruksi.innerText = isi || 'Tidak ada instruksi khusus.';

      // Toggle tampilan QRIS & Transfer
      qrisBox.style.display = (tipe === 'qris') ? 'block' : 'none';
      buktiBox.style.display = (tipe === 'transfer') ? 'block' : 'none';
    });
  });
</script>
</body>
</html>
