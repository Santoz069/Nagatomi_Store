<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['username']) || $_SESSION['level'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if (isset($_POST['tambah'])) {
  $nama = $_POST['nama'];
  $harga = $_POST['harga'];
  $stok = $_POST['stok'];
  $deskripsi = $_POST['deskripsi'];

  $gambar = $_FILES['gambar']['name'];
  $tmp = $_FILES['gambar']['tmp_name'];
  move_uploaded_file($tmp, "gambar/" . $gambar);

  mysqli_query($koneksi, "INSERT INTO produk (nama_produk, harga, stok, deskripsi, gambar) 
                          VALUES ('$nama', '$harga', '$stok', '$deskripsi', '$gambar')");
  header("Location: admin_produk.php");
  exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Tambah Produk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <h3>Tambah Produk</h3>
  <form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
      <label>Nama Produk</label>
      <input type="text" name="nama" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Harga</label>
      <input type="number" name="harga" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Stok</label>
      <input type="number" name="stok" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Deskripsi</label>
      <textarea name="deskripsi" class="form-control" rows="3"></textarea>
    </div>
    <div class="mb-3">
      <label>Upload Gambar</label>
      <input type="file" name="gambar" class="form-control" required>
    </div>
    <button type="submit" name="tambah" class="btn btn-success">Simpan</button>
    <a href="admin_produk.php" class="btn btn-secondary">Batal</a>
  </form>
</div>
</body>
</html>
