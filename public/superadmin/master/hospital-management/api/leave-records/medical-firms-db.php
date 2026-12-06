<?php
declare(strict_types=1);

mysqli_report(MYSQLI_REPORT_OFF);

$firmCon = mysqli_connect(
    "localhost",
    "u117643329_healthhubadmin",
    "Healthhubadmin@2026",
    "u117643329_healthhubadmin"
);

if (!$firmCon) {
    error_log("Medical firms DB connection failed: " . mysqli_connect_error());
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed.'
    ]);
    exit;
}

mysqli_set_charset($firmCon, "utf8mb4");