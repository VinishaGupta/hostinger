<?php

header("Content-Type: application/json");
require_once(__DIR__ . "/../db.php");

// Get Data
$facility_name = trim($_POST['facility_name'] ?? '');
$description   = trim($_POST['description'] ?? '');

// Validation
if ($facility_name == "") {
    echo json_encode([
        "status" => "error",
        "message" => "Facility name is required."
    ]);
    exit;
}

// Upload Folder
$uploadDir = "../../uploads/facilities/";

if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$imageName = "";

// Upload Image
if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {

    $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);

    $imageName = time() . "_" . rand(1000, 9999) . "." . $extension;

    move_uploaded_file(
        $_FILES['image']['tmp_name'],
        $uploadDir . $imageName
    );
}

// Insert Data
$sql = "INSERT INTO facilities
(facility_name, facility_description, facility_image, is_selected)
VALUES (?, ?, ?, 0)";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "sss",
    $facility_name,
    $description,
    $imageName
);

if ($stmt->execute()) {

    echo json_encode([
        "status" => "success",
        "message" => "Facility Added Successfully"
    ]);

} else {

    echo json_encode([
        "status" => "error",
        "message" => $stmt->error
    ]);

}

$stmt->close();
$conn->close();