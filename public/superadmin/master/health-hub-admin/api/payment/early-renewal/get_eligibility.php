
<?php

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conn = null;

try {

    // =====================================
    // DATABASE CONNECTION
    // HOSPITAL PROJECT ADMIN
    // =====================================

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
        throw new Exception("Database connection failed.");
    }

    mysqli_set_charset($conn, "utf8mb4");


    // =====================================
    // FETCH RENEWAL DETAILS
    // =====================================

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
        throw new Exception("Renewal details not found.");
    }


    // =====================================
    // PREPARE RESPONSE
    // =====================================

    echo json_encode([

        'success' => true,

        'data' => [

            'eligible' => true,

            'next_term' =>
                $row['renewal_from'] . ' - ' .
                $row['renewal_to'],

            'registration' => [

                'eligible' => true,

                'expiry_date' => null

            ],

            'photo_bank' => [

                'eligible' => false,

                'expiry_date' => null

            ]

        ]

    ]);

} catch (Throwable $e) {

    error_log("Renewal Eligibility Error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Unable to fetch renewal details.'
    ]);

} finally {

    if ($conn instanceof mysqli) {
        mysqli_close($conn);
    }

}

?>
