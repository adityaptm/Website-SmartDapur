<?php
session_start();
include 'db.php';

// ------------------------------------------------------------
// CEK LOGIN
// ------------------------------------------------------------
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id   = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? 'Pengguna';

// ------------------------------------------------------------
// CEK ID RESEP DI URL
// ------------------------------------------------------------
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$resep_id = intval($_GET['id']);

// ------------------------------------------------------------
// AMBIL DETAIL RESEP
// ------------------------------------------------------------
$stmt = $conn->prepare("SELECT * FROM resep WHERE id = ?");
$stmt->bind_param("i", $resep_id);
$stmt->execute();
$resep = $stmt->get_result()->fetch_assoc();

if (!$resep) {
    echo "<h3>Resep tidak ditemukan.</h3>";
    exit();
}

// ------------------------------------------------------------
// SIMPAN LAST VIEWED DI SESSION
// ------------------------------------------------------------
if (!isset($_SESSION['last_viewed'])) {
    $_SESSION['last_viewed'] = [];
}
if (($key = array_search($resep_id, $_SESSION['last_viewed'])) !== false) {
    unset($_SESSION['last_viewed'][$key]);
}
array_unshift($_SESSION['last_viewed'], $resep_id);
$_SESSION['last_viewed'] = array_slice($_SESSION['last_viewed'], 0, 5);

// ------------------------------------------------------------
// CEK FAVORIT
// ------------------------------------------------------------
$fav_stmt = $conn->prepare("SELECT 1 FROM favorit WHERE user_id = ? AND resep_id = ?");
$fav_stmt->bind_param("ii", $user_id, $resep_id);
$fav_stmt->execute();
$is_favorite = $fav_stmt->get_result()->num_rows > 0;

/* ============================================================
   FUNGSI YOUTUBE ID YANG BENAR-BENAR KUAT (support 10/11 char)
   ============================================================ */
function getYoutubeId($url) {
    if (empty($url)) return null;

    $url = trim($url);

    // https://www.youtube.com/watch?v=ABC123...
    if (preg_match('/[?&]v=([a-zA-Z0-9_-]{10,11})/', $url, $m)) return $m[1];

    // https://youtu.be/ABC123...
    if (preg_match('#youtu\.be/([a-zA-Z0-9_-]{10,11})#i', $url, $m)) return $m[1];

    // https://www.youtube.com/embed/ABC123
    if (preg_match('#youtube\.com/embed/([a-zA-Z0-9_-]{10,11})#i', $url, $m)) return $m[1];

    return null;
}

$videoURL = $resep['video_url'] ?? '';
$videoID  = getYoutubeId($videoURL);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($resep['nama']) ?> - Smart Dapur</title>

    <link rel="icon" href="images/logo.png" type="image/png">
    <link href="bootstrap-5.0.0-dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/detail.css">
    <style>
        .video-container { 
            position: relative; 
            padding-bottom: 56.25%; 
            height: 0; 
            overflow: hidden; 
            border-radius: 12px; 
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            margin-bottom: 2rem;
        }
        .video-container iframe {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
        }
    </style>
</head>
<body class="bg-light">

    <!-- NAVBAR (tetap sama) -->
    <nav class="navbar navbar-expand-lg smart-nav">
        <div class="container">
            <div class="d-flex align-items-center gap-2">
                <img src="images/logo.png" class="profile-icon" alt="Logo">
                <div class="text-white fw-bold small">
                    Halo, <?= htmlspecialchars($user_name) ?><br>
                    <span class="fw-normal">Mau masak apa hari ini?</span>
                </div>
            </div>
            <button class="navbar-toggler bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">Menu</button>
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

    <!-- HEADER ICONS -->
    <div class="container my-4">
        <div class="d-flex justify-content-between align-items-center">
            <a href="index.php" class="text-dark fs-2"><i class="bi bi-arrow-left-circle"></i></a>
            <div class="d-flex gap-4">
                <a href="rating.php?resep_id=<?= $resep_id ?>" class="text-warning"><i class="bi bi-star-fill fs-3"></i></a>
                <a href="update_favorit.php?resep_id=<?= $resep_id ?>">
                    <i class="<?= $is_favorite ? 'bi bi-heart-fill text-danger' : 'bi bi-heart'?> fs-3"></i>
                </a>
                <i class="bi bi-bookmark fs-3"></i>
            </div>
        </div>
    </div>


    <!-- VIDEO YOUTUBE – SEKARANG PASTI MUNCUL -->
    <?php if ($videoID): ?>
        <div class="container video-container">
            <iframe 
                src="https://www.youtube.com/embed/<?= $videoID ?>?rel=0"
                title="Video <?= htmlspecialchars($resep['nama']) ?>"
                frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen>
            </iframe>
        </div>
    <?php endif; ?>

    <!-- JUDUL -->
    <div class="container">
        <h2 class="text-center fw-bold mb-4"><?= htmlspecialchars($resep['nama']) ?></h2>

        <!-- TABS -->
        <div class="d-flex justify-content-center gap-3 mb-4">
            <button class="btn btn-lg btn-outline-dark active" onclick="showTab('bahan')">BAHAN-BAHAN</button>
            <button class="btn btn-lg btn-outline-dark" onclick="showTab('instruksi')">INSTRUKSI</button>
        </div>

        <!-- TAB CONTENT -->
        <div id="bahan-tab">
            <ul class="list-group list-group-flush">
                <?php
                foreach (explode("\n", $resep['bahan']) as $line) {
                    $line = trim($line);
                    if ($line !== '') echo "<li class='list-group-item fs-5'>$line</li>";
                }
                ?>
            </ul>
        </div>

        <div id="instruksi-tab" class="d-none">
            <ol class="list-group list-group-numbered">
                <?php
                foreach (explode("\n", $resep['instruksi']) as $line) {
                    $line = trim($line);
                    if ($line !== '') echo "<li class='list-group-item fs-5'>$line</li>";
                }
                ?>
            </ol>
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
  <small>Copyright © 2025 Smart Dapur Operation Team (PT. Smart Dapur) All Rights Reserved</small>
</footer>

    <script src="bootstrap-5.0.0-dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showTab(tab) {
            document.getElementById('bahan-tab').classList.toggle('d-none', tab !== 'bahan');
            document.getElementById('instruksi-tab').classList.toggle('d-none', tab !== 'instruksi');
            document.querySelectorAll('.btn').forEach(b => b.classList.remove('active'));
            event.target.classList.add('active');
        }
    </script>
</body>
</html>