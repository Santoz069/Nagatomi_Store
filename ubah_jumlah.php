<?php
session_start();

if (isset($_POST['id'], $_POST['jumlah'])) {
    $id = intval($_POST['id']);
    $jumlah = max(1, intval($_POST['jumlah'])); // pastikan minimal 1
    if (isset($_SESSION['keranjang'][$id])) {
        $_SESSION['keranjang'][$id] = $jumlah;
    }
}

header("Location: keranjang.php");
exit;
