
<?php

header("Content-Type: application/json; charset=UTF-8");

session_start();

require_once __DIR__ . "/../../../api/active-session.php";
require_once "../db.php";

$conn = $GLOBALS['con'] ?? null;

if (!$conn) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Database connection is unavailable."
    ]);
    exit;
}

/* ==========================================================
   VERIFY LOGIN SESSION
========================================================== */

$user = $_SESSION['healthHubApprovedUser'] ?? null;
$loginInstanceId = (string)($_SESSION['healthHubLoginInstanceId'] ?? '');

if (
    !is_array($user) ||
    $loginInstanceId === '' ||
    !hasActiveSession(
        (string)($user['username'] ?? ''),
        session_id(),
        $loginInstanceId
    )
) {
    http_response_code(401);
    echo json_encode([
        "success" => false,
        "message" => "Please log in to access hospital language settings."
    ]);
    exit;
}

/* ==========================================================
   GET HOSPITAL REGISTRATION NUMBER FROM DATABASE
========================================================== */

$email = trim((string)($user['personal_email'] ?? ''));

if ($email === '') {
    http_response_code(401);
    echo json_encode([
        "success" => false,
        "message" => "The logged-in account has no registered email address."
    ]);
    exit;
}

$registration = $conn->prepare(
    "SELECT registration_number
     FROM medical_firm_registrations
     WHERE email = ?
       AND registration_number IS NOT NULL
       AND registration_number <> ''
     ORDER BY id DESC
     LIMIT 1"
);

if (!$registration) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Unable to prepare hospital lookup."
    ]);
    exit;
}

$registration->bind_param("s", $email);
$registration->execute();

$regData = $registration->get_result()->fetch_assoc();
$registration->close();

$registrationNumber = trim(
    (string)($regData['registration_number'] ?? '')
);

if ($registrationNumber === '') {
    http_response_code(404);
    echo json_encode([
        "success" => false,
        "message" => "No registration number was found for this account."
    ]);
    exit;
}

/* ==========================================================
   GET EXISTING LANGUAGE NAMES
========================================================== */

if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    $statement = $conn->prepare(
        "SELECT registration_number, english_name, hindi_name, regional_name
         FROM hospital_language
         WHERE registration_number = ?
         LIMIT 1"
    );

    if (!$statement) {
        http_response_code(500);
        echo json_encode([
            "success" => false,
            "message" => "Unable to prepare language lookup."
        ]);
        exit;
    }

    $statement->bind_param("s", $registrationNumber);
    $statement->execute();

    $row = $statement->get_result()->fetch_assoc();
    $statement->close();

    echo json_encode([
        "success" => true,
        "data" => $row ?: [
            "registration_number" => $registrationNumber,
            "english_name" => "",
            "hindi_name" => "",
            "regional_name" => ""
        ]
    ]);

    $conn->close();
    exit;
}

/* ==========================================================
   ALLOW ONLY POST FOR SAVING
========================================================== */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Only GET and POST are supported."
    ]);
    exit;
}

/* ==========================================================
   READ REQUEST DATA
========================================================== */

$body = file_get_contents("php://input");
$request = json_decode($body, true);

if (!is_array($request)) {
    $request = $_POST;
}

$englishName = trim((string)($request['english_name'] ?? ''));
$hindiName = trim((string)($request['hindi_name'] ?? ''));
$regionalName = trim((string)($request['regional_name'] ?? ''));

if (
    $englishName === '' ||
    $hindiName === '' ||
    $regionalName === ''
) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "All hospital language names are required."
    ]);
    exit;
}

/* ==========================================================
   INSERT OR UPDATE BY REGISTRATION NUMBER
========================================================== */

$statement = $conn->prepare(
    "INSERT INTO hospital_language
        (registration_number, english_name, hindi_name, regional_name)
     VALUES (?, ?, ?, ?)
     ON DUPLICATE KEY UPDATE
        english_name = VALUES(english_name),
        hindi_name = VALUES(hindi_name),
        regional_name = VALUES(regional_name)"
);

if (!$statement) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Unable to prepare language save: " . $conn->error
    ]);
    exit;
}

$statement->bind_param(
    "ssss",
    $registrationNumber,
    $englishName,
    $hindiName,
    $regionalName
);

if (!$statement->execute()) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Unable to save hospital language names: " . $statement->error
    ]);

    $statement->close();
    $conn->close();
    exit;
}

echo json_encode([
    "success" => true,
    "message" => "Hospital language names saved successfully.",
    "registration_number" => $registrationNumber
]);

$statement->close();
$conn->close();
?>
