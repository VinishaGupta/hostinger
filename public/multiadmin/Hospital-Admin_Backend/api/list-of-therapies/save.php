<?php
header("Content-Type: application/json");

require_once "../db.php";

$response = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $therapy_name = trim($_POST["name"]);

    if ($therapy_name == "") {
        $response["success"] = false;
        $response["message"] = "Therapy name is required.";
    } else {

        $stmt = $conn->prepare("INSERT INTO list_of_therapies (therapy_name) VALUES (?)");
        $stmt->bind_param("s", $therapy_name);

        if ($stmt->execute()) {
            $response["success"] = true;
            $response["message"] = "Therapy added successfully.";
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