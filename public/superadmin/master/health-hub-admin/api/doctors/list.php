
<?php

ob_start();

header('Content-Type: application/json; charset=utf-8');

ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

function respond($success, $message, $data = [], $status = 200) {
    if (ob_get_level() > 0) {
        ob_clean();
    }

    http_response_code($status);

    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);

    exit;
}

try {
    require_once __DIR__ . '/../db.php';

    $db = (isset($con) && $con instanceof mysqli)
        ? $con
        : ((isset($conn) && $conn instanceof mysqli) ? $conn : null);

    if (!$db) {
        respond(false, 'Database connection failed.', [], 500);
    }

    $db->set_charset('utf8mb4');

    $registrationNumber = trim(
        $_GET['registration_number'] ?? ''
    );

    if ($registrationNumber === '') {
        respond(
            false,
            'Hospital registration number is required.',
            [],
            422
        );
    }

    // Find the hospital.
    $hospital = $db->prepare(
    'SELECT id, firm_name, firm_short_name
     FROM medical_firm_registrations
     WHERE registration_number = ?
        OR hospital_code = ?
     LIMIT 1'
);

    if (!$hospital) {
        throw new Exception('Could not prepare hospital query.');
    }

    $hospital->bind_param(
        'ss',
        $registrationNumber,
        $registrationNumber
    );
$hospital->execute();

$hospital->bind_result(
    $hospitalId,
    $hospitalName,
    $hospitalShortName
);

$found = $hospital->fetch();
$hospital->close();
    if (!$found) {
        respond(
            false,
            'Hospital not found for this registration number.',
            [],
            404
        );
    }

    // Fetch linked doctors, including experience from the doctors table.
    $query = $db->prepare(
        'SELECT
            mfd.id AS association_id,
            d.id AS doctor_id,
            d.doctor_name,
            d.choice_id,
            d.medical_registration_number,
            d.mobile_number,
            d.email,
            d.profile_photo,
            d.qualification,
            d.specialization,
            d.experience_years,
            mfd.department,
            mfd.consultation_fee,
            mfd.availability
         FROM medical_firm_doctors AS mfd
         INNER JOIN doctors AS d
            ON d.id = mfd.doctor_id
         WHERE mfd.medical_firm_id = ?
         ORDER BY mfd.id DESC'
    );

    if (!$query) {
        throw new Exception('Could not prepare doctor query.');
    }

    $query->bind_param('i', $hospitalId);
    $query->execute();

    $result = $query->get_result();
    $doctors = [];

    while ($row = $result->fetch_assoc()) {
        $doctors[] = $row;
    }

    $query->close();

    foreach ($doctors as &$doctor) {
    $doctor['hospital_name'] = $hospitalName;
    $doctor['hospital_short_name'] = $hospitalShortName;
}

unset($doctor);

respond(true, 'Doctor records loaded.', $doctors);

} catch (Throwable $e) {
    error_log('Doctor list API error: ' . $e->getMessage());

    respond(
        false,
        'Unable to load doctor records. Check the database query and connection.',
        [],
        500
    );
}
?>
