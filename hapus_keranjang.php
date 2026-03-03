<?php
session_start();

if (isset($_GET['id'])) {
  $id = intval($_GET['id']);
  unset($_SESSION['keranjang'][$id]);
} elseif (isset($_GET['clear'])) {
  unset($_SESSION['keranjang']);
}

header("Location: keranjang.php");
exit;
