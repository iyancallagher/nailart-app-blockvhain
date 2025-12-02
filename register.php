<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kalau sudah login, ga perlu register lagi
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

require __DIR__ . '/api/koneksi.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['password_confirm'] ?? '';

    // Validasi sederhana
    if ($username === '') {
        $errors[] = 'Username wajib diisi.';
    }

    if ($email === '') {
        $errors[] = 'Email wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    }

    if ($password === '' || $confirm === '') {
        $errors[] = 'Password dan konfirmasi password wajib diisi.';
    } elseif ($password !== $confirm) {
        $errors[] = 'Konfirmasi password tidak sama.';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Password minimal 6 karakter.';
    }

    if (empty($errors)) {
        try {
            // Cek username / email sudah dipakai belum
            $stmt = $pdo->prepare("
                SELECT COUNT(*) FROM users
                WHERE username = :username OR email = :email
            ");
            $stmt->execute([
                ':username' => $username,
                ':email'    => $email,
            ]);

            $exists = (int) $stmt->fetchColumn();
            if ($exists > 0) {
                $errors[] = 'Username atau email sudah terdaftar.';
            } else {
                // Simpan user baru, default role = buyer
                $hash = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $pdo->prepare("
                    INSERT INTO users (username, email, password, role, created_at)
                    VALUES (:username, :email, :password, :role, NOW())
                ");
                $stmt->execute([
                    ':username' => $username,
                    ':email'    => $email,
                    ':password' => $hash,
                    ':role'     => 'buyer',
                ]);

                $userId = $pdo->lastInsertId();

                // Auto login setelah register
                $_SESSION['user_id']  = $userId;
                $_SESSION['username'] = $username;
                $_SESSION['role']     = 'buyer';

                header('Location: index.php');
                exit;
            }
        } catch (Exception $e) {
            $errors[] = 'Terjadi kesalahan saat registrasi: ' . $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Register - d'Nailart</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="page-bg">

<div class="page">

  <?php require __DIR__ . '/components/navbar.php'; ?>

  <div class="auth-wrapper">
    <section class="auth-card">
      <div class="auth-header">
        <div class="auth-pill">Buat Akun Baru</div>
        <h1>Daftar di d'Nailart</h1>
        <p>Bergabung untuk menyimpan riwayat pembelian dan mengakses desain nail art digital.</p>
      </div>

      <?php if (!empty($errors)): ?>
        <div class="auth-alert error">
          <ul>
            <?php foreach ($errors as $err): ?>
              <li><?= htmlspecialchars($err) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form method="post" class="auth-form">
        <div class="field">
          <label for="username">Username</label>
          <input
            type="text"
            id="username"
            name="username"
            required
            value="<?= isset($username) ? htmlspecialchars($username) : '' ?>"
            placeholder="Masukan Username"
          >
        </div>

        <div class="field">
          <label for="email">Email</label>
          <input
            type="email"
            id="email"
            name="email"
            required
            value="<?= isset($email) ? htmlspecialchars($email) : '' ?>"
            placeholder="kamu@example.com"
          >
        </div>

        <div class="field">
          <label for="password">Password</label>
          <input
            type="password"
            id="password"
            name="password"
            required
            placeholder="Minimal 6 karakter"
          >
        </div>

        <div class="field">
          <label for="password_confirm">Konfirmasi Password</label>
          <input
            type="password"
            id="password_confirm"
            name="password_confirm"
            required
            placeholder="Ulangi password"
          >
        </div>

        <button type="submit" class="btn primary auth-submit">Daftar</button>

        <p class="auth-footer-text">
          Sudah punya akun?
          <a href="login.php">Masuk di sini</a>
        </p>
      </form>
    </section>
  </div>

  
</div>
<?php require __DIR__ . '/components/footer.php'; ?>

</body>
</html>
