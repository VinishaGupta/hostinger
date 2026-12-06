<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

require_once __DIR__ . '/../db.php';

function respond($success, $message, $status = 200) {
    http_response_code($status);
    echo json_encode(['success' => $success, 'message' => $message]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(false, 'Invalid request method.', 405);
}

if (!isset($conn) || !($conn instanceof mysqli) || $conn->connect_error) {
    respond(false, 'Database connection failed.', 500);
}

$conn->set_charset('utf8mb4');

// Ensure the single settings row exists before running section updates.
if (!$conn->query("INSERT INTO photo_bank (id) VALUES (1) ON DUPLICATE KEY UPDATE id = id")) {
    respond(false, 'Unable to initialize Photo Bank record: ' . $conn->error, 500);
}

$section = isset($_POST['section']) ? trim($_POST['section']) : '';

function postFloat($key) {
    return isset($_POST[$key]) && $_POST[$key] !== '' ? (float)$_POST[$key] : 0.0;
}
function postInt($key) {
    return isset($_POST[$key]) && $_POST[$key] !== '' ? (int)$_POST[$key] : 0;
}
function postString($key, $default = '') {
    return isset($_POST[$key]) && $_POST[$key] !== '' ? trim($_POST[$key]) : $default;
}

switch ($section) {
    case 'registration':
        $registration_fees = postFloat('registrationFees');
        $registration_gst = postFloat('registrationGstPercentage');
        $registration_total = round($registration_fees + ($registration_fees * $registration_gst / 100), 2);
        $registration_duration = postInt('registrationDuration');
        $registration_from = postString('registrationFrom', '1 Jan');
        $registration_to = postString('registrationTo', '31 Dec');

        $renewal_fees = postFloat('renewalFees');
        $renewal_gst = postFloat('renewalGstPercentage');
        $renewal_total = round($renewal_fees + ($renewal_fees * $renewal_gst / 100), 2);
        $renewal_duration = postInt('renewalDuration');
        $renewal_from = postString('renewalFrom', '1 Jan');
        $renewal_to = postString('renewalTo', '31 Dec');

        $sql = "UPDATE photo_bank SET
            registration_fees=?, registration_gst_percentage=?, registration_total=?, registration_duration=?,
            registration_from=?, registration_to=?,
            renewal_fees=?, renewal_gst_percentage=?, renewal_total=?, renewal_duration=?, renewal_from=?, renewal_to=?
            WHERE id=1";
        $stmt = $conn->prepare($sql);
        if (!$stmt) respond(false, 'Registration prepare error: ' . $conn->error, 500);
        $stmt->bind_param('dddissdddiss', $registration_fees, $registration_gst, $registration_total, $registration_duration,
            $registration_from, $registration_to, $renewal_fees, $renewal_gst, $renewal_total, $renewal_duration, $renewal_from, $renewal_to);
        break;

    case 'doctor':
        $doc_registration_fees = postFloat('docRegistrationFees');
        $doc_registration_gst = postFloat('docRegistrationGstPercentage');
        $doc_registration_total = round($doc_registration_fees + ($doc_registration_fees * $doc_registration_gst / 100), 2);
        $doc_registration_duration = postInt('docRegistrationDuration');
        $doc_renewal_fees = postFloat('docRenewalFees');
        $doc_renewal_gst = postFloat('docRenewalGstPercentage');
        $doc_renewal_total = round($doc_renewal_fees + ($doc_renewal_fees * $doc_renewal_gst / 100), 2);
        $doc_renewal_duration = postInt('docRenewalDuration');

        $sql = "UPDATE photo_bank SET
            doc_registration_fees=?, doc_registration_gst_percentage=?, doc_registration_total=?, doc_registration_duration=?,
            doc_renewal_fees=?, doc_renewal_gst_percentage=?, doc_renewal_total=?, doc_renewal_duration=?
            WHERE id=1";
        $stmt = $conn->prepare($sql);
        if (!$stmt) respond(false, 'Doctor/Admin prepare error: ' . $conn->error, 500);
        $stmt->bind_param('dddidddi', $doc_registration_fees, $doc_registration_gst, $doc_registration_total, $doc_registration_duration,
            $doc_renewal_fees, $doc_renewal_gst, $doc_renewal_total, $doc_renewal_duration);
        break;

    case 'opd':
        $opd_charges = postFloat('opdServingCharges');
        $opd_gst = postFloat('opdGstPercentage');
        $opd_total = round($opd_charges + ($opd_charges * $opd_gst / 100), 2);

        $sql = "UPDATE photo_bank SET opd_serving_charges=?, opd_gst_percentage=?, opd_total=? WHERE id=1";
        $stmt = $conn->prepare($sql);
        if (!$stmt) respond(false, 'OPD prepare error: ' . $conn->error, 500);
        $stmt->bind_param('ddd', $opd_charges, $opd_gst, $opd_total);
        break;

    case 'photo':
        $free_reg_photos = postInt('freeRegPhotos');
        $photo_registration_duration = postInt('photoRegistrationDuration');
        $photo_renewal_duration = postInt('photoRenewalDuration');
        $photo_purchasing = postFloat('photoPurchasing');
        $gst_percentage = postFloat('gstPercentage');
        $gst_amount = round(($photo_purchasing * $gst_percentage) / 100, 2);
        $photo_total = round($photo_purchasing + $gst_amount, 2);
        $charged_photo_from = postString('chargedPhotoFrom', '1 Jan');
        $charged_photo_to = postString('chargedPhotoTo', '31 Dec');
        $charged_photo_duration = postString('chargedPhotoDuration', '12 Months');

        $sql = "UPDATE photo_bank SET
            free_reg_photos=?, photo_registration_duration=?, photo_renewal_duration=?,
            photo_purchasing=?, gst_percentage=?, gst_amount=?, photo_total=?,
            charged_photo_from=?, charged_photo_to=?, charged_photo_duration=?
            WHERE id=1";
        $stmt = $conn->prepare($sql);
        if (!$stmt) respond(false, 'Photo Charging prepare error: ' . $conn->error, 500);
        $stmt->bind_param('iiiddddsss', $free_reg_photos, $photo_registration_duration, $photo_renewal_duration,
            $photo_purchasing, $gst_percentage, $gst_amount, $photo_total,
            $charged_photo_from, $charged_photo_to, $charged_photo_duration);
        break;

    default:
        respond(false, 'Unknown or missing Photo Bank section.', 400);
}

if (!$stmt->execute()) {
    $error = $stmt->error;
    $stmt->close();
    $conn->close();
    respond(false, 'Database update failed: ' . $error, 500);
}

$stmt->close();
$conn->close();
respond(true, 'Details saved successfully.');
?>
