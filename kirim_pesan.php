<?php
include 'db.php';

$id_komunitas = $_POST['id_komunitas'] ?? null;
$user_name = $_POST['user_name'] ?? '';
$pesan = $_POST['pesan'] ?? '';

if ($id_komunitas && $pesan != '') {
  $stmt = $conn->prepare("INSERT INTO grup_chat (id_komunitas, user_name, pesan) VALUES (?, ?, ?)");
  $stmt->bind_param("iss", $id_komunitas, $user_name, $pesan);
  $stmt->execute();
  $stmt->close();
}
?>
