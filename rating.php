<?php
session_start();
include 'db.php';

// ✅ Cek login
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? 'Pengguna';

// Cek resep_id
if (!isset($_GET['resep_id'])) {
  header("Location: index.php");
  exit();
}

$resep_id = intval($_GET['resep_id']);

// Ambil data resep
$stmt = $conn->prepare("SELECT * FROM resep WHERE id = ?");
$stmt->bind_param("i", $resep_id);
$stmt->execute();
$resep = $stmt->get_result()->fetch_assoc();

if (!$resep) {
  echo "<h3>Resep tidak ditemukan.</h3>";
  exit();
}

// ✅ Ambil ulasan yang sudah ada
$ulasan_stmt = $conn->prepare("SELECT user_name, rating, ulasan, tanggal FROM rating WHERE resep_id = ? ORDER BY tanggal DESC");
$ulasan_stmt->bind_param("i", $resep_id);
$ulasan_stmt->execute();
$ulasan_result = $ulasan_stmt->get_result();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Rating - <?= htmlspecialchars($resep['nama']) ?></title>
  <link rel="icon" href="images/logo.png" type="image/png" />
  <link href="bootstrap-5.0.0-dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/rating.css" /> <!-- ✅ CSS terpisah -->
</head>

<body class="bg-light">

  <!-- ===== NAVBAR ===== -->
  <nav class="navbar navbar-expand-lg smart-nav">
    <div class="container">
      <div class="d-flex align-items-center gap-2">
        <img src="images/logo.png" class="profile-icon" alt="Logo" />
        <div class="text-white fw-bold small">
          Halo, <?= htmlspecialchars($user_name) ?><br />
          <span class="fw-normal">Mau masak apa hari ini?</span>
        </div>
      </div>

      <button class="navbar-toggler bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">☰</button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav mx-auto gap-4 fw-semibold">
          <li class="nav-item"><a class="nav-link text-white" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="favorite.php">Favorites</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="pencarian_komunitas.php">Community</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="#">Bahan</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="#">Profile</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- ===== RATING SECTION ===== -->
  <div class="container rating-container text-center">
    <div class="row justify-content-center align-items-center">
      <!-- Gambar resep -->
      <div class="col-md-5 mb-4 mb-md-0">
        <h4 class="mb-3"><?= htmlspecialchars($resep['nama']) ?></h4>
        <img src="images/<?= htmlspecialchars($resep['gambar']) ?>" class="rating-img" alt="<?= htmlspecialchars($resep['nama']) ?>">
        <p class="mt-3 mb-2 fw-semibold">Gimana Resepnya?</p>
        <div class="rating-stars">
          <i class="bi bi-star" data-value="1"></i>
          <i class="bi bi-star" data-value="2"></i>
          <i class="bi bi-star" data-value="3"></i>
          <i class="bi bi-star" data-value="4"></i>
          <i class="bi bi-star" data-value="5"></i>
        </div>
      </div>

      <!-- Kolom ulasan -->
      <div class="col-md-5 text-start">
        <h5>Berikan Ulasan</h5>
        <textarea class="review-box" id="ulasan" rows="6" maxlength="1500" placeholder="Ayo ketikkan sesuatu..."></textarea>
        <div class="d-flex justify-content-between mt-1 small text-muted">
          <span></span>
          <span id="charCount">0/1500</span>
        </div>
        <button class="submit-btn mt-3">Kirim</button>
      </div>
    </div>

    <!-- ===== DAFTAR ULASAN ===== -->
    <div class="row justify-content-center mt-5">
      <div class="col-md-10 text-start">
        <?php if ($ulasan_result->num_rows > 0): ?>
          <?php while ($u = $ulasan_result->fetch_assoc()): ?>
            <div class="card p-3 mb-3 shadow-sm border-0 rounded-3">
              <div class="d-flex justify-content-between align-items-center">
                <strong><?= htmlspecialchars($u['user_name']) ?></strong>
                <div>
                  <?php for ($i = 1; $i <= 5; $i++): ?>
                    <i class="bi <?= $i <= $u['rating'] ? 'bi-star-fill text-warning' : 'bi-star' ?>"></i>
                  <?php endfor; ?>
                </div>
              </div>
              <p class="mt-2 mb-1"><?= nl2br(htmlspecialchars($u['ulasan'])) ?></p>
              <small class="text-muted"><?= date("d M Y H:i", strtotime($u['tanggal'])) ?></small>
            </div>
          <?php endwhile; ?>
        <?php else: ?>
        <?php endif; ?>
      </div>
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

  <script>
    // Interaksi rating
    const stars = document.querySelectorAll('.rating-stars i');
    let selectedRating = 0;

    stars.forEach((star, index1) => {
      star.addEventListener('click', () => {
        selectedRating = index1 + 1;
        stars.forEach((s, index2) => {
          s.classList.remove('bi-star-fill', 'active');
          s.classList.add('bi-star');
          if (index2 <= index1) {
            s.classList.add('bi-star-fill', 'active');
          }
        });
      });
    });

    // Counter karakter ulasan
    const textarea = document.getElementById('ulasan');
    const charCount = document.getElementById('charCount');
    textarea.addEventListener('input', () => {
      charCount.textContent = textarea.value.length + "/1500";
    });

    // Kirim rating dan ulasan ke server
    document.querySelector('.submit-btn').addEventListener('click', async () => {
      const ulasan = textarea.value.trim();
      if (selectedRating === 0 || ulasan === "") {
        alert("Isi rating dan ulasan terlebih dahulu!");
        return;
      }

      const response = await fetch("submit_rating.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          resep_id: <?= $resep_id ?>,
          rating: selectedRating,
          ulasan: ulasan
        })
      });

      const result = await response.json();
      alert(result.message);
      if (result.status === "success") {
        location.reload(); // refresh biar ulasan baru langsung muncul
      }
    });
  </script>
</body>
</html>
