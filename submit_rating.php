<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
  echo json_encode(["status" => "error", "message" => "Belum login"]);
  exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? 'Pengguna';

$data = json_decode(file_get_contents("php://input"), true);
$resep_id = intval($data['resep_id']);
$rating = intval($data['rating']);
$ulasan = trim($data['ulasan']);

if ($rating < 1 || $rating > 5 || empty($ulasan)) {
  echo json_encode(["status" => "error", "message" => "Rating dan ulasan harus diisi"]);
  exit();
}

$stmt = $conn->prepare("
  INSERT INTO rating (user_id, user_name, resep_id, rating, ulasan, tanggal)
  VALUES (?, ?, ?, ?, ?, NOW())
");
$stmt->bind_param("isiis", $user_id, $user_name, $resep_id, $rating, $ulasan);

if ($stmt->execute()) {
  echo json_encode(["status" => "success", "message" => "Ulasan berhasil disimpan"]);
} else {
  echo json_encode(["status" => "error", "message" => "Gagal menyimpan ulasan"]);
}
?>
