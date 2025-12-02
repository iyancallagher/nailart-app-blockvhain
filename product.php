<?php
require 'api/koneksi.php';
require 'auth/auth.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();

if (!$p) {
    http_response_code(404);
    echo "Produk tidak ditemukan.";
    exit;
}

/**
 * Normalisasi harga ETH ke string rapi, tanpa nol berlebih
 * contoh:
 *  "0.01000000" -> "0.01"
 *  "1.00000000" -> "1"
 */
$rawPriceEth = (string)($p['price_eth'] ?? '0');
$priceEthStr = rtrim(rtrim($rawPriceEth, '0'), '.');
if ($priceEthStr === '') {
    $priceEthStr = '0';
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= htmlspecialchars($p['name']) ?> - NailArt DApp</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="page-bg">

<div class="page">
  <?php include __DIR__ . "/components/navbar.php"; ?>

  <a href="index.php" class="back-link">← Kembali ke katalog</a>

  <section class="detail">
    <div class="detail-left">
      <?php if (!empty($p['preview_image'])): ?>
        <img src="<?= htmlspecialchars($p['preview_image']) ?>"
             alt="<?= htmlspecialchars($p['name']) ?>"
             class="detail-img">
      <?php else: ?>
        <div class="detail-img placeholder">Preview tidak tersedia</div>
      <?php endif; ?>
    </div>

    <div class="detail-right">
      <h1><?= htmlspecialchars($p['name']) ?></h1>

      <div class="chip-row">
        <span class="chip primary">Digital Nail Template</span>
        <span class="chip">Format: PNG / JPG / ZIP</span>
        <span class="chip">Instant Download</span>
      </div>

      <p class="detail-price"><?= htmlspecialchars($priceEthStr) ?> ETH</p>

      <p class="detail-desc"><?= nl2br(htmlspecialchars($p['description'])) ?></p>

      <div class="detail-meta">
        <span>• Pembayaran via MetaMask (crypto)</span>
        <span>• Link download akan diberikan setelah transaksi tercatat.</span>
      </div>

      <button id="buyBtn" class="btn primary" style="margin-top:10px;">
        Buy with MetaMask
      </button>
      <p id="status" class="status"></p>
    </div>
  </section>
</div>
<?php require 'components/footer.php' ?>

<script>
  // Data yang akan dipakai buy.js
  const PRODUCT_ID = <?= (int)$p['id'] ?>;
  // Harga dalam satuan ETH (mis: "0.01")
  const PRICE_ETH  = "<?= htmlspecialchars($priceEthStr, ENT_QUOTES) ?>";
</script>
<script src="assets/js/buy.js"></script>
</body>
</html>
