<?php
require_once __DIR__ . '/_wallet_context.php';

$stmt = $con->prepare('SELECT balance, currency FROM hospital_wallet WHERE firm_id = ? LIMIT 1');
if (!$stmt) walletReply(500, ['success' => false, 'message' => 'Unable to prepare wallet balance query: ' . $con->error]);
$stmt->bind_param('i', $firmId);
if (!$stmt->execute()) walletReply(500, ['success' => false, 'message' => 'Unable to load wallet balance: ' . $stmt->error]);
$wallet = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$wallet) walletReply(404, ['success' => false, 'message' => 'Wallet record not found for this firm.']);

echo json_encode(['success' => true, 'data' => [
    'firm_id' => $firmId,
    'balance' => (float)$wallet['balance'],
    'currency' => $wallet['currency']
]]);
