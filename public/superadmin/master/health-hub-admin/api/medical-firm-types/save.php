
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

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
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

// Find this hospital's registration number.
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
    echo json_encode([
        "success" => false,
        "message" => "Registration number not found."
    ]);
    exit;
}

$stmt->close();

// Read the category => selected types JSON object.
$selectedJson = $_POST["selected"] ?? "";
$selectedData = json_decode($selectedJson, true);

if (!is_array($selectedData) || $selectedJson === "") {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Invalid category selection data."
    ]);
    exit;
}

// Validate and clean every category.
$cleanSelections = [];

foreach ($selectedData as $category => $types) {
    if (!is_string($category) || !is_array($types)) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "Invalid category or medical firm types."
        ]);
        exit;
    }

    $category = trim($category);

    if ($category === "") {
        continue;
    }

    $cleanTypes = [];

    foreach ($types as $type) {
        if (is_string($type) && trim($type) !== "") {
            $cleanTypes[] = trim($type);
        }
    }

    $cleanSelections[$category] = array_values(
        array_unique($cleanTypes)
    );
}

$cleanJson = json_encode(
    (object)$cleanSelections,
    JSON_UNESCAPED_UNICODE
);

if ($cleanJson === false) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Could not encode selections."
    ]);
    exit;
}

// One row per hospital. Update that row on subsequent saves.
$stmt = $con->prepare(
    "INSERT INTO medical_firm_types
        (registration_number, selected_medical_firm_types)
     VALUES (?, ?)
     ON DUPLICATE KEY UPDATE
        selected_medical_firm_types = VALUES(selected_medical_firm_types)"
);

$stmt->bind_param("ss", $registrationNumber, $cleanJson);
$stmt->execute();

$stmt->close();
$con->close();

echo json_encode([
    "success" => true,
    "message" => "All category selections saved successfully."
]);
?>
