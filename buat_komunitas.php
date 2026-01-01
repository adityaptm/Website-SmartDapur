<?php
session_start();
include 'db.php';

// ✅ Cek login
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$user_name = $_SESSION['user_name'] ?? 'Pengguna';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Buat Komunitas Baru - Smart Dapur</title>
  <link rel="icon" href="images/logo.png" type="image/png" />
  <link href="bootstrap-5.0.0-dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/buat_komunitas.css" />
</head>

<body class="bg-light">

  <!-- ===== NAVBAR ===== -->
  <nav class="navbar navbar-expand-lg smart-nav">
    <div class="container">
      <div class="d-flex align-items-center gap-2">
        <img src="images/logo.png" class="profile-icon" alt="Logo" />
        <div class="text-white fw-bold small">
          Halo, <?= htmlspecialchars($user_name) ?><br />
          <span class="fw-normal">Yuk buat komunitas baru!</span>
        </div>
      </div>

      <button class="navbar-toggler bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">☰</button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav mx-auto gap-4 fw-semibold">
          <li class="nav-item"><a class="nav-link text-white" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="favorite.php">Favorites</a></li>
          <li class="nav-item"><a class="nav-link text-white active" href="pencarian_komunitas.php">Community</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="bahan.php">Bahan</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="#">Profile</a></li>
        </ul>

        <div class="d-flex align-items-center gap-3">
          <i class="bi bi-bell text-white fs-3"></i>
          <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
      </div>
    </div>
  </nav>

  <!-- ===== FORM BUAT KOMUNITAS ===== -->
  <div class="container buat-komunitas-container text-center">
    <div class="buat-komunitas-card mx-auto">
      <div class="d-flex align-items-center mb-3">
        <a href="komunitas.php" class="text-dark me-2"><i class="bi bi-arrow-left fs-4"></i></a>
        <h5 class="fw-bold m-0">Komunitas Baru</h5>
      </div>

      <div class="icon-wrapper my-4">
        <i class="bi bi-people-fill fs-1 text-success"></i>
      </div>

      <h5 class="fw-bold mb-2">Judul Komunitas</h5>
      <input type="text" class="form-control text-center mb-3" id="judul" placeholder="Masukkan nama komunitas...">

      <textarea class="form-control deskripsi" id="deskripsi" rows="4" placeholder="Tulis deskripsi komunitas..."></textarea>

      <button class="btn btn-success btn-next">
        <i class="bi bi-arrow-right"></i>
      </button>
    </div>
  </div>

  <!-- ===== FOOTER ===== -->
  <footer class="footer text-center mt-5 py-4">
    <div class="social-icons mb-2">
      <i class="bi bi-facebook"></i>
      <i class="bi bi-instagram"></i>
      <i class="bi bi-tiktok"></i>
      <i class="bi bi-youtube"></i>
    </div>
    <small>
      Copyright © 2025 Smart Dapur Operation Team (PT. Smart Dapur) All Rights Reserved
    </small>
  </footer>

  <script src="bootstrap-5.0.0-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
