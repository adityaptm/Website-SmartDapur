<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$user_name = $_SESSION['user_name'] ?? 'Pengguna';
$message = "";

// ====== PROSES SIMPAN KE DATABASE ======
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $judul = trim($_POST['judul']);
  $deskripsi = trim($_POST['deskripsi']);
  $jumlah_anggota = 1;

  if (!empty($judul)) {
    $sql = "INSERT INTO komunitas (judul, deskripsi, jumlah_anggota, dibuat_pada) VALUES (?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
      $stmt->bind_param("ssi", $judul, $deskripsi, $jumlah_anggota);
      if ($stmt->execute()) {
        $message = "<div class='alert alert-success mt-3'>Komunitas <b>$judul</b> berhasil dibuat!</div>";
      } else {
        $message = "<div class='alert alert-danger mt-3'>Gagal menyimpan: " . htmlspecialchars($stmt->error) . "</div>";
      }
      $stmt->close();
    } else {
      $message = "<div class='alert alert-danger mt-3'>Error: " . htmlspecialchars($conn->error) . "</div>";
    }
  } else {
    $message = "<div class='alert alert-warning mt-3'>Nama komunitas wajib diisi!</div>";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Komunitas - Smart Dapur</title>
  <link rel="icon" href="images/logo.png" type="image/png" />
  <link href="bootstrap-5.0.0-dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/komunitas.css" />
</head>

<body class="bg-light">

  <!-- ===== NAVBAR ===== -->
  <nav class="navbar navbar-expand-lg smart-nav">
    <div class="container">
      <div class="d-flex align-items-center gap-2">
        <img src="images/logo.png" class="profile-icon" alt="Logo" />
        <div class="text-white fw-bold small">
          Halo, <?= htmlspecialchars($user_name) ?><br />
          <span class="fw-normal">Selamat datang di Komunitas Smart Dapur</span>
        </div>
      </div>

      <button class="navbar-toggler bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">☰</button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav mx-auto gap-4 fw-semibold">
          <li class="nav-item"><a class="nav-link text-white" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="favorite.php">Favorites</a></li>
          <li class="nav-item"><a class="nav-link text-white active" href="pencarian_komunitas.php">Community</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="bahan.php">Bahan</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="profile.php">Profile</a></li>
        </ul>

        <div class="d-flex align-items-center gap-3">
          <i class="bi bi-bell text-white fs-3"></i>
          <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
      </div>
    </div>
  </nav>

  <!-- ===== HALAMAN KOMUNITAS ===== -->
  <div class="container komunitas-container text-center">
    <div class="komunitas-card mx-auto p-4">
      <div class="icon-wrapper mb-3">
        <i class="bi bi-people-fill fs-1 text-success"></i>
      </div>
      <h4 class="fw-bold mb-4">Buat Komunitas Anda</h4>

      <form method="POST">
        <div class="mb-3 text-start">
          <label class="form-label fw-semibold">Nama Komunitas</label>
          <input type="text" name="judul" class="form-control" placeholder="Masukkan nama komunitas" required>
        </div>
        <div class="mb-3 text-start">
          <label class="form-label fw-semibold">Deskripsi (opsional)</label>
          <textarea name="deskripsi" class="form-control" rows="3" placeholder="Tuliskan deskripsi komunitas..."></textarea>
        </div>
        <button type="submit" class="btn btn-success px-5 py-2 fw-semibold">
          <i class="bi bi-arrow-right-circle"></i> Buat Sekarang
        </button>
      </form>

      <?= $message ?>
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
