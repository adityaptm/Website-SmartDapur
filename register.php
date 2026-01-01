<?php
include 'db.php';
session_start();

// Jika sudah login, arahkan ke index (beranda)
if (isset($_SESSION['user_name'])) {
  header("Location: index.php");
  exit();
}

$error = "";
$success = "";

// Jika form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = trim($_POST['name']);
  $email = trim($_POST['email']);
  $password = trim($_POST['password']);
  $confirm = trim($_POST['confirm']);

  if (empty($name) || empty($email) || empty($password) || empty($confirm)) {
    $error = "Semua field harus diisi!";
  } elseif ($password !== $confirm) {
    $error = "Password dan konfirmasi tidak sama!";
  } elseif (strlen($password) < 6) {
    $error = "Password minimal 6 karakter!";
  } else {
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
      $error = "Email sudah terdaftar!";
    } else {
      $hashed = password_hash($password, PASSWORD_DEFAULT);
      $insert = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
      $insert->bind_param("sss", $name, $email, $hashed);

      if ($insert->execute()) {
        $success = "Registrasi berhasil! Mengarahkan ke halaman login...";
        header("refresh:2;url=login.php");
      } else {
        $error = "Terjadi kesalahan saat menyimpan data.";
      }
      $insert->close();
    }
    $stmt->close();
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register | Smart Dapur</title>
  <link rel="stylesheet" href="css/register.css">
</head>
<body>
  <div class="login-container">
    <div class="login-card">
      <img src="images/logo.png" alt="Logo" class="logo">
      <h3>Buat Akun Smart Dapur</h3>

      <?php if ($error): ?>
        <p class="error"><?= $error ?></p>
      <?php elseif ($success): ?>
        <p class="success"><?= $success ?></p>
      <?php endif; ?>

      <form method="POST" action="">
        <input type="text" name="name" placeholder="Nama Lengkap" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="confirm" placeholder="Konfirmasi Password" required>
        <button type="submit">Daftar</button>
      </form>

      <a href="login.php" class="register-link">Sudah punya akun? Login</a>
    </div>
  </div>
</body>
</html>
