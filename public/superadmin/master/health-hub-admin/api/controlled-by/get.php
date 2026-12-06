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

$selected = "";

if ($registrationNumber !== "") {
    $stmt = $con->prepare("SELECT selected FROM hospital_controlled_by WHERE registration_number = ? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param("s", $registrationNumber);
        if ($stmt->execute()) {
            $stmt->bind_result($val);
            if ($stmt->fetch()) {
                $selected = trim((string)$val);
            }
        }
        $stmt->close();
    }
}

$con->close();

echo json_encode([
    "success" => true,
    "registration_number" => $registrationNumber,
    "selected" => $selected
]);
?>