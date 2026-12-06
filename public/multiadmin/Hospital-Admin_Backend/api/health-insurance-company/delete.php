<?php
header("Content-Type: application/json");

require_once "../db.php";

$response = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = intval($_POST["id"]);

    $stmt = $conn->prepare(
        "DELETE FROM health_insurance_company
         WHERE id=?"
    );

    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {

        $response["success"] = true;
        $response["message"] = "Company deleted successfully.";

    } else {

        $response["success"] = false;
        $response["message"] = $stmt->error;

    }

    $stmt->close();
}

echo json_encode($response);

$conn->close();
?>