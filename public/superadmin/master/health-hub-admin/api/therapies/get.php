<?php

header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: https://superadmin.livtara.in");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(200);
    exit;
}

session_start();

require_once "../db.php";


/* ==========================================================
   CHECK LOGIN
========================================================== */

if (empty($_SESSION["healthHubApprovedUser"])) {

    echo json_encode([
        "success" => false,
        "message" => "User is not logged in."
    ]);

    exit;
}


$user = $_SESSION["healthHubApprovedUser"];


/* ==========================================================
   GET USER EMAIL
========================================================== */

$personalEmail = trim(
    (string)($user["personal_email"] ?? "")
);


if ($personalEmail === "") {

    echo json_encode([
        "success" => false,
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
        "message" => "Failed to prepare registration query: " . $con->error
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
        "success" => false,
        "message" => "Failed to find registration number: " . $stmt->error
    ]);

    $stmt->close();
    exit;
}


$stmt->bind_result($registrationNumber);


if (!$stmt->fetch()) {

    echo json_encode([
        "success" => true,
        "selected_therapies" => []
    ]);

    $stmt->close();
    exit;
}


$stmt->close();


$registrationNumber = trim(
    (string)$registrationNumber
);


/* ==========================================================
   GET SAVED THERAPIES
========================================================== */

$stmt = $con->prepare(
    "SELECT selected_therapies
     FROM hospital_therapies
     WHERE registration_number = ?
     LIMIT 1"
);


if (!$stmt) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Failed to prepare therapy query: " . $con->error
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
        "message" => "Failed to load saved therapies: " . $stmt->error
    ]);

    $stmt->close();
    exit;
}


$stmt->bind_result($selectedJson);


if (!$stmt->fetch()) {

    $stmt->close();
    $con->close();

    echo json_encode([
        "success" => true,
        "registration_number" => $registrationNumber,
        "selected_therapies" => []
    ]);

    exit;
}


$stmt->close();


/* ==========================================================
   DECODE JSON
========================================================== */

$selectedTherapies = json_decode(
    $selectedJson,
    true
);


if (!is_array($selectedTherapies)) {

    $selectedTherapies = [];
}


/* ==========================================================
   RESPONSE
========================================================== */

echo json_encode([
    "success" => true,
    "registration_number" => $registrationNumber,
    "selected_therapies" => $selectedTherapies
]);


$con->close();

?>