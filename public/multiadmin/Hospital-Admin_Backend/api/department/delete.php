<?php
header("Content-Type: application/json");

require_once "../db.php";

$response = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = intval($_POST["id"]);

    $get = $conn->prepare("SELECT department_image FROM departments WHERE id=?");
    $get->bind_param("i", $id);
    $get->execute();

    $result = $get->get_result();

    if ($row = $result->fetch_assoc()) {

        if (
            $row["department_image"] != "" &&
            file_exists("../../uploads/departments/" . $row["department_image"])
        ) {

            unlink("../../uploads/departments/" . $row["department_image"]);
        }
    }

    $get->close();

    $stmt = $conn->prepare("DELETE FROM departments WHERE id=?");

    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {

        $response["success"] = true;
        $response["message"] = "Department deleted successfully.";

    } else {

        $response["success"] = false;
        $response["message"] = $stmt->error;
    }

    $stmt->close();
}

echo json_encode($response);

$conn->close();
?>