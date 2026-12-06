<?php

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method.'
    ]);
    exit;
}

// Authenticated hospital and Health Hub DB connection.
require_once __DIR__ . '/../wallet/_wallet_context.php';

$projectDb = null;
$transactionStarted = false;

try {

    // 1. Read payment request.
    $input = json_decode(
        file_get_contents('php://input'),
        true
    );

    if (!is_array($input)) {
        throw new Exception('Invalid payment request.');
    }

    $renewalType = trim(
        (string)($input['renewal_type'] ?? '')
    );

    // Current get_quote.php supports registration only.
    if ($renewalType !== 'registration') {
        throw new Exception(
            'Photo Bank Renewal pricing is not configured yet.'
        );
    }

    // 2. Connect to Hospital Project Admin DB.
    // Copy the exact credentials from:
    // api/payment/early-renewal/get_quote.php

    $projectDb = new mysqli(
        'localhost',
        'u117643329_Hos_ProjAdmin',
        'Hos_ProjAdmin1',
        'u117643329_Hos_ProjAdmin'
    );

    if ($projectDb->connect_error) {
        throw new Exception('Pricing database connection failed.');
    }

    $projectDb->set_charset('utf8mb4');

    // 3. Fetch authoritative renewal pricing.
    $result = $projectDb->query("
        SELECT
            renewal_fees,
            renewal_duration,
            renewal_gst_percentage,
            renewal_total,
            renewal_from,
            renewal_to
        FROM photo_bank
        WHERE id = 1
        LIMIT 1
    ");

    if (!$result || $result->num_rows === 0) {
        throw new Exception('Renewal pricing not found.');
    }

    $pricing = $result->fetch_assoc();

    $renewalFee = (float)$pricing['renewal_fees'];
    $duration = (int)$pricing['renewal_duration'];
    $gstPercentage = (float)$pricing['renewal_gst_percentage'];

    $gstAmount = round(
        $renewalFee * $gstPercentage / 100,
        2
    );

    // Use the configured total from the pricing table.
    $totalAmount = round(
        (float)$pricing['renewal_total'],
        2
    );

    if (
        $renewalFee <= 0 ||
        $duration <= 0 ||
        $totalAmount <= 0 ||
        $gstPercentage < 0
    ) {
        throw new Exception('Invalid renewal pricing.');
    }

    $nextYear = (int)date('Y') + 1;
    $nextTerm = $nextYear . ' - ' . ($nextYear + 1);

    $projectDb->close();
    $projectDb = null;

    // 4. Start Health Hub DB transaction.
    $con->begin_transaction();
    $transactionStarted = true;

    // Lock authenticated hospital wallet.
    $stmt = $con->prepare("
        SELECT wallet_id, balance
        FROM hospital_wallet
        WHERE firm_id = ?
        LIMIT 1
        FOR UPDATE
    ");

    if (!$stmt) {
        throw new Exception('Unable to check wallet.');
    }

    $stmt->bind_param('i', $firmId);
    $stmt->execute();

    $wallet = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$wallet) {
        throw new Exception('Hospital wallet not found.');
    }

    $walletId = (int)$wallet['wallet_id'];
    $balance = (float)$wallet['balance'];

    if ($balance < $totalAmount) {
        throw new Exception('Insufficient wallet balance.');
    }

    $newBalance = round(
        $balance - $totalAmount,
        2
    );

    // 5. Deduct wallet balance.
    $stmt = $con->prepare("
        UPDATE hospital_wallet
        SET balance = ?
        WHERE wallet_id = ?
    ");

    if (!$stmt) {
        throw new Exception('Unable to prepare wallet deduction.');
    }

    $stmt->bind_param(
        'di',
        $newBalance,
        $walletId
    );

    if (!$stmt->execute()) {
        throw new Exception('Wallet deduction failed.');
    }

    $stmt->close();

    // 6. Save renewal transaction.
    $orderId = 'RENEW-' . $firmId . '-' . bin2hex(random_bytes(8));

    $paymentId = null;
    $amount = $totalAmount;
    $type = 'Registration Renewal';
    $status = 'Success';

    $stmt = $con->prepare("
        INSERT INTO hospital_wallet_transactions
        (
            firm_id,
            order_id,
            payment_id,
            amount,
            type,
            status,
            available_balance
        )
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    if (!$stmt) {
        throw new Exception('Unable to prepare renewal transaction.');
    }

    $stmt->bind_param(
        'issdssd',
        $firmId,
        $orderId,
        $paymentId,
        $amount,
        $type,
        $status,
        $newBalance
    );

    if (!$stmt->execute()) {
        throw new Exception('Unable to save renewal transaction.');
    }

    $transactionId = $stmt->insert_id;
    $stmt->close();

    // 7. Commit both operations.
    $con->commit();
    $transactionStarted = false;

    echo json_encode([
        'success' => true,
        'message' => 'Registration renewal payment successful.',
        'data' => [
            'transaction_id' => $transactionId,
            'order_id' => $orderId,
            'firm_id' => $firmId,
            'renewal_type' => 'registration',
            'renewal_fee' => $renewalFee,
            'duration_months' => $duration,
            'gst_amount' => $gstAmount,
            'total_amount' => $totalAmount,
            'next_term' => $nextTerm,
            'wallet_balance' => $newBalance,
            'status' => 'Success'
        ]
    ]);

} catch (Throwable $e) {

    if ($transactionStarted) {
        $con->rollback();
    }

    if ($projectDb instanceof mysqli) {
        $projectDb->close();
    }

    error_log(
        'Early Renewal Payment Error: ' . $e->getMessage()
    );

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
