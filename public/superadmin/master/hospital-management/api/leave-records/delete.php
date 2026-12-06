
<?php

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    require_once __DIR__ . '/db.php';

    if (!isset($con) || !($con instanceof mysqli)) {
        throw new Exception('Database connection unavailable.');
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode([
            'success' => false,
            'message' => 'Only POST requests are allowed.'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $doctor = $_SESSION['doctorLogin'] ?? null;

    if (
        !is_array($doctor) ||
        empty($doctor['user_id']) ||
        empty($doctor['choice_id'])
    ) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Please log in again.'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $choiceId = (string) $doctor['choice_id'];
    $role = 'doctor';
    error_log('DELETE doctor session: ' . json_encode($doctor));
error_log('DELETE Choice ID: ' . $choiceId);

    $input = json_decode(file_get_contents('php://input'), true);
    $id = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Invalid leave record ID.'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
$sql = "
    UPDATE leave_records
    SET
        is_deleted = 1,
        status = 'deleted',
        deleted_by_choice_id = ?,
        deleted_by_role = ?,
        deleted_at = NOW()
    WHERE id = ?
      AND is_deleted = 0
";

$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, 'ssi', $choiceId, $role, $id);
mysqli_stmt_execute($stmt);

$affected = mysqli_stmt_affected_rows($stmt);
mysqli_stmt_close($stmt);

if ($affected !== 1) {
    http_response_code(404);
    echo json_encode([
        'success' => false,
        'message' => 'Active leave record not found.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Leave record deleted successfully.',
    'id' => $id,
    'deleted_by_choice_id' => $choiceId,
    'deleted_by_role' => $role
], JSON_UNESCAPED_UNICODE);
exit;
 
} catch (Throwable $e) {
    error_log('Leave Records DELETE API: ' . $e->getMessage());

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Unable to delete leave record.'
    ], JSON_UNESCAPED_UNICODE);
}
