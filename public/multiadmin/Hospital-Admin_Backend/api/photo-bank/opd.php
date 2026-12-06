<?php

header("Content-Type: application/json");

require_once "../db.php";

$response = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $opd_serving_charges =
        isset($_POST["opdServingCharges"])
            ? floatval($_POST["opdServingCharges"])
            : 0;


    /*
    |--------------------------------------------------------------------------
    | UPDATE ONLY OPD SECTION
    |--------------------------------------------------------------------------
    */

    $stmt = $conn->prepare("
        UPDATE photo_bank
        SET
            opd_serving_charges = ?
        WHERE id = 1
    ");


    $stmt->bind_param(
        "d",
        $opd_serving_charges
    );


    if ($stmt->execute()) {

        $response["success"] = true;
        $response["message"] = "OPD details saved successfully.";

    } else {

        $response["success"] = false;
        $response["message"] = $stmt->error;
    }


    $stmt->close();

}


echo json_encode($response);

$conn->close();

?>