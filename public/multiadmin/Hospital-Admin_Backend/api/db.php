<?php

$isLocal = (
    $_SERVER['SERVER_NAME'] == 'localhost' ||
    $_SERVER['SERVER_NAME'] == '127.0.0.1'
);

if ($isLocal) {

    // ===========================
    // LOCAL XAMPP DATABASE
    // ===========================

    $host = "localhost";
    $user = "root";
    $pass = "";

    // Your local database name
    $db = "hospital_projectadmin";

} else {

    // ===========================
    // HOSTINGER LIVE DATABASE
    // ===========================

    $host = "localhost";
    $user = "u117643329_Hos_ProjAdmin";
    $pass = "Hos_ProjAdmin1";
    $db   = "u117643329_Hos_ProjAdmin";
}

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>