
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

    // Hospital Management database
    require_once __DIR__ . '/weekly-timings/weekly-timings-db.php';

    // MultiDigiBooks authentication database
    require_once __DIR__ . '/../../api/auth-db.php';

    $scheduleCon->set_charset('utf8mb4');
    $authCon->set_charset('utf8mb4');


    // ==========================================
    // 2. GET LOGGED-IN DOCTOR
    // ==========================================

    $doctor = $_SESSION['doctorLogin'] ?? null;

    if (
        !is_array($doctor) ||
        empty($doctor['user_id']) ||
        !isset($doctor['user_id2'], $doctor['choice_id'])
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

    $doctorChoiceId = (string)$doctor['choice_id'];


    // ==========================================
    // 3. FETCH DOCTOR'S APPOINTMENTS
    // ==========================================

    $sql = "
        SELECT
            id,
            patient_user_id,
            patient_full_name,
            appointment_date,
            slot_start,
            slot_end,
            status,
            hospital_name,
            medical_firm_id

        FROM opd_appointments

        WHERE doctor_user_id = ?
          AND doctor_user_id2 = ?
          AND doctor_choice_id = ?
          AND status <> 'cancelled'

        ORDER BY appointment_date DESC, slot_start ASC
    ";

    $stmt = $scheduleCon->prepare($sql);

    $stmt->bind_param(
        'iss',
        $doctorId,
        $doctorId2,
        $doctorChoiceId
    );

    $stmt->execute();

    $result = $stmt->get_result();


    // ==========================================
    // 4. FETCH PATIENT DETAILS
    // ==========================================

    /*
       Mapping 1:
       opd_appointments.patient_user_id
       =
       user_register.user_id

       Profile mapping 1:
       user_profileinfo.user_id
       =
       user_register.user_id2

       Profile mapping 2 (fallback):
       user_profileinfo.login_user_id
       =
       user_register.id

       Fetch phone from either matching profile.
    */

$patientDetailsSql = "

    SELECT
        id AS register_id,
        user_id,
        user_id2,
        choice_id,
        user_mobile AS phone

    FROM user_register

    WHERE user_id = ?

    LIMIT 1
";
    $patientDetailsStmt = $authCon->prepare(
        $patientDetailsSql
    );


    // ==========================================
    // 5. PATIENT CACHE
    // ==========================================

    $patients = [];

    $patientCache = [];


    // ==========================================
    // 6. PROCESS EACH APPOINTMENT
    // ==========================================

    while ($row = $result->fetch_assoc()) {

        $patientUserId = (int)(
            $row['patient_user_id'] ?? 0
        );

        $patientChoiceId = '—';

        $patientContact = '—';


        // --------------------------------------
        // Fetch patient Choice ID and contact
        // --------------------------------------

        if ($patientUserId > 0) {

            // Check whether patient is already cached
            if (
                !array_key_exists(
                    $patientUserId,
                    $patientCache
                )
            ) {

                $patientDetailsStmt->bind_param(
                    'i',
                    $patientUserId
                );

                $patientDetailsStmt->execute();

                $detailsResult =
                    $patientDetailsStmt->get_result();

                $patient = $detailsResult->fetch_assoc();
                
                error_log("PATIENT DEBUG: " . json_encode($patient));


                if ($patient) {

                    $phone = trim(
                        (string)($patient['phone'] ?? '')
                    );

                    $choiceId = trim(
                        (string)($patient['choice_id'] ?? '')
                    );

                   $patientCache[$patientUserId] = [

    'choice_id' => $choiceId !== ''
        ? $choiceId
        : '—',

    'contact' => $phone !== ''
        ? $phone
        : '—',

    'debug' => [
        'register_id' => $patient['register_id'] ?? null,
        'user_id' => $patient['user_id'] ?? null,
        'user_id2' => $patient['user_id2'] ?? null,
        'profile_user_id' => $patient['profile_user_id'] ?? null,
        'profile_login_id' => $patient['profile_login_id'] ?? null,
        'phone_found' => $phone !== ''
    ]

];

                    // Diagnostic logs if phone is unavailable
                    if ($phone === '') {

                        error_log(
                            'PATIENT CONTACT NOT FOUND: ' .
                            'patient_user_id=' . $patientUserId .
                            ', register_id=' . ($patient['register_id'] ?? '') .
                            ', user_id2=' . ($patient['user_id2'] ?? '') .
                            ', profile_user_id=' . ($patient['profile_user_id'] ?? '') .
                            ', profile_login_id=' . ($patient['profile_login_id'] ?? '')
                        );

                    }

                } else {

                    $patientCache[$patientUserId] = [

                        'choice_id' => '—',

                        'contact' => '—'

                    ];

                    error_log(
                        'PATIENT REGISTER NOT FOUND: ' .
                        $patientUserId
                    );

                }

            }


            // Get cached patient details
            $patientChoiceId =
                $patientCache[$patientUserId]['choice_id'];

            $patientContact =
                $patientCache[$patientUserId]['contact'];

        }


        // ======================================
        // 7. FORMAT APPOINTMENT TIME
        // ======================================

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


        // ======================================
        // 8. PREPARE FRONTEND RESPONSE
        // ======================================

        $patients[] = [

            'appointment_id' => (int)$row['id'],

            'patient_name' =>
                $row['patient_full_name'],

            'patient_id' =>
                $patientChoiceId,

            'appointment_date' =>
                $row['appointment_date'],

            'slot' => '—',

            'appointment_time' =>
                $appointmentTime,

            'contact' =>
                $patientContact,

            'status' =>
                $row['status'],

            'hospital_name' =>
                $row['hospital_name'],

            'hospital_id' =>
                $row['medical_firm_id']

        ];

    }


    // ==========================================
    // 9. CLOSE STATEMENTS
    // ==========================================

    $patientDetailsStmt->close();

    $stmt->close();


    // ==========================================
    // 10. SEND SUCCESS RESPONSE
    // ==========================================
echo json_encode([
    'success' => true,
    'patients' => $patients
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    
    


    // Close database connections
    $scheduleCon->close();

    $authCon->close();


} catch (Throwable $e) {

    error_log(
        'PATIENT LIST API ERROR: ' .
        $e->getMessage() .
        ' | File: ' . $e->getFile() .
        ' | Line: ' . $e->getLine()
    );

    http_response_code(500);

    echo json_encode([

        'success' => false,

        'message' => 'Unable to load patient appointments.'

    ], JSON_UNESCAPED_UNICODE);

}
