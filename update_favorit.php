<?php
session_start();
include 'db.php';

// ✅ Cek login
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$user_id = $_SESSION['user_id'];

// ✅ Pastikan resep_id ada
if (!isset($_GET['resep_id'])) {
  header("Location: index.php");
  exit();
}

$resep_id = intval($_GET['resep_id']);

// ✅ Cek apakah sudah difavoritkan
$stmt = $conn->prepare("SELECT * FROM favorit WHERE user_id = ? AND resep_id = ?");
$stmt->bind_param("ii", $user_id, $resep_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
  // Hapus dari favorit
  $del = $conn->prepare("DELETE FROM favorit WHERE user_id = ? AND resep_id = ?");
  $del->bind_param("ii", $user_id, $resep_id);
  $del->execute();
} else {
  // Tambahkan ke favorit
  $ins = $conn->prepare("INSERT INTO favorit (user_id, resep_id) VALUES (?, ?)");
  $ins->bind_param("ii", $user_id, $resep_id);
  $ins->execute();
}

// ✅ Setelah aksi, langsung ke halaman favorite.php
header("Location: favorite.php");
exit();
?>
