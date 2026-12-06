
<?php

session_start();

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

ini_set('display_errors', '0');
ini_set('log_errors', '1');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {

    // ==========================================
    // 1. DATABASE CONNECTIONS
    // ==========================================

    // Hospital Management DB
    require_once __DIR__ . '/../weekly-timings/weekly-timings-db.php';

    // MultiDigiBooks DB
    require_once __DIR__ . '/../../../api/auth-db.php';

    if (
        !isset($scheduleCon) ||
        !($scheduleCon instanceof mysqli) ||
        !isset($authCon) ||
        !($authCon instanceof mysqli)
    ) {
        throw new Exception('Database connection unavailable.');
    }

    $scheduleCon->set_charset('utf8mb4');
    $authCon->set_charset('utf8mb4');


    // ==========================================
    // 2. LOGGED-IN DOCTOR
    // ==========================================

    $doctor = $_SESSION['doctorLogin'] ?? null;

    if (
        !is_array($doctor) ||
        empty($doctor['user_id']) ||
        !isset($doctor['user_id2']) ||
        !isset($doctor['choice_id'])
    ) {
        http_response_code(401);

        echo json_encode([
            'success' => false,
            'message' => 'Doctor login session not found.'
        ]);

        exit;
    }

    $doctorId = (int)$doctor['user_id'];
    $doctorId2 = (string)$doctor['user_id2'];
    $choiceId = (string)$doctor['choice_id'];


    // ==========================================
    // 3. SELECTED HOSPITAL
    // ==========================================

    $hospitalId = filter_input(
        INPUT_GET,
        'hospital_id',
        FILTER_VALIDATE_INT
    );

    if (!$hospitalId || $hospitalId <= 0) {
        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Please select a valid hospital.'
        ]);

        exit;
    }


    // ==========================================
    // 4. FETCH APPOINTMENTS
    // ==========================================

    $sql = "
        SELECT
            id,
            medical_firm_id,
            doctor_user_id,
            doctor_user_id2,
            doctor_choice_id,
            hospital_name,
            patient_user_id,
            patient_full_name,
            appointment_date,
            slot_start,
            slot_end,
            status,
            booked_at,
            visited_at

        FROM opd_appointments

        WHERE medical_firm_id = ?
          AND doctor_user_id = ?
          AND doctor_user_id2 = ?
          AND doctor_choice_id = ?
          AND status <> 'cancelled'

        ORDER BY appointment_date ASC, slot_start ASC
    ";

    $stmt = $scheduleCon->prepare($sql);

    $stmt->bind_param(
        'iiss',
        $hospitalId,
        $doctorId,
        $doctorId2,
        $choiceId
    );

    $stmt->execute();

    $result = $stmt->get_result();


    // ==========================================
    // 5. FETCH DOCTOR WEEKLY SCHEDULE
    // ==========================================

    $scheduleSql = "
        SELECT schedule_json

        FROM doctor_weekly_timings

        WHERE doctor_user_id = ?
          AND doctor_user_id2 = ?
          AND doctor_choice_id = ?
          AND medical_firm_id = ?
    ";

    $scheduleStmt = $scheduleCon->prepare($scheduleSql);

    $scheduleStmt->bind_param(
        'issi',
        $doctorId,
        $doctorId2,
        $choiceId,
        $hospitalId
    );

    $scheduleStmt->execute();

    $scheduleResult = $scheduleStmt->get_result();

    $weeklySchedule = [];

    while ($scheduleRow = $scheduleResult->fetch_assoc()) {

        $decoded = json_decode(
            $scheduleRow['schedule_json'],
            true
        );

        if (is_array($decoded)) {

            foreach ($decoded as $dayData) {

                if (!empty($dayData['day'])) {

                    $dayName = strtolower(
                        trim($dayData['day'])
                    );

                    if (!isset($weeklySchedule[$dayName])) {
                        $weeklySchedule[$dayName] = [];
                    }

                    if (
                        !empty($dayData['day_off']) ||
                        empty($dayData['slots'])
                    ) {
                        continue;
                    }

                    foreach ($dayData['slots'] as $slot) {
                        $weeklySchedule[$dayName][] = $slot;
                    }
                }
            }
        }
    }


    // ==========================================
    // 6. PATIENT GENDER QUERY
    // ==========================================

    /*
       Mapping:

       opd_appointments.patient_user_id
                  =
       user_register.user_id

       user_register.user_id2
                  =
       user_profileinfo.user_id

       Fallback:

       user_register.id
                  =
       user_profileinfo.login_user_id
    */


$genderSql = "

    SELECT

        COALESCE(
            NULLIF(up.gender, ''),
            NULLIF(up2.gender, ''),
            NULLIF(ur.user_gender, '')
        ) AS gender,

        COALESCE(
            NULLIF(up.age, 0),
            NULLIF(up2.age, 0),
            NULLIF(NULLIF(TRIM(ur.user_age), ''), '0')
        ) AS age

    FROM user_register ur

    LEFT JOIN user_profileinfo up
        ON up.user_id = ur.user_id2

    LEFT JOIN user_profileinfo up2
        ON up2.login_user_id = ur.id

    WHERE CAST(ur.user_id AS CHAR) = ?
       OR ur.user_id2 = ?

    LIMIT 1
";

$genderStmt = $authCon->prepare($genderSql);




    // ==========================================
    // 7. CACHE PATIENT GENDER
    // ==========================================

    $genderCache = [];
    
    $ageCache = [];

    $appointments = [];


    // ==========================================
    // 8. SHIFT MATCHING FUNCTION
    // ==========================================

    function getAppointmentShift(
        $appointmentDate,
        $appointmentStart,
        $weeklySchedule
    ) {

        $timestamp = strtotime($appointmentDate);

        if (!$timestamp) {
            return '—';
        }

        $dayName = strtolower(
            date('l', $timestamp)
        );

        if (empty($weeklySchedule[$dayName])) {
            return '—';
        }

        $appointmentMinutes =
            ((int)substr($appointmentStart, 0, 2) * 60) +
            (int)substr($appointmentStart, 3, 2);

        foreach ($weeklySchedule[$dayName] as $slot) {

            if (
                !isset(
                    $slot['slot'],
                    $slot['from'],
                    $slot['to']
                )
            ) {
                continue;
            }

            $fromParts = explode(':', $slot['from']);
            $toParts = explode(':', $slot['to']);

            $fromMinutes =
                ((int)$fromParts[0] * 60) +
                (int)$fromParts[1];

            $toMinutes =
                ((int)$toParts[0] * 60) +
                (int)$toParts[1];

            // Normal time slot
            if (
                $fromMinutes <= $toMinutes &&
                $appointmentMinutes >= $fromMinutes &&
                $appointmentMinutes < $toMinutes
            ) {
                return 'Shift ' . $slot['slot'];
            }

            // Overnight time slot
            if (
                $fromMinutes > $toMinutes &&
                (
                    $appointmentMinutes >= $fromMinutes ||
                    $appointmentMinutes < $toMinutes
                )
            ) {
                return 'Shift ' . $slot['slot'];
            }
        }

        return '—';
    }


    // ==========================================
    // 9. PROCESS APPOINTMENTS
    // ==========================================

    while ($row = $result->fetch_assoc()) {

        // --------------------------------------
        // PATIENT GENDER
        // --------------------------------------


$patientUserId = trim(
    (string)($row['patient_user_id'] ?? '')
);

$gender = '—';
$age = '—';

if ($patientUserId !== '' && $patientUserId !== '0') {

    if (!array_key_exists($patientUserId, $genderCache)) {

        $patientUserIdString = $patientUserId;

        $genderStmt->bind_param(
            'ss',
            $patientUserIdString,
            $patientUserIdString
        );

        $genderStmt->execute();

        $genderResult = $genderStmt->get_result();

        $patientRow = $genderResult->fetch_assoc();

        $patientGender = trim(
            (string)($patientRow['gender'] ?? '')
        );

        $patientAge = trim(
            (string)($patientRow['age'] ?? '')
        );

        $genderCache[$patientUserId] =
            $patientGender !== ''
                ? $patientGender
                : '—';

        $ageCache[$patientUserId] =
            ($patientAge !== '' && is_numeric($patientAge))
                ? (string)(int)$patientAge
                : '—';
    }

    $gender = $genderCache[$patientUserId];
    $age = $ageCache[$patientUserId];
}


        // --------------------------------------
        // APPOINTMENT TIME
        // --------------------------------------

        $start = substr(
            (string)$row['slot_start'],
            0,
            5
        );

        $end = !empty($row['slot_end'])
            ? substr((string)$row['slot_end'], 0, 5)
            : '';

        $appointmentTime = $start;

        if ($end !== '') {
            $appointmentTime .= ' - ' . $end;
        }


        // --------------------------------------
        // ACTUAL SHIFT
        // --------------------------------------

        $shift = getAppointmentShift(
            $row['appointment_date'],
            $row['slot_start'],
            $weeklySchedule
        );


        // --------------------------------------
        // VISITED TIME
        // --------------------------------------

        $visitedAt = null;

        if (!empty($row['visited_at'])) {
            $visitedAt = $row['visited_at'];
        }


        // --------------------------------------
        // RESPONSE
        // --------------------------------------

        $appointments[] = [

            'id' => (string)$row['id'],

            'hospital_id' =>
                (string)$row['medical_firm_id'],

            'hospital_name' =>
                $row['hospital_name'],

            'doctor_user_id' =>
                $row['doctor_user_id'],

            'doctor_user_id2' =>
                $row['doctor_user_id2'],

            'doctor_choice_id' =>
                $row['doctor_choice_id'],

            'patient_user_id' =>
                $row['patient_user_id'],

            'patient_full_name' =>
                $row['patient_full_name'],

            'gender' =>
                $gender,
                
            'age' => $age,    

            'booked_by' =>
                'own',

            'booked_by_choice_id' =>
                '',

            'shift' =>
                $shift,

            'appointment_date' =>
                $row['appointment_date'],

            'appointment_time' =>
                $appointmentTime,

            'visited' =>
                $row['status'] === 'visited',

            'visited_at' =>
                $visitedAt,

            'status' =>
                $row['status']
        ];
    }


    // ==========================================
    // 10. CLOSE STATEMENTS
    // ==========================================

    $genderStmt->close();
    $scheduleStmt->close();
    $stmt->close();


    // ==========================================
    // 11. SUCCESS RESPONSE
    // ==========================================

    echo json_encode([

        'success' => true,

        'data' => $appointments

    ], JSON_UNESCAPED_UNICODE);


} catch (Throwable $e) {

    error_log(
        'List OPD appointments error: ' .
        $e->getMessage()
    );

    http_response_code(500);

    echo json_encode([

        'success' => false,

        'message' => 'Unable to load OPD appointments.'

    ], JSON_UNESCAPED_UNICODE);
}
