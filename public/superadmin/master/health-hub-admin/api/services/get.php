<?php

header("Content-Type: application/json; charset=utf-8");

header(
    "Access-Control-Allow-Origin: https://superadmin.livtara.in"
);

header(
    "Access-Control-Allow-Methods: GET, OPTIONS"
);

header(
    "Access-Control-Allow-Headers: Content-Type"
);


/* ==========================================================
   OPTIONS
========================================================== */

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}


/* ==========================================================
   ONLY GET
========================================================== */

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {

    http_response_code(405);

    echo json_encode([
        "status" => "error",
        "message" => "Invalid request method."
    ]);

    exit;
}


/* ==========================================================
   DATABASE
========================================================== */

if (file_exists("../db.php")) {

    require_once "../db.php";

} elseif (file_exists("../../db.php")) {

    require_once "../../db.php";

} else {

    http_response_code(500);

    echo json_encode([
        "status" => "error",
        "message" => "db.php file not found."
    ]);

    exit;
}


if (!isset($con) || !$con) {

    http_response_code(500);

    echo json_encode([
        "status" => "error",
        "message" => "Database connection failed."
    ]);

    exit;
}


/* ==========================================================
   SESSION
========================================================== */

session_start();

if (empty($_SESSION["healthHubApprovedUser"])) {

    http_response_code(401);

    echo json_encode([
        "status" => "error",
        "message" => "User is not logged in."
    ]);

    exit;
}


$user = $_SESSION["healthHubApprovedUser"];

$personalEmail = trim(
    (string)($user["personal_email"] ?? "")
);


if ($personalEmail === "") {

    http_response_code(400);

    echo json_encode([
        "status" => "error",
        "message" => "Personal email not found in session."
    ]);

    exit;
}


/* ==========================================================
   GET REGISTRATION NUMBER
========================================================== */

$stmt = $con->prepare(
    "SELECT registration_number
     FROM medical_firm_registrations
     WHERE email = ?
     LIMIT 1"
);


if (!$stmt) {

    http_response_code(500);

    echo json_encode([
        "status" => "error",
        "message" => "Failed to prepare registration query: "
                     . $con->error
    ]);

    exit;
}


$stmt->bind_param(
    "s",
    $personalEmail
);


if (!$stmt->execute()) {

    http_response_code(500);

    echo json_encode([
        "status" => "error",
        "message" => "Failed to find registration number: "
                     . $stmt->error
    ]);

    $stmt->close();

    exit;
}


$stmt->bind_result(
    $registrationNumber
);


if (!$stmt->fetch()) {

    http_response_code(404);

    echo json_encode([
        "status" => "error",
        "message" => "No registration number found."
    ]);

    $stmt->close();

    exit;
}


$stmt->close();


$registrationNumber = trim(
    (string)$registrationNumber
);


if ($registrationNumber === "") {

    http_response_code(400);

    echo json_encode([
        "status" => "error",
        "message" => "Registration number is empty."
    ]);

    exit;
}


/* ==========================================================
   GET SERVICES
========================================================== */

$stmt = $con->prepare(
    "SELECT selected_services
     FROM hospital_services
     WHERE registration_number = ?
     LIMIT 1"
);


if (!$stmt) {

    http_response_code(500);

    echo json_encode([
        "status" => "error",
        "message" => "Failed to prepare services query: "
                     . $con->error
    ]);

    exit;
}


$stmt->bind_param(
    "s",
    $registrationNumber
);


if (!$stmt->execute()) {

    http_response_code(500);

    echo json_encode([
        "status" => "error",
        "message" => "Failed to fetch services: "
                     . $stmt->error
    ]);

    $stmt->close();

    exit;
}


$stmt->bind_result(
    $selectedServicesJson
);


if (!$stmt->fetch()) {

    $stmt->close();

    echo json_encode([
        "status" => "success",
        "registration_number" => $registrationNumber,
        "data" => []
    ]);

    exit;
}


$stmt->close();


/* ==========================================================
   DECODE JSON
========================================================== */

$selectedServices = json_decode(
    $selectedServicesJson,
    true
);


if (!is_array($selectedServices)) {
    $selectedServices = [];
}


/* ==========================================================
   RESPONSE
========================================================== */

echo json_encode([
    "status" => "success",
    "registration_number" => $registrationNumber,
    "data" => $selectedServices
], JSON_UNESCAPED_UNICODE);


mysqli_close($con);

?>