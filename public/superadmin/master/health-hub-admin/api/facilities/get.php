<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: https://superadmin.livtara.in");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Credentials: true");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(200);
    exit;
}

session_start();

/* ==========================================================
   DATABASE CONNECTION
========================================================== */

if (file_exists("../db.php")) {
    require_once "../db.php";
} elseif (file_exists("../../db.php")) {
    require_once "../../db.php";
} else {
    http_response_code(500);

    echo json_encode([
        "success" => false,
        "status" => "error",
        "message" => "Database connection file not found."
    ]);

    exit;
}

/* ==========================================================
   CHECK DATABASE CONNECTION
========================================================== */

if (!isset($con) || !$con) {
    http_response_code(500);

    echo json_encode([
        "success" => false,
        "status" => "error",
        "message" => "Database connection failed."
    ]);

    exit;
}

/* ==========================================================
   CHECK LOGIN
========================================================== */

if (empty($_SESSION["healthHubApprovedUser"])) {

    http_response_code(401);

    echo json_encode([
        "success" => false,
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
        "success" => false,
        "status" => "error",
        "message" => "Personal email not found in session."
    ]);

    exit;
}

/* ==========================================================
   FIND REGISTRATION NUMBER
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
        "success" => false,
        "status" => "error",
        "message" => "Failed to prepare registration query.",
        "debug" => $con->error
    ]);

    exit;
}

$stmt->bind_param("s", $personalEmail);

if (!$stmt->execute()) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "status" => "error",
        "message" => "Failed to find registration number.",
        "debug" => $stmt->error
    ]);

    $stmt->close();
    exit;
}

$stmt->bind_result($registrationNumber);

if (!$stmt->fetch()) {

    $stmt->close();

    echo json_encode([
        "success" => true,
        "status" => "success",
        "registration_number" => "",
        "selected_facilities" => []
    ]);

    exit;
}

$stmt->close();

$registrationNumber = trim(
    (string)$registrationNumber
);

/* ==========================================================
   GET SAVED FACILITIES
========================================================== */

$stmt = $con->prepare(
    "SELECT selected_facilities
     FROM hospital_facilities
     WHERE registration_number = ?
     LIMIT 1"
);

if (!$stmt) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "status" => "error",
        "message" => "Failed to prepare facilities query.",
        "debug" => $con->error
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
        "success" => false,
        "status" => "error",
        "message" => "Failed to load saved facilities.",
        "debug" => $stmt->error
    ]);

    $stmt->close();
    exit;
}

$stmt->bind_result($selectedJson);

if (!$stmt->fetch()) {

    $stmt->close();

    echo json_encode([
        "success" => true,
        "status" => "success",
        "registration_number" => $registrationNumber,
        "selected_facilities" => []
    ]);

    $con->close();
    exit;
}

$stmt->close();

/* ==========================================================
   DECODE SAVED JSON
========================================================== */

$selectedFacilities = json_decode(
    $selectedJson,
    true
);

if (!is_array($selectedFacilities)) {
    $selectedFacilities = [];
}

/* ==========================================================
   NORMALIZE SAVED NAMES
========================================================== */

$cleanSelectedFacilities = [];

foreach ($selectedFacilities as $facilityName) {

    $facilityName = trim(
        preg_replace(
            '/\s+/',
            ' ',
            (string)$facilityName
        )
    );

    if ($facilityName !== "") {

        $cleanSelectedFacilities[] =
            $facilityName;
    }
}

/* ==========================================================
   REMOVE DUPLICATES
========================================================== */

$cleanSelectedFacilities =
    array_values(
        array_unique(
            $cleanSelectedFacilities
        )
    );

/* ==========================================================
   RESPONSE
========================================================== */

echo json_encode([
    "success" => true,
    "status" => "success",
    "message" => "Facilities loaded successfully.",
    "registration_number" => $registrationNumber,
    "selected_facilities" => $cleanSelectedFacilities
], JSON_UNESCAPED_UNICODE);

$con->close();

exit;
?>