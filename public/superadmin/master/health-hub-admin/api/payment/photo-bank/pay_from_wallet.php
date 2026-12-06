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

// 1. Authenticate hospital and connect to Health Hub DB.
require_once __DIR__ . '/../wallet/_wallet_context.php';

$projectDb = null;
$transactionStarted = false;

try {

    // 2. Read quantity sent by payment.js.
    $input = json_decode(
        file_get_contents('php://input'),
        true
    );

    if (!is_array($input)) {
        throw new Exception('Invalid payment request.');
    }

    $photoCount = filter_var(
        $input['photo_count'] ?? null,
        FILTER_VALIDATE_INT
    );

    if ($photoCount === false || $photoCount < 1 || $photoCount > 10000) {
        throw new Exception('Please enter a valid photo quantity.');
    }

    // 3. Connect to Hospital Project Admin DB.
    // Copy the same credentials from photo-bank/get_quote.php.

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

    // 4. Fetch authoritative price and GST.
    $result = $projectDb->query("
        SELECT
            photo_purchasing,
            gst_percentage,
            charged_photo_duration
        FROM photo_bank
        WHERE id = 1
        LIMIT 1
    ");

    if (!$result || $result->num_rows === 0) {
        throw new Exception('Photo Bank pricing not found.');
    }

    $pricing = $result->fetch_assoc();

    $pricePerPhoto = (float)$pricing['photo_purchasing'];
    $gstPercentage = (float)$pricing['gst_percentage'];

    if ($pricePerPhoto <= 0 || $gstPercentage < 0) {
        throw new Exception('Invalid Photo Bank pricing.');
    }

    // 5. Calculate amount on server.
    $baseAmount = round(
        $pricePerPhoto * $photoCount,
        2
    );

    $gstAmount = round(
        $baseAmount * $gstPercentage / 100,
        2
    );

    $totalAmount = round(
        $baseAmount + $gstAmount,
        2
    );

    $projectDb->close();
    $projectDb = null;

    // 6. Start Health Hub DB transaction.
    $con->begin_transaction();
    $transactionStarted = true;

    // Lock the authenticated hospital wallet.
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

    // 7. Deduct wallet balance.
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

    // 8. Insert Photo Bank transaction.
    $orderId = 'PHOTO-' . $firmId . '-' . bin2hex(random_bytes(8));

    $paymentId = null;
    $type = 'Photo Bank';
    $status = 'Success';

    $stmt = $con->prepare("
        INSERT INTO hospital_wallet_transactions
        (
            firm_id,
            order_id,
            payment_id,
            amount,
            photo_count,
            type,
            status,
            available_balance
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");

    if (!$stmt) {
        throw new Exception('Unable to prepare transaction record.');
    }

    $stmt->bind_param(
        'issdissd',
        $firmId,
        $orderId,
        $paymentId,
        $totalAmount,
        $photoCount,
        $type,
        $status,
        $newBalance
    );

    if (!$stmt->execute()) {
        throw new Exception('Unable to save Photo Bank transaction.');
    }

    $transactionId = $stmt->insert_id;
    $stmt->close();

    // 9. Commit wallet deduction and transaction together.
    $con->commit();
    $transactionStarted = false;

    echo json_encode([
        'success' => true,
        'message' => 'Photo Bank payment successful.',
        'data' => [
            'transaction_id' => $transactionId,
            'order_id' => $orderId,
            'firm_id' => $firmId,
            'photo_count' => $photoCount,
            'price_per_photo' => $pricePerPhoto,
            'base_amount' => $baseAmount,
            'gst_amount' => $gstAmount,
            'total_amount' => $totalAmount,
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
        'Photo Bank Payment Error: ' . $e->getMessage()
    );

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
