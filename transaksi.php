<?php
require 'auth/auth.php';
require 'api/koneksi.php'; // harus ada $pdo

// ambil username dari session
$username = $_SESSION['username'] ?? null;

if (!$username) {
    // kalau belum login, lempar ke login
    header("Location: login.php");
    exit;
}

// ambil semua transaksi milik username ini
$sql = "SELECT 
            o.id,
            o.product_id,
            o.amount_eth,
            o.tx_hash,
            o.created_at,
            p.name AS product_name,
            p.preview_image,
            p.file_path
        FROM orders o
        JOIN products p ON p.id = o.product_id
        WHERE o.username = :username
        ORDER BY o.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([':username' => $username]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Riwayat Transaksi - NailArt DApp</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<?php require 'components/navbar.php'; ?>
<body class="page-bg">

<div class="page transactions-page">

  <section class="thankyou-card transactions-card">
    <h1 class="thankyou-title">Riwayat Transaksi Saya</h1>
    <p class="thankyou-subtitle">
      Hai, <span><?= htmlspecialchars($username) ?></span> — berikut daftar pembelian desain nail art kamu.
    </p>

    <?php if (empty($orders)): ?>
      <div class="empty-state">
        <p>Kamu belum memiliki transaksi. Yuk mulai belanja desain dulu di katalog ✨</p>
        <a href="index.php" class="btn primary">Ke Katalog</a>
      </div>
    <?php else: ?>

      <div class="table-wrapper">
        <table class="transactions-table">
          <thead>
            <tr>
              <th>ID Order</th>
              <th>Produk</th>
              <th>Harga (ETH)</th>
              <th>Tx Hash</th>
              <th>Tanggal</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($orders as $order): ?>
              <tr>
                <td>#<?= htmlspecialchars($order['id']) ?></td>
                <td class="product-cell">
                  <?php if (!empty($order['preview_image'])): ?>
                    <img src="<?= htmlspecialchars($order['preview_image']) ?>" alt="" class="product-thumb">
                  <?php endif; ?>
                  <span><?= htmlspecialchars($order['product_name']) ?></span>
                </td>
                <td><?= htmlspecialchars($order['amount_eth']) ?></td>
                <td class="tx-hash">
                  <?php if (!empty($order['tx_hash'])): ?>
                    <span title="<?= htmlspecialchars($order['tx_hash']) ?>">
                      <?= htmlspecialchars(substr($order['tx_hash'], 0, 12)) ?>…
                    </span>
                  <?php else: ?>
                    <span>-</span>
                  <?php endif; ?>
                </td>
                <td>
                  <?= htmlspecialchars($order['created_at']) ?>
                </td>
                <td>
                  <?php if (!empty($order['file_path'])): ?>
                    <!-- jika kamu mau langsung download file ZIP -->
                    <a href="<?= htmlspecialchars($order['file_path']) ?>" class="btn small" download>
                      Download
                    </a>
                  <?php else: ?>
                    <!-- atau pakai halaman detail/thankyou -->
                    <a href="thankyou.php?id=<?= (int)$order['id'] ?>" class="btn small">
                      Detail
                    </a>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

    <?php endif; ?>

    <div class="thankyou-actions">
      <a href="index.php" class="btn ghost">← Kembali ke katalog</a>
    </div>
  </section>

</div>

<?php require 'components/footer.php'; ?>

</body>
</html>
