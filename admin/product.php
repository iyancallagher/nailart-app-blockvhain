<?php
require '../api/koneksi.php';
require 'auth/auth.php';



// --- HANDLE FORM TAMBAH PRODUK DENGAN UPLOAD ---
$flash = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_product') {
    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price_eth   = trim($_POST['price_eth'] ?? '');

    // path yang akan disimpan ke DB (relatif dari folder public)
    $preview_path = null;
    $design_path  = null;

    if ($name === '' || $price_eth === '') {
        $flash = ['type' => 'error', 'msg' => 'Nama dan harga (ETH) wajib diisi.'];
    } else {
        // direktori upload
        $imgDir    = __DIR__ . '/../assets/img/';
        $designDir = __DIR__ . '/../assets/products/';

        // pastikan direktori ada
        if (!is_dir($imgDir)) {
            mkdir($imgDir, 0777, true);
        }
        if (!is_dir($designDir)) {
            mkdir($designDir, 0777, true);
        }

        // ====== UPLOAD PREVIEW IMAGE (opsional) ======
        if (!empty($_FILES['preview_image']['name']) && $_FILES['preview_image']['error'] === UPLOAD_ERR_OK) {
            $tmpName  = $_FILES['preview_image']['tmp_name'];
            $origName = $_FILES['preview_image']['name'];
            $ext      = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

            $newName = 'preview_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $dest    = $imgDir . $newName;

            if (move_uploaded_file($tmpName, $dest)) {
                // path relatif dari public
                $preview_path = 'assets/img/' . $newName;
            }
        }

        // ====== UPLOAD FILE DESAIN (opsional) ======
        if (!empty($_FILES['design_file']['name']) && $_FILES['design_file']['error'] === UPLOAD_ERR_OK) {
            $tmpName  = $_FILES['design_file']['tmp_name'];
            $origName = $_FILES['design_file']['name'];
            $ext      = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

            $newName = 'design_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $dest    = $designDir . $newName;

            if (move_uploaded_file($tmpName, $dest)) {
                $design_path = 'assets/products/' . $newName;
            }
        }

        try {
            $stmt = $pdo->prepare("
                INSERT INTO products (name, description, price_eth, preview_image, file_path)
                VALUES (:name, :description, :price, :preview, :file_path)
            ");
            $stmt->execute([
                ':name'        => $name,
                ':description' => $description,
                ':price'       => $price_eth,
                ':preview'     => $preview_path,
                ':file_path'   => $design_path,
            ]);
            $flash = ['type' => 'ok', 'msg' => 'Produk baru berhasil ditambahkan.'];
        } catch (Exception $e) {
            $flash = ['type' => 'error', 'msg' => 'Gagal menambahkan produk: ' . $e->getMessage()];
        }
    }
}
// --- DATA UNTUK PANEL ---
$products = $pdo->query("SELECT * FROM products ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - NailArt DApp</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
    <div class="page">
<?php require 'components/navbar.php'; ?>

  <?php if ($flash): ?>
    <div class="admin-flash <?= $flash['type'] === 'ok' ? 'ok' : 'error' ?>">
      <?= htmlspecialchars($flash['msg']) ?>
    </div>
  <?php endif; ?>

  <!-- PANEL GRID: FORM + DAFTAR PRODUK -->
  <div class="admin-grid">

    <!-- KIRI: FORM TAMBAH PRODUK -->
    <section class="admin-card">
      <h2>Tambah Produk Baru</h2>
      <form method="post" class="admin-form" enctype="multipart/form-data">
        <input type="hidden" name="action" value="add_product">

        <label>Nama Desain</label>
        <input type="text" name="name" placeholder="Contoh: Pastel Floral Set" required>

        <label>Deskripsi</label>
        <textarea name="description" rows="3" placeholder="Deskripsi singkat desain..."></textarea>

        <label>Harga (ETH)</label>
        <input type="number" step="0.00000001" name="price_eth" placeholder="0.01" required>

        <label>Preview Image (JPG/PNG)</label>
        <input type="file" name="preview_image" accept="image/*">

        <label>File Desain (ZIP/PNG/JPG)</label>
        <input type="file" name="design_file" accept=".zip,image/*">

        <small class="hint">
          File akan otomatis disimpan ke <code>public/assets/img/</code> dan <code>public/assets/products/</code>.
        </small>

        <button type="submit" class="btn primary" style="margin-top:8px;">Simpan Produk</button>
      </form>
    </section>

    <!-- KANAN: DAFTAR PRODUK -->
    <section class="admin-card">
      <h2>Daftar Katalog</h2>
      <?php if (empty($products)): ?>
        <p class="admin-empty">Belum ada produk.</p>
      <?php else: ?>
        <div class="admin-table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Harga (ETH)</th>
                <th>Preview</th>
                <th>File</th>
                <th>Dibuat</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($products as $idx => $prod): ?>
                <tr>
                  <td><?= $idx + 1 ?></td>
                  <td><?= htmlspecialchars($prod['name']) ?></td>
                  <td><?= htmlspecialchars($prod['price_eth']) ?></td>
                  <td>
                    <?php if (!empty($prod['preview_image'])): ?>
                      <a href="../public/<?= htmlspecialchars($prod['preview_image']) ?>" target="_blank">Lihat</a>
                    <?php else: ?>
                      -
                    <?php endif; ?>
                  </td>
                  <td>
                    <?php if (!empty($prod['file_path'])): ?>
                      <a href="../public/<?= htmlspecialchars($prod['file_path']) ?>" target="_blank">Download</a>
                    <?php else: ?>
                      -
                    <?php endif; ?>
                  </td>
                  <td><?= htmlspecialchars($prod['created_at'] ?? '') ?></td>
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
