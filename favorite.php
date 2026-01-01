<?php
session_start();
include 'db.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? 'Pengguna';

// Ambil data favorit
$query = $conn->prepare("
    SELECT resep.id, resep.nama, resep.gambar, resep.rating
    FROM favorit
    JOIN resep ON favorit.resep_id = resep.id
    WHERE favorit.user_id = ?
    ORDER BY favorit.id DESC
");
$query->bind_param("i", $user_id);
$query->execute();
$result = $query->get_result();
$favorites = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Favorit Saya - Smart Dapur</title>
<link rel="icon" href="images/logo.png" type="image/png" />

<!-- Bootstrap & Icon -->
<link rel="stylesheet" href="bootstrap-5.0.0-dist/css/bootstrap.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />

<!-- Font dan CSS -->
<link rel="stylesheet" href="css/favorite.css" />
</head>
<body class="bg-light">

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg smart-nav">
  <div class="container">
    <div class="d-flex align-items-center gap-2">
      <img src="images/logo.png" class="profile-icon" alt="Logo" />
      <div class="text-white fw-bold small">
        Halo, <?= htmlspecialchars($user_name) ?> <br />
        <span class="fw-normal">Ini Adalah Resep Favorit Kamu!</span>
      </div>
    </div>

    <button class="navbar-toggler bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">☰</button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav mx-auto gap-4 fw-semibold">
        <li class="nav-item"><a class="nav-link text-white" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="favorite.php">Favorites</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="pencarian_komunitas.php">Community</a></li>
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

<!-- ===== KONTEN FAVORIT ===== -->
<div class="container my-5">
  <h3 class="fw-bold text-success text-center mb-4">
    <i class="bi bi-heart-fill"></i> Resep Favorit Saya
  </h3>

  <?php if (count($favorites) === 0): ?>
    <div class="alert alert-warning text-center">
      <i class="bi bi-heart"></i> Belum ada resep yang kamu favoritkan.
      <br>
      <a href="index.php" class="btn btn-success btn-sm mt-3">Cari Resep</a>
    </div>
  <?php else: ?>
    <div class="row g-4">
      <?php foreach ($favorites as $fav): ?>
        <div class="col-6 col-md-3">
          <div class="fav-card shadow-sm">
            <img src="images/<?= htmlspecialchars($fav['gambar']) ?>" alt="<?= htmlspecialchars($fav['nama']) ?>" />
            <div class="fav-card-body text-center">
              <h6 class="fw-semibold"><?= htmlspecialchars($fav['nama']) ?></h6>
              <div class="d-flex justify-content-center align-items-center mb-2">
                <i class="bi bi-star-fill text-warning me-1"></i>
                <span class="fw-semibold"><?= htmlspecialchars($fav['rating']) ?>/5</span>
              </div>
              <a href="detail.php?id=<?= $fav['id'] ?>" class="btn btn-success btn-sm w-100 mb-2">
                <i class="bi bi-eye"></i> Lihat Detail
              </a>
              <button class="btn btn-outline-danger btn-sm w-100" onclick="hapusFavorit(<?= $fav['id'] ?>)">
                <i class="bi bi-trash"></i> Hapus
              </button>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<!-- ===== FOOTER ===== -->
<footer class="footer text-center mt-5 py-4">
  <div class="social-icons mb-2">
    <i class="bi bi-facebook"></i>
    <i class="bi bi-instagram"></i>
    <i class="bi bi-tiktok"></i>
    <i class="bi bi-youtube"></i>
  </div>
  <small>Copyright © 2025 Smart Dapur Operation Team (PT. Smart Dapur) All Rights Reserved</small>
</footer>

<script src="bootstrap-5.0.0-dist/js/bootstrap.bundle.min.js"></script>
<script>
function hapusFavorit(resepId) {
  if (confirm("Yakin ingin menghapus resep ini dari favorit?")) {
    window.location.href = `update_favorit.php?resep_id=${resepId}`;
  }
}
</script>
</body>
</html>
