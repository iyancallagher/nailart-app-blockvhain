<?php
session_start();
require "api/koneksi.php";

$error = '';

// Kalau SUDAH login dan sengaja buka login.php, langsung lempar saja sesuai role:
if (isset($_SESSION['user_id'], $_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin/index.php");
        exit;
    } elseif ($_SESSION['role'] === 'buyer') {
        header("Location: index.php");
        exit;
    }
}

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Ambil user dari database
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user) {
        if (password_verify($password, $user['password'])) {
            // Set session
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['role']     = $user['role'];
            $_SESSION['username'] = $user['username'];

            // Redirect berdasarkan role
            if ($user['role'] === 'admin') {
                header("Location: admin/index.php");
                exit;
            } elseif ($user['role'] === 'buyer') {
                header("Location: index.php");
                exit;
            }
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Akun tidak ditemukan!";
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login - d'Nailart</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="page-bg">

<div class="page">

  <?php require __DIR__ . '/components/navbar.php'; ?>

  <div class="auth-wrapper">
    <section class="auth-card">
      <div class="auth-header">
        <div class="auth-pill">Selamat Datang Kembali</div>
        <h1 class="auth-title">Masuk ke d'Nailart</h1>
        <p class="auth-subtitle">
          Login untuk mengelola pesanan dan melanjutkan belanja koleksi desain NailArt kamu.
        </p>
      </div>

      <?php if (!empty($error)) : ?>
        <div class="auth-alert error">
          <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>

      <form method="POST" autocomplete="off" class="auth-form">
        <div class="field">
          <label class="auth-label" for="username">Username</label>
          <input
            type="text"
            id="username"
            name="username"
            class="auth-input"
            placeholder="Masukkan username"
            required
          >
        </div>

        <div class="field">
          <label class="auth-label" for="password">Password</label>
          <input
            type="password"
            id="password"
            name="password"
            class="auth-input"
            placeholder="Masukkan password"
            required
          >
        </div>

        <button type="submit" class="btn primary auth-submit">
          Masuk
        </button>

        <p class="auth-footer-text">
          Belum punya akun?
          <a href="register.php">Daftar di sini</a>
        </p>
      </form>
    </section>
  </div>

  
</div>
<?php require __DIR__ . '/components/footer.php'; ?>

</body>
</html>
