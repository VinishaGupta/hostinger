
<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
   require_once __DIR__ . '/special-occurrences-db.php';
    $sql = "
        SELECT
            id,
            hospital_id,
            hospital_name,
            occurrence_date,
            occurrence_time,
            description,
            doctor_choices_id,
            created_by_role,
            created_at,
            updated_by_choice_id,
            updated_by_role,
            updated_at,
            deleted_by_choice_id,
            deleted_by_role,
            deleted_at,
            is_deleted,
            status
        FROM special_occurrences
        ORDER BY occurrence_date DESC, occurrence_time DESC, id DESC
    ";

   $result = mysqli_query($specialCon, $sql);
    $records = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $records[] = [
            'id' => (int) $row['id'],
            'hospital_id' => (int) $row['hospital_id'],
            'hospital_name' => $row['hospital_name'],
            'date' => $row['occurrence_date'],
            'time' => $row['occurrence_time'],
            'description' => $row['description'],
            'doctor_choices_id' => $row['doctor_choices_id'],
            'created_by_role' => $row['created_by_role'],
            'created_at' => $row['created_at'],
            'updated_by_choice_id' => $row['updated_by_choice_id'],
            'updated_by_role' => $row['updated_by_role'],
            'updated_at' => $row['updated_at'],
            'deleted_by_choice_id' => $row['deleted_by_choice_id'],
            'deleted_by_role' => $row['deleted_by_role'],
            'deleted_at' => $row['deleted_at'],
            'is_deleted' => (int) $row['is_deleted'],
            'status' => $row['status']
        ];
    }

    echo json_encode([
        'success' => true,
        'records' => $records
    ], JSON_UNESCAPED_UNICODE);

 } catch (Throwable $e) {
    error_log('Special Occurrence Get API Error: ' . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}

