<?php

header("Content-Type: application/json");

require_once "../db.php";

$response = [];

/* =========================================================
   ONLY POST REQUEST
========================================================= */

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    echo json_encode([
        "success" => false,
        "message" => "Invalid request method."
    ]);

    exit;
}


/* =========================================================
   REGISTRATION
========================================================= */

$registration_fees =
    isset($_POST["registrationFees"]) && $_POST["registrationFees"] !== ""
        ? floatval($_POST["registrationFees"])
        : 0;

$registration_gst_percentage =
    isset($_POST["registrationGstPercentage"]) && $_POST["registrationGstPercentage"] !== ""
        ? floatval($_POST["registrationGstPercentage"])
        : 0;

$registration_duration =
    isset($_POST["registrationDuration"]) && $_POST["registrationDuration"] !== ""
        ? intval($_POST["registrationDuration"])
        : 0;


/* =========================================================
   RENEWAL
========================================================= */

$renewal_fees =
    isset($_POST["renewalFees"]) && $_POST["renewalFees"] !== ""
        ? floatval($_POST["renewalFees"])
        : 0;

$renewal_gst_percentage =
    isset($_POST["renewalGstPercentage"]) && $_POST["renewalGstPercentage"] !== ""
        ? floatval($_POST["renewalGstPercentage"])
        : 0;

$renewal_duration =
    isset($_POST["renewalDuration"]) && $_POST["renewalDuration"] !== ""
        ? intval($_POST["renewalDuration"])
        : 0;


/* =========================================================
   OPD
========================================================= */

$opd_serving_charges =
    isset($_POST["opdServingCharges"]) && $_POST["opdServingCharges"] !== ""
        ? floatval($_POST["opdServingCharges"])
        : 0;

$opd_gst_percentage =
    isset($_POST["opdGstPercentage"]) && $_POST["opdGstPercentage"] !== ""
        ? floatval($_POST["opdGstPercentage"])
        : 0;


/* =========================================================
   PHOTO CHARGING
========================================================= */

$photo_registration_duration =
    isset($_POST["photoRegistrationDuration"]) && $_POST["photoRegistrationDuration"] !== ""
        ? intval($_POST["photoRegistrationDuration"])
        : 0;

$photo_renewal_duration =
    isset($_POST["photoRenewalDuration"]) && $_POST["photoRenewalDuration"] !== ""
        ? intval($_POST["photoRenewalDuration"])
        : 0;

$photo_purchasing =
    isset($_POST["photoPurchasing"]) && $_POST["photoPurchasing"] !== ""
        ? floatval($_POST["photoPurchasing"])
        : 0;

$gst_percentage =
    isset($_POST["gstPercentage"]) && $_POST["gstPercentage"] !== ""
        ? floatval($_POST["gstPercentage"])
        : 0;


/* =========================================================
   CALCULATE TOTALS
========================================================= */

/* Registration */

$registration_gst_amount =
    ($registration_fees * $registration_gst_percentage) / 100;

$registration_total =
    $registration_fees + $registration_gst_amount;


/* Renewal */

$renewal_gst_amount =
    ($renewal_fees * $renewal_gst_percentage) / 100;

$renewal_total =
    $renewal_fees + $renewal_gst_amount;


/* OPD */

$opd_gst_amount =
    ($opd_serving_charges * $opd_gst_percentage) / 100;

$opd_total =
    $opd_serving_charges + $opd_gst_amount;


/* Photo */

$gst_amount =
    ($photo_purchasing * $gst_percentage) / 100;

$photo_total =
    $photo_purchasing + $gst_amount;


/* =========================================================
   PREPARE UPDATE QUERY
========================================================= */

$sql = "
    UPDATE photo_bank
    SET

        registration_fees = ?,
        registration_gst_percentage = ?,
        registration_total = ?,
        registration_duration = ?,

        renewal_fees = ?,
        renewal_gst_percentage = ?,
        renewal_total = ?,
        renewal_duration = ?,

        opd_serving_charges = ?,
        opd_gst_percentage = ?,
        opd_total = ?,

        photo_registration_duration = ?,
        photo_renewal_duration = ?,
        photo_purchasing = ?,
        gst_percentage = ?,
        gst_amount = ?,
        photo_total = ?

    WHERE id = 1
";


$stmt = $conn->prepare($sql);


/* =========================================================
   CHECK PREPARE
========================================================= */

if (!$stmt) {

    echo json_encode([
        "success" => false,
        "message" => "Database prepare error: " . $conn->error
    ]);

    exit;
}


/* =========================================================
   BIND PARAMETERS
========================================================= */

/*
    17 parameters:

    1  registration_fees              d
    2  registration_gst_percentage   d
    3  registration_total            d
    4  registration_duration         i

    5  renewal_fees                  d
    6  renewal_gst_percentage        d
    7  renewal_total                 d
    8  renewal_duration              i

    9  opd_serving_charges           d
    10 opd_gst_percentage            d
    11 opd_total                     d

    12 photo_registration_duration   i
    13 photo_renewal_duration        i

    14 photo_purchasing              d
    15 gst_percentage                d
    16 gst_amount                    d
    17 photo_total                   d
*/

$bindResult = $stmt->bind_param(
    "dddidddidddiidddd",

    $registration_fees,
    $registration_gst_percentage,
    $registration_total,
    $registration_duration,

    $renewal_fees,
    $renewal_gst_percentage,
    $renewal_total,
    $renewal_duration,

    $opd_serving_charges,
    $opd_gst_percentage,
    $opd_total,

    $photo_registration_duration,
    $photo_renewal_duration,

    $photo_purchasing,
    $gst_percentage,
    $gst_amount,
    $photo_total
);


/* =========================================================
   CHECK BIND
========================================================= */

if (!$bindResult) {

    echo json_encode([
        "success" => false,
        "message" => "Parameter binding error: " . $stmt->error
    ]);

    $stmt->close();
    $conn->close();

    exit;
}


/* =========================================================
   EXECUTE
========================================================= */

if ($stmt->execute()) {

    echo json_encode([

        "success" => true,

        "message" =>
            "Photo Bank details saved successfully.",

        "data" => [

            "registration_total" =>
                number_format($registration_total, 2, ".", ""),

            "renewal_total" =>
                number_format($renewal_total, 2, ".", ""),

            "opd_total" =>
                number_format($opd_total, 2, ".", ""),

            "gst_amount" =>
                number_format($gst_amount, 2, ".", ""),

            "photo_total" =>
                number_format($photo_total, 2, ".", "")
        ]

    ]);

} else {

    echo json_encode([

        "success" => false,

        "message" =>
            "Database update error: " . $stmt->error
    ]);
}


/* =========================================================
   CLOSE
========================================================= */

$stmt->close();
$conn->close();

?>