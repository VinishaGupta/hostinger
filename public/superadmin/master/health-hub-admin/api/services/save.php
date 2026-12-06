<?php

header("Content-Type: application/json; charset=utf-8");

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';

if ($origin === 'https://superadmin.livtara.in') {
    header("Access-Control-Allow-Origin: $origin");
    header("Access-Control-Allow-Credentials: true");
}

header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Accept, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    http_response_code(405);

    echo json_encode([
        "status" => "error",
        "message" => "Invalid request method."
    ]);

    exit;
}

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
   READ JSON
========================================================== */

$data = json_decode(
    file_get_contents("php://input"),
    true
);


if (!is_array($data)) {

    http_response_code(400);

    echo json_encode([
        "status" => "error",
        "message" => "Invalid JSON data."
    ]);

    exit;
}


/* ==========================================================
   SERVICES
========================================================== */

$services = $data["services"] ?? [];


if (!is_array($services)) {

    http_response_code(400);

    echo json_encode([
        "status" => "error",
        "message" => "Invalid services data."
    ]);

    exit;
}


/* ==========================================================
   SELECTED SERVICES
========================================================== */

$selectedServices = [];


foreach ($services as $service) {

    if (!is_array($service)) {
        continue;
    }


    $isSelected = (int)(
        $service["selected"]
        ?? $service["is_selected"]
        ?? 0
    );


    if ($isSelected !== 1) {
        continue;
    }


    $serviceName = trim(
        (string)(
            $service["service_name"]
            ?? $service["name"]
            ?? ""
        )
    );


    if ($serviceName === "") {
        continue;
    }


    $selectedServices[] = $serviceName;
}


/* ==========================================================
   CONVERT TO JSON
========================================================== */

$selectedServicesJson = json_encode(
    $selectedServices,
    JSON_UNESCAPED_UNICODE
);


if ($selectedServicesJson === false) {

    http_response_code(500);

    echo json_encode([
        "status" => "error",
        "message" => "Failed to prepare services data."
    ]);

    exit;
}


/* ==========================================================
   SAVE / UPDATE
========================================================== */

try {

    $stmt = $con->prepare(
        "INSERT INTO hospital_services
        (
            registration_number,
            selected_services
        )
        VALUES (?, ?)

        ON DUPLICATE KEY UPDATE
            selected_services = VALUES(selected_services)"
    );


    if (!$stmt) {

        throw new RuntimeException(
            $con->error
        );
    }


    $stmt->bind_param(
        "ss",
        $registrationNumber,
        $selectedServicesJson
    );


    if (!$stmt->execute()) {

        throw new RuntimeException(
            $stmt->error
        );
    }


    $stmt->close();


    echo json_encode([
        "status" => "success",
        "message" => "Services saved successfully.",
        "registration_number" => $registrationNumber,
        "selected_services" => $selectedServices
    ]);


} catch (Throwable $error) {

    error_log(
        "Services save API failed: "
        . $error->getMessage()
    );

    http_response_code(500);

    echo json_encode([
        "status" => "error",
        "message" => "Services could not be saved.",
        "debug" => $error->getMessage()
    ]);
}

?>