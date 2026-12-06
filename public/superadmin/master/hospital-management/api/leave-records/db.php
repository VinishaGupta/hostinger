<?php
mysqli_report(MYSQLI_REPORT_OFF);

$db_host = "localhost";
$db_user = "u117643329_hos_management";
$db_pass = "HospitalManagement@2026";
$db_name = "u117643329_hos_management";

$con = mysqli_connect(
    $db_host,
    $db_user,
    $db_pass,
    $db_name
);

if (!$con) {
    error_log("Leave Record DB connection failed: " . mysqli_connect_error());
    http_response_code(500);
    exit("Database connection failed.");
}

mysqli_set_charset($con, "utf8mb4");
?>