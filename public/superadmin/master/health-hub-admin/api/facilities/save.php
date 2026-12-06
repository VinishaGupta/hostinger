<?php

header("Content-Type: application/json; charset=utf-8");

header(
    "Access-Control-Allow-Origin: https://superadmin.livtara.in"
);

header(
    "Access-Control-Allow-Methods: POST, OPTIONS"
);

header(
    "Access-Control-Allow-Headers: Content-Type"
);

header(
    "Access-Control-Allow-Credentials: true"
);


/* ==========================================================
   OPTIONS
========================================================== */

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(200);
    exit;
}


/* ==========================================================
   ONLY POST ALLOWED
========================================================== */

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


/* ==========================================================
   CHECK DATABASE CONNECTION
========================================================== */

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


$stmt->bind_result($registrationNumber);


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
   READ JSON REQUEST
========================================================== */

$rawInput = file_get_contents("php://input");

$data = json_decode(
    $rawInput,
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
   READ SELECTED FACILITIES
========================================================== */

/*
   Frontend sends:

   {
       "selected_facilities": [
           "ICU",
           "NICU",
           "Emergency"
       ]
   }
*/

$selectedFacilities =
    $data["selected_facilities"] ?? [];


if (!is_array($selectedFacilities)) {

    http_response_code(400);

    echo json_encode([
        "status" => "error",
        "message" => "Invalid selected facilities data."
    ]);

    exit;
}


/* ==========================================================
   CLEAN FACILITY NAMES
========================================================== */

$cleanFacilities = [];


foreach ($selectedFacilities as $facilityName) {

    $facilityName = trim(
        (string)$facilityName
    );


    if ($facilityName === "") {
        continue;
    }


    /*
       Normalize multiple spaces.
    */

    $facilityName = preg_replace(
        '/\s+/',
        ' ',
        $facilityName
    );


    $cleanFacilities[] = $facilityName;
}


/* ==========================================================
   REMOVE DUPLICATES
========================================================== */

$cleanFacilities = array_values(
    array_unique(
        $cleanFacilities
    )
);


/* ==========================================================
   CONVERT TO JSON
========================================================== */

$selectedFacilitiesJson = json_encode(
    $cleanFacilities,
    JSON_UNESCAPED_UNICODE
);


if ($selectedFacilitiesJson === false) {

    http_response_code(500);

    echo json_encode([
        "status" => "error",
        "message" => "Failed to prepare facilities data."
    ]);

    exit;
}


/* ==========================================================
   SAVE / UPDATE
========================================================== */

try {

    /*
       Check whether this hospital already has
       a facilities row.
    */

    $checkStmt = $con->prepare(
        "SELECT registration_number
         FROM hospital_facilities
         WHERE registration_number = ?
         LIMIT 1"
    );


    if (!$checkStmt) {

        throw new RuntimeException(
            "Failed to prepare check query: "
            . $con->error
        );
    }


    $checkStmt->bind_param(
        "s",
        $registrationNumber
    );


    if (!$checkStmt->execute()) {

        throw new RuntimeException(
            "Failed to check existing facility data: "
            . $checkStmt->error
        );
    }


    $checkStmt->store_result();

    $exists = ($checkStmt->num_rows > 0);

    $checkStmt->close();


    /* ======================================================
       UPDATE EXISTING ROW
    ====================================================== */

    if ($exists) {

        $updateStmt = $con->prepare(
            "UPDATE hospital_facilities
             SET selected_facilities = ?
             WHERE registration_number = ?"
        );


        if (!$updateStmt) {

            throw new RuntimeException(
                "Failed to prepare update query: "
                . $con->error
            );
        }


        $updateStmt->bind_param(
            "ss",
            $selectedFacilitiesJson,
            $registrationNumber
        );


        if (!$updateStmt->execute()) {

            throw new RuntimeException(
                "Failed to update facilities: "
                . $updateStmt->error
            );
        }


        $updateStmt->close();

        $action = "updated";


    } else {

        /* ==================================================
           INSERT NEW ROW
        ================================================== */

        $insertStmt = $con->prepare(
            "INSERT INTO hospital_facilities
            (
                registration_number,
                selected_facilities
            )
            VALUES (?, ?)"
        );


        if (!$insertStmt) {

            throw new RuntimeException(
                "Failed to prepare insert query: "
                . $con->error
            );
        }


        $insertStmt->bind_param(
            "ss",
            $registrationNumber,
            $selectedFacilitiesJson
        );


        if (!$insertStmt->execute()) {

            throw new RuntimeException(
                "Failed to insert facilities: "
                . $insertStmt->error
            );
        }


        $insertStmt->close();

        $action = "inserted";
    }


    /* ======================================================
       SUCCESS RESPONSE
    ====================================================== */

    echo json_encode([
        "status" => "success",
        "message" => "Facilities saved successfully.",
        "action" => $action,
        "registration_number" => $registrationNumber,
        "selected_facilities" => $cleanFacilities
    ], JSON_UNESCAPED_UNICODE);


} catch (Throwable $error) {

    error_log(
        "Facility save API failed: "
        . $error->getMessage()
    );


    http_response_code(500);

    echo json_encode([
        "status" => "error",
        "message" => "Facilities could not be saved.",
        "debug" => $error->getMessage()
    ]);
}

?>