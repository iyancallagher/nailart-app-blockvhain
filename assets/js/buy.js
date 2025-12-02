const statusEl = document.getElementById('status');
const buyBtn   = document.getElementById('buyBtn');

// GANTI dengan alamat KONTRAK dari Remix (sudah kamu deploy)
const CONTRACT_ADDRESS = "0xd161f333045417D48846aCC1DBCADd76fA1d5638";

// (opsional) chainId network yang kamu pakai
// Sepolia = 0xaa36a7
const EXPECTED_CHAIN_ID = "0xaa36a7";

function setStatus(msg, type = "") {
  if (!statusEl) return;
  statusEl.textContent = msg;
  statusEl.className = "status " + type; // .status, .status.error, .status.success, .status.warning
}

/**
 * Konversi string ETH (mis: "0.01") ke hex Wei (0x...)
 * tanpa library eksternal, menggunakan BigInt.
 */
function ethToHexWei(ethStr) {
  ethStr = (ethStr || "0").trim();

  // hanya angka dan satu titik desimal yang diizinkan
  if (!/^\d+(\.\d+)?$/.test(ethStr)) {
    throw new Error("Format ETH tidak valid: " + ethStr);
  }

  const [intPart, decPartRaw = ""] = ethStr.split(".");
  const weiPerEth = BigInt("1000000000000000000"); // 1e18

  const intWei = BigInt(intPart) * weiPerEth;

  // Normalisasi bagian desimal sampai 18 digit
  const decPadded = (decPartRaw + "000000000000000000").slice(0, 18);
  const decWei = BigInt(decPadded || "0");

  const totalWei = intWei + decWei;
  return "0x" + totalWei.toString(16);
}

async function connectWallet() {
  if (!window.ethereum) {
    throw new Error("MetaMask tidak terdeteksi. Silakan install MetaMask.");
  }

  const accounts = await window.ethereum.request({
    method: "eth_requestAccounts",
  });

  if (!accounts || !accounts.length) {
    throw new Error("Tidak ada akun MetaMask yang terpilih.");
  }

  const account = accounts[0];

  // (opsional) cek network
  try {
    const chainId = await window.ethereum.request({ method: "eth_chainId" });
    if (EXPECTED_CHAIN_ID && chainId !== EXPECTED_CHAIN_ID) {
      console.warn("Chain ID beda dari yang diharapkan:", chainId);
      setStatus(
        "Perhatian: kamu tidak berada di network yang diharapkan. Pastikan network MetaMask sudah benar.",
        "warning"
      );
    }
  } catch (e) {
    console.warn("Gagal membaca chainId:", e);
  }

  return account;
}

/**
 * Kirim pembayaran ke kontrak (nilai dalam ETH, string)
 */
async function sendPayment(account, amountEth) {
  const valueHex = ethToHexWei(amountEth);

  const txParams = {
    from: account,
    to: CONTRACT_ADDRESS,
    value: valueHex,
    // data: "0x" // kosong karena cuma kirim ETH
  };

  const txHash = await window.ethereum.request({
    method: "eth_sendTransaction",
    params: [txParams],
  });

  return txHash;
}

/**
 * Simpan data order ke backend
 */
async function saveOrder(productId, buyerAddress, amountEth, txHash) {
  const res = await fetch("api/save_order.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
    },
    body: JSON.stringify({
      product_id: productId,
      buyer_address: buyerAddress,
      amount_eth: amountEth, // dalam ETH, contoh "0.01"
      tx_hash: txHash,
    }),
  });

  const data = await res.json();
  if (!data.success) {
    throw new Error(data.error || "Gagal menyimpan order.");
  }

  return data.order_id;
}

// Event klik tombol "Buy with MetaMask"
if (buyBtn) {
  buyBtn.addEventListener("click", async () => {
    try {
      buyBtn.disabled = true;
      setStatus("Menghubungkan wallet...", "");

      if (typeof PRODUCT_ID === "undefined" || typeof PRICE_ETH === "undefined") {
        throw new Error("Data produk tidak tersedia di halaman.");
      }

      // 1. Hubungkan MetaMask
      const account = await connectWallet();
      setStatus("Wallet terhubung: " + account, "success");

      // 2. Kirim pembayaran ke kontrak
      setStatus("Mengirim transaksi ke kontrak...", "");
      const txHash = await sendPayment(account, PRICE_ETH);
      setStatus("Transaksi terkirim. Hash: " + txHash, "success");

      // 3. Simpan order ke backend
      setStatus("Menyimpan data order...", "");
      const orderId = await saveOrder(PRODUCT_ID, account, PRICE_ETH, txHash);

      setStatus("Order tersimpan! Mengalihkan ke halaman terima kasih...", "success");

      // 4. Redirect ke halaman terima kasih
      window.location.href = "thankyou.php?id=" + encodeURIComponent(orderId);
    } catch (err) {
      console.error(err);
      if (err && err.code === 4001) {
        // MetaMask: user menolak transaksi
        setStatus("Transaksi dibatalkan oleh pengguna.", "error");
      } else {
        setStatus(err.message || "Terjadi error saat mengirim transaksi.", "error");
      }
    } finally {
      buyBtn.disabled = false;
    }
  });
}

