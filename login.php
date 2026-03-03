<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, trim($_POST['username']));
    $password = $_POST['password'];

    // Ambil data user berdasarkan username
    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");
    
    if ($query && mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);

        // Cek password
        if (password_verify($password, $data['password'])) {
            $_SESSION['user_id']  = $data['id'];          // ⬅️ FIX: wajib ada untuk checkout
            $_SESSION['username'] = $data['username'];
            $_SESSION['email']    = $data['email'];
            $_SESSION['level']    = $data['level'];

            if ($data['level'] === 'admin') {
                header("Location: admin.php");
            } else {
                header("Location: index.php");
            }
            exit();
        } else {
            $error = "Password salah.";
        }
    } else {
        $error = "Akun tidak ditemukan.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login | Nagatomi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background: linear-gradient(to right, #f9fafc, #ddeefd);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', sans-serif;
    }

    .login-card {
      background: #ffffff;
      border-radius: 16px;
      padding: 40px 30px;
      max-width: 400px;
      width: 100%;
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
      animation: fadeIn 0.5s ease-in-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-15px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .logo {
      font-size: 28px;
      font-weight: bold;
      color: #1f3c88;
      text-align: center;
      margin-bottom: 20px;
    }

    .form-label {
      font-weight: 500;
      color: #333;
    }

    .form-control {
      border-radius: 10px;
      border: 1px solid #d1d5db;
      transition: border-color 0.3s ease;
    }

    .form-control:focus {
      border-color: #1f3c88;
      box-shadow: 0 0 0 0.15rem rgba(31, 60, 136, 0.2);
    }

    .btn-primary {
      background-color: #1f3c88;
      border: none;
      border-radius: 8px;
      padding: 10px;
    }

    .btn-primary:hover {
      background-color: #2a4bb0;
    }

    .alert {
      border-radius: 8px;
    }

    .text-center a {
      color: #1f3c88;
      font-weight: 500;
      text-decoration: none;
    }

    .text-center a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="login-card">
    <div class="logo">👶 Nagatomi Login</div>

    <?php if (isset($_SESSION['success'])): ?>
      <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <?php if (isset($error)): ?>
      <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" required autofocus>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" id="password" class="form-control" required>
        <div class="form-check mt-2">
          <input type="checkbox" class="form-check-input" id="showPassword">
          <label class="form-check-label" for="showPassword">Tampilkan Password</label>
        </div>
      </div>
      <div class="d-grid mb-2">
        <button type="submit" name="login" class="btn btn-primary">Masuk</button>
      </div>
      <div class="text-center">
        Belum punya akun? <a href="register.php">Daftar di sini</a>
      </div>
    </form>
  </div>

  <script>
    document.getElementById('showPassword').addEventListener('change', function () {
      const pwd = document.getElementById('password');
      pwd.type = this.checked ? 'text' : 'password';
    });
  </script>
</body>
</html>
