<?php
header("Content-Type: application/json");

require_once "../db.php";

$id = $_POST['id'] ?? 0;

$stmt = $conn->prepare("DELETE FROM medical_systems WHERE id=?");
$stmt->bind_param("i",$id);

if($stmt->execute()){
    echo json_encode([
    "success" => true,
    "message" => "Record deleted successfully."
]);
}else{
    echo json_encode(["success"=>false]);
}

$stmt->close();
$conn->close();