<?php

header('Content-Type: application/json; charset=utf-8');

ini_set('display_errors', '0');
error_reporting(E_ALL);

function jsonResponse($success, $message, $statusCode = 200)
{
    http_response_code($statusCode);

    echo json_encode([
        'success' => $success,
        'message' => $message
    ]);

    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    jsonResponse(false, 'Only POST requests are allowed.', 405);
}

/*
|--------------------------------------------------------------------------
| DATABASE CONNECTION
|--------------------------------------------------------------------------
| File location:
| health-hub-admin/api/db.php
| Current file:
| health-hub-admin/api/doctors/save.php
|--------------------------------------------------------------------------
*/

require_once __DIR__ . '/../db.php';

$db = isset($con) && $con instanceof mysqli
    ? $con
    : (isset($conn) && $conn instanceof mysqli ? $conn : null);

if (!$db) {
    error_log('Add Doctor: MySQLi connection not found in api/db.php.');
    jsonResponse(false, 'Database connection failed.', 500);
}

$db->set_charset('utf8mb4');

/*
|--------------------------------------------------------------------------
| FILE UPLOAD FUNCTION
|--------------------------------------------------------------------------
*/

function saveDoctorUpload($field, $allowedMimes, $uploadDirectory)
{
    if (!isset($_FILES[$field])) {
        return null;
    }

    $file = $_FILES[$field];

    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException(
            'Upload failed for ' . $field . '.'
        );
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        throw new RuntimeException('Invalid uploaded file.');
    }

    // Maximum 5 MB per file.
    if ($file['size'] > 5 * 1024 * 1024) {
        throw new RuntimeException(
            'Each uploaded file must be 5 MB or smaller.'
        );
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    $mimeExtensions = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'application/pdf' => 'pdf'
    ];

    if (
        !isset($mimeExtensions[$mime]) ||
        !in_array($mime, $allowedMimes, true)
    ) {
        throw new RuntimeException(
            'Invalid file type for ' . $field . '.'
        );
    }

    if (
        !is_dir($uploadDirectory) &&
        !mkdir($uploadDirectory, 0755, true) &&
        !is_dir($uploadDirectory)
    ) {
        throw new RuntimeException(
            'Unable to create uploads/doctors directory.'
        );
    }

    $filename = bin2hex(random_bytes(16))
        . '.' . $mimeExtensions[$mime];

    $destination = $uploadDirectory
        . DIRECTORY_SEPARATOR
        . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new RuntimeException('Unable to save uploaded file.');
    }

    return 'uploads/doctors/' . $filename;
}

/*
|--------------------------------------------------------------------------
| RECEIVE FORM DATA
|--------------------------------------------------------------------------
*/

$registrationNumber = trim(
    $_POST['medical_firm_registration_number'] ?? ''
);

$doctorName = trim($_POST['doctor_name'] ?? '');
$choiceId = trim($_POST['choice_id'] ?? '');
$gender = trim($_POST['gender'] ?? '');
$dateOfBirth = trim($_POST['date_of_birth'] ?? '');
$mobileNumber = trim($_POST['mobile_number'] ?? '');
$email = trim($_POST['email'] ?? '');

$medicalRegistrationNumber = trim(
    $_POST['medical_registration_number'] ?? ''
);
$medicalRegistrationNumberValue = $medicalRegistrationNumber !== ''
    ? $medicalRegistrationNumber
    : null;

$qualification = trim($_POST['qualification'] ?? '');
$specialization = trim($_POST['specialization'] ?? '');
$experienceInput = trim($_POST['experience_years'] ?? '');
$department = trim($_POST['department'] ?? '');
$feeInput = trim($_POST['consultation_fee'] ?? '');
$availability = trim($_POST['availability'] ?? 'Available');
$doctorAddress = trim($_POST['doctor_address'] ?? '');

/*
|--------------------------------------------------------------------------
| VALIDATION
|--------------------------------------------------------------------------
*/

if ($registrationNumber === '' || $doctorName === '' || $choiceId === '') {
    jsonResponse(
        false,
        'Hospital registration number, doctor name, and Choice ID are required.',
        422
    );
}

if (
    strlen($doctorName) > 150 ||
    strlen($registrationNumber) > 100 ||
    strlen($choiceId) > 50 ||
    strlen($medicalRegistrationNumber) > 100
) {
    jsonResponse(
        false,
        'One or more fields exceed the allowed length.',
        422
    );
}

if (
    $gender !== '' &&
    !in_array($gender, ['Male', 'Female', 'Other'], true)
) {
    jsonResponse(false, 'Invalid gender.', 422);
}

if (
    !in_array(
        $availability,
        ['Available', 'Not Available', 'On Leave'],
        true
    )
) {
    jsonResponse(false, 'Invalid availability.', 422);
}

if (
    $email !== '' &&
    !filter_var($email, FILTER_VALIDATE_EMAIL)
) {
    jsonResponse(false, 'Please enter a valid email address.', 422);
}

