<?php
require 'auth/auth.php';
require 'api/koneksi.php'; // harus berisi $pdo (PDO)

$orderId = (int)($_GET['id'] ?? 0);

if ($orderId <= 0) {
    die("Order tidak valid");
}

// Ambil file_path berdasarkan order yang baru saja dibuat
$sql = "SELECT p.file_path 
        FROM orders o
        JOIN products p ON p.id = o.product_id
        WHERE o.id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $orderId]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

// Kalau tidak ada atau file_path NULL, pakai fallback demo
$filePath = $row['file_path'] ?? 'assets/products/nailart.zip';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Terima kasih - NailArt DApp</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="page-bg">
    <?php require 'components/navbar.php'; ?>

<div class="page thankyou-page">

  <section class="thankyou-card">
    <div class="thankyou-icon">
      <div class="checkmark">✓</div>
    </div>

    <h1 class="thankyou-title">Terima kasih! ✨</h1>
    <p class="thankyou-subtitle">
      Pembayaran kamu sudah <span>berhasil tercatat</span> di sistem NailArt DApp.
    </p>

    <div class="thankyou-meta">
      <div class="meta-item">
        <span class="meta-label">ID Order</span>
        <span class="meta-value">#<?= $orderId ?: '000' ?></span>
      </div>
      <div class="meta-item">
        <span class="meta-label">Status</span>
        <span class="meta-badge">Confirmed</span>
      </div>
      <div class="meta-hint">
        File desain akan otomatis didownload. Jika tidak, gunakan tombol di bawah.
      </div>
    </div>

    <div class="thankyou-download">
      <a href="<?= htmlspecialchars($filePath) ?>" class="btn primary" download>
        Download Sekarang
      </a>
    </div>

    <div class="thankyou-actions">
      <a href="index.php" class="btn ghost">← Kembali ke katalog</a>
      <a href="transaksi.php" class="btn ghost">Lihat riwayat transaksi</a>
    </div>
  </section>

</div>

<?php require 'components/footer.php'; ?>

<script>
// begitu halaman selesai load, langsung "klik" link download
window.addEventListener('load', function () {
    const link = document.createElement('a');
    link.href = "<?= htmlspecialchars($filePath, ENT_QUOTES) ?>";
    link.setAttribute('download', '');
    document.body.appendChild(link);
    link.click();
    link.remove();
});
</script>

</body>
</html>
