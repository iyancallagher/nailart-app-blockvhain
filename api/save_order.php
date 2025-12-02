<?php
header('Content-Type: application/json');
session_start(); // ← penting
require __DIR__.'/koneksi.php';

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) {
    echo json_encode(['success' => false, 'error' => 'Invalid JSON']);
    exit;
}

$productId = (int)($data['product_id'] ?? 0);
$buyer     = trim($data['buyer_address'] ?? '');
$amount    = trim($data['amount_eth'] ?? '');
$txHash    = trim($data['tx_hash'] ?? '');

// Ambil username dari session
$username = $_SESSION['username'] ?? '';

if (!$productId || $buyer === '' || $amount === '' || $txHash === '') {
    echo json_encode(['success' => false, 'error' => 'Data tidak lengkap']);
    exit;
}

try {
    $stmt = $pdo->prepare("
        INSERT INTO orders (
            product_id,
            buyer_address,
            tx_hash,
            amount_eth,
            username,
            created_at
        ) VALUES (
            :pid,
            :buyer,
            :tx,
            :amount,
            :username,
            NOW()
        )
    ");

    $stmt->execute([
        ':pid'      => $productId,
        ':buyer'    => $buyer,
        ':tx'       => $txHash,
        ':amount'   => $amount,
        ':username' => $username
    ]);

    $orderId = $pdo->lastInsertId();
    echo json_encode(['success' => true, 'order_id' => $orderId]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
