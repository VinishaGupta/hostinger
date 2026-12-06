<?php

header("Content-Type: application/json; charset=utf-8");

session_start();

require_once "../db.php";


/* ==========================================================
   ONLY POST ALLOWED
========================================================== */

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Only POST request is allowed."
    ]);

    exit;
}


/* ==========================================================
   CHECK LOGIN SESSION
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
   GET LOGGED-IN USER EMAIL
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
   USING USER EMAIL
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
        "success" => false,
        "message" => "No registration number found for email: " . $personalEmail
    ]);

    $stmt->close();
    exit;
}


$stmt->close();


$registrationNumber = trim(
    (string)$registrationNumber
);


if ($registrationNumber === "") {

    echo json_encode([
        "success" => false,
        "message" => "Registration number is empty."
    ]);

    exit;
}


/* ==========================================================
   GET SELECTED THERAPIES
========================================================== */

$selectedJson = $_POST["selected"] ?? "[]";


$selected = json_decode(
    $selectedJson,
    true
);


if (!is_array($selected)) {

    $selected = [];
}


/* ==========================================================
   CLEAN THERAPY NAMES
========================================================== */

$cleanTherapies = [];


foreach ($selected as $therapy) {

    $therapy = trim(
        (string)$therapy
    );

    if ($therapy !== "") {

        $cleanTherapies[] = $therapy;
    }
}


/* Remove duplicates */

$cleanTherapies = array_values(
    array_unique($cleanTherapies)
);


/* ==========================================================
   CONVERT ARRAY TO JSON
========================================================== */

$therapiesJson = json_encode(
    $cleanTherapies,
    JSON_UNESCAPED_UNICODE
);


if ($therapiesJson === false) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Failed to convert therapies to JSON."
    ]);

    exit;
}


/* ==========================================================
   SAVE ONE ROW PER HOSPITAL
========================================================== */

$stmt = $con->prepare(
    "INSERT INTO hospital_therapies
    (
        registration_number,
        selected_therapies
    )
    VALUES (?, ?)
    ON DUPLICATE KEY UPDATE
        selected_therapies = VALUES(selected_therapies)"
);


if (!$stmt) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Failed to prepare save query: " . $con->error
    ]);

    exit;
}


$stmt->bind_param(
    "ss",
    $registrationNumber,
    $therapiesJson
);


if (!$stmt->execute()) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Failed to save therapies: " . $stmt->error
    ]);

    $stmt->close();
    exit;
}


$stmt->close();


/* ==========================================================
   SUCCESS
========================================================== */

echo json_encode([
    "success" => true,
    "message" => "Therapies saved successfully.",
    "registration_number" => $registrationNumber,
    "selected_therapies" => $cleanTherapies
]);


$con->close();

?>