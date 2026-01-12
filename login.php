<?php
session_start();

// contoh kredensial demo (untuk produksi: gunakan database & password_hash)
$demo_user = 'jeysha';
$demo_pass = '12345'; // di demo ini plain; di dunia nyata gunakan hashing

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    // validasi sederhana
    if ($username === $demo_user && $password === $demo_pass) {
        // login sukses
        $_SESSION['username'] = $username;
        // redirect ke halaman home setelah login
        header('Location: home.php');
        exit;
    } else {
        $err = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Login </title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="container">
    <h1>Login</h1>

    <?php if ($err): ?>
      <div class="error"><?php echo htmlspecialchars($err); ?></div>
    <?php endif; ?>

    <form method="post" action="login.php" class="form-login">
      <label>
        Username
        <input type="text" name="username" required autofocus>
      </label>
      <br>
      <br>
      <label>
        Password 
        <input type="password" name="password" required>
      </label>
      <br>
      <br>
      <button type="submit" class="btn">Masuk</button>
    </form>

    
  </main>
</body>
</html>
