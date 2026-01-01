<?php
session_start();
include 'db.php';

$error = "";

// Jika user sudah login, langsung ke index
if (isset($_SESSION['user_id'])) {
  header("Location: index.php");
  exit();
}

// Jika form login dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = trim($_POST['email']);
  $password = trim($_POST['password']);

  if (empty($email) || empty($password)) {
    $error = "Email dan password wajib diisi!";
  } else {
    // Ambil user berdasarkan email
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
      $user = $result->fetch_assoc();

      // Cek password (pastikan di DB tersimpan dengan password_hash)
      if (password_verify($password, $user['password'])) {
        // Simpan data user ke session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        // Arahkan ke index.php
        header("Location: index.php");
        exit();
      } else {
        $error = "Password salah!";
      }
    } else {
      $error = "Email tidak ditemukan!";
    }
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login | Smart Dapur</title>
  <link rel="stylesheet" href="css/login.css">
</head>
<body>
  <div class="login-container">
    <div class="login-card">
      <img src="images/logo.png" class="logo" alt="Logo">
      <h3>Masuk ke Smart Dapur</h3>

      <?php if (!empty($error)): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
      <?php endif; ?>

      <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Masuk</button>
      </form>

      <a href="register.php" class="register-link">Belum punya akun? Daftar</a>
    </div>
  </div>
</body>
</html>
