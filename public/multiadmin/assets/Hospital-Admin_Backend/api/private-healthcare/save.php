<?php

header("Content-Type: application/json");

require_once "../db.php";

$name = trim($_POST['name'] ?? '');

if ($name == "") {

    echo json_encode([
        "success" => false,
        "message" => "Please enter Private Healthcare Name."
    ]);

    exit;
}

$stmt = $conn->prepare("INSERT INTO private_healthcare(name) VALUES(?)");

$stmt->bind_param("s", $name);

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