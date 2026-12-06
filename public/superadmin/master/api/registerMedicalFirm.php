<?php

// Keep API failures JSON-compatible. With mysqli strict error reporting,
// duplicate registrations otherwise become an HTML fatal-error page and the
// browser fails while parsing response.json().
header('Content-Type: application/json; charset=UTF-8');
set_exception_handler(function (Throwable $exception) {
    $message = $exception->getMessage();
    $statusCode = 500;

    if ($exception instanceof mysqli_sql_exception &&
        (int) $exception->getCode() === 1062) {
        $message = 'Registration number or hospital code already exists.';
        $statusCode = 409;
    }

    http_response_code($statusCode);
    echo json_encode([
        'success' => false,
        'message' => $message
    ]);
    exit;
});

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Registration must use POST.']);
    exit;
}

if (!is_array($_SESSION['healthHubApprovedUser'] ?? null)) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Please log in before registering a medical firm.']);
    exit;
}

$authenticatedEmail = trim((string)($_SESSION['healthHubApprovedUser']['personal_email'] ?? ''));
if ($authenticatedEmail === '') {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Please log in before registering a medical firm.']);
    exit;
}

require_once __DIR__ . '/../health-hub-admin/api/db.php';

// Ensure contact visibility columns exist (default 1)
$visibilityColumns = [
    'show_std_code',
    'show_landline_number',
    'show_medical_firm_email',
    'show_mobile_number'
];

foreach ($visibilityColumns as $visCol) {
    $colCheck = $con->query("SHOW COLUMNS FROM `medical_firm_registrations` LIKE '{$visCol}'");
    if ($colCheck && $colCheck->num_rows === 0) {
        $con->query("ALTER TABLE `medical_firm_registrations` ADD COLUMN `{$visCol}` TINYINT(1) NOT NULL DEFAULT 1");
    }
}

// Ensure 24-hour availability column exists (default 0 -> Not Open 24 Hours)
$open24ColCheck = $con->query("SHOW COLUMNS FROM `medical_firm_registrations` LIKE 'is_open_24_hours'");
if ($open24ColCheck && $open24ColCheck->num_rows === 0) {
    $con->query("ALTER TABLE `medical_firm_registrations` ADD COLUMN `is_open_24_hours` TINYINT(1) NOT NULL DEFAULT 0");
}

$requiredFields = [
    'email', 'firm_name', 'registration_number', 'google_map_link',
    'mobile_number', 'state', 'district', 'taluka', 'village', 'pin_code'
];

foreach ($requiredFields as $field) {
    if (trim((string)($_POST[$field] ?? '')) === '') {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => ucfirst(str_replace('_', ' ', $field)) . ' is required.'
        ]);
        exit;
    }
}

$fields = [
    'email', 'firm_name', 'famdrname', 'firm_short_name', 'short_description', 'managed_by', 'registration_number',
    'establishment_day', 'establishment_month', 'establishment_year',
    'website_link', 'google_map_link', 'std_code', 'landline_number',
    'medical_firm_email', 'mobile_number', 'state', 'district',
    'district_short_name', 'taluka', 'village', 'pin_code', 'plot_number',
    'building_name', 'colony', 'area', 'landmark', 'behind', 'hospital_code',
    'old_state', 'old_district', 'old_taluka', 'old_village', 'old_pin_code',
    'old_plot_number', 'old_building_name', 'old_colony', 'old_area',
    'old_landmark', 'old_behind'
];

$values = [];
foreach ($fields as $field) {
    $values[$field] = trim((string)($_POST[$field] ?? ''));
}
$values['famdrname'] = trim((string)($_POST['dr_family_name'] ?? ''));
$values['email'] = $authenticatedEmail;

foreach ($visibilityColumns as $visCol) {
    $fields[] = $visCol;
    $values[$visCol] = isset($_POST[$visCol]) && (string)$_POST[$visCol] === '1' ? '1' : '0';
}

// Save 24-hour service status (1 = Open 24 Hours, 0 = Not Open 24 Hours)
$fields[] = 'is_open_24_hours';
$values['is_open_24_hours'] = isset($_POST['is_open_24_hours']) && (string)$_POST['is_open_24_hours'] === '1' ? '1' : '0';

