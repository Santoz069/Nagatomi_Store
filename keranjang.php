<?php
session_start();
include 'koneksi.php';

// Cek login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Ambil data user
$username = $_SESSION['username'];
$user = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'"));
$user_id = $user['id'];

// Inisialisasi keranjang jika belum ada
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

// Tambahkan produk ke keranjang
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $jumlah = isset($_GET['jumlah']) ? intval($_GET['jumlah']) : 1;
    $jumlah = max(1, $jumlah); // minimal 1

    $cekProduk = mysqli_query($koneksi, "SELECT * FROM produk WHERE id = $id");
    if (mysqli_num_rows($cekProduk) > 0) {
        if (isset($_SESSION['keranjang'][$id])) {
            $_SESSION['keranjang'][$id] += $jumlah;
        } else {
            $_SESSION['keranjang'][$id] = $jumlah;
        }
        $_SESSION['success'] = "Produk berhasil dimasukkan ke keranjang.";
    }
    $ref = $_SERVER['HTTP_REFERER'] ?? 'produk.php';
    header("Location: $ref");
    exit;
}

include 'navbar.php';
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang & Pesanan - Nagatomi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $_SESSION['success']; unset($_SESSION['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <h3 class="mb-3">🛒 Keranjang Belanja</h3>

    <?php if (!empty($_SESSION['keranjang'])): ?>
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total = 0;
                foreach ($_SESSION['keranjang'] as $id_produk => $jumlah) {
                    $id_produk = intval($id_produk);
                    $result = mysqli_query($koneksi, "SELECT * FROM produk WHERE id = $id_produk");
                    $produk = mysqli_fetch_assoc($result);

                    if (!$produk) continue;

                    if ($produk['stok'] < $jumlah) {
                        echo "<script>alert('Stok produk tidak mencukupi untuk salah satu barang.'); window.location='keranjang.php';</script>";
                        exit;
                    }

                    $harga = $produk['harga'];
                    $subtotal = $harga * $jumlah;
                    $total += $subtotal;
                ?>
                <tr>
                    <td><?= htmlspecialchars($produk['nama_produk']) ?></td>
                    <td>Rp<?= number_format($harga, 0, ',', '.') ?></td>
                    <td><?= $jumlah ?></td>
                    <td>Rp<?= number_format($subtotal, 0, ',', '.') ?></td>
                    <td><a href="hapus_keranjang.php?id=<?= $id_produk ?>" class="btn btn-danger btn-sm">Hapus</a></td>
                </tr>
                <?php } ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3">Total</th>
                    <th colspan="2">Rp<?= number_format($total, 0, ',', '.') ?></th>
                </tr>
            </tfoot>
        </table>

        <div class="d-flex">
            <a href="checkout.php" class="btn btn-success">Checkout Sekarang</a>
            <a href="hapus_keranjang.php?clear=1" class="btn btn-secondary ms-2" onclick="return confirm('Kosongkan keranjang?')">Kosongkan</a>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">Keranjang Anda kosong.</div>
    <?php endif; ?>

    <hr class="my-5">

    <h4 id="invoice">📄 Riwayat Invoice / Pesanan Anda</h4>

    <!-- Filter Form -->
    <form method="GET" class="row g-3 mb-3">
        <div class="col-md-3">
            <select name="bulan" class="form-select">
                <option value="">Semua Bulan</option>
                <?php for ($i = 1; $i <= 12; $i++): 
                    $selected = (isset($_GET['bulan']) && $_GET['bulan'] == $i) ? 'selected' : '';
                ?>
                <option value="<?= $i ?>" <?= $selected ?>><?= date('F', mktime(0,0,0,$i,10)) ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-md-3">
            <select name="tahun" class="form-select">
                <option value="">Semua Tahun</option>
                <?php
                $tahunNow = date('Y');
                for ($y = $tahunNow; $y >= $tahunNow - 5; $y--):
                    $selected = (isset($_GET['tahun']) && $_GET['tahun'] == $y) ? 'selected' : '';
                ?>
                <option value="<?= $y ?>" <?= $selected ?>><?= $y ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary">Filter</button>
        </div>
    </form>

    <?php
    // Proses hapus invoice
    if (isset($_GET['hapus_invoice'])) {
        $id_hapus = intval($_GET['hapus_invoice']);
        $cek = mysqli_query($koneksi, "SELECT * FROM pesanan WHERE id = $id_hapus AND user_id = $user_id");
        if (mysqli_num_rows($cek) > 0) {
            mysqli_query($koneksi, "DELETE FROM pesanan WHERE id = $id_hapus");
            echo '<div class="alert alert-success">✅ Invoice #' . $id_hapus . ' berhasil dihapus.</div>';
        } else {
            echo '<div class="alert alert-danger">❌ Invoice tidak ditemukan atau bukan milik Anda.</div>';
        }
    }

    // Filter data
    $filter = "WHERE p.user_id = $user_id";
    if (!empty($_GET['bulan'])) {
        $bulan = intval($_GET['bulan']);
        $filter .= " AND MONTH(p.waktu_dibuat) = $bulan";
    }
    if (!empty($_GET['tahun'])) {
        $tahun = intval($_GET['tahun']);
        $filter .= " AND YEAR(p.waktu_dibuat) = $tahun";
    }

    $query = "
    SELECT p.*, GROUP_CONCAT(pr.nama_produk SEPARATOR ', ') AS daftar_produk
    FROM pesanan p
    LEFT JOIN detail_pesanan dp ON p.id = dp.id_pesanan
    LEFT JOIN produk pr ON dp.id_produk = pr.id
    $filter
    GROUP BY p.id
    ORDER BY p.waktu_dibuat DESC
    ";

    $pesanan = mysqli_query($koneksi, $query);
    ?>

    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Waktu</th>
                <th>Produk</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (mysqli_num_rows($pesanan) === 0) {
                echo '<tr><td colspan="6" class="text-center">Belum ada pesanan.</td></tr>';
            }
            while ($row = mysqli_fetch_assoc($pesanan)):
                $waktu = date('d-m-Y H:i:s', strtotime($row['waktu_dibuat']));
            ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $waktu ?></td>
                <td><?= htmlspecialchars($row['daftar_produk']) ?></td>
                <td>Rp<?= number_format($row['total'], 0, ',', '.') ?></td>
                <td><?= ucfirst($row['status']) ?></td>
                <td>
                    <a href="checkout_berhasil.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary">Lihat</a>
                    <a href="keranjang.php?hapus_invoice=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin hapus invoice ini?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
