
<?php

$httpHost = $_SERVER['HTTP_HOST'] ?? '';

if (
    $httpHost === 'localhost' ||
    $httpHost === '127.0.0.1' ||
    strpos($httpHost, 'localhost:') === 0
) {
    // LOCAL
    $host = "localhost";
    $user = "root";
    $password = "";
    $database = "u117643329_healthhubadmin";
} else {
    // LIVE - HOSTINGER
    $host = "localhost";
    $user = "u117643329_healthhubadmin";
    $password = "Healthhubadmin@2026";
    $database = "u117643329_healthhubadmin";
}

mysqli_report(MYSQLI_REPORT_OFF);

$con = mysqli_connect(
    $host,
    $user,
    $password,
    $database
);

if (!$con) {
    error_log("Health Hub Admin DB connection failed: " . mysqli_connect_error());
    http_response_code(500);
    exit("Database connection failed.");
}

mysqli_set_charset($con, "utf8mb4");
