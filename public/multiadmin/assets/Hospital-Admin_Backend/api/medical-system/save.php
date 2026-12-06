<?php
header("Content-Type: application/json");

require_once "../db.php";

$name = trim($_POST['name'] ?? '');

if ($name == '') {
    echo json_encode([
        "success" => false,
        "message" => "Medical System name is required."
    ]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO medical_systems(name) VALUES (?)");
$stmt->bind_param("s", $name);

if ($stmt->execute()) {
    echo json_encode([
    "success" => true,
    "message" => "Record saved successfully."
]);
} else {
    echo json_encode([
        "success" => false,
        "message" => $conn->error
    ]);
}

$stmt->close();
$conn->close();