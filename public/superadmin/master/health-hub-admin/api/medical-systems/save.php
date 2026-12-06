<?php
header("Content-Type: application/json; charset=utf-8");

session_start();

if (file_exists("../db.php")) {
    require_once "../db.php";
} elseif (file_exists("../../db.php")) {
    require_once "../../db.php";
} else {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Database connection file not found."]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Only POST request is allowed."
    ]);
    exit;
}

if (empty($_SESSION["healthHubApprovedUser"])) {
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

$stmt->bind_param("s", $personalEmail);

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
$registrationNumber = trim((string)$registrationNumber);

if ($registrationNumber === "") {
    echo json_encode([
        "success" => false,
        "message" => "Registration number is empty."
    ]);
    exit;
}

$selectedJson = $_POST["selected"] ?? "[]";
$selected = json_decode($selectedJson, true);

if (!is_array($selected)) {
    $selected = [];
}

$cleanSystems = [];
foreach ($selected as $system) {
    $system = trim((string)$system);
    if ($system !== "") {
        $cleanSystems[] = $system;
    }
}
$cleanSystems = array_values(array_unique($cleanSystems));

$systemsJson = json_encode($cleanSystems, JSON_UNESCAPED_UNICODE);

if ($systemsJson === false) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Failed to convert medical systems to JSON."
    ]);
    exit;
}

$stmt = $con->prepare(
    "INSERT INTO hospital_medical_systems (
        registration_number,
        selected_medical_systems
    ) VALUES (?, ?)
    ON DUPLICATE KEY UPDATE
        selected_medical_systems = VALUES(selected_medical_systems)"
);

if (!$stmt) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Failed to prepare save query: " . $con->error
    ]);
    exit;
}

$stmt->bind_param("ss", $registrationNumber, $systemsJson);

if (!$stmt->execute()) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Failed to save medical systems: " . $stmt->error
    ]);
    $stmt->close();
    exit;
}

$stmt->close();
$con->close();

echo json_encode([
    "success" => true,
    "message" => "Medical systems saved successfully.",
    "registration_number" => $registrationNumber,
    "selected_medical_systems" => $cleanSystems
]);
?>