<?php 
require '../api/koneksi.php';
require 'auth/auth.php';
$users = $pdo->query("
    SELECT 
        buyer_address,
        COUNT(*) AS total_transaksi,
        SUM(amount_eth) AS total_eth
    FROM orders
    GROUP BY buyer_address
    ORDER BY total_transaksi DESC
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
            
    <!-- DAFTAR USER / WALLET -->
    <section class="admin-card admin-wide">
        <h2>Daftar User (Wallet)</h2>
        <p class="admin-note">
        User diidentifikasi berdasarkan alamat wallet yang digunakan saat transaksi.
        </p>

        <?php if (empty($users)): ?>
        <p class="admin-empty">Belum ada user.</p>
        <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
            <thead>
                <tr>
                <th>#</th>
                <th>Wallet Address</th>
                <th>Jumlah Transaksi</th>
                <th>Total ETH</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $i => $u): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><code><?= htmlspecialchars($u['buyer_address']) ?></code></td>
                    <td><?= (int)$u['total_transaksi'] ?></td>
                    <td><?= $u['total_eth'] !== null ? htmlspecialchars($u['total_eth']) : '0' ?></td>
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