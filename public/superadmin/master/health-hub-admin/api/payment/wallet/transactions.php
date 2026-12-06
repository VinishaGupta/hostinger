
<?php

require_once __DIR__ . '/_wallet_context.php';

// Get filter sent by payment.js
$filter = strtolower(trim($_GET['type'] ?? 'all'));

// Base query: authenticated hospital account only
$sql = "
    SELECT
        DATE_FORMAT(
            DATE_ADD(created_at, INTERVAL 330 MINUTE),
            '%Y-%m-%d %H:%i:%s'
        ) AS date,
        COALESCE(payment_id, order_id) AS transaction_id,
        type,
        NULL AS photo_count,
        CASE
            WHEN status = 'Success' THEN amount
            ELSE 0
        END AS credit,
        0 AS debit,
        available_balance,
        status
    FROM hospital_wallet_transactions
    WHERE firm_id = ?
";

// Apply transaction type filter
switch ($filter) {

    case 'registration':

        // Registration payment + registration renewal
        $sql .= "
            AND type IN (
                'Registration Payment',
                'Registration Renewal'
            )
        ";
        break;

    case 'wallet':

        $sql .= " AND type = 'Wallet Top-up' ";
        break;

    case 'photo_bank':

        $sql .= " AND type = 'Photo Bank' ";
        break;

    case 'early_renewal':

        $sql .= " AND type = 'Registration Renewal' ";
        break;

    case 'all':
    default:

        // Show all transactions only when explicitly requested
        break;
}

$sql .= " ORDER BY created_at DESC LIMIT 100";

$stmt = $con->prepare($sql);

if (!$stmt) {
    walletReply(500, [
        'success' => false,
        'message' => 'Unable to prepare transaction query: ' . $con->error
    ]);
}

// Always use authenticated firm ID
$stmt->bind_param('i', $firmId);

if (!$stmt->execute()) {
    walletReply(500, [
        'success' => false,
        'message' => 'Unable to load wallet transactions: ' . $stmt->error
    ]);
}

$result = $stmt->get_result();

$transactions = [];

while ($row = $result->fetch_assoc()) {
    $transactions[] = $row;
}

$stmt->close();

echo json_encode([
    'success' => true,
    'data' => $transactions
]);

