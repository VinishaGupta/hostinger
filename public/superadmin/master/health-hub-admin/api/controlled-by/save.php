<?php

header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: https://superadmin.livtara.in");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(200);
    exit;
}

session_start();

$paths = [
    __DIR__ . "/../db.php",
    __DIR__ . "/../../db.php",
    __DIR__ . "/../../../db.php"
];

foreach ($paths as $path) {
    if (file_exists($path)) {
        require_once $path;
        break;
    }
}

if (!isset($con) && isset($conn)) {
    $con = $conn;
}

if (!isset($con) || $con->connect_error) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Database connection failed."]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Only POST request allowed."]);
    exit;
}

/* ==========================================================
   1. GET REGISTRATION NUMBER
========================================================== */
$registrationNumber = "";
$personalEmail = trim((string)(
    $_SESSION["healthHubApprovedUser"]["personal_email"] ?? 
    $_SESSION["user"]["personal_email"] ?? 
    $_SESSION["email"] ?? 
    ""
));

if ($personalEmail !== "") {
    $stmt = $con->prepare("SELECT registration_number FROM medical_firm_registrations WHERE email = ? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param("s", $personalEmail);
        if ($stmt->execute()) {
            $stmt->bind_result($reg);
            if ($stmt->fetch()) {
                $registrationNumber = trim((string)$reg);
            }
        }
        $stmt->close();
    }
}

if ($registrationNumber === "") {
    $res = $con->query("SELECT registration_number FROM medical_firm_registrations ORDER BY id DESC LIMIT 1");
    if ($res && $row = $res->fetch_assoc()) {
        $registrationNumber = trim((string)$row["registration_number"]);
    }
}

if ($registrationNumber === "") {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Registration number is missing."]);
    exit;
}

/* ==========================================================
   2. EXTRACT SINGLE STRING VALUE
========================================================== */
$selectedValue = trim((string)($_POST["selected"] ?? $_POST["name"] ?? ""));

if ($selectedValue === "") {
    $raw = file_get_contents("php://input");
    $data = json_decode($raw, true);
    if (is_array($data)) {
        $selectedValue = trim((string)($data["selected"] ?? $data["name"] ?? ""));
    }
}

/* ==========================================================
   3. SAVE SINGLE STRING INTO hospital_controlled_by
========================================================== */
$stmt = $con->prepare(
    "INSERT INTO hospital_controlled_by (registration_number, selected)
     VALUES (?, ?)
     ON DUPLICATE KEY UPDATE
         selected = VALUES(selected)"
);

if (!$stmt) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Prepare error: " . $con->error]);
    exit;
}

$stmt->bind_param("ss", $registrationNumber, $selectedValue);

if (!$stmt->execute()) {
    $err = $stmt->error;
    $stmt->close();
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Execute error: " . $err]);
    exit;
}

$stmt->close();
$con->close();

echo json_encode([
    "success" => true,
    "message" => "Controlled By saved successfully.",
    "registration_number" => $registrationNumber,
    "selected" => $selectedValue
]);
?>