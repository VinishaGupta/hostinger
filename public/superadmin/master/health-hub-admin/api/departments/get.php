<?php

ini_set('display_errors', 0);
error_reporting(E_ALL);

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

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(200);
    exit;
}

session_start();


/* ==========================================================
   LOAD DATABASE CONNECTION
========================================================== */

if (file_exists("../db.php")) {

    require_once "../db.php";

} elseif (file_exists("../../db.php")) {

    require_once "../../db.php";

} else {

    http_response_code(500);

    echo json_encode([
        "success" => false,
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
        "message" => "Database connection failed."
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
    "
    SELECT registration_number
    FROM medical_firm_registrations
    WHERE email = ?
    LIMIT 1
    "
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


$stmt->bind_result(
    $registrationNumber
);


if (!$stmt->fetch()) {

    $stmt->close();

    echo json_encode([
        "success" => true,
        "registration_number" => null,
        "selected_departments" => []
    ]);

    exit;
}


$stmt->close();


$registrationNumber = trim(
    (string)$registrationNumber
);


if ($registrationNumber === "") {

    echo json_encode([
        "success" => true,
        "registration_number" => null,
        "selected_departments" => []
    ]);

    exit;
}


/* ==========================================================
   GET SAVED DEPARTMENT NAMES
========================================================== */

$selectedDepartments = [];
$departmentDescriptions = [];


$stmt = $con->prepare(
    "
   SELECT selected_departments, department_descriptions
FROM hospital_departments
WHERE registration_number = ?
LIMIT 1
    "
);


if (!$stmt) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" =>
            "Failed to prepare department query: " .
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
            "Failed to load saved departments: " .
            $stmt->error
    ]);

    $stmt->close();

    exit;
}


$stmt->bind_result(
    $selectedJson,
    $descriptionsJson
);


if ($stmt->fetch()) {

    // Fetch selected departments
    if (!empty($selectedJson)) {

        $decoded = json_decode(
            $selectedJson,
            true
        );

        if (is_array($decoded)) {

            $selectedDepartments = array_values(
                array_filter(
                    array_map(
                        function ($name) {
                            return trim((string)$name);
                        },
                        $decoded
                    ),
                    function ($name) {
                        return $name !== "";
                    }
                )
            );
        }
    }

    // Fetch department descriptions
    if (!empty($descriptionsJson)) {

        $decodedDescriptions = json_decode(
            $descriptionsJson,
            true
        );

        if (is_array($decodedDescriptions)) {

            $departmentDescriptions = $decodedDescriptions;

        }
    }
}



$stmt->close();


/* ==========================================================
   RESPONSE
========================================================== */

echo json_encode([

    "success" => true,

    "registration_number" =>
        $registrationNumber,

  "selected_departments" =>
    $selectedDepartments,

"department_descriptions" =>
    $departmentDescriptions

], JSON_UNESCAPED_UNICODE);


$con->close();

?>