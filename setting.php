<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}

$username = $_SESSION['username'];
$user = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pengaturan Akun - Nagatomi</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f4f6fa;
    }
    .setting-container {
      max-width: 800px;
      margin: 60px auto;
      padding: 30px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }
    .profile-pic {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      object-fit: cover;
      border: 3px solid #FFD700;
    }
    .form-section {
      margin-top: 30px;
    }
    .form-section h5 {
      border-left: 4px solid #FFD700;
      padding-left: 10px;
      margin-bottom: 20px;
      color: #1F3C88;
    }
  </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container">
  <div class="setting-container">
    <div class="text-center mb-4">
      <img src="https://ui-avatars.com/api/?name=<?= urlencode($user['username']) ?>&background=FFD700&color=1F3C88" class="profile-pic" alt="Profile Picture">
      <h4 class="mt-3"><?= htmlspecialchars($user['username']) ?></h4>
      <p class="text-muted"><?= htmlspecialchars($user['email']) ?></p>
    </div>

    <!-- Update Info -->
    <div class="form-section">
      <h5>Ubah Informasi Akun</h5>
      <form action="update_profile.php" method="POST">
        <div class="mb-3">
          <label>Username</label>
          <input type="text" name="new_username" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" required>
        </div>
        <div class="mb-3">
          <label>Email</label>
          <input type="email" name="new_email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
        </div>
        <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
      </form>
    </div>

    <!-- Update Password -->
    <div class="form-section">
      <h5>Ubah Password</h5>
      <form method="POST" action="update_password.php">
        <div class="mb-3">
          <label>Password Lama</label>
          <input type="password" name="old_password" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Password Baru</label>
          <input type="password" name="new_password" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Konfirmasi Password Baru</label>
          <input type="password" name="confirm_password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Ubah Password</button>
      </form>
    </div>
  </div>
</div>

</body>
</html>
