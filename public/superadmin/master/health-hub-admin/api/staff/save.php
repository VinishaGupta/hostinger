
<?php
ob_start();
header('Content-Type: application/json; charset=utf-8');

ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

function staffResponse($success, $message, $status = 200) {
    if (ob_get_level()) ob_clean();
    http_response_code($status);
    echo json_encode([
        'success' => $success,
        'message' => $message
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    staffResponse(false, 'Only POST is allowed.', 405);
}

try {
    require_once __DIR__ . '/../db.php';

    $db = $con ?? $conn ?? null;

    if (!$db instanceof mysqli) {
        throw new Exception('Database connection unavailable.');
    }

    $db->set_charset('utf8mb4');

    $registration = trim($_POST['medical_firm_registration_number'] ?? '');
    $choiceId = trim($_POST['choice_id'] ?? '');
    $profileJson = $_POST['profile_data'] ?? '';

    if ($registration === '' || $choiceId === '') {
        staffResponse(false, 'Hospital registration and Choice ID are required.', 422);
    }

    $profile = json_decode($profileJson, true);

    if (!is_array($profile)) {
        staffResponse(false, 'Invalid staff profile data.', 422);
    }

    $name = trim($profile['full_name'] ?? '');
    $mobile = trim($profile['mobile'] ?? '');
    $email = trim($profile['email'] ?? '');
    $gender = trim($profile['gender'] ?? '');
    $dob = trim($profile['dob'] ?? '');

    if ($name === '') {
        staffResponse(false, 'Staff name is missing.', 422);
    }

    // Find the hospital.
    $hospital = $db->prepare(
        'SELECT id, registration_number
         FROM medical_firm_registrations
         WHERE registration_number = ?
            OR hospital_code = ?
         LIMIT 1'
    );

    $hospital->bind_param('ss', $registration, $registration);
    $hospital->execute();
    $hospital->bind_result($hospitalId, $actualRegistration);
    $found = $hospital->fetch();
    $hospital->close();

    if (!$found) {
        staffResponse(false, 'Hospital not found.', 404);
    }

    $registration = $actualRegistration ?: $registration;

    $category = trim($profile['category'] ?? '');
    $designation = trim($profile['designation'] ?? '');
    $department = trim($profile['department'] ?? '');

    $db->begin_transaction();

    // Insert or update the staff profile.
    $stmt = $db->prepare(
        'INSERT INTO staff
            (choice_id, full_name, mobile, email, gender, dob, profile_data)
         VALUES (?, ?, ?, ?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE
            full_name = VALUES(full_name),
            mobile = VALUES(mobile),
            email = VALUES(email),
            gender = VALUES(gender),
            dob = VALUES(dob),
            profile_data = VALUES(profile_data)'
    );

    $stmt->bind_param(
        'sssssss',
        $choiceId,
        $name,
        $mobile,
        $email,
        $gender,
        $dob,
        $profileJson
    );

    $stmt->execute();
    $stmt->close();

    // Get the saved staff ID.
    $lookup = $db->prepare(
        'SELECT id FROM staff WHERE choice_id = ? LIMIT 1'
    );

    $lookup->bind_param('s', $choiceId);
    $lookup->execute();
    $lookup->bind_result($staffId);
    $lookup->fetch();
    $lookup->close();

    // Associate staff with this hospital.
    $link = $db->prepare(
        'INSERT INTO medical_firm_staff
            (medical_firm_id, staff_id,
             medical_firm_registration_number,
             category, designation, department)
         VALUES (?, ?, ?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE
            category = VALUES(category),
            designation = VALUES(designation),
            department = VALUES(department),
            medical_firm_registration_number =
                VALUES(medical_firm_registration_number)'
    );

    $link->bind_param(
        'iissss',
        $hospitalId,
        $staffId,
        $registration,
        $category,
        $designation,
        $department
    );

    $link->execute();
    $link->close();

    $db->commit();

    staffResponse(true, 'Staff successfully added to your hospital.');

} catch (Throwable $e) {

    if (isset($db) && $db instanceof mysqli) {
        try {
            $db->rollback();
        } catch (Throwable $ignored) {}
    }

    error_log('Save Staff API: ' . $e->getMessage());

    staffResponse(false, 'Unable to save staff. Check PHP error logs.', 500);
}
?>
