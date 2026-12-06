<?php
/*
|--------------------------------------------------------------------------
| HOSPITAL USER DATABASE CONNECTION
|--------------------------------------------------------------------------
| Database: u117643329_Hosp_user
| Hostinger database connection
|
| Include this file where the OPD transaction-history database is needed.
| Connection variable: $hospitalUserConn
|--------------------------------------------------------------------------
*/

mysqli_report(MYSQLI_REPORT_OFF);

$hospitalUserHost = "localhost";
$hospitalUserName = "u117643329_Hosp_user";
$hospitalUserPass = "Hosp_user@2026";
$hospitalUserDatabase = "u117643329_Hosp_user";

$hospitalUserConn = new mysqli(
    $hospitalUserHost,
    $hospitalUserName,
    $hospitalUserPass,
    $hospitalUserDatabase
);

if ($hospitalUserConn->connect_error) {
    error_log(
        "Hospital User database connection failed: " .
        $hospitalUserConn->connect_error
    );
    die("Hospital User database connection failed. Please try again later.");
}

if (!$hospitalUserConn->set_charset("utf8mb4")) {
    error_log(
        "Hospital User database charset setup failed: " .
        $hospitalUserConn->error
    );
}
?>
