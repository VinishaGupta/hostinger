
<?php

mysqli_report(MYSQLI_REPORT_OFF);

$specialCon = mysqli_connect(
    "localhost",
    "u117643329_hos_management",
    "HospitalManagement@2026",
    "u117643329_hos_management"
);

if (!$specialCon) {
    error_log(
        "Special Occurrence DB connection failed: " .
        mysqli_connect_error()
    );

    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');

    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed.'
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

mysqli_set_charset($specialCon, "utf8mb4");
