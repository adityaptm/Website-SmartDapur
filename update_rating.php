<?php
include 'db.php';

$id      = intval($_POST['resep_id']);
$rating  = intval($_POST['rating']);
$comment = $_POST['komentar'];

$stmt = $conn->prepare("UPDATE resep SET rating = ?, komentar = ? WHERE id = ?");
$stmt->bind_param("isi", $rating, $comment, $id);
$stmt->execute();
?>
