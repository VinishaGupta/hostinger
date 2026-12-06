<?php

header("Content-Type: application/json");

require_once "../db.php";

$response = [];


if ($_SERVER["REQUEST_METHOD"] === "GET") {

    $stmt = $conn->prepare("
        SELECT

            id,

            /* REGISTRATION */
            registration_fees,
            registration_gst_percentage,
            registration_total,
            registration_duration,

            /* RENEWAL */
            renewal_fees,
            renewal_gst_percentage,
            renewal_total,
            renewal_duration,

            /* OPD */
            opd_serving_charges,
            opd_gst_percentage,
            opd_total,

            /* PHOTO CHARGING */
            photo_registration_duration,
            photo_renewal_duration,
            photo_purchasing,
            gst_percentage,
            gst_amount,
            photo_total

        FROM photo_bank

        WHERE id = 1

        LIMIT 1
    ");


    if (!$stmt) {

        $response["success"] = false;
        $response["message"] = $conn->error;

        echo json_encode($response);
        exit;
    }


    $stmt->execute();

    $result = $stmt->get_result();


    if ($row = $result->fetch_assoc()) {

        $response["success"] = true;

        $response["data"] = $row;

    } else {

        $response["success"] = false;

        $response["message"] =
            "Photo Bank data not found.";
    }


    $stmt->close();

} else {

    $response["success"] = false;

    $response["message"] =
        "Invalid request method.";
}


echo json_encode($response);

$conn->close();

?>