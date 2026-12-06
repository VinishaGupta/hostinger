
<?php

/*
|--------------------------------------------------------------------------
| MULTIDIGI DATABASE CONNECTION
|--------------------------------------------------------------------------
| Database: u117643329_multidigibooks
| Purpose: DigiBalance wallet deduction and updation
| Connection variable: $multiDigiConn
|--------------------------------------------------------------------------
*/

mysqli_report(MYSQLI_REPORT_OFF);

$multiDigiHost = "localhost";
$multiDigiUser = "u117643329_multidigibooks";
$multiDigiPass = "Multi#@123!";
$multiDigiDatabase = "u117643329_multidigibooks";

$multiDigiConn = new mysqli(
    $multiDigiHost,
    $multiDigiUser,
    $multiDigiPass,
    $multiDigiDatabase
);

if ($multiDigiConn->connect_error) {
    error_log("MultiDigi DB Error: " . $multiDigiConn->connect_error);
    die("DigiBalance database connection failed.");
}

$multiDigiConn->set_charset("utf8mb4");

?>
