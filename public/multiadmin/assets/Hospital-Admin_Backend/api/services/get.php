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

$sql = "SELECT * FROM services ORDER BY id ASC";
$result = mysqli_query($conn, $sql);

$data = [];

while ($row = mysqli_fetch_assoc($result)) {

    $data[] = [

        "id" => $row["id"],

        "name" => $row["service_name"],

        "description" => $row["service_description"],

        "image" => "uploads/services/" . $row["service_image"]

    ];

}

echo json_encode([

    "status" => "success",

    "data" => $data

]);

$conn->close();
?>