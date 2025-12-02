<?php
require __DIR__ . '/auth/auth.php';
require __DIR__ . '/api/koneksi.php';

// Pastikan user sudah login (auth.php biasanya sudah handle,
// tapi kita amanin lagi kalau mau)
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

$username = $_SESSION['username'];

// Ambil riwayat order berdasarkan username
$stmt = $pdo->prepare("
    SELECT 
        o.*,
        p.name AS product_name,
        p.preview_image,
        p.price_eth AS product_price
    FROM orders o
    JOIN products p ON p.id = o.product_id
    WHERE o.username = :username
    ORDER BY o.created_at DESC
");
$stmt->execute([':username' => $username]);
$orders = $stmt->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Pesanan Saya - d'Nailart</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="page-bg">

<div class="page">

  <?php require __DIR__ . '/components/navbar.php'; ?>

  <section class="orders-header">
    <h1>Pesanan Saya</h1>
    <p>Lihat riwayat pembelian desain nail art yang sudah kamu lakukan.</p>
  </section>

  <?php if (empty($orders)): ?>

    <section class="orders-empty-card">
      <h2>Belum ada pesanan</h2>
      <p>
        Kamu belum pernah melakukan pembelian desain di d'Nailart.<br>
        Mulai jelajahi katalog dan temukan desain yang kamu suka.
      </p>
      <a href="index.php" class="btn primary">Jelajahi katalog</a>
    </section>

  <?php else: ?>

    <section class="orders-list">

      <?php foreach ($orders as $o): ?>
        <article class="order-card">
          <div class="order-left">
            <div class="order-thumb">
              <?php if (!empty($o['preview_image'])): ?>
                <img src="<?= htmlspecialchars($o['preview_image']) ?>" alt="<?= htmlspecialchars($o['product_name']) ?>">
              <?php else: ?>
                <div class="order-thumb-placeholder">NA</div>
              <?php endif; ?>
            </div>

            <div class="order-info">
              <h2 class="order-title">
                <?= htmlspecialchars($o['product_name']) ?>
              </h2>
              <div class="order-meta-line">
                <span class="order-label">Order ID</span>
                <span class="order-value">#<?= (int)$o['id'] ?></span>
              </div>
              <div class="order-meta-line">
                <span class="order-label">Tanggal</span>
                <span class="order-value">
                  <?= date('d F Y, H:i', strtotime($o['created_at'])) ?>
                </span>
              </div>
            </div>
          </div>

          <div class="order-right">
            <div class="order-amount">
              <div class="order-amount-label">Total Bayar</div>
              <div class="order-amount-value">
                <?= htmlspecialchars($o['amount_eth']) ?> ETH
              </div>
              <?php if (!empty($o['product_price'])): ?>
                <div class="order-amount-note">
                  Harga produk: <?= htmlspecialchars($o['product_price']) ?> ETH
                </div>
              <?php endif; ?>
            </div>

            <div class="order-status">
              <span class="order-status-badge">Sukses</span>
            </div>

            <div class="order-links">
              <?php if (!empty($o['tx_hash'])): ?>
                <a href="https://etherscan.io/tx/<?= htmlspecialchars($o['tx_hash']) ?>" target="_blank" class="order-link">
                  Lihat di Etherscan
                </a>
              <?php endif; ?>

              <!-- Untuk demo, bisa arahkan ke file statis atau halaman detail -->
              <!-- Nanti bisa diganti menjadi link download sesuai sistemmu -->
              <a href="#" class="order-link muted">Download desain (atur manual)</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>

    </section>

  <?php endif; ?>

  
</div>
<?php require __DIR__ . '/components/footer.php'; ?>

</body>
</html>
