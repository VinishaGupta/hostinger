
<?php

header("Content-Type: application/json; charset=utf-8");

// Allow Health Hub Admin to read master facilities
header("Access-Control-Allow-Origin: https://superadmin.livtara.in");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Vary: Origin");

// Handle CORS preflight
if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(200);
    exit;
}

require_once(__DIR__ . "/../db.php");

if (!isset($conn) || !$conn) {
    http_response_code(500);

    echo json_encode([
        "status" => "error",
        "message" => "Database connection failed."
    ]);

    exit;
}

// Return ALL facilities.
// Health Hub Admin will filter is_selected = 1.
$sql = "SELECT
            id,
            facility_name,
            facility_description,
            facility_image,
            is_selected
        FROM facilities
        ORDER BY id ASC";

$result = $conn->query($sql);

if (!$result) {
    http_response_code(500);

    echo json_encode([
        "status" => "error",
        "message" => $conn->error
    ]);

    exit;
}

$data = [];

while ($row = $result->fetch_assoc()) {

    $data[] = [
        "id" => (int)$row["id"],
        "name" => $row["facility_name"],
        "description" => $row["facility_description"],
"image" => !empty($row["facility_image"])
    ? "uploads/facilities/" . $row["facility_image"]
    : "",        "is_selected" => (int)$row["is_selected"]
    ];
}

echo json_encode([
    "status" => "success",
    "data" => $data
], JSON_UNESCAPED_UNICODE);

$conn->close();

?>
