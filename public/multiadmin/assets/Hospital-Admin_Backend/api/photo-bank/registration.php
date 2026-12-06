<?php

header("Content-Type: application/json");

require_once "../db.php";

$response = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    /* =========================================================
       REGISTRATION
    ========================================================= */

    $registration_fees =
        isset($_POST["registrationFees"])
            ? floatval($_POST["registrationFees"])
            : 0;

    $registration_gst_percentage =
        isset($_POST["registrationGstPercentage"])
            ? floatval($_POST["registrationGstPercentage"])
            : 0;

    $registration_duration =
        isset($_POST["registrationDuration"]) &&
        $_POST["registrationDuration"] !== ""
            ? intval($_POST["registrationDuration"])
            : null;


    /* =========================================================
       RENEWAL
    ========================================================= */

    $renewal_fees =
        isset($_POST["renewalFees"])
            ? floatval($_POST["renewalFees"])
            : 0;

    $renewal_gst_percentage =
        isset($_POST["renewalGstPercentage"])
            ? floatval($_POST["renewalGstPercentage"])
            : 0;

    $renewal_duration =
        isset($_POST["renewalDuration"]) &&
        $_POST["renewalDuration"] !== ""
            ? intval($_POST["renewalDuration"])
            : null;


    /* =========================================================
       UPDATE ONLY REGISTRATION SECTION
       
       Existing row:
       id = 1
    ========================================================= */

    $stmt = $conn->prepare("
        UPDATE photo_bank
        SET
            registration_fees = ?,
            registration_gst_percentage = ?,
            registration_duration = ?,
            renewal_fees = ?,
            renewal_gst_percentage = ?,
            renewal_duration = ?
        WHERE id = 1
    ");


    $stmt->bind_param(
        "ddidid",
        $registration_fees,
        $registration_gst_percentage,
        $registration_duration,
        $renewal_fees,
        $renewal_gst_percentage,
        $renewal_duration
    );


    /* =========================================================
       EXECUTE
    ========================================================= */

    if ($stmt->execute()) {

        $response["success"] = true;

        $response["message"] =
            "Registration details saved successfully.";

    } else {

        $response["success"] = false;

        $response["message"] =
            $stmt->error;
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