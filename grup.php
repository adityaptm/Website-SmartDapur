<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$user_name = $_SESSION['user_name'] ?? 'Pengguna';
$id_komunitas = $_GET['id'] ?? null;

// Ambil data komunitas dari database
if ($id_komunitas) {
  $stmt = $conn->prepare("SELECT * FROM komunitas WHERE id = ?");
  $stmt->bind_param("i", $id_komunitas);
  $stmt->execute();
  $result = $stmt->get_result();
  $komunitas = $result->fetch_assoc();
  $stmt->close();

  if (!$komunitas) {
    die("Komunitas tidak ditemukan.");
  }
} else {
  die("ID komunitas tidak valid.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($komunitas['judul']) ?> - Smart Dapur</title>
  <link rel="icon" href="images/logo.png" type="image/png">
  <link href="bootstrap-5.0.0-dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/grup.css">
</head>
<body class="bg-light">

  <!-- ===== NAVBAR ===== -->
  <nav class="navbar navbar-expand-lg smart-nav">
    <div class="container">
      <div class="d-flex align-items-center gap-2">
        <img src="images/logo.png" class="profile-icon" alt="Logo">
        <div class="text-white fw-bold small">
          Halo, <?= htmlspecialchars($user_name) ?><br>
          <span class="fw-normal">Anda sedang di grup:</span>
        </div>
      </div>

      <button class="navbar-toggler bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">☰</button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav mx-auto gap-4 fw-semibold">
          <li class="nav-item"><a class="nav-link text-white" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="favorite.php">Favorites</a></li>
          <li class="nav-item"><a class="nav-link text-white active" href="pencarian_komunitas.php">Community</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="profile.php">Profile</a></li>
        </ul>
        <div class="d-flex align-items-center gap-3">
          <i class="bi bi-bell text-white fs-3"></i>
          <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
      </div>
    </div>
  </nav>

  <!-- ===== CHAT GRUP ===== -->
  <div class="chat-container">
    <div class="chat-header d-flex align-items-center">
      <a href="pencarian_komunitas.php" class="back-btn"><i class="bi bi-arrow-left"></i></a>
      <div class="group-info">
        <div class="d-flex align-items-center">
          <div class="group-icon"><i class="bi bi-people-fill"></i></div>
          <div>
            <h6 class="mb-0"><?= htmlspecialchars($komunitas['judul']) ?></h6>
            <small><?= htmlspecialchars($komunitas['jumlah_anggota']) ?> Anggota</small>
          </div>
        </div>
      </div>
    </div>

    <div class="chat-body" id="chat-body">
      <div class="chat-message system-message">Selamat datang di grup <?= htmlspecialchars($komunitas['judul']) ?>!</div>
    </div>

    <div class="chat-footer">
      <div class="input-group">
        <button class="btn btn-light"><i class="bi bi-emoji-smile"></i></button>
        <input type="text" id="pesan" class="form-control" placeholder="Ketik Pesan...">
        <button class="btn btn-light"><i class="bi bi-paperclip"></i></button>
        <button class="btn btn-light"><i class="bi bi-camera"></i></button>
        <button class="btn btn-success" id="kirim"><i class="bi bi-mic"></i></button>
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
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <!-- ===== SCRIPT CHAT HIDUP ===== -->
  <script>
    const idKomunitas = <?= json_encode($id_komunitas) ?>;
    const userName = <?= json_encode($user_name) ?>;

    function loadChat() {
      $.ajax({
        url: "ambil_pesan.php",
        method: "POST",
        data: { id_komunitas: idKomunitas },
        success: function(data) {
          $("#chat-body").html(data);
          $("#chat-body").scrollTop($("#chat-body")[0].scrollHeight);
        }
      });
    }

    $("#kirim").on("click", function() {
      const pesan = $("#pesan").val();
      if (pesan.trim() === "") return;
      $.ajax({
        url: "kirim_pesan.php",
        method: "POST",
        data: { id_komunitas: idKomunitas, user_name: userName, pesan: pesan },
        success: function() {
          $("#pesan").val("");
          loadChat();
        }
      });
    });

    $("#pesan").keypress(function(e) {
      if (e.which == 13) $("#kirim").click();
    });

    setInterval(loadChat, 2000);
    loadChat();
  </script>

</body>
</html>
