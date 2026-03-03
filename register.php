<?php
session_start();
include 'koneksi.php';

if (isset($_POST['register'])) {
    $email = htmlspecialchars(trim($_POST['email']));
    $username = htmlspecialchars(trim($_POST['username']));
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Lebih aman
    $level = 'user';

    // Cek apakah username sudah ada
    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Username sudah digunakan. Silakan pilih username lain.";
    } else {
        // Simpan user baru
        $insert = mysqli_query($koneksi, "INSERT INTO users (username, password, email, level) 
                                          VALUES ('$username', '$password', '$email', '$level')");

        if ($insert) {
            // Set notifikasi sukses dan arahkan ke login
            $_SESSION['success'] = "Pendaftaran berhasil! Silakan login.";
            header("Location: login.php");
            exit;
        } else {
            $error = "Gagal mendaftar: " . mysqli_error($koneksi);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar - Nagatomi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f2f2f2;
    }
    .register-container {
      max-width: 500px;
      margin: 80px auto;
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>
<div class="register-container">
  <h4 class="mb-4 text-center text-primary">Daftar Akun Nagatomi</h4>
  <?php if (!empty($error)) echo '<div class="alert alert-danger">'.$error.'</div>'; ?>
  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Username</label>
      <input type="text" name="username" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Password</label>
      <input type="password" name="password" id="password" class="form-control" required>
      <div class="form-check mt-2">
        <input type="checkbox" class="form-check-input" id="showPassword">
        <label class="form-check-label" for="showPassword">Tampilkan Password</label>
      </div>
    </div>
    <button type="submit" name="register" class="btn btn-primary w-100">Daftar Sekarang</button>
  </form>
  <div class="mt-3 text-center">
    Sudah punya akun? <a href="login.php">Masuk di sini</a>
  </div>
</div>

<script>
  document.getElementById('showPassword').addEventListener('change', function() {
    const pwd = document.getElementById('password');
    pwd.type = this.checked ? 'text' : 'password';
  });
</script>
</body>
</html>
