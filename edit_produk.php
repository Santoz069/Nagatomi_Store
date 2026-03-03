<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['username']) || $_SESSION['level'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM produk WHERE id=$id"));

if (isset($_POST['update'])) {
  $nama = $_POST['nama'];
  $harga = $_POST['harga'];
  $stok = $_POST['stok'];
  $deskripsi = $_POST['deskripsi'];

  if ($_FILES['gambar']['name'] != "") {
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    move_uploaded_file($tmp, "gambar/" . $gambar);
    $update = "UPDATE produk SET nama_produk='$nama', harga='$harga', stok='$stok', deskripsi='$deskripsi', gambar='$gambar' WHERE id=$id";
  } else {
    $update = "UPDATE produk SET nama_produk='$nama', harga='$harga', stok='$stok', deskripsi='$deskripsi' WHERE id=$id";
  }

  mysqli_query($koneksi, $update);
  header("Location: admin_produk.php");
  exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Produk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <h3>Edit Produk</h3>
  <form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
      <label>Nama Produk</label>
      <input type="text" name="nama" class="form-control" value="<?= $data['nama_produk'] ?>" required>
    </div>
    <div class="mb-3">
      <label>Harga</label>
      <input type="number" name="harga" class="form-control" value="<?= $data['harga'] ?>" required>
    </div>
    <div class="mb-3">
      <label>Stok</label>
      <input type="number" name="stok" class="form-control" value="<?= $data['stok'] ?>" required>
    </div>
    <div class="mb-3">
      <label>Deskripsi</label>
      <textarea name="deskripsi" class="form-control"><?= $data['deskripsi'] ?></textarea>
    </div>
    <div class="mb-3">
      <label>Gambar Sekarang:</label><br>
      <img src="gambar/<?= $data['gambar'] ?>" width="100"><br>
      <label>Ganti Gambar:</label>
      <input type="file" name="gambar" class="form-control">
    </div>
    <button type="submit" name="update" class="btn btn-warning">Update</button>
    <a href="admin_produk.php" class="btn btn-secondary">Batal</a>
  </form>
</div>
</body>
</html>
