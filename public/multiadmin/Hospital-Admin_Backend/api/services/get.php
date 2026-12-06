<?php

header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: https://superadmin.livtara.in");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Accept");
header("Vary: Origin");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(204);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method not allowed."]);
    exit;
}

require_once __DIR__ . "/../db.php";

$sql = "SELECT id, service_name, service_description, service_image, is_selected
        FROM services
        ORDER BY id ASC";
$result = $conn->query($sql);

if (!$result) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $conn->error]);
    exit;
}

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = [
        "id" => (int)$row["id"],
        "name" => $row["service_name"],
        "description" => $row["service_description"],
        "image" => !empty($row["service_image"])
            ? "uploads/services/" . $row["service_image"]
            : "",
        "is_selected" => (int)$row["is_selected"]
    ];
}

echo json_encode(["status" => "success", "data" => $data], JSON_UNESCAPED_UNICODE);
$conn->close();
?>