if (
    $experienceInput !== '' &&
    (
        !is_numeric($experienceInput) ||
        (float) $experienceInput < 0 ||
        (float) $experienceInput > 100
    )
) {
    jsonResponse(
        false,
        'Experience must be between 0 and 100 years.',
        422
    );
}

if (
    $feeInput !== '' &&
    (!is_numeric($feeInput) || (float) $feeInput < 0)
) {
    jsonResponse(
        false,
        'Consultation fee cannot be negative.',
        422
    );
}

if ($dateOfBirth !== '') {
    $date = DateTime::createFromFormat('!Y-m-d', $dateOfBirth);

    if (!$date || $date->format('Y-m-d') !== $dateOfBirth) {
        jsonResponse(false, 'Invalid date of birth.', 422);
    }

    if ($date > new DateTime('today')) {
        jsonResponse(
            false,
            'Date of birth cannot be in the future.',
            422
        );
    }
}

/*
|--------------------------------------------------------------------------
| PREPARE VALUES
|--------------------------------------------------------------------------
*/

$genderValue = $gender !== '' ? $gender : null;
$dateValue = $dateOfBirth !== '' ? $dateOfBirth : null;
$mobileValue = $mobileNumber !== '' ? $mobileNumber : null;
$emailValue = $email !== '' ? $email : null;

$qualificationValue = $qualification !== ''
    ? $qualification
    : null;

$specializationValue = $specialization !== ''
    ? $specialization
    : null;

$experienceValue = $experienceInput !== ''
    ? (string) (float) $experienceInput
    : null;

$addressValue = $doctorAddress !== ''
    ? $doctorAddress
    : null;

$departmentValue = $department !== ''
    ? $department
    : null;

$feeValue = $feeInput !== ''
    ? (string) (float) $feeInput
    : null;

/*
|--------------------------------------------------------------------------
| UPLOAD DIRECTORY
|--------------------------------------------------------------------------
*/

$uploadDirectory = __DIR__ . '/../../uploads/doctors';

$savedFiles = [];
$transactionStarted = false;

