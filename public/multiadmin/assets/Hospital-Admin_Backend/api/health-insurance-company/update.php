<?php
header("Content-Type: application/json");

require_once "../db.php";

$response = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = intval($_POST["id"]);
    $name = trim($_POST["name"]);
    $url  = trim($_POST["url"]);

    if ($name == "") {

        $response["success"] = false;
        $response["message"] = "Company name is required.";

    } else {

        $stmt = $conn->prepare(
            "UPDATE health_insurance_company
            SET company_name=?, company_url=?
            WHERE id=?"
        );

        $stmt->bind_param("ssi", $name, $url, $id);

        if ($stmt->execute()) {

            $response["success"] = true;
            $response["message"] = "Company updated successfully.";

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