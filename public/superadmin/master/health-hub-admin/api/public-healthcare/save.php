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

if (file_exists("../db.php")) {
    require_once "../db.php";
} elseif (file_exists("../../db.php")) {
    require_once "../../db.php";
}

if (!isset($con) && isset($conn)) {
    $con = $conn;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Only POST request allowed."]);
    exit;
}

/* ==========================================================
   GET REGISTRATION NUMBER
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

/* ==========================================================
   EXTRACT SELECTED VALUE (CHECKS ALL SOURCES)
========================================================== */
$selectedValue = "";

// 1. Check $_POST first (FormData)
if (!empty($_POST['name'])) {
    $selectedValue = trim((string)$_POST['name']);
} elseif (!empty($_POST['selected'])) {
    $rawVal = $_POST['selected'];
    if (is_array($rawVal)) {
        $selectedValue = trim((string)($rawVal[0] ?? ""));
    } else {
        $decoded = json_decode($rawVal, true);
        if (is_array($decoded)) {
            $selectedValue = trim((string)($decoded[0] ?? ""));
        } else {
            $selectedValue = trim((string)$rawVal);
        }
    }
}

// 2. Fallback to raw php://input (JSON fetch)
if ($selectedValue === "") {
    $rawBody = file_get_contents("php://input");
    $jsonData = json_decode($rawBody, true);

    if (is_array($jsonData)) {
        if (!empty($jsonData['name'])) {
            $selectedValue = trim((string)$jsonData['name']);
        } elseif (!empty($jsonData['selected'])) {
            if (is_array($jsonData['selected'])) {
                $selectedValue = trim((string)($jsonData['selected'][0] ?? ""));
            } else {
                $selectedValue = trim((string)$jsonData['selected']);
            }
        }
    }
}

/* ==========================================================
   SAVE DIRECT STRING
========================================================== */
$stmt = $con->prepare(
    "INSERT INTO public_healthcare (registration_number, selected)
     VALUES (?, ?)
     ON DUPLICATE KEY UPDATE
         selected = VALUES(selected)"
);

if (!$stmt) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Prepare failed: " . $con->error]);
    exit;
}

$stmt->bind_param("ss", $registrationNumber, $selectedValue);

if (!$stmt->execute()) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Execute failed: " . $stmt->error]);
    $stmt->close();
    exit;
}

$stmt->close();
$con->close();

echo json_encode([
    "success" => true,
    "message" => "Public Healthcare saved successfully.",
    "registration_number" => $registrationNumber,
    "selected" => $selectedValue
]);
?>