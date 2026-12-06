<?php
header("Content-Type: application/json");

require_once "../db.php";

$response = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $department_name = trim($_POST["name"]);

    if ($department_name == "") {
        $response["success"] = false;
        $response["message"] = "Department name is required.";
    } else {

        $imageName = "";

        if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {

            $uploadDir = "../../uploads/departments/";

            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $extension = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);

            $imageName = time() . "_" . rand(1000,9999) . "." . $extension;

            move_uploaded_file(
                $_FILES["image"]["tmp_name"],
                $uploadDir . $imageName
            );
        }

        $stmt = $conn->prepare("INSERT INTO departments (department_name, department_image) VALUES (?, ?)");
        $stmt->bind_param("ss", $department_name, $imageName);

        if ($stmt->execute()) {

            $response["success"] = true;
            $response["message"] = "Department added successfully.";

        } else {

            $response["success"] = false;
            $response["message"] = $stmt->error;
        }

        $stmt->close();
    }
}

echo json_encode($response);

$conn->close();
?>