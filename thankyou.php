<?php
require 'auth/auth.php';
// sangat sederhana: hanya menampilkan info order
$orderId = (int)($_GET['id'] ?? 0);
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
        Detail lengkap order & file desain akan dikirim sesuai alur demo yang kamu buat.
      </div>
    </div>

    <div class="thankyou-download">
      <h2>Download Desain</h2>
      <p>
        Untuk keperluan demo, kamu bisa arahkan link download ke file ZIP langsung.  
        Contoh:
      </p>
      <div class="download-box">
        <code>assets/products/floral.zip</code>
      </div>
      <p class="download-note">
        Nanti kamu bisa ganti ini dengan sistem download yang terhubung ke database / smart contract.
      </p>
    </div>

    <div class="thankyou-actions">
      <a href="index.php" class="btn primary">← Kembali ke katalog</a>
      <a href="transaksi.php" class="btn ghost">Lihat riwayat transaksi</a>
    </div>
  </section>

</div>
<?php require 'components/footer.php'; ?>

</body>
</html>
