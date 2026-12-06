<?php
require_once __DIR__ . '/_wallet_context.php';
require_once __DIR__ . '/../razorpay-config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') walletReply(405, ['success' => false, 'message' => 'Method not allowed.']);
if (!defined('RAZORPAY_KEY_ID') || !defined('RAZORPAY_KEY_SECRET') ||
    strpos(RAZORPAY_KEY_ID, 'rzp_test_') !== 0 ||
    RAZORPAY_KEY_SECRET === '' || strpos(RAZORPAY_KEY_SECRET, 'REPLACE_') === 0) {
    walletReply(500, ['success' => false, 'message' => 'Razorpay Test credentials are not configured in api/payment/razorpay-config.php.']);
}
if (!function_exists('curl_init')) walletReply(500, ['success' => false, 'message' => 'PHP cURL is not enabled.']);

$input = json_decode(file_get_contents('php://input'), true) ?: [];
$amount = filter_var($input['amount'] ?? null, FILTER_VALIDATE_FLOAT);
if ($amount === false || $amount < 1 || $amount > 100000 || round($amount, 2) != $amount) {
    walletReply(422, ['success' => false, 'message' => 'Enter a valid amount between ₹1 and ₹1,00,000.']);
}
$amountPaise = (int)round($amount * 100);
$orderPayload = [
    'amount' => $amountPaise,
    'currency' => 'INR',
    'receipt' => 'hhw_' . $firmId . '_' . bin2hex(random_bytes(6)),
    'notes' => ['module' => 'Health Hub Wallet', 'firm_id' => (string)$firmId]
];

$ch = curl_init('https://api.razorpay.com/v1/orders');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_USERPWD => RAZORPAY_KEY_ID . ':' . RAZORPAY_KEY_SECRET,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    CURLOPT_POSTFIELDS => json_encode($orderPayload),
    CURLOPT_TIMEOUT => 30
]);
$raw = curl_exec($ch);
$curlError = curl_error($ch);
$httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($raw === false) walletReply(502, ['success' => false, 'message' => 'Could not connect to Razorpay: ' . $curlError]);
$order = json_decode($raw, true);
if (!in_array($httpCode, [200, 201], true) || empty($order['id'])) {
    walletReply(502, ['success' => false, 'message' => $order['error']['description'] ?? 'Razorpay order creation failed.']);
}

// Record the firm ID on every pending top-up.
$stmt = $con->prepare("INSERT INTO hospital_wallet_transactions (firm_id, order_id, payment_id, amount, type, status, available_balance) VALUES (?, ?, NULL, ?, 'Wallet Top-up', 'Pending', NULL)");
if (!$stmt) walletReply(500, ['success' => false, 'message' => 'Unable to prepare wallet transaction: ' . $con->error]);
$stmt->bind_param('isd', $firmId, $order['id'], $amount);
if (!$stmt->execute()) {
    $message = $stmt->error;
    $stmt->close();
    walletReply(500, ['success' => false, 'message' => 'Unable to save pending wallet transaction: ' . $message]);
}
$stmt->close();

$_SESSION['healthHubWalletOrder_' . $order['id']] = [
    'amount' => $amountPaise,
    'firm_id' => $firmId,
    'created_at' => time()
];

echo json_encode(['success' => true, 'data' => [
    'firm_id' => $firmId,
    'order_id' => $order['id'],
    'key_id' => RAZORPAY_KEY_ID,
    'amount' => $amountPaise,
    'currency' => 'INR'
]]);
