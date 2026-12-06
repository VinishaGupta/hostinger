
<?php

header("Content-Type: application/json; charset=utf-8");

$origin = $_SERVER["HTTP_ORIGIN"] ?? "";

if ($origin === "https://superadmin.livtara.in") {
    header("Access-Control-Allow-Origin: $origin");
    header("Access-Control-Allow-Credentials: true");
}

header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Accept, X-Requested-With");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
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

/* DATABASE CONNECTION */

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

if (!isset($con) || !($con instanceof mysqli)) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Database connection failed."
    ]);
    exit;
}

/* SESSION */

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
        "message" => "Personal email not found."
    ]);
    exit;
}

/* GET REGISTRATION NUMBER */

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
        "message" => "Registration query failed."
    ]);
    exit;
}

$stmt->bind_param("s", $personalEmail);
$stmt->execute();
$stmt->bind_result($registrationNumber);

if (!$stmt->fetch()) {
    $stmt->close();
    http_response_code(404);
    echo json_encode([
        "status" => "error",
        "message" => "Registration not found."
    ]);
    exit;
}

$stmt->close();

$registrationNumber = trim((string)$registrationNumber);

/* VALIDATE PHOTO ID */

$photoId = filter_input(INPUT_POST, "photo_id", FILTER_VALIDATE_INT);

if (!$photoId || $photoId < 1) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Invalid photo ID."
    ]);
    exit;
}

/* GET PHOTO */

$stmt = $con->prepare(
    "SELECT image_path
     FROM hospital_gallery
     WHERE id = ?
       AND registration_number = ?
     LIMIT 1"
);

if (!$stmt) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Photo query failed."
    ]);
    exit;
}

$stmt->bind_param("is", $photoId, $registrationNumber);
$stmt->execute();
$stmt->bind_result($imagePath);

if (!$stmt->fetch()) {
    $stmt->close();
    http_response_code(404);
    echo json_encode([
        "status" => "error",
        "message" => "Photo not found."
    ]);
    exit;
}

$stmt->close();

/* DELETE DATABASE RECORD */

$deleteStmt = $con->prepare(
    "DELETE FROM hospital_gallery
     WHERE id = ?
       AND registration_number = ?"
);

if (!$deleteStmt) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Delete query failed."
    ]);
    exit;
}

$deleteStmt->bind_param("is", $photoId, $registrationNumber);

if (!$deleteStmt->execute() || $deleteStmt->affected_rows !== 1) {
    $deleteStmt->close();
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Photo record could not be deleted."
    ]);
    exit;
}

$deleteStmt->close();

/* DELETE IMAGE FILE */

$projectRoot = dirname(__DIR__, 2);
$uploadRoot = realpath($projectRoot . "/uploads/hospital");

$fileName = basename($imagePath);
$filePath = $uploadRoot
    ? $uploadRoot . DIRECTORY_SEPARATOR . $fileName
    : "";

if (
    $uploadRoot &&
    strpos($imagePath, "uploads/hospital/") === 0 &&
    is_file($filePath)
) {
    if (!unlink($filePath)) {
        error_log("Hospital photo file deletion failed: " . $filePath);
    }
}

echo json_encode([
    "status" => "success",
    "message" => "Hospital photo deleted successfully.",
    "photo_id" => $photoId
], JSON_UNESCAPED_UNICODE);

?>
