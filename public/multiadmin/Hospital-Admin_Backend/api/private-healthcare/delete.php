<?php

header("Content-Type: application/json");

require_once "../db.php";

$id = $_POST['id'] ?? 0;

if ($id == 0) {

    echo json_encode([
        "success" => false,
        "message" => "Invalid ID."
    ]);

    exit;
}

$stmt = $conn->prepare("DELETE FROM private_healthcare WHERE id=?");

$stmt->bind_param("i", $id);

if ($stmt->execute()) {

    echo json_encode([
        "success" => true
    ]);

} else {

    echo json_encode([
        "success" => false,
        "message" => $conn->error
    ]);
}

$stmt->close();
$conn->close();