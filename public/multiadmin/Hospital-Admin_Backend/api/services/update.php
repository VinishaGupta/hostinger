<?php

header("Content-Type: application/json");
require_once("../db.php");

$id = $_POST['id'] ?? '';
$service_name = trim($_POST['service_name'] ?? '');
$description = trim($_POST['description'] ?? '');

if ($id == "" || $service_name == "") {

    echo json_encode([
        "status" => "error",
        "message" => "Required fields missing."
    ]);

    exit;
}

$imageSql = "";

if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {

    $uploadDir = "../../uploads/services/";

    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $extension = pathinfo(
        $_FILES['image']['name'],
        PATHINFO_EXTENSION
    );

    $imageName = time() . "_" . rand(1000,9999) . "." . $extension;

    move_uploaded_file(
        $_FILES['image']['tmp_name'],
        $uploadDir . $imageName
    );

    // Delete old image
    $old = mysqli_fetch_assoc(
        mysqli_query(
            $conn,
            "SELECT service_image
             FROM services
             WHERE id='$id'"
        )
    );

    if (!empty($old['service_image'])) {

        $oldFile =
            "../../uploads/services/" . $old['service_image'];

        if (file_exists($oldFile)) {
            unlink($oldFile);
        }
    }

    $imageSql = ", service_image=?";
}

if ($imageSql == "") {

    $stmt = $conn->prepare(
        "UPDATE services
         SET
         service_name=?,
         service_description=?
         WHERE id=?"
    );

    $stmt->bind_param(
        "ssi",
        $service_name,
        $description,
        $id
    );

} else {

    $stmt = $conn->prepare(
        "UPDATE services
         SET
         service_name=?,
         service_description=?,
         service_image=?
         WHERE id=?"
    );

    $stmt->bind_param(
        "sssi",
        $service_name,
        $description,
        $imageName,
        $id
    );

}

if ($stmt->execute()) {

    echo json_encode([
        "status" => "success",
        "message" => "Service Updated Successfully"
    ]);

} else {

    echo json_encode([
        "status" => "error",
        "message" => $conn->error
    ]);

}