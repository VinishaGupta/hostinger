<?php

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

// ==========================================
// SESSION VALIDATION
// ==========================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['healthHubApprovedUser']['personal_email'])) {
    http_response_code(401);

    echo json_encode([
        'success' => false,
        'message' => 'Please log in again.'
    ]);
    exit;
}


// ==========================================
// DATABASE CONNECTION
// HOSPITAL PROJECT ADMIN
// ==========================================

$host = "localhost";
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
    error_log("Photo Bank DB connection failed: " . mysqli_connect_error());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed.'
    ]);
    exit;
}

mysqli_set_charset($conn, "utf8mb4");


// ==========================================
// FETCH REGISTRATION PRICING
// ==========================================

try {

    $sql = "SELECT
                registration_fees,
                registration_duration,
                registration_gst_percentage,
                registration_total,
                registration_from,
                registration_to
            FROM photo_bank
            WHERE id = 1
            LIMIT 1";

    $result = mysqli_query($conn, $sql);

    if (!$result) {
        throw new Exception("Unable to fetch registration pricing.");
    }

    $row = mysqli_fetch_assoc($result);

    if (!$row) {
        throw new Exception("Registration pricing not found.");
    }


    // ======================================
    // CALCULATE PAYMENT DETAILS
    // ======================================

    $registrationFee = (float)$row['registration_fees'];

    $duration = (int)$row['registration_duration'];

    $gstPercentage = (float)$row['registration_gst_percentage'];

    $gstAmount = round(
        $registrationFee * $gstPercentage / 100,
        2
    );

    $totalAmount = (float)$row['registration_total'];


    // ======================================
    // API RESPONSE
    // ======================================

    echo json_encode([
        'success' => true,

        'data' => [

            'registration_year' => date('Y'),

            'registration_fee' => $registrationFee,

            'duration_months' => $duration,

            'gst_percentage' => $gstPercentage,

            'gst_amount' => $gstAmount,

            'total_amount' => $totalAmount,

            'registration_from' => $row['registration_from'],

            'registration_to' => $row['registration_to'],

            'status' => 'Due'
        ]
    ]);

} catch (Throwable $e) {

    error_log("Registration Quote Error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Unable to load registration payment details.'
    ]);

} finally {

    mysqli_close($conn);

}

?>
