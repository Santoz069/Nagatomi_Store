<?php
session_start();
session_unset();
session_destroy();

session_start();
$_SESSION['logout_success'] = "Anda berhasil logout.";

header("Location: index.php");
exit;
?>
