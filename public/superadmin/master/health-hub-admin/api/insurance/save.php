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
        "success" => false,
        "message" =>
            "No registration number found for email: " .
            $personalEmail
    ]);

    $stmt->close();

    exit;
}


$stmt->close();


$registrationNumber =
    trim((string)$registrationNumber);


if ($registrationNumber === "") {

    echo json_encode([
        "success" => false,
        "message" => "Registration number is empty."
    ]);

    exit;
}


/* ==========================================================
   READ SELECTED INSURANCE COMPANIES
========================================================== */

$selectedJson =
    $_POST["selected"] ?? "[]";


$selected =
    json_decode(
        $selectedJson,
        true
    );


if (!is_array($selected)) {

    $selected = [];

}


/* ==========================================================
   CLEAN COMPANY NAMES
========================================================== */

$cleanCompanies = [];


foreach ($selected as $company) {

    $company =
        trim((string)$company);

    if ($company !== "") {

        $cleanCompanies[] =
            $company;

    }

}


$cleanCompanies =
    array_values(
        array_unique($cleanCompanies)
    );


/* ==========================================================
   CONVERT TO JSON
========================================================== */

$companiesJson =
    json_encode(
        $cleanCompanies,
        JSON_UNESCAPED_UNICODE
    );


if ($companiesJson === false) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" =>
            "Failed to convert insurance companies to JSON."
    ]);

    exit;
}


/* ==========================================================
   INSERT / UPDATE
========================================================== */

$stmt = $con->prepare(
    "INSERT INTO hospital_insurance_companies
    (
        registration_number,
        selected_insurance_companies
    )
    VALUES (?, ?)

    ON DUPLICATE KEY UPDATE

        selected_insurance_companies =
            VALUES(selected_insurance_companies)"
);


if (!$stmt) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" =>
            "Failed to prepare save query: " .
            $con->error
    ]);

    exit;
}


$stmt->bind_param(
    "ss",
    $registrationNumber,
    $companiesJson
);


if (!$stmt->execute()) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" =>
            "Failed to save insurance companies: " .
            $stmt->error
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
    "message" =>
        "Insurance companies saved successfully.",
    "registration_number" =>
        $registrationNumber,
    "selected_insurance_companies" =>
        $cleanCompanies
]);


$con->close();

?>