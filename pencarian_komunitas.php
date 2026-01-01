<?php
session_start();
include 'db.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$user_name = $_SESSION['user_name'] ?? 'Pengguna';

// Ambil pencarian
$search = $_GET['search'] ?? '';

// Query komunitas
if ($search) {
  $stmt = $conn->prepare("SELECT * FROM komunitas WHERE judul LIKE ?");
  $searchTerm = "%$search%";
  $stmt->bind_param("s", $searchTerm);
} else {
  $stmt = $conn->prepare("SELECT * FROM komunitas");
}

$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pencarian Komunitas - Smart Dapur</title>
  <link rel="icon" href="images/logo.png" type="image/png" />
  <link href="bootstrap-5.0.0-dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/pencarian_komunitas.css">
</head>

<body class="bg-light">

  <!-- ===== NAVBAR ===== -->
  <nav class="navbar navbar-expand-lg smart-nav">
    <div class="container">
      <div class="d-flex align-items-center gap-2">
        <img src="images/logo.png" class="profile-icon" alt="Logo" />
        <div class="text-white fw-bold small">
          Halo, <?= htmlspecialchars($user_name) ?><br>
          <span class="fw-normal">Temukan komunitas masak favoritmu!</span>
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
          <i class="bi bi-bell text-white fs-4"></i>
          <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
      </div>
    </div>
  </nav>

  <!-- ===== PENCARIAN ===== -->
  <div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 class="fw-bold text-success">Komunitas</h4>
      <div class="d-flex gap-2">
        <a href="komunitas.php" class="btn btn-outline-success btn-icon"><i class="bi bi-pencil-square"></i></a>
        <a href="hapus_komunitas.php" class="btn btn-outline-danger btn-icon"><i class="bi bi-trash3"></i></a>
      </div>
    </div>

    <form method="GET" class="mb-4">
      <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Cari nama komunitas..." value="<?= htmlspecialchars($search) ?>">
        <button class="btn btn-success" type="submit"><i class="bi bi-search"></i></button>
      </div>
    </form>

    <div class="row g-3">
      <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <div class="col-md-6 col-lg-4">
            <div class="card komunitas-card p-3">
              <div class="d-flex align-items-center">
                <div class="icon-wrapper me-3">
                  <i class="bi bi-people-fill"></i>
                </div>
                <div class="flex-grow-1">
                  <h6 class="fw-bold mb-1"><?= htmlspecialchars($row['judul']); ?></h6>
                  <small class="text-muted"><?= htmlspecialchars($row['jumlah_anggota']) ?> Anggota</small>
                </div>

                <!-- 🔗 Tautkan ke grup sesuai ID -->
                <a href="grup.php?id=<?= $row['id'] ?>" class="btn btn-success btn-sm">Join</a>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p class="text-center text-muted mt-4">Tidak ada komunitas ditemukan.</p>
      <?php endif; ?>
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
    <small>Copyright © 2025 Smart Dapur Operation Team (PT. Smart Dapur) All Rights Reserved</small>
  </footer>

  <script src="bootstrap-5.0.0-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
