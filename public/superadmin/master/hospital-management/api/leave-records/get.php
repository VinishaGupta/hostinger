<?php

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    require_once __DIR__ . '/db.php';

    if (!isset($con) || !($con instanceof mysqli)) {
        throw new Exception('Database connection unavailable.');
    }

    $sql = "
        SELECT
            id,
            hospital_id,
            leave_date,
            reason,
            slot1_off,
            slot2_off,
            slot3_off,
            slot4_off,
            whole_day_off,
           doctor_choice_id,
           created_by_role,
            created_at,
            deleted_by_choice_id,
            deleted_by_role,
            deleted_at,
            is_deleted,
            status
        FROM leave_records
        WHERE is_deleted = 0
          AND status = 'active'
        ORDER BY leave_date ASC, id ASC
    ";

    $result = mysqli_query($con, $sql);
    $records = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $records[] = [
            'id' => (int) $row['id'],
            'hospital_id' => $row['hospital_id'],
            'leave_date' => $row['leave_date'],
            'reason' => $row['reason'],
            'slot1_off' => (int) $row['slot1_off'],
            'slot2_off' => (int) $row['slot2_off'],
            'slot3_off' => (int) $row['slot3_off'],
            'slot4_off' => (int) $row['slot4_off'],
            'whole_day_off' => (int) $row['whole_day_off'],
            'created_by_choice_id' => $row['doctor_choice_id'],
            'created_by_role' => $row['created_by_role'],
            'created_at' => $row['created_at'],
            'deleted_by_choice_id' => $row['deleted_by_choice_id'],
            'deleted_by_role' => $row['deleted_by_role'],
            'deleted_at' => $row['deleted_at'],
            'is_deleted' => (int) $row['is_deleted'],
            'status' => $row['status']
        ];
    }

    echo json_encode([
        'success' => true,
        'data' => $records
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    error_log('Leave Records GET API: ' . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Unable to fetch leave records.'
    ], JSON_UNESCAPED_UNICODE);
}