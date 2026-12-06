<?php
header("Content-Type: application/json");

require_once "../db.php";

$response = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = intval($_POST["id"]);
    $therapy_name = trim($_POST["name"]);

    $stmt = $conn->prepare("UPDATE list_of_therapies SET therapy_name=? WHERE id=?");
    $stmt->bind_param("si", $therapy_name, $id);

    if ($stmt->execute()) {
        $response["success"] = true;
        $response["message"] = "Therapy updated successfully.";
    } else {
        $response["success"] = false;
        $response["message"] = $stmt->error;
    }

    $stmt->close();
}

echo json_encode($response);

$conn->close();
?>