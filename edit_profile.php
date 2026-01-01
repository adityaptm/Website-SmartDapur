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
$user = $stmt->get_result()->fetch_assoc();

// variabel untuk navbar
$user_name = $user['name'];
$user_email = $user['email'];
$current_pic = !empty($user['profile_pic']) ? $user['profile_pic'] : 'images/default_profile.png';

// Jika tombol Save ditekan
if (isset($_POST['save'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $new_pic = $current_pic;

    // Kalau user upload foto baru
    if (!empty($_FILES['profile_pic']['name'])) {

        $target_dir = "uploads/profile/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_name = "user_" . $user_id . "_" . time() . ".jpg";
        $target_file = $target_dir . $file_name;

        move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target_file);

        $new_pic = $target_file;
    }

    // Update database
    $update = $conn->prepare("UPDATE users SET name = ?, email = ?, profile_pic = ? WHERE id = ?");
    $update->bind_param("sssi", $name, $email, $new_pic, $user_id);
    $update->execute();

    header("Location: profile.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Profil - Smart Dapur</title>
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
         <li class="nav-item"><a class="nav-link text-white" href="bahan.php">Bahan</a></li>
        <li class="nav-item"><a class="nav-link text-white active" href="profile.php">Profile</a></li>
      </ul>

      <div class="d-flex align-items-center gap-3">
        <i class="bi bi-bell text-white fs-3"></i>
        <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
      </div>
    </div>
  </div>
</nav>

<!-- CONTENT -->
<div class="container mt-5">
    <div class="card shadow p-4 mx-auto" style="max-width: 550px;">
        <h3 class="text-center mb-3">Edit Profil</h3>

        <form method="POST" enctype="multipart/form-data">

            <div class="text-center mb-3">
                <img src="<?= htmlspecialchars($current_pic) ?>" 
                     alt="Foto Profil" 
                     class="rounded-circle mb-2"
                     width="150" height="150">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Nama</label>
                <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($user_name) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Email</label>
                <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($user_email) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Foto Profil Baru</label>
                <input type="file" class="form-control" name="profile_pic" accept="image/*">
            </div>

            <button type="submit" name="save" class="btn btn-success w-100">Simpan Perubahan</button>

        </form>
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
