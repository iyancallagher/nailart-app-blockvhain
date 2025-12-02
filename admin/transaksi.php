<?php 
require '../api/koneksi.php';
require 'auth/auth.php';
$orders = $pdo->query("
    SELECT o.*, p.name AS product_name
    FROM orders o
    JOIN products p ON p.id = o.product_id
    ORDER BY o.created_at DESC
")->fetchAll();


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
 <div class="page">
    <?php require 'components/navbar.php'; ?>
  <!-- RIWAYAT TRANSAKSI -->
  <section class="admin-card admin-wide">
    <h2>Riwayat Transaksi</h2>
    <?php if (empty($orders)): ?>
      <p class="admin-empty">Belum ada transaksi.</p>
    <?php else: ?>
      <div class="admin-table-wrap">
        <table class="admin-table">
          <thead>
            <tr>
              <th>#</th>
              <th>Waktu</th>
              <th>Produk</th>
              <th>Username</th>
              <th>Buyer (Wallet)</th>
              <th>Amount (ETH)</th>
              <th>Tx Hash</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($orders as $i => $o): ?>
              <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($o['created_at']) ?></td>
                <td><?= htmlspecialchars($o['product_name']) ?></td>
                <td><?= htmlspecialchars($o['username']) ?></td>
                <td><code><?= htmlspecialchars($o['buyer_address']) ?></code></td>
                <td><?= htmlspecialchars($o['amount_eth']) ?></td>
                <td>
                  <a href="https://etherscan.io/tx/<?= htmlspecialchars($o['tx_hash']) ?>" target="_blank">
                    <?= htmlspecialchars(substr($o['tx_hash'], 0, 12)) ?>...
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>
  <?php require 'components/footer.php' ?>
</div>
</body>
</html>