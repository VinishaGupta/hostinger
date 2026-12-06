<?php

header("Content-Type: application/json");
require_once("../db.php");

// Get Data
$service_name = trim($_POST['service_name'] ?? '');
$description  = trim($_POST['description'] ?? '');

// Validation
if ($service_name == "") {

    echo json_encode([
        "status" => "error",
        "message" => "Service name is required."
    ]);

    exit;
}

// Upload Folder
$uploadDir = "../../uploads/services/";

if (!file_exists($uploadDir)) {

    mkdir($uploadDir, 0777, true);

}

$imageName = "";

// Upload Image
if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {

    $extension = pathinfo(
        $_FILES['image']['name'],
        PATHINFO_EXTENSION
    );

    $imageName =
        time() . "_" . rand(1000,9999) . "." . $extension;

    move_uploaded_file(
        $_FILES['image']['tmp_name'],
        $uploadDir . $imageName
    );

}

// Insert
$sql = "INSERT INTO services
(service_name, service_description, service_image)
VALUES (?, ?, ?)";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "sss",
    $service_name,
    $description,
    $imageName
);

if($stmt->execute()){

    echo json_encode([
        "status"=>"success",
        "message"=>"Service Added Successfully"
    ]);

}else{

    echo json_encode([
        "status"=>"error",
        "message"=>$conn->error
    ]);

}