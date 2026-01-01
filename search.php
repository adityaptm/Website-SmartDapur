<?php
session_start();
include 'db.php';

if (!isset($_GET['query']) || empty(trim($_GET['query']))) {
    echo json_encode([]);
    exit();
}

$query = "%" . $_GET['query'] . "%";
$stmt = $conn->prepare("SELECT id, nama, gambar FROM resep WHERE nama LIKE ? LIMIT 10");
$stmt->bind_param("s", $query);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

header('Content-Type: application/json');
echo json_encode($data);
