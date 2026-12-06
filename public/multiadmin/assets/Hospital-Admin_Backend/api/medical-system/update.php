<?php
header("Content-Type: application/json");

require_once "../db.php";

$id = $_POST['id'] ?? 0;
$name = trim($_POST['name'] ?? '');

$stmt = $conn->prepare("UPDATE medical_systems SET name=? WHERE id=?");
$stmt->bind_param("si", $name, $id);

if($stmt->execute()){
    echo json_encode([
    "success" => true,
    "message" => "Record updated successfully."
]);
}else{
    echo json_encode(["success"=>false]);
}

$stmt->close();
$conn->close();