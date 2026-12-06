
<?php

header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../../db.php";

$conn = $GLOBALS['con'] ?? null;

if (!$conn) {
    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Database connection failed."
    ]);

    exit;
}

/* Get registration number from URL */
$registrationNumber = trim(
    $_GET['registration_number'] ?? ''
);

if ($registrationNumber === '') {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Registration number is required."
    ]);

    $conn->close();
    exit;
}

/* Fetch hospital names */
$sql = "
    SELECT
        registration_number,
        english_name,
        hindi_name,
        regional_name,
        updated_at
    FROM hospital_language
    WHERE registration_number = ?
    LIMIT 1
";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to prepare hospital language query."
    ]);

    $conn->close();
    exit;
}

$stmt->bind_param("s", $registrationNumber);

if (!$stmt->execute()) {
    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to fetch hospital language names."
    ]);

    $stmt->close();
    $conn->close();
    exit;
}

$result = $stmt->get_result();
$hospital = $result->fetch_assoc();

if (!$hospital) {
    http_response_code(404);

    echo json_encode([
        "success" => false,
        "message" => "No language names found for this registration number.",
        "registration_number" => $registrationNumber
    ]);

    $stmt->close();
    $conn->close();
    exit;
}

/* Return hospital language data */
echo json_encode([
    "success" => true,
    "data" => $hospital
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

$stmt->close();
$conn->close();

?>
