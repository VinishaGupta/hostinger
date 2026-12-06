<?php
// Shared wallet context for the authenticated Health Hub firm.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json; charset=utf-8');

function walletReply(int $status, array $payload): void {
    http_response_code($status);
    echo json_encode($payload);
    exit;
}

if (empty($_SESSION['healthHubApprovedUser']) ||
    !is_array($_SESSION['healthHubApprovedUser'])) {
    walletReply(401, ['success' => false, 'message' => 'Please log in again.']);
}

$user = $_SESSION['healthHubApprovedUser'];
$personalEmail = trim((string)($user['personal_email'] ?? ''));

if ($personalEmail === '' || !filter_var($personalEmail, FILTER_VALIDATE_EMAIL)) {
    walletReply(401, ['success' => false, 'message' => 'Your registered email was not found in the login session. Please log in again.']);
}

require_once __DIR__ . '/../../db.php';

if (!isset($con) || !($con instanceof mysqli)) {
    walletReply(500, ['success' => false, 'message' => 'Database connection is unavailable.']);
}

// Resolve the firm's primary key from the authenticated session email.
// Never accept firm_id from browser input.
$stmt = $con->prepare('SELECT id FROM medical_firm_registrations WHERE email = ? LIMIT 1');
if (!$stmt) {
    walletReply(500, ['success' => false, 'message' => 'Unable to prepare firm lookup: ' . $con->error]);
}
$stmt->bind_param('s', $personalEmail);
if (!$stmt->execute()) {
    $message = $stmt->error;
    $stmt->close();
    walletReply(500, ['success' => false, 'message' => 'Unable to find your registered firm: ' . $message]);
}
$stmt->bind_result($firmId);
$found = $stmt->fetch();
$stmt->close();

if (!$found || !$firmId) {
    walletReply(404, ['success' => false, 'message' => 'No medical firm registration is linked to your login email.']);
}
$firmId = (int)$firmId;

// Ensure this firm has exactly one wallet. If the old single-wallet row is
// still unassigned, its existing balance is assigned to this authenticated firm.
// This is a one-time legacy migration; subsequent firms get a zero balance.
$con->begin_transaction();
try {
    $stmt = $con->prepare('SELECT wallet_id FROM hospital_wallet WHERE firm_id = ? LIMIT 1 FOR UPDATE');
    if (!$stmt) throw new Exception('Unable to check this firm wallet: ' . $con->error);
    $stmt->bind_param('i', $firmId);
    $stmt->execute();
    $existing = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$existing) {
        $legacyResult = $con->query('SELECT wallet_id FROM hospital_wallet WHERE firm_id IS NULL ORDER BY wallet_id ASC LIMIT 2 FOR UPDATE');
        if (!$legacyResult) throw new Exception('Unable to check unassigned wallet: ' . $con->error);
        $legacyRows = [];
        while ($r = $legacyResult->fetch_assoc()) $legacyRows[] = $r;

        if (count($legacyRows) === 1) {
            $legacyWalletId = (int)$legacyRows[0]['wallet_id'];
            $stmt = $con->prepare('UPDATE hospital_wallet SET firm_id = ? WHERE wallet_id = ? AND firm_id IS NULL');
            if (!$stmt) throw new Exception('Unable to assign the existing wallet: ' . $con->error);
            $stmt->bind_param('ii', $firmId, $legacyWalletId);
            if (!$stmt->execute()) throw new Exception('Unable to assign the existing wallet: ' . $stmt->error);
            $stmt->close();
        } elseif (count($legacyRows) > 1) {
            throw new Exception('More than one unassigned wallet exists. Assign each wallet to the correct firm manually before continuing.');
        } else {
            $zero = 0.00;
            $currency = 'INR';
            $stmt = $con->prepare('INSERT INTO hospital_wallet (firm_id, balance, currency) VALUES (?, ?, ?)');
            if (!$stmt) throw new Exception('Unable to create this firm wallet: ' . $con->error);
            $stmt->bind_param('ids', $firmId, $zero, $currency);
            if (!$stmt->execute()) throw new Exception('Unable to create this firm wallet: ' . $stmt->error);
            $stmt->close();
        }
    }

    $con->commit();
} catch (Throwable $e) {
    $con->rollback();
    walletReply(500, ['success' => false, 'message' => $e->getMessage()]);
}
