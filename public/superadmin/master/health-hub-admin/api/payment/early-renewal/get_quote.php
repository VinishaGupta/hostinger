<?php

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ==========================================
// 1. SESSION VALIDATION
// ==========================================

if (empty($_SESSION['healthHubApprovedUser']['personal_email'])) {
    http_response_code(401);

    echo json_encode([
        'success' => false,
        'message' => 'Please login again.'
    ]);
    exit;
}

$conn = null;

try {

    // ==========================================
    // 2. DATABASE CONNECTION
    // HOSPITAL PROJECT ADMIN
    // ==========================================

    $host = "localhost";

    // Copy exact credentials from your
    // working registration/get_quote.php
    $username = "u117643329_Hos_ProjAdmin";
    $password = "Hos_ProjAdmin1";

    $database = "u117643329_Hos_ProjAdmin";

    $conn = mysqli_connect(
        $host,
        $username,
        $password,
        $database
    );

    if (!$conn) {
        throw new Exception("Database connection failed.");
    }

    mysqli_set_charset($conn, "utf8mb4");


    // ==========================================
    // 3. GET RENEWAL TYPE
    // ==========================================

    $type = $_GET['type'] ?? 'registration';

    if ($type !== 'registration') {
        http_response_code(400);

        throw new Exception(
            "Photo Bank renewal pricing is not configured yet."
        );
    }


    // ==========================================
    // 4. FETCH RENEWAL PRICING
    // ==========================================

    $sql = "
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
    ";

    $result = mysqli_query($conn, $sql);

    $row = mysqli_fetch_assoc($result);

    if (!$row) {
        throw new Exception("Renewal pricing not found.");
    }


    // ==========================================
    // 5. CALCULATE GST
    // ==========================================

    $renewalFee = (float)$row['renewal_fees'];

    $duration = (int)$row['renewal_duration'];

    $gstPercentage = (float)$row['renewal_gst_percentage'];

    $gstAmount = round(
        $renewalFee * $gstPercentage / 100,
        2
    );

    // Use configured total from database
    $totalAmount = (float)$row['renewal_total'];


    // ==========================================
    // 6. NEXT TERM LABEL
    // ==========================================

    $nextYear = (int)date('Y') + 1;

    $nextTerm = $nextYear . ' - ' . ($nextYear + 1);


    // ==========================================
    // 7. JSON RESPONSE
    // ==========================================

    echo json_encode([
        'success' => true,

        'data' => [

            'eligible' => true,

            'renewal_type' => $type,

            'renewal_fee' => $renewalFee,

            'duration_months' => $duration,

            'gst_percentage' => $gstPercentage,

            'gst_amount' => $gstAmount,

            'total_amount' => $totalAmount,

            'renewal_from' => $row['renewal_from'],

            'renewal_to' => $row['renewal_to'],

            'next_term' => $nextTerm
        ]
    ]);

} catch (Throwable $e) {

    error_log(
        "Early Renewal Quote Error: " . $e->getMessage()
    );

    if (http_response_code() < 400) {
        http_response_code(500);
    }

    echo json_encode([
        'success' => false,
        'message' => 'Unable to fetch renewal pricing.'
    ]);

} finally {

    if ($conn instanceof mysqli) {
        mysqli_close($conn);
    }

}

?>
