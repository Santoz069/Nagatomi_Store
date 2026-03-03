<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}

$username = $_SESSION['username'];
$new_username = mysqli_real_escape_string($koneksi, $_POST['new_username']);
$new_email = mysqli_real_escape_string($koneksi, $_POST['new_email']);

$update = mysqli_query($koneksi, "UPDATE users SET username='$new_username', email='$new_email' WHERE username='$username'");

if ($update) {
  $_SESSION['username'] = $new_username;
  header("Location: setting.php?update=success");
} else {
  echo "Gagal memperbarui profil.";
}
?>