try {

    /*
    |--------------------------------------------------------------------------
    | 1. FIND HOSPITAL BY REGISTRATION NUMBER
    |--------------------------------------------------------------------------
    */

    $hospitalQuery = $db->prepare(
        'SELECT id, registration_number
         FROM medical_firm_registrations
         WHERE registration_number = ? OR hospital_code = ?
         LIMIT 1'
    );

    $hospitalQuery->bind_param(
        'ss',
        $registrationNumber,
        $registrationNumber
    );

    $hospitalQuery->execute();
    $hospitalQuery->bind_result($hospitalId, $actualRegistrationNumber);

    $hospitalFound = $hospitalQuery->fetch();

    $hospitalQuery->close();

    if (!$hospitalFound) {
        jsonResponse(
            false,
            'No hospital found with this registration number.',
            404
        );
    }

    // Store the hospital's real registration number, not its hospital code.
    if (!empty($actualRegistrationNumber)) {
        $registrationNumber = $actualRegistrationNumber;
    }

    /*
    |--------------------------------------------------------------------------
    | 2. SAVE UPLOADED FILES
    |--------------------------------------------------------------------------
    */

    $profilePhoto = saveDoctorUpload(
        'profile_photo',
        ['image/jpeg', 'image/png', 'image/webp'],
        $uploadDirectory
    );

    if ($profilePhoto !== null) {
        $savedFiles[] = __DIR__ . '/../../' . $profilePhoto;
    }

    $degreeCertificate = saveDoctorUpload(
        'degree_certificate',
        [
            'application/pdf',
            'image/jpeg',
            'image/png',
            'image/webp'
        ],
        $uploadDirectory
    );

    if ($degreeCertificate !== null) {
        $savedFiles[] = __DIR__ . '/../../' . $degreeCertificate;
    }

    $councilCertificate = saveDoctorUpload(
        'medical_council_certificate',
        [
            'application/pdf',
            'image/jpeg',
            'image/png',
            'image/webp'
        ],
        $uploadDirectory
    );

    if ($councilCertificate !== null) {
        $savedFiles[] = __DIR__ . '/../../' . $councilCertificate;
    }

    /*
    |--------------------------------------------------------------------------
    | 3. START TRANSACTION
    |--------------------------------------------------------------------------
    */

    $db->begin_transaction();
    $transactionStarted = true;

    /*
    |--------------------------------------------------------------------------
    | 4. CHECK WHETHER DOCTOR ALREADY EXISTS
    |--------------------------------------------------------------------------
    */

    $doctorQuery = $db->prepare(
        'SELECT
            id,
            profile_photo,
            degree_certificate,
            medical_council_certificate
         FROM doctors
         WHERE choice_id = ?
            OR (medical_registration_number = ? AND ? <> "")
         LIMIT 1'
    );

    $doctorQuery->bind_param(
        'sss',
        $choiceId,
        $medicalRegistrationNumber,
        $medicalRegistrationNumber
    );

    $doctorQuery->execute();

    $doctorQuery->bind_result(
        $doctorId,
        $oldPhoto,
        $oldDegree,
        $oldCouncilCertificate
    );

    $doctorExists = $doctorQuery->fetch();

    $doctorQuery->close();

    /*
    |--------------------------------------------------------------------------
    | 5. UPDATE EXISTING DOCTOR
    |--------------------------------------------------------------------------
    */

    if ($doctorExists) {

        // Keep existing documents if replacements were not uploaded.
        $profilePhoto = $profilePhoto ?? $oldPhoto;
        $degreeCertificate = $degreeCertificate ?? $oldDegree;

        $councilCertificate = $councilCertificate
            ?? $oldCouncilCertificate;

        $updateDoctor = $db->prepare(
            'UPDATE doctors SET
                doctor_name = ?,
                choice_id = ?,
                medical_registration_number = ?,
                medical_firm_registration_number = ?,
                gender = ?,
                date_of_birth = ?,
                mobile_number = ?,
                email = ?,
                qualification = ?,
                specialization = ?,
                experience_years = ?,
                doctor_address = ?,
                profile_photo = ?,
                degree_certificate = ?,
                medical_council_certificate = ?
             WHERE id = ?'
        );

        $updateDoctor->bind_param(
            'sssssssssssssssi',
            $doctorName,
            $choiceId,
            $medicalRegistrationNumberValue,
            $registrationNumber,
            $genderValue,
            $dateValue,
            $mobileValue,
            $emailValue,
            $qualificationValue,
            $specializationValue,
            $experienceValue,
            $addressValue,
            $profilePhoto,
            $degreeCertificate,
            $councilCertificate,
            $doctorId
        );

        $updateDoctor->execute();
        $updateDoctor->close();

    } else {

        /*
        |--------------------------------------------------------------------------
        | 6. INSERT NEW DOCTOR
        |--------------------------------------------------------------------------
        */

        $insertDoctor = $db->prepare(
            'INSERT INTO doctors (
                doctor_name,
                choice_id,
                medical_firm_registration_number,
                gender,
                date_of_birth,
                mobile_number,
                email,
                medical_registration_number,
                qualification,
                specialization,
                experience_years,
                doctor_address,
                profile_photo,
                degree_certificate,
                medical_council_certificate
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );

        $insertDoctor->bind_param(
            'sssssssssssssss',
            $doctorName,
            $choiceId,
            $registrationNumber,
            $genderValue,
            $dateValue,
            $mobileValue,
            $emailValue,
            $medicalRegistrationNumberValue,
            $qualificationValue,
            $specializationValue,
            $experienceValue,
            $addressValue,
            $profilePhoto,
            $degreeCertificate,
            $councilCertificate
        );

        $insertDoctor->execute();

        $doctorId = $db->insert_id;

        $insertDoctor->close();
    }

    /*
    |--------------------------------------------------------------------------
    | 7. LINK DOCTOR TO HOSPITAL
    |--------------------------------------------------------------------------
    | Save registration_number in medical_firm_doctors too.
    |--------------------------------------------------------------------------
    */

    $linkDoctor = $db->prepare(
        'INSERT INTO medical_firm_doctors (
            medical_firm_id,
            doctor_id,
            medical_firm_registration_number,
            department,
            consultation_fee,
            availability
        ) VALUES (?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            medical_firm_registration_number =
                VALUES(medical_firm_registration_number),
            department = VALUES(department),
            consultation_fee = VALUES(consultation_fee),
            availability = VALUES(availability)'
    );

    $linkDoctor->bind_param(
        'iissss',
        $hospitalId,
        $doctorId,
        $registrationNumber,
        $departmentValue,
        $feeValue,
        $availability
    );

    $linkDoctor->execute();
    $linkDoctor->close();

    /*
    |--------------------------------------------------------------------------
    | 8. COMMIT TRANSACTION
    |--------------------------------------------------------------------------
    */

    $db->commit();
    $transactionStarted = false;

    jsonResponse(
        true,
        $doctorExists
            ? 'Doctor details updated and hospital association saved.'
            : 'Doctor saved and linked to the hospital successfully.'
    );

} catch (Throwable $error) {

    /*
    |--------------------------------------------------------------------------
    | ROLLBACK ON FAILURE
    |--------------------------------------------------------------------------
    */

    if ($transactionStarted) {
        try {
            $db->rollback();
        } catch (Throwable $ignored) {
            // Keep the original error.
        }
    }

    // Remove files uploaded during this failed request.
    foreach ($savedFiles as $filePath) {
        if (is_file($filePath)) {
            @unlink($filePath);
        }
    }

    error_log(
        'Add Doctor API error: ' . $error->getMessage()
    );

    $message = $error instanceof RuntimeException
        ? $error->getMessage()
        : 'Unable to save doctor. Check the PHP error log.';

    jsonResponse(false, $message, 500);
}