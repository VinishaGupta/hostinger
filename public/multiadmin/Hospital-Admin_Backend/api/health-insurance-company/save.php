<?php
header("Content-Type: application/json");
require_once "../db.php";

$response = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $url  = trim($_POST["url"]);

    if ($name == "") {

        $response["success"] = false;
        $response["message"] = "Company name is required.";

    } else {

        $stmt = $conn->prepare(
            "INSERT INTO health_insurance_company
            (company_name, company_url)
            VALUES (?, ?)"
        );

        $stmt->bind_param("ss", $name, $url);

        if ($stmt->execute()) {

            $response["success"] = true;
            $response["message"] = "Company added successfully.";

        } else {

            $response["success"] = false;
            $response["message"] = $stmt->error;

        }

        $stmt->close();
    }
}

echo json_encode($response);

$conn->close();