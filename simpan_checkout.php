<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id']) || empty($_SESSION['keranjang'])) {
    echo "<script>alert('Anda belum login atau keranjang kosong.'); window.location='produk.php';</script>";
    exit;
}

$user_id   = intval($_SESSION['user_id']);
$nama      = mysqli_real_escape_string($koneksi, $_POST['nama']);
$alamat    = mysqli_real_escape_string($koneksi, $_POST['alamat']);
$telepon   = mysqli_real_escape_string($koneksi, $_POST['telepon']);
$email     = mysqli_real_escape_string($koneksi, $_POST['email']);
$metode_id = intval($_POST['metode_id']);

// Validasi umum
if (!$nama || !$alamat || !$telepon || !$email || !$metode_id) {
    echo "<script>alert('Mohon lengkapi semua data.'); history.back();</script>";
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<script>alert('Format email tidak valid.'); history.back();</script>";
    exit;
}

// Validasi metode pembayaran
$queryMetode = mysqli_query($koneksi, "SELECT * FROM metode_pembayaran WHERE id = $metode_id AND is_aktif = 1");
$metode = mysqli_fetch_assoc($queryMetode);
if (!$metode) {
    echo "<script>alert('Metode pembayaran tidak tersedia.'); history.back();</script>";
    exit;
}
$tipe_metode = $metode['tipe'];

// Hitung total
$total = 0;
foreach ($_SESSION['keranjang'] as $id_produk => $jumlah) {
    $result = mysqli_query($koneksi, "SELECT harga FROM produk WHERE id = " . intval($id_produk));
    $data = mysqli_fetch_assoc($result);
    if (!$data) {
        echo "<script>alert('Produk tidak valid.'); history.back();</script>";
        exit;
    }
    $total += $data['harga'] * $jumlah;
}

// Simpan ke pesanan
$tgl = date('Y-m-d');
mysqli_query($koneksi, "INSERT INTO pesanan (user_id, tanggal_pesan, total, status, nama, alamat, telepon, email, waktu_dibuat, metode_id)
VALUES ('$user_id', '$tgl', '$total', 'pending', '$nama', '$alamat', '$telepon', '$email', NOW(), '$metode_id')");
$id_pesanan = mysqli_insert_id($koneksi);

// Simpan detail pesanan
foreach ($_SESSION['keranjang'] as $id_produk => $jumlah) {
    $id_produk = intval($id_produk);
    $res = mysqli_query($koneksi, "SELECT harga FROM produk WHERE id = $id_produk");
    $produk = mysqli_fetch_assoc($res);
    $harga = $produk['harga'];
    mysqli_query($koneksi, "INSERT INTO detail_pesanan (id_pesanan, id_produk, jumlah, harga)
        VALUES ('$id_pesanan', '$id_produk', '$jumlah', '$harga')");
}

// Upload bukti jika transfer
$bukti_transfer = null;
if ($tipe_metode === 'transfer' && isset($_FILES['bukti_transfer'])) {
    $tmp = $_FILES['bukti_transfer']['tmp_name'];
    $name = basename($_FILES['bukti_transfer']['name']);
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png'];

    if (in_array($ext, $allowed)) {
        $newname = 'bukti_' . time() . '_' . uniqid() . '.' . $ext;
        $target = 'uploads/' . $newname;
        move_uploaded_file($tmp, $target);
        $bukti_transfer = $newname;
    }
}

// Simpan ke pembayaran
mysqli_query($koneksi, "INSERT INTO pembayaran (id_pesanan, metode_id, status, bukti_transfer)
VALUES ('$id_pesanan', '$metode_id', 'pending', " . ($bukti_transfer ? "'$bukti_transfer'" : "NULL") . ")");

// Bersihkan keranjang
unset($_SESSION['keranjang']);

// Redirect ke checkout_berhasil
header("Location: checkout_berhasil.php?id=$id_pesanan");
exit;
