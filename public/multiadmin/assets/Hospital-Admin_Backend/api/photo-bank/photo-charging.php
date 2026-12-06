<?php

header("Content-Type: application/json");

require_once "../db.php";

$response = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $photo_registration_duration =
        isset($_POST["photoRegistrationDuration"]) &&
        $_POST["photoRegistrationDuration"] !== ""
            ? intval($_POST["photoRegistrationDuration"])
            : null;


    $photo_renewal_duration =
        isset($_POST["photoRenewalDuration"]) &&
        $_POST["photoRenewalDuration"] !== ""
            ? intval($_POST["photoRenewalDuration"])
            : null;


    $photo_purchasing =
        isset($_POST["photoPurchasing"])
            ? floatval($_POST["photoPurchasing"])
            : 0;


    $gst_percentage =
        isset($_POST["gstPercentage"])
            ? floatval($_POST["gstPercentage"])
            : 0;


    /*
    |--------------------------------------------------------------------------
    | UPDATE ONLY PHOTO CHARGING SECTION
    |--------------------------------------------------------------------------
    */

    $stmt = $conn->prepare("
        UPDATE photo_bank
        SET
            photo_registration_duration = ?,
            photo_renewal_duration = ?,
            photo_purchasing = ?,
            gst_percentage = ?
        WHERE id = 1
    ");


    $stmt->bind_param(
        "iidd",
        $photo_registration_duration,
        $photo_renewal_duration,
        $photo_purchasing,
        $gst_percentage
    );


    if ($stmt->execute()) {

        $response["success"] = true;
        $response["message"] = "Photo Charging details saved successfully.";

    } else {

        $response["success"] = false;
        $response["message"] = $stmt->error;
    }


    $stmt->close();

}


echo json_encode($response);

$conn->close();

?>