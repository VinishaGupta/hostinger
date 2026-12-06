<?php

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {

    // ======================================
    // 1. SESSION CHECK
    // ======================================

    if (empty($_SESSION['healthHubApprovedUser']['personal_email'])) {
        http_response_code(401);

        throw new Exception("Please login again.");
    }


    // ======================================
    // 2. DATABASE CONNECTION
    // HOSPITAL PROJECT ADMIN
    // ======================================

    $host = "localhost";

    // Copy these credentials from your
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


    // ======================================
    // 3. FETCH PHOTO PRICE FROM TABLE
    // ======================================

    $sql = "SELECT
                photo_purchasing,
                gst_percentage,
                charged_photo_duration
            FROM photo_bank
            WHERE id = 1
            LIMIT 1";

    $result = mysqli_query($conn, $sql);

    if (!$result) {
        throw new Exception("Unable to fetch photo pricing.");
    }

    $row = mysqli_fetch_assoc($result);

    if (!$row) {
        throw new Exception("Photo pricing not found.");
    }


    // ======================================
    // 4. CALCULATE QUOTE
    // ======================================

    $quantity = isset($_GET['photo_count'])
        ? max(1, (int)$_GET['photo_count'])
        : 1;

    $pricePerPhoto = (float)$row['photo_purchasing'];

    $gstPercentage = (float)$row['gst_percentage'];

    $baseAmount = $pricePerPhoto * $quantity;

    $gstAmount = round(
        $baseAmount * $gstPercentage / 100,
        2
    );

    $totalAmount = round(
        $baseAmount + $gstAmount,
        2
    );

    preg_match(
        '/\d+/',
        (string)$row['charged_photo_duration'],
        $duration
    );

    $durationMonths = (int)($duration[0] ?? 0);


    // ======================================
    // 5. SEND RESPONSE
    // ======================================

    echo json_encode([
        'success' => true,

        'data' => [

            'price_per_photo' => $pricePerPhoto,

            'available_photos' => null,

            'photo_count' => $quantity,

            'base_amount' => round($baseAmount, 2),

            'gst_amount' => $gstAmount,

            'duration_months' => $durationMonths,

            'total_amount' => $totalAmount

        ]
    ]);

    mysqli_close($conn);

} catch (Throwable $e) {

    error_log("Photo Bank API: " . $e->getMessage());

    http_response_code(
        http_response_code() >= 400
            ? http_response_code()
            : 500
    );

    echo json_encode([
        'success' => false,
        'message' => 'Unable to fetch Photo Bank price.'
    ]);
}

?>
