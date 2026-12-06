<?php
header("Content-Type: application/json");

require_once "../db.php";

$response = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = intval($_POST["id"]);
    $department_name = trim($_POST["name"]);

    $imageName = $_POST["old_image"] ?? "";

    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {

        $uploadDir = "../../uploads/departments/";

        if ($imageName != "" && file_exists($uploadDir . $imageName)) {
            unlink($uploadDir . $imageName);
        }

        $extension = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);

        $imageName = time() . "_" . rand(1000,9999) . "." . $extension;

        move_uploaded_file(
            $_FILES["image"]["tmp_name"],
            $uploadDir . $imageName
        );
    }

    $stmt = $conn->prepare("UPDATE departments SET department_name=?, department_image=? WHERE id=?");

    $stmt->bind_param("ssi", $department_name, $imageName, $id);

    if ($stmt->execute()) {

        $response["success"] = true;
        $response["message"] = "Department updated successfully.";

    } else {

        $response["success"] = false;
        $response["message"] = $stmt->error;
    }

    $stmt->close();
}

echo json_encode($response);

$conn->close();
?>