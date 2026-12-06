
<?php
header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: https://superadmin.livtara.in");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(200);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Invalid request method."
    ]);
    exit;
}

session_start();
require_once __DIR__ . "/../db.php";

if (empty($_SESSION["healthHubApprovedUser"])) {
    http_response_code(401);
    echo json_encode([
        "success" => false,
        "message" => "User is not logged in."
    ]);
    exit;
}

$user = $_SESSION["healthHubApprovedUser"];
$personalEmail = trim((string)($user["personal_email"] ?? ""));

if ($personalEmail === "") {
    echo json_encode([
        "success" => false,
        "message" => "Personal email not found in session."
    ]);
    exit;
}

// Find the hospital belonging to the logged-in account.
$stmt = $con->prepare(
    "SELECT registration_number
     FROM medical_firm_registrations
     WHERE email = ?
     LIMIT 1"
);
$stmt->bind_param("s", $personalEmail);
$stmt->execute();
$stmt->bind_result($registrationNumber);

if (!$stmt->fetch()) {
    $stmt->close();
    $con->close();

    echo json_encode([
        "success" => true,
        "registration_number" => null,
        "selected_medical_firm_types" => (object)[]
    ]);
    exit;
}

$stmt->close();

// Fetch all category selections from the hospital's single row.
$stmt = $con->prepare(
    "SELECT selected_medical_firm_types
     FROM medical_firm_types
     WHERE registration_number = ?
     LIMIT 1"
);
$stmt->bind_param("s", $registrationNumber);
$stmt->execute();
$stmt->bind_result($selectedJson);

$selections = [];

if ($stmt->fetch()) {
    $decoded = json_decode($selectedJson, true);

    if (is_array($decoded)) {
        $selections = $decoded;
    }
}

$stmt->close();
$con->close();

echo json_encode([
    "success" => true,
    "registration_number" => $registrationNumber,
    "selected_medical_firm_types" => (object)$selections
], JSON_UNESCAPED_UNICODE);
?>
