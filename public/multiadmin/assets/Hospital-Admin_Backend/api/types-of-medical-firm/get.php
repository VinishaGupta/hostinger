<?php

header("Content-Type: application/json");

// Allow Health Hub Admin
header("Access-Control-Allow-Origin: https://superadmin.livtara.in");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Handle preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once("../db.php");

$sql = "SELECT *
        FROM types_of_medical_firm
        ORDER BY category_name ASC,
                 medical_firm_name ASC";

$result = mysqli_query($conn, $sql);

$data = [];

while ($row = mysqli_fetch_assoc($result)) {

    $data[] = [
        "id" => $row["id"],
        "category_name" => $row["category_name"],
        "medical_firm_name" => $row["medical_firm_name"],
        "created_at" => $row["created_at"]
    ];
}

echo json_encode([
    "status" => true,
    "data" => $data
]);

$conn->close();
?>