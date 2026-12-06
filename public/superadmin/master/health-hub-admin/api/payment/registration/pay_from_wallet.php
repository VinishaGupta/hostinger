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

// Authenticated wallet context.
// Provides $con (Health Hub DB connection) and $firmId.
require_once __DIR__ . '/../wallet/_wallet_context.php';

try {

    // --------------------------------------------------
    // 1. GET REGISTRATION DETAILS
    // --------------------------------------------------

    $stmt = $con->prepare(
        "SELECT id, registration_number
         FROM medical_firm_registrations
         WHERE id = ?
         LIMIT 1"
    );

    if (!$stmt) {
        throw new Exception('Unable to prepare registration lookup.');
    }

    $stmt->bind_param('i', $firmId);
    $stmt->execute();

    $registration = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$registration) {
        throw new Exception('Hospital registration not found.');
    }

    // --------------------------------------------------
    // 2. GET AUTHORITATIVE REGISTRATION AMOUNT
    // --------------------------------------------------

    // Use the same Hospital Project Admin DB credentials
    // configured in api/payment/registration/get_quote.php.

    $projectHost = 'localhost';
    $projectUser = 'u117643329_Hos_ProjAdmin';
    $projectPassword = 'Hos_ProjAdmin1';
    $projectDatabase = 'u117643329_Hos_ProjAdmin';

    $projectDb = new mysqli(
        $projectHost,
        $projectUser,
        $projectPassword,
        $projectDatabase
    );

    if ($projectDb->connect_error) {
        throw new Exception('Unable to connect to pricing database.');
    }

    $projectDb->set_charset('utf8mb4');

    $quoteResult = $projectDb->query(
        "SELECT registration_total
         FROM photo_bank
         WHERE id = 1
         LIMIT 1"
    );

    if (!$quoteResult || !$quoteResult->num_rows) {
        throw new Exception('Registration pricing not found.');
    }

    $quote = $quoteResult->fetch_assoc();
    $projectDb->close();

    $amount = round((float)$quote['registration_total'], 2);

    if ($amount <= 0) {
        throw new Exception('Invalid registration amount.');
    }

    // --------------------------------------------------
    // 3. START WALLET TRANSACTION
    // --------------------------------------------------

    $con->begin_transaction();

    // Check whether registration payment was already made.
    $stmt = $con->prepare(
        "SELECT transaction_id
         FROM hospital_wallet_transactions
         WHERE firm_id = ?
           AND type = 'Registration Payment'
           AND status = 'Success'
         LIMIT 1
         FOR UPDATE"
    );

    if (!$stmt) {
        throw new Exception('Unable to verify previous payment.');
    }

    $stmt->bind_param('i', $firmId);
    $stmt->execute();

    $previousPayment = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($previousPayment) {
        throw new Exception('Registration payment has already been completed.');
    }

    // Lock wallet balance.
    $stmt = $con->prepare(
        "SELECT wallet_id, balance
         FROM hospital_wallet
         WHERE firm_id = ?
         LIMIT 1
         FOR UPDATE"
    );

    if (!$stmt) {
        throw new Exception('Unable to fetch wallet.');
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

    if ($balance < $amount) {
        throw new Exception('Insufficient wallet balance.');
    }

    $newBalance = round($balance - $amount, 2);

    // --------------------------------------------------
    // 4. DEDUCT WALLET BALANCE
    // --------------------------------------------------

    $stmt = $con->prepare(
        "UPDATE hospital_wallet
         SET balance = ?
         WHERE wallet_id = ?"
    );

    if (!$stmt) {
        throw new Exception('Unable to prepare wallet deduction.');
    }

    $stmt->bind_param('di', $newBalance, $walletId);

    if (!$stmt->execute()) {
        throw new Exception('Wallet deduction failed.');
    }

    $stmt->close();

    // --------------------------------------------------
    // 5. SAVE TRANSACTION HISTORY
    // --------------------------------------------------

    $orderId = 'REGPAY-' . $firmId . '-' . bin2hex(random_bytes(8));
    $paymentId = null;
    $type = 'Registration Payment';
    $status = 'Success';

    $stmt = $con->prepare(
        "INSERT INTO hospital_wallet_transactions
         (
            firm_id,
            order_id,
            payment_id,
            amount,
            type,
            status,
            available_balance
         )
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );

    if (!$stmt) {
        throw new Exception('Unable to prepare transaction record.');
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
        throw new Exception('Unable to save payment transaction.');
    }

    $transactionId = $stmt->insert_id;
    $stmt->close();

    // --------------------------------------------------
    // 6. COMMIT
    // --------------------------------------------------

    $con->commit();

    http_response_code(200);

    echo json_encode([
        'success' => true,
        'message' => 'Registration payment successful.',
        'data' => [
            'transaction_id' => $transactionId,
            'order_id' => $orderId,
            'firm_id' => $firmId,
            'registration_number' => $registration['registration_number'],
            'amount' => $amount,
            'wallet_balance' => $newBalance,
            'status' => 'Success'
        ]
    ]);

} catch (Throwable $e) {

    if (isset($con) && $con instanceof mysqli) {
        $con->rollback();
    }

    error_log('Registration Wallet Payment Error: ' . $e->getMessage());

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

?>
