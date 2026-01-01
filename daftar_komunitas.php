<?php
include 'db.php';

// Ambil ID dari URL
if (!isset($_GET['id'])) {
    echo "Komunitas tidak ditemukan!";
    exit;
}

$id = $_GET['id'];
$sql = "SELECT * FROM komunitas WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "Komunitas tidak ditemukan!";
    exit;
}

$data = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($data['judul']); ?></title>
  <link rel="stylesheet" href="css/daftar.css">
</head>
<body>
  <!-- Navbar -->
  <nav class="smart-nav">
    <div class="nav-content">
      <a href="daftar_komunitas.php" class="back-btn">←</a>
      <h2><?php echo htmlspecialchars($data['judul']); ?></h2>
    </div>
  </nav>

  <div class="komunitas-detail">
    <div class="icon-container">
      <img src="images/logo.png" alt="icon komunitas">
    </div>

    <h3><?php echo htmlspecialchars($data['judul']); ?></h3>
    <p><?php echo nl2br(htmlspecialchars($data['deskripsi'])); ?></p>

    <div class="info">
      <small>Dibuat pada: <?php echo date('d M Y, H:i', strtotime($data['dibuat_pada'])); ?></small>
    </div>
  </div>

  <footer class="smart-footer">
    <p>© 2025 SmartDapur</p>
  </footer>
</body>
</html>
