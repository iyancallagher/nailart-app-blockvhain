<?php
require '../api/koneksi.php';
require 'auth/auth.php';

// =========================
// DATA UNTUK DASHBOARD
// =========================

// Total produk
$totalProducts = (int) $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();

// Total transaksi & total ETH
$ordersStats = $pdo->query("
    SELECT 
        COUNT(*) AS total_orders,
        COALESCE(SUM(amount_eth), 0) AS total_eth
    FROM orders
")->fetch();

$totalOrders = (int) ($ordersStats['total_orders'] ?? 0);
$totalEth    = $ordersStats['total_eth'] ?? 0;

// Total buyer unik (wallet)
$totalBuyers = (int) $pdo->query("
    SELECT COUNT(DISTINCT buyer_address) FROM orders
")->fetchColumn();

// Transaksi terakhir
$lastOrder = $pdo->query("
    SELECT 
        o.*, 
        p.name AS product_name
    FROM orders o
    JOIN products p ON p.id = o.product_id
    ORDER BY o.created_at DESC
    LIMIT 1
")->fetch();

// Top 5 produk terlaris
$topProducts = $pdo->query("
    SELECT 
        p.name,
        COUNT(*) AS jumlah_transaksi,
        COALESCE(SUM(o.amount_eth), 0) AS total_eth
    FROM orders o
    JOIN products p ON p.id = o.product_id
    GROUP BY p.id, p.name
    ORDER BY jumlah_transaksi DESC
    LIMIT 5
")->fetchAll();

// Top 5 buyer (wallet) paling aktif
$topBuyers = $pdo->query("
    SELECT 
        buyer_address,
        COUNT(*) AS total_transaksi,
        COALESCE(SUM(amount_eth), 0) AS total_eth
    FROM orders
    GROUP BY buyer_address
    ORDER BY total_transaksi DESC
    LIMIT 5
")->fetchAll();

// 5 transaksi terbaru
$recentOrders = $pdo->query("
    SELECT 
        o.*, 
        p.name AS product_name
    FROM orders o
    JOIN products p ON p.id = o.product_id
    ORDER BY o.created_at DESC
    LIMIT 5
")->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dashboard - NailArt DApp Admin</title>
  <link rel="stylesheet" href="css/admin.css">
</head>
<body>

<div class="page">
  <?php require 'components/navbar.php'; ?>

  <section class="admin-header">
    <h1>Dashboard</h1>
    <p>Ringkasan analitik pembelian dan aktivitas di NailArt DApp.</p>
  </section>

  <!-- STAT CARDS UTAMA -->
  <div class="admin-grid">
    <!-- Kartu Statistik Kiri -->
    <section class="admin-card">
      <h2>Ringkasan Kinerja</h2>
      <div class="admin-summary-list">
        <div class="summary-item">
          <div class="summary-label">Total Produk</div>
          <div class="summary-value"><?= $totalProducts ?></div>
        </div>
        <div class="summary-item">
          <div class="summary-label">Total Transaksi</div>
          <div class="summary-value"><?= $totalOrders ?></div>
        </div>
        <div class="summary-item">
          <div class="summary-label">Total Volume (ETH)</div>
          <div class="summary-value"><?= htmlspecialchars($totalEth) ?></div>
        </div>
        <div class="summary-item">
          <div class="summary-label">Buyer Unik</div>
          <div class="summary-value"><?= $totalBuyers ?></div>
        </div>
      </div>
    </section>

    <!-- Kartu Statistik Kanan -->
    <section class="admin-card">
      <h2>Transaksi Terakhir</h2>
      <?php if (!$lastOrder): ?>
        <p class="admin-empty">Belum ada transaksi.</p>
      <?php else: ?>
        <div class="admin-summary-list">
          <div class="summary-item">
            <div class="summary-label">Waktu</div>
            <div class="summary-value-small"><?= htmlspecialchars($lastOrder['created_at']) ?></div>
          </div>
          <div class="summary-item">
            <div class="summary-label">Produk</div>
            <div class="summary-value-small"><?= htmlspecialchars($lastOrder['product_name']) ?></div>
          </div>
          <div class="summary-item">
            <div class="summary-label">Buyer (Wallet)</div>
            <div class="summary-value-small"><code><?= htmlspecialchars($lastOrder['buyer_address']) ?></code></div>
          </div>
          <div class="summary-item">
            <div class="summary-label">Amount (ETH)</div>
            <div class="summary-value"><?= htmlspecialchars($lastOrder['amount_eth']) ?></div>
          </div>
          <div class="summary-item">
            <div class="summary-label">Tx Hash</div>
            <div class="summary-value-small">
              <a href="https://etherscan.io/tx/<?= htmlspecialchars($lastOrder['tx_hash']) ?>" target="_blank">
                <?= htmlspecialchars(substr($lastOrder['tx_hash'], 0, 16)) ?>...
              </a>
            </div>
          </div>
        </div>
      <?php endif; ?>
    </section>
  </div>

  <!-- TOP PRODUK TERLARIS -->
  <section class="admin-card admin-wide" style="margin-top:18px;">
    <h2>Top Produk Terlaris</h2>
    <?php if (empty($topProducts)): ?>
      <p class="admin-empty">Belum ada data produk terlaris.</p>
    <?php else: ?>
      <div class="admin-table-wrap">
        <table class="admin-table">
          <thead>
            <tr>
              <th>No</th>
              <th>Produk</th>
              <th>Jumlah Transaksi</th>
              <th>Total ETH</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($topProducts as $i => $p): ?>
              <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($p['name']) ?></td>
                <td><?= (int)$p['jumlah_transaksi'] ?></td>
                <td><?= htmlspecialchars($p['total_eth']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>

  <!-- TOP BUYER & TRANSAKSI TERBARU -->
  <div class="admin-grid" style="margin-top:18px;">
    <!-- Top Buyer -->
    <section class="admin-card">
      <h2>Buyer Paling Aktif</h2>
      <?php if (empty($topBuyers)): ?>
        <p class="admin-empty">Belum ada data buyer.</p>
      <?php else: ?>
        <div class="admin-table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>#</th>
                <th>Wallet</th>
                <th>Jumlah Transaksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($topBuyers as $i => $b): ?>
                <tr>
                  <td><?= $i + 1 ?></td>
                  <td><code><?= htmlspecialchars($b['buyer_address']) ?></code></td>
                  <td><?= (int)$b['total_transaksi'] ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>

    <!-- Transaksi Terbaru -->
    <section class="admin-card">
      <h2>Transaksi Terbaru</h2>
      <?php if (empty($recentOrders)): ?>
        <p class="admin-empty">Belum ada transaksi.</p>
      <?php else: ?>
        <div class="admin-table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>#</th>
                <th>Waktu</th>
                <th>Produk</th>
                <th>Buyer</th>
                <th>ETH</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($recentOrders as $i => $o): ?>
                <tr>
                  <td><?= $i + 1 ?></td>
                  <td>
                      <?= date('d F Y', strtotime($o['created_at'])) ?>
                  </td>
                  <td><?= htmlspecialchars($o['product_name']) ?></td>
                  <td><code><?= htmlspecialchars($o['buyer_address']) ?></code></td>
                  <td><?= htmlspecialchars($o['amount_eth']) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>
  </div>

  <?php require 'components/footer.php' ?>
</div>
</body>
</html>
