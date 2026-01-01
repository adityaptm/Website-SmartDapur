<?php
include 'db.php';

$id_komunitas = $_POST['id_komunitas'] ?? null;

if ($id_komunitas) {
  $stmt = $conn->prepare("SELECT user_name, pesan, waktu FROM grup_chat WHERE id_komunitas = ? ORDER BY waktu ASC");
  $stmt->bind_param("i", $id_komunitas);
  $stmt->execute();
  $result = $stmt->get_result();

  while ($row = $result->fetch_assoc()) {
    $time = date("H:i", strtotime($row['waktu']));
    echo "<div class='chat-message'><b>{$row['user_name']}</b> <small class='text-muted'>$time</small><br>" .
         htmlspecialchars($row['pesan']) . "</div>";
  }
  $stmt->close();
}
?>
