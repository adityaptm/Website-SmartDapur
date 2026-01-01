<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$resep_id = $_POST['resep_id'];
$komentar = $_POST['komentar'];
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("INSERT INTO komentar (resep_id, user_id, isi) VALUES (?, ?, ?)");
$stmt->bind_param("iis", $resep_id, $user_id, $komentar);
$stmt->execute();

header("Location: detail.php?id=" . $resep_id);
exit();
?>
