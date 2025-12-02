
<?php
// require 'auth/auth.php';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>About Us - NailArt DApp</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="page-bg">

<div class="page">

  <?php include __DIR__ . "/components/navbar.php"; ?>

  <section class="about-hero">
    <div class="about-hero-left">
      <span class="about-pill">About NailArt DApp</span>
      <h1>
        Platform sederhana untuk<br>
        <span>menjual desain nail art digital</span>
        berbasis blockchain.
      </h1>
      <p>
        NailArt DApp dibuat sebagai contoh nyata bagaimana teknologi Web3 dan
        pembayaran crypto bisa digunakan untuk menjual produk digital – dalam hal ini,
        desain nail art berkualitas tinggi untuk salon, nail artist, dan content creator.
      </p>
    </div>
    <div class="about-hero-right">
      <div class="about-stat-card">
        <p class="label">Fokus Utama</p>
        <h2>Digital Nail Templates</h2>
        <p class="desc">
          Satu platform untuk mengelola katalog desain, pembayaran, dan distribusi file digital.
        </p>
        <div class="stat-row">
          <div class="stat-item">
            <span class="stat-number">Web3</span>
            <span class="stat-label">MetaMask & ETH</span>
          </div>
          <div class="stat-item">
            <span class="stat-number">Simple</span>
            <span class="stat-label">PHP & MySQL</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="about-section">
    <div class="about-grid">
      <article class="about-card">
        <h2>🎨 Untuk Salon & Creator</h2>
        <p>
          NailArt DApp dirancang untuk mendemokan alur kerja penjualan desain nail art
          digital. Template bisa digunakan untuk katalog salon, konten promosi di media
          sosial, atau portofolio online seorang nail artist.
        </p>
      </article>

      <article class="about-card">
        <h2>🔗 Pembayaran Berbasis Blockchain</h2>
        <p>
          Alih-alih pembayaran konvensional, sistem ini memanfaatkan MetaMask sebagai
          wallet dan jaringan blockchain sebagai media transaksi. Ini membantu mahasiswa
          dan developer pemula memahami integrasi Web3 dalam skenario nyata.
        </p>
      </article>

      <article class="about-card">
        <h2>⚙️ Stack Teknologi</h2>
        <ul>
          <li>PHP Native sebagai backend utama</li>
          <li>MySQL untuk penyimpanan produk & order</li>
          <li>JavaScript untuk integrasi MetaMask</li>
          <li>HTML & CSS untuk antarmuka pengguna</li>
        </ul>
      </article>
    </div>
  </section>

  <section class="about-section about-bottom">
    <div class="about-box">
      <h3>Visi</h3>
      <p>
        Menjadi contoh aplikasi sederhana yang elegan untuk menjelaskan konsep
        blockchain, pembayaran crypto, dan distribusi produk digital kepada mahasiswa
        dan praktisi yang baru belajar Web3.
      </p>
    </div>
    <div class="about-box">
      <h3>Penggunaan</h3>
      <p>
        Project ini ideal sebagai bahan tugas akhir, mini project, atau demo saat
        presentasi. Kamu bisa mengembangkan fitur lanjutan seperti autentikasi user,
        dashboard admin, dan smart contract khusus untuk pencatatan lisensi desain.
      </p>
    </div>
  </section>
</div>
<?php require 'components/footer.php' ?>
</body>
</html>
