<?php
session_start();
include 'db.php';

// Cek login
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
<title>Smart Dapur</title>
<link rel="icon" href="images/logo.png" type="image/png" />
<link rel="stylesheet" href="bootstrap-5.0.0-dist/css/bootstrap.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
<link rel="stylesheet" href="css/style.css" />
</head>
<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg smart-nav">
  <div class="container">
    <div class="d-flex align-items-center gap-2">
      <img src="images/logo.png" class="profile-icon" alt="Logo" />
      <div class="text-white fw-bold small">
        Halo, <?= htmlspecialchars($user_name) ?> <br />
        <span class="fw-normal">Mau masak apa hari ini?</span>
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

<!-- SEARCH BAR -->
<div class="container mt-3">
  <input type="text" id="search" class="form-control search-input" placeholder="Cari Resep (contoh: Ayam Goreng)" autocomplete="off">
</div>

<!-- REKOMENDASI -->
<div class="container mt-4" id="rekomendasi-section">
  <div class="d-flex justify-content-between">
    <h5 class="fw-bold">Rekomendasi</h5>
  </div>

  <div class="row mt-2 g-3" id="recipe-container">
    <?php
    $result = $conn->query("SELECT * FROM resep LIMIT 6");
    while ($row = $result->fetch_assoc()):
    ?>
      <div class="col-6 col-md-2">
        <a href="detail.php?id=<?= $row['id'] ?>" class="text-decoration-none text-dark">
          <div class="recipe-card shadow-sm">
            <img src="images/<?= htmlspecialchars($row['gambar']) ?>" class="img-fluid rounded" alt="Gambar Resep" />
            <p class="mt-1 text-center"><?= htmlspecialchars($row['nama']) ?></p>
          </div>
        </a>
      </div>
    <?php endwhile; ?>
  </div>
</div>

<!-- HASIL PENCARIAN -->
<div class="container mt-4 d-none" id="hasil-section">
  <h5 class="fw-bold">Hasil Pencarian</h5>
  <div class="row mt-2 g-3" id="hasil-pencarian"></div>
</div>

<!-- TERAKHIR DILIHAT -->
<?php if (!empty($_SESSION['last_viewed'])): ?>
<div class="container mt-5" id="terakhir-dilihat">
  <h5 class="fw-bold">Resep yang terakhir dilihat</h5>
  <div class="row mt-2 g-3">
    <?php
    foreach ($_SESSION['last_viewed'] as $resep_id):
        $res = $conn->prepare("SELECT * FROM resep WHERE id = ?");
        $res->bind_param("i", $resep_id);
        $res->execute();
        $r = $res->get_result()->fetch_assoc();
        if ($r):
    ?>
      <div class="col-6 col-md-2">
        <a href="detail.php?id=<?= $r['id'] ?>" class="text-decoration-none text-dark">
          <div class="recipe-card shadow-sm">
            <img src="images/<?= htmlspecialchars($r['gambar']) ?>" class="img-fluid rounded" />
            <p class="mt-1 text-center"><?= htmlspecialchars($r['nama']) ?></p>
          </div>
        </a>
      </div>
    <?php
        endif;
    endforeach;
    ?>
  </div>
</div>
<?php endif; ?>

<!-- FOOTER -->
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

<!-- AJAX Search -->
<script>
const searchInput = document.getElementById('search');
const rekomendasiSection = document.getElementById('rekomendasi-section');
const hasilSection = document.getElementById('hasil-section');
const hasilPencarian = document.getElementById('hasil-pencarian');

searchInput.addEventListener('keyup', () => {
  const query = searchInput.value.trim();
  if (query.length === 0) {
    hasilSection.classList.add('d-none');
    rekomendasiSection.classList.remove('d-none');
    return;
  }

  fetch(`search.php?query=${encodeURIComponent(query)}`)
    .then(res => res.json())
    .then(data => {
      hasilPencarian.innerHTML = '';
      if (data.length === 0) {
        hasilPencarian.innerHTML = '<p class="text-muted">Tidak ada hasil ditemukan.</p>';
      } else {
        data.forEach(item => {
          hasilPencarian.innerHTML += `
            <div class="col-6 col-md-2">
              <a href="detail.php?id=${item.id}" class="text-decoration-none text-dark">
                <div class="recipe-card shadow-sm">
                  <img src="images/${item.gambar}" class="img-fluid rounded" />
                  <p class="mt-1 text-center">${item.nama}</p>
                </div>
              </a>
            </div>
          `;
        });
      }
      rekomendasiSection.classList.add('d-none');
      hasilSection.classList.remove('d-none');
    });
});
</script>
</body>
</html>
