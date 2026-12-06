<?php

header("Content-Type: application/json");

require_once "../db.php";

$id = $_POST['id'] ?? 0;
$name = trim($_POST['name'] ?? '');

if ($id == 0 || $name == "") {

    echo json_encode([
        "success" => false,
        "message" => "Invalid request."
    ]);

    exit;
}

$stmt = $conn->prepare("UPDATE private_healthcare SET name=? WHERE id=?");

$stmt->bind_param("si", $name, $id);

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