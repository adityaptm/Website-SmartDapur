<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Ambil user (untuk navbar)
$stmt = $conn->prepare("SELECT name, email, password, profile_pic FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$user_name = $user['name'];
$user_email = $user['email'];
$current_pic = !empty($user['profile_pic']) ? $user['profile_pic'] : 'images/default_profile.png';

$error = "";
$success = "";

// Ketika form disubmit
if (isset($_POST['change_pass'])) {
    $old_pass = $_POST['old_password'];
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];

    // Cek password lama benar?
    if (!password_verify($old_pass, $user['password'])) {
        $error = "Password lama salah!";
    } 
    elseif ($new_pass !== $confirm_pass) {
        $error = "Password baru dan konfirmasi tidak sama!";
    }
    else {
        // Hash password baru
        $hashed = password_hash($new_pass, PASSWORD_DEFAULT);

        $update = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $update->bind_param("si", $hashed, $user_id);
        $update->execute();

        $success = "Password berhasil diganti!";

        // Redirect otomatis
        header("refresh:1; url=profile.php");
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ganti Password - Smart Dapur</title>
  <link href="bootstrap-5.0.0-dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link rel="stylesheet" href="css/profile.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg smart-nav">
  <div class="container d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center gap-2">
      <img src="images/logo.png" class="profile-icon" alt="Logo">
      <div class="text-white fw-bold small">
        Halo, <?= htmlspecialchars($user_name) ?><br>
        <span class="fw-normal">Senang bertemu kembali!</span>
      </div>
    </div>

    <button class="navbar-toggler bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      ☰
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav mx-auto gap-4 fw-semibold">
        <li class="nav-item"><a class="nav-link text-white" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="favorite.php">Favorites</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="pencarian_komunitas.php">Community</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="bahan.php">Bahan</a></li>
        <li class="nav-item"><a class="nav-link text-white active" href="profile.php">Profile</a></li>
      </ul>

      <div class="d-flex align-items-center gap-3">
        <i class="bi bi-bell text-white fs-3"></i>
        <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
      </div>
    </div>
  </div>
</nav>

<!-- CONTENT -->
<div class="container mt-5">
    <div class="card shadow p-4 mx-auto" style="max-width: 550px;">
        <h3 class="text-center mb-3">Ganti Password</h3>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label fw-bold">Password Lama</label>
                <input type="password" name="old_password" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Password Baru</label>
                <input type="password" name="new_password" class="form-control" minlength="4" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Konfirmasi Password Baru</label>
                <input type="password" name="confirm_password" class="form-control" minlength="4" required>
            </div>

            <button type="submit" name="change_pass" class="btn btn-primary w-100">
                Simpan Password Baru
            </button>

        </form>
    </div>
</div>

<!-- FOOTER -->
<footer class="footer">
  <div class="social-icons mb-2">
    <i class="bi bi-facebook"></i>
    <i class="bi bi-instagram"></i>
    <i class="bi bi-tiktok"></i>
    <i class="bi bi-youtube"></i>
  </div>
  <small>Copyright © 2025 Smart Dapur Operation Team (PT. Smart Dapur) All Rights Reserved</small>
</footer>

<script src="bootstrap-5.0.0-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
