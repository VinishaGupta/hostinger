<?php

header("Content-Type: application/json; charset=utf-8");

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
        "message" =>
            "Failed to prepare registration query: " .
            $con->error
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
        "message" =>
            "Failed to find registration number: " .
            $stmt->error
    ]);

    $stmt->close();

    exit;
}


$stmt->bind_result($registrationNumber);


if (!$stmt->fetch()) {

    echo json_encode([
        "success" => true,
        "selected_insurance_companies" => []
    ]);

    $stmt->close();

    exit;
}


$stmt->close();


$registrationNumber =
    trim((string)$registrationNumber);


/* ==========================================================
   GET SAVED INSURANCE COMPANIES
========================================================== */

$stmt = $con->prepare(
    "SELECT selected_insurance_companies
     FROM hospital_insurance_companies
     WHERE registration_number = ?
     LIMIT 1"
);


if (!$stmt) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" =>
            "Failed to prepare insurance query: " .
            $con->error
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
        "message" =>
            "Failed to load saved insurance companies: " .
            $stmt->error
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
        "selected_insurance_companies" => []
    ]);

    exit;
}


$stmt->close();


/* ==========================================================
   DECODE JSON
========================================================== */

$selectedInsuranceCompanies =
    json_decode(
        $selectedJson,
        true
    );


if (!is_array($selectedInsuranceCompanies)) {

    $selectedInsuranceCompanies = [];

}


/* ==========================================================
   RESPONSE
========================================================== */

echo json_encode([
    "success" => true,
    "registration_number" => $registrationNumber,
    "selected_insurance_companies" =>
        $selectedInsuranceCompanies
]);


$con->close();

?>