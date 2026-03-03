<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}

$username = $_SESSION['username'];
$old = $_POST['old_password'];
$new = $_POST['new_password'];
$confirm = $_POST['confirm_password'];

$user = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'"));

if (!password_verify($old, $user['password'])) {
  echo "<script>alert('Password lama salah!'); history.back();</script>";
  exit;
}

if ($new !== $confirm) {
  echo "<script>alert('Konfirmasi password tidak cocok!'); history.back();</script>";
  exit;
}

$newHash = password_hash($new, PASSWORD_DEFAULT);
mysqli_query($koneksi, "UPDATE users SET password = '$newHash' WHERE username = '$username'");

echo "<script>alert('Password berhasil diubah!'); location.href='setting.php';</script>";
