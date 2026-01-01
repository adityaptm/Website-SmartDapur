<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$user_id = $_SESSION['user_id'];

// Ambil data user
$stmt = $conn->prepare("SELECT name, email, profile_pic FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$user_name = $user['name'] ?? 'Pengguna';
$user_email = $user['email'] ?? '-';
$profile_pic = !empty($user['profile_pic']) ? $user['profile_pic'] : 'images/default_profile.png';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil Saya - Smart Dapur</title>
  <link rel="icon" href="images/logo.png" type="image/png" />
  <link href="bootstrap-5.0.0-dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
  <link rel="stylesheet" href="css/profile.css" />
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg smart-nav">
  <div class="container d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center gap-2">
      <img src="images/logo.png" class="profile-icon" alt="Logo" />
      <div class="text-white fw-bold small">
        Halo, <?= htmlspecialchars($user_name) ?><br />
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
        <li class="nav-item"><a class="nav-link text-white active" href="profile.php">Profile</a></li>
      </ul>

      <div class="d-flex align-items-center gap-3">
        <i class="bi bi-bell text-white fs-3"></i>
        <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
      </div>
    </div>
  </div>
</nav>

<!-- PROFILE CONTENT -->
<div class="container my-5">
  <div class="profile-card mx-auto p-4 rounded shadow-sm bg-white text-center">

    <!-- FOTO PROFIL -->
    <img src="<?= htmlspecialchars($profile_pic) ?>" 
         alt="Foto Profil" 
         class="profile-photo mb-3">

    <!-- NAMA & EMAIL -->
    <h4 class="fw-bold"><?= htmlspecialchars($user_name) ?></h4>
    <p class="text-muted"><?= htmlspecialchars($user_email) ?></p>
    
    <hr>

    <!-- BUTTON EDIT -->
    <div class="mt-3 d-flex flex-column align-items-center gap-3">
      <a href="edit_profile.php" class="btn btn-success px-4">
        <i class="bi bi-pencil-fill me-1"></i>Edit Profil
      </a>
      <a href="ganti_password.php" class="btn btn-outline-success px-4">
        <i class="bi bi-lock-fill me-1"></i>Ganti Password
      </a>
    </div>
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
