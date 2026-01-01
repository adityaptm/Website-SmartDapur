<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_name = $_SESSION['user_name'] ?? 'Pengguna';

// PROSES SIMPAN DATA
$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // ... (kode upload kamu tetap sama, saya nggak ubah)
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Bahan Baru</title>
<link rel="stylesheet" href="bootstrap-5.0.0-dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<link rel="stylesheet" href="css/bahan.css">
</head>

<body class="bg-light">

<!-- NAVBAR (tetap sama persis) -->
<nav class="navbar navbar-expand-lg smart-nav">
  <div class="container">
    <div class="d-flex align-items-center gap-2">
      <img src="images/logo.png" class="profile-icon">
      <div class="text-white fw-bold small">
        Halo, <?= htmlspecialchars($user_name) ?><br>
        <span class="fw-normal">Tambah Bahan Baru</span>
      </div>
    </div>

    <button class="navbar-toggler bg-white" data-bs-toggle="collapse" data-bs-target="#navbarNav">Menu</button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav mx-auto gap-4 fw-semibold">
        <li><a class="nav-link text-white" href="index.php">Home</a></li>
        <li><a class="nav-link text-white" href="favorite.php">Favorites</a></li>
        <li><a class="nav-link text-white" href="pencarian_komunitas.php">Community</a></li>
        <li><a class="nav-link text-white" href="vc.php">Video Call</a></li>
        <li><a class="nav-link text-white" href="profile.php">Profile</a></li>
      </ul>
      <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<!-- KONTEN UTAMA -->
<div class="container mt-4">

  <?php if ($success): ?>
    <div class="alert alert-success"><?= $success ?></div>
  <?php endif; ?>

  <?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
  <?php endif; ?>

  <div class="row g-4">

    <?php
    $result = $conn->query("SELECT * FROM bahan");
    while ($b = $result->fetch_assoc()):
    ?>
    
    <div class="col-6 col-md-3 d-flex justify-content-center">
        <div class="bahan-card">
            <img src="images/bahan/<?= htmlspecialchars($b['gambar']) ?>" alt="<?= htmlspecialchars($b['nama']) ?>">
            
            <p class="fw-bold mt-2 mb-0"><?= htmlspecialchars($b['nama']) ?></p>
            <p class="mb-0 text-muted" style="font-size: 14px;"><?= htmlspecialchars($b['harga']) ?></p>
            <p class="mb-2 text-muted" style="font-size: 14px;">Stok: <?= htmlspecialchars($b['stok']) ?></p>

            <button class="btn btn-bahan">Tambah Bahan Baru</button>
        </div>
    </div>

    <?php endwhile; ?>

  </div>
</div>


<!-- FOOTER -->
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

</body>
</html>