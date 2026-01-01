<?php
$servername = "localhost";
$username = "root";
$password = "1234"; 
$database = "smartdapur_db";
$port = 8111;

$conn = new mysqli($servername, $username, $password, $database, $port);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

?>
