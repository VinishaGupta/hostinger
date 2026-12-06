<?php
declare(strict_types=1);

mysqli_report(MYSQLI_REPORT_OFF);

/*
 * Separate connection for doctor_weekly_timings.
 * Keep this as $scheduleCon because api/db.php uses $con
 * for the medical_firm_registrations database.
 */
$db_host = "localhost";
$db_user = "u117643329_hos_management";
$db_pass = "HospitalManagement@2026";
$db_name = "u117643329_hos_management";

$scheduleCon = mysqli_connect(
    $db_host,
    $db_user,
    $db_pass,
    $db_name
);

if (!$scheduleCon) {
    error_log("Weekly Timings DB connection failed: " . mysqli_connect_error());
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        "success" => false,
        "message" => "Unable to connect to the weekly-timings database."
    ]);
    exit;
}

mysqli_set_charset($scheduleCon, "utf8mb4");