$lookup = $con->prepare(
    'SELECT id, firm_logo_path, registration_certificate_path, layout_map_path
     FROM medical_firm_registrations
     WHERE email = ?
     ORDER BY id DESC
     LIMIT 1'
);
if (!$lookup) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Unable to check existing medical firm registration.']);
    exit;
}
$lookup->bind_param('s', $authenticatedEmail);
$lookup->execute();
$existingRegistration = $lookup->get_result()->fetch_assoc();
$lookup->close();

$uploadDirectory = __DIR__ . '/../health-hub-admin/uploads/registration';
if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Unable to create upload directory.']);
    exit;
}

$allowedUploads = [
    'firm_logo' => ['firm_logo_path', ['image/jpeg', 'image/png', 'image/webp']],
    'registration_certificate' => ['registration_certificate_path', ['application/pdf', 'image/jpeg', 'image/png']],
    'layout_map' => ['layout_map_path', ['image/jpeg', 'image/png']]
];

foreach ($allowedUploads as $inputName => [$columnName, $allowedTypes]) {
    if (empty($_FILES[$inputName]['name'])) {
        continue;
    }

    if ($_FILES[$inputName]['error'] !== UPLOAD_ERR_OK || $_FILES[$inputName]['size'] > 10 * 1024 * 1024) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => "Invalid {$inputName} upload."]);
        exit;
    }

    $mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($_FILES[$inputName]['tmp_name']);
    if (!in_array($mimeType, $allowedTypes, true)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => "Unsupported {$inputName} file type."]);
        exit;
    }

    $extension = strtolower(pathinfo($_FILES[$inputName]['name'], PATHINFO_EXTENSION));
    $fileName = bin2hex(random_bytes(16)) . ($extension ? '.' . $extension : '');
    $targetPath = $uploadDirectory . DIRECTORY_SEPARATOR . $fileName;

    if (!move_uploaded_file($_FILES[$inputName]['tmp_name'], $targetPath)) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => "Unable to save {$inputName}."]);
        exit;
    }

    $values[$columnName] = 'uploads/registration/' . $fileName;
}

$fields[] = 'firm_logo_path';
$fields[] = 'registration_certificate_path';
$fields[] = 'layout_map_path';
$values['firm_logo_path'] = $values['firm_logo_path'] ?? ($existingRegistration['firm_logo_path'] ?? '');
$values['registration_certificate_path'] = $values['registration_certificate_path'] ?? ($existingRegistration['registration_certificate_path'] ?? '');
$values['layout_map_path'] = $values['layout_map_path'] ?? ($existingRegistration['layout_map_path'] ?? '');

if ($existingRegistration) {
    $columns = array_values(array_filter($fields, static fn(string $field): bool => $field !== 'email'));
    $setClauses = implode(', ', array_map(static fn(string $field): string => "`$field` = ?", $columns));
    $statement = $con->prepare(
        "UPDATE medical_firm_registrations SET $setClauses WHERE id = ?"
    );
} else {
    $columns = $fields;
    $quotedColumns = implode(', ', array_map(static fn(string $field): string => "`$field`", $columns));
    $placeholders = implode(', ', array_fill(0, count($columns), '?'));
    $statement = $con->prepare(
        "INSERT INTO medical_firm_registrations ($quotedColumns) VALUES ($placeholders)"
    );
}

if (!$statement) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Unable to prepare medical firm registration save.']);
    exit;
}

$parameterValues = array_map(static fn(string $field): string => $values[$field], $columns);
if ($existingRegistration) {
    $parameterValues[] = (string)$existingRegistration['id'];
}
$types = str_repeat('s', count($parameterValues));
$statement->bind_param($types, ...$parameterValues);

if (!$statement->execute()) {
    $message = $statement->errno === 1062
        ? 'Registration number or hospital code already exists.'
        : 'Unable to save medical firm registration.';
    http_response_code($statement->errno === 1062 ? 409 : 500);
    echo json_encode(['success' => false, 'message' => $message]);
    $statement->close();
    $con->close();
    exit;
}

$id = $existingRegistration
    ? (int)$existingRegistration['id']
    : (int)$statement->insert_id;
$statement->close();
$con->close();

echo json_encode([
    'success' => true,
    'message' => $existingRegistration
        ? 'Medical firm registration updated successfully.'
        : 'Medical firm registration saved successfully.',
    'id' => $id,
    'updated' => (bool)$existingRegistration
]);