<?php
require_once __DIR__ . '/_wallet_context.php';
require_once __DIR__ . '/../razorpay-config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') walletReply(405, ['success' => false, 'message' => 'Method not allowed.']);
if (!function_exists('curl_init')) walletReply(500, ['success' => false, 'message' => 'PHP cURL is not enabled.']);

$input = json_decode(file_get_contents('php://input'), true) ?: [];
$orderId = trim((string)($input['razorpay_order_id'] ?? $input['order_id'] ?? ''));
$paymentId = trim((string)($input['razorpay_payment_id'] ?? ''));
$signature = trim((string)($input['razorpay_signature'] ?? ''));
if ($orderId === '' || $paymentId === '' || $signature === '') walletReply(422, ['success' => false, 'message' => 'Payment verification details are incomplete.']);

$sessionKey = 'healthHubWalletOrder_' . $orderId;
$sessionOrder = $_SESSION[$sessionKey] ?? null;
if (!$sessionOrder || (int)($sessionOrder['created_at'] ?? 0) < time() - 1800 ||
    (int)($sessionOrder['firm_id'] ?? 0) !== $firmId) {
    walletReply(400, ['success' => false, 'message' => 'This order is expired or does not belong to the logged-in firm.']);
}
$expected = hash_hmac('sha256', $orderId . '|' . $paymentId, RAZORPAY_KEY_SECRET);
if (!hash_equals($expected, $signature)) walletReply(400, ['success' => false, 'message' => 'Razorpay payment signature verification failed.']);

$ch = curl_init('https://api.razorpay.com/v1/payments/' . rawurlencode($paymentId));
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_USERPWD => RAZORPAY_KEY_ID . ':' . RAZORPAY_KEY_SECRET,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    CURLOPT_TIMEOUT => 30
]);
$raw = curl_exec($ch);
$httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);
if ($raw === false) walletReply(502, ['success' => false, 'message' => 'Could not verify payment with Razorpay: ' . $curlError]);
$payment = json_decode($raw, true);
if ($httpCode !== 200 || ($payment['order_id'] ?? '') !== $orderId ||
    ($payment['status'] ?? '') !== 'captured' ||
    (int)($payment['amount'] ?? 0) !== (int)$sessionOrder['amount'] ||
    ($payment['currency'] ?? '') !== 'INR') {
    walletReply(400, ['success' => false, 'message' => 'Razorpay has not confirmed this payment as captured.']);
}

$con->begin_transaction();
try {
    $stmt = $con->prepare("SELECT firm_id, amount, status FROM hospital_wallet_transactions WHERE order_id = ? LIMIT 1 FOR UPDATE");
    if (!$stmt) throw new Exception('Unable to read wallet transaction: ' . $con->error);
    $stmt->bind_param('s', $orderId);
    $stmt->execute();
    $tx = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$tx || (int)$tx['firm_id'] !== $firmId || $tx['status'] !== 'Pending' ||
        (int)round((float)$tx['amount'] * 100) !== (int)$payment['amount']) {
        throw new Exception('This transaction is already processed or does not belong to this firm.');
    }

    $stmt = $con->prepare('SELECT balance FROM hospital_wallet WHERE firm_id = ? LIMIT 1 FOR UPDATE');
    if (!$stmt) throw new Exception('Unable to lock firm wallet: ' . $con->error);
    $stmt->bind_param('i', $firmId);
    $stmt->execute();
    $wallet = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$wallet) throw new Exception('Wallet not found for this firm.');

    $newBalance = (float)$wallet['balance'] + (float)$tx['amount'];
    $stmt = $con->prepare('UPDATE hospital_wallet SET balance = ? WHERE firm_id = ?');
    if (!$stmt) throw new Exception('Unable to prepare wallet balance update: ' . $con->error);
    $stmt->bind_param('di', $newBalance, $firmId);
    if (!$stmt->execute() || $stmt->affected_rows < 0) throw new Exception('Wallet balance update failed: ' . $stmt->error);
    $stmt->close();

    $stmt = $con->prepare("UPDATE hospital_wallet_transactions SET payment_id = ?, status = 'Success', available_balance = ?, updated_at = CURRENT_TIMESTAMP WHERE order_id = ? AND firm_id = ? AND status = 'Pending'");
    if (!$stmt) throw new Exception('Unable to prepare transaction update: ' . $con->error);
    $stmt->bind_param('sdsi', $paymentId, $newBalance, $orderId, $firmId);
    if (!$stmt->execute() || $stmt->affected_rows !== 1) throw new Exception('Transaction could not be marked successful: ' . $stmt->error);
    $stmt->close();

    $con->commit();
    unset($_SESSION[$sessionKey]);
    echo json_encode(['success' => true, 'data' => ['firm_id' => $firmId, 'wallet_balance' => $newBalance, 'payment_id' => $paymentId]]);
} catch (Throwable $e) {
    $con->rollback();
    walletReply(400, ['success' => false, 'message' => $e->getMessage()]);
}
