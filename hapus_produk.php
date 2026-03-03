<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['username']) || $_SESSION['level'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM produk WHERE id=$id");
header("Location: admin_produk.php");
exit;
