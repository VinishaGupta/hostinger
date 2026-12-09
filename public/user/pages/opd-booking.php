<?php
/*
|--------------------------------------------------------------------------
| OPD BOOKING - LIVE SCHEDULE DATA
|--------------------------------------------------------------------------
| Reads schedules from u117643329_hos_management.doctor_weekly_timings
| and doctor/patient details from multidigibooks & main admin database.
|--------------------------------------------------------------------------
*/

mysqli_report(MYSQLI_REPORT_OFF);
date_default_timezone_set('Asia/Kolkata');

$firmId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$requestedDoctorId = isset($_GET['doctor_id']) ? (int) $_GET['doctor_id'] : 0;
$regParam = isset($_GET['reg']) ? trim((string) $_GET['reg']) : '';

/* Include main application database connection (for doctors table) */
$adminPaths = [
    __DIR__ . '/db.php',
    __DIR__ . '/../db.php',
    __DIR__ . '/../../db.php',
    __DIR__ . '/../../../db.php',
    $_SERVER['DOCUMENT_ROOT'] . '/db.php',
    $_SERVER['DOCUMENT_ROOT'] . '/user/db.php'
];
$adminCon = null;
foreach ($adminPaths as $path) {
    if (file_exists($path)) {
        require_once $path;
        if (isset($con) && $con instanceof mysqli) {
            $adminCon = $con;
        } elseif (isset($conn) && $conn instanceof mysqli) {
            $adminCon = $conn;
        } elseif (isset($link) && $link instanceof mysqli) {
            $adminCon = $link;
        }
        break;
    }
}

/* ==========================================
   FETCH OPD TOTAL FROM PROJECT ADMIN DATABASE
========================================== */

$opdBookingFee = null;

$projectAdminConfig = __DIR__ . '/../config/hos_projadmin_db.php';

if (!is_file($projectAdminConfig)) {
    die('OPD fee error: config file not found at ' .
        htmlspecialchars($projectAdminConfig, ENT_QUOTES, 'UTF-8'));
}

require_once $projectAdminConfig;

if (
    (!isset($projectAdminConn) || !($projectAdminConn instanceof mysqli)) &&
    isset($conn) && $conn instanceof mysqli
) {
    $projectAdminConn = $conn;
}

if (!isset($projectAdminConn) || !($projectAdminConn instanceof mysqli)) {
    die(
        'OPD fee error: no mysqli connection was created. ' .
        'In hos_projadmin_db.php, assign the connection to $projectAdminConn ' .
        '(or $conn).'
    );
}

$feeResult = mysqli_query(
    $projectAdminConn,
    "SELECT opd_total FROM photo_bank WHERE id = 1 LIMIT 1"
);

if ($feeResult === false) {
    die('OPD fee SQL error: ' .
        htmlspecialchars(mysqli_error($projectAdminConn), ENT_QUOTES, 'UTF-8'));
}

$feeRow = mysqli_fetch_assoc($feeResult);

if (!$feeRow || !array_key_exists('opd_total', $feeRow)) {
    die('OPD fee error: no photo_bank row found with id = 1.');
}

$opdBookingFee = (float) $feeRow['opd_total'];

mysqli_free_result($feeResult);

/* Shared Health Hub user database connection (multidigibooks). */
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$db_host = 'localhost';
$db_user = 'u117643329_multidigibooks';
$db_pass = 'Multi#@123!';
$db_name = 'u117643329_multidigibooks';

$multiCon = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
$patientName = '';
$patientProfileError = '';
$currentUserNumericId = 0;

if (!$multiCon) {
    error_log('OPD page: user profile database connection failed: ' . mysqli_connect_error());
    $patientProfileError = 'Unable to load the patient profile.';
} else {
    mysqli_set_charset($multiCon, 'utf8mb4');

    /* Resolve logged-in patient name & numeric user_id */
    $sessionLoginId = '';
    foreach (['id', 'login_user_id', 'loginUserId', 'user_id', 'userId', 'user_id2', 'user_login_id'] as $sessionKey) {
        if (isset($_SESSION[$sessionKey]) && is_scalar($_SESSION[$sessionKey]) &&
            trim((string) $_SESSION[$sessionKey]) !== '') {
            $sessionLoginId = trim((string) $_SESSION[$sessionKey]);
            break;
        }
    }

    if ($sessionLoginId !== '') {
        $regUidStmt = mysqli_prepare(
            $multiCon,
            "SELECT user_id FROM user_register WHERE id = ? OR choice_id = ? OR user_id = ? LIMIT 1"
        );
        if ($regUidStmt) {
            mysqli_stmt_bind_param($regUidStmt, 'sss', $sessionLoginId, $sessionLoginId, $sessionLoginId);
            if (mysqli_stmt_execute($regUidStmt)) {
                mysqli_stmt_bind_result($regUidStmt, $resolvedUid);
                if (mysqli_stmt_fetch($regUidStmt)) {
                    $currentUserNumericId = (int) $resolvedUid;
                }
            }
            mysqli_stmt_close($regUidStmt);
        }

        $patientStmt = mysqli_prepare(
            $multiCon,
            "SELECT first_name, middle_name, last_name 
             FROM user_profileinfo 
             WHERE login_user_id = ? OR user_id = ? OR id = ? 
             LIMIT 1"
        );

        if ($patientStmt) {
            mysqli_stmt_bind_param($patientStmt, 'sss', $sessionLoginId, $sessionLoginId, $sessionLoginId);
            if (mysqli_stmt_execute($patientStmt)) {
                mysqli_stmt_bind_result($patientStmt, $pfName, $pmName, $plName);
                if (mysqli_stmt_fetch($patientStmt)) {
                    $parts = array_filter([$pfName, $pmName, $plName], static function ($v) {
                        return trim((string) $v) !== '';
                    });
                    $patientName = trim(implode(' ', $parts));
                }
            }
            mysqli_stmt_close($patientStmt);
        }
    }

    if ($patientName === '') {
        $patientProfileError = $sessionLoginId === ''
            ? 'Please sign in to load your patient name.'
            : 'Patient profile name was not found for the signed-in account.';
    }
}

$doctor = [
    'id' => $requestedDoctorId,
    'name' => 'Doctor',
    'role' => 'Medical Specialist',
    'hospital' => 'Hospital',
    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCAhgTQPYCMsZUn8GQbZRb5-BefMx3od0v-F_cFTHVrJ4E65WHdeDk7RXhVu1I47TDiPcey86HauJC-pXfkJadewnFB0HiZ-aZbVIzworTYPrQs2dkrtc8Ji0csMUSOzjo5T16nCXdP5jqQU7JXp-VmhzUkvxeJ6Ix69nS8ocZMtYHhPU8Hg1_7J6ISm9f_8z7uoLrTszkEmBR1xUGkQquStFez5tYL5zyqlqVw2Rvlyzuxn_hmaWR568X6RZLJD14VnDMtaQ6tl1I'
];

$shifts = [];
$pageError = '';
$scheduleRows = [];
$appointments = [];
$leaveRecords = [];

/* Dedicated connection to the hospital management database. */
$scheduleCon = mysqli_connect(
    'localhost',
    'u117643329_hos_management',
    'HospitalManagement@2026',
    'u117643329_hos_management'
);

if (!$scheduleCon) {
    error_log('OPD page: schedule database connection failed: ' . mysqli_connect_error());
    $pageError = 'Unable to connect to the OPD schedule database.';
} else {
    mysqli_set_charset($scheduleCon, 'utf8mb4');

    if ($pageError === '' && $firmId > 0) {
        $sql = "
            SELECT
                id,
                doctor_user_id,
                doctor_user_id2,
                doctor_choice_id,
                medical_firm_id,
                hospital_name,
                opd_booking_from,
                opd_booking_to,
                opd_booking_mode,
                patient_arrival_mode,
                patient_arrival_before_minutes,
                schedule_json
            FROM doctor_weekly_timings
            WHERE medical_firm_id = ?
              AND (? <= 0 OR doctor_user_id = ?)
            ORDER BY id ASC
        ";

        $stmt = mysqli_prepare($scheduleCon, $sql);
        if (!$stmt) {
            error_log('OPD page schedule query prepare failed: ' . mysqli_error($scheduleCon));
            $pageError = 'Unable to load OPD schedules.';
        } else {
            mysqli_stmt_bind_param($stmt, 'iii', $firmId, $requestedDoctorId, $requestedDoctorId);
            if (!mysqli_stmt_execute($stmt)) {
                error_log('OPD page schedule query failed: ' . mysqli_stmt_error($stmt));
                $pageError = 'Unable to load OPD schedules.';
            } else {
                mysqli_stmt_bind_result(
                    $stmt,
                    $scheduleId,
                    $doctorUserId,
                    $doctorUserId2,
                    $doctorChoiceId,
                    $medicalFirmId,
                    $hospitalName,
                    $bookingFrom,
                    $bookingTo,
                    $bookingMode,
                    $arrivalMode,
                    $arrivalMinutes,
                    $scheduleJson
                );

                while (mysqli_stmt_fetch($stmt)) {
                    $decoded = json_decode($scheduleJson, true);
                    $scheduleRows[] = [
                        'id' => (int) $scheduleId,
                        'doctor_user_id' => (int) $doctorUserId,
                        'doctor_user_id2' => (string) $doctorUserId2,
                        'doctor_choice_id' => (string) $doctorChoiceId,
                        'medical_firm_id' => (int) $medicalFirmId,
                        'hospital_name' => (string) $hospitalName,
                        'opd_booking_from' => $bookingFrom,
                        'opd_booking_to' => $bookingTo,
                        'opd_booking_mode' => (string) $bookingMode,
                        'patient_arrival_mode' => (string) $arrivalMode,
                        'patient_arrival_before_minutes' => (int) $arrivalMinutes,
                        'schedule_json' => is_array($decoded) ? $decoded : []
                    ];
                }
            }
            mysqli_stmt_close($stmt);
        }
    } elseif ($pageError === '' && $firmId <= 0) {
        $pageError = 'The medical firm ID is missing from the page URL.';
    }

    /* Resolve Doctor Full Name across doctors, user_register, and user_profileinfo */
    $docUserId       = !empty($scheduleRows[0]['doctor_user_id']) ? (string)$scheduleRows[0]['doctor_user_id'] : (string)$requestedDoctorId;
    $docUserId2      = !empty($scheduleRows[0]['doctor_user_id2']) ? (string)$scheduleRows[0]['doctor_user_id2'] : '';
    $docChoiceId     = !empty($scheduleRows[0]['doctor_choice_id']) ? (string)$scheduleRows[0]['doctor_choice_id'] : '';
    $effectiveDocId  = $requestedDoctorId > 0 ? $requestedDoctorId : (int)$docUserId;
    $effectiveDocStr = $effectiveDocId > 0 ? (string)$effectiveDocId : '';
    $docFullName     = '';
    $docSpecialization = '';

    if ($adminCon && ($effectiveDocId > 0 || $docChoiceId !== '' || $docUserId2 !== '')) {
        $docAdminStmt = mysqli_prepare(
            $adminCon,
            "SELECT * FROM doctors
             WHERE (id = ? AND ? > 0)
                OR (choice_id != '' AND choice_id IN (?, ?, ?))
             LIMIT 1"
        );
        if ($docAdminStmt) {
            mysqli_stmt_bind_param(
                $docAdminStmt,
                'iisss',
                $effectiveDocId,
                $effectiveDocId,
                $docChoiceId,
                $docUserId2,
                $effectiveDocStr
            );
            if (mysqli_stmt_execute($docAdminStmt)) {
                $docRes = mysqli_stmt_get_result($docAdminStmt);
                if ($docRes && ($dRow = mysqli_fetch_assoc($docRes))) {
                    $docFullName = trim((string)(
                        $dRow['doctor_name'] ??
                        $dRow['name'] ??
                        $dRow['full_name'] ??
                        $dRow['doc_name'] ?? ''
                    ));
                    $docSpecialization = trim((string)(
                        $dRow['specialization'] ??
                        $dRow['specialty'] ?? ''
                    ));
                    if ($docChoiceId === '' && !empty($dRow['choice_id'])) {
                        $docChoiceId = trim((string)$dRow['choice_id']);
                    }
                }
            }
            mysqli_stmt_close($docAdminStmt);
        }
    }

    if ($multiCon && ($docFullName === '' || $docChoiceId === '')) {
        $regStmt = mysqli_prepare(
            $multiCon,
            "SELECT user_fname, user_mname, user_lname, choice_id, user_id2
             FROM user_register
             WHERE (choice_id != '' AND choice_id IN (?, ?))
                OR (user_id2 != '' AND user_id2 IN (?, ?))
                OR (user_id > 0 AND user_id IN (?, ?))
                OR (id > 0 AND id IN (?, ?))
             LIMIT 1"
        );

        if ($regStmt) {
            $intDocUserId = (int)$docUserId;
            mysqli_stmt_bind_param(
                $regStmt,
                'ssssiiii',
                $docChoiceId, $docUserId2,
                $docUserId2,  $docChoiceId,
                $effectiveDocId, $intDocUserId,
                $effectiveDocId, $intDocUserId
            );
            if (mysqli_stmt_execute($regStmt)) {
                mysqli_stmt_bind_result($regStmt, $rFirstName, $rMiddleName, $rLastName, $rChoice, $rUid2);
                if (mysqli_stmt_fetch($regStmt)) {
                    if ($docFullName === '') {
                        $parts = array_filter([$rFirstName, $rMiddleName, $rLastName], static function ($v) {
                            return trim((string) $v) !== '';
                        });
                        $docFullName = trim(implode(' ', $parts));
                    }
                    if ($docChoiceId === '' && trim((string)$rChoice) !== '') {
                        $docChoiceId = trim((string)$rChoice);
                    }
                    if ($docUserId2 === '' && trim((string)$rUid2) !== '') {
                        $docUserId2 = trim((string)$rUid2);
                    }
                }
            }
            mysqli_stmt_close($regStmt);
        }
    }

    if ($docFullName === '' && $multiCon) {
        $profStmt = mysqli_prepare(
            $multiCon,
            "SELECT first_name, middle_name, last_name
             FROM user_profileinfo
             WHERE (login_user_id != '' AND login_user_id IN (?, ?))
                OR (user_id != '' AND user_id IN (?, ?, ?))
                OR (id > 0 AND id IN (?, ?))
             LIMIT 1"
        );
        if ($profStmt) {
            $intDocUserId = (int)$docUserId;
            mysqli_stmt_bind_param(
                $profStmt,
                'sssssii',
                $docChoiceId, $docUserId2,
                $docUserId, $effectiveDocStr, $docUserId2,
                $effectiveDocId, $intDocUserId
            );
            if (mysqli_stmt_execute($profStmt)) {
                mysqli_stmt_bind_result($profStmt, $pFname, $pMname, $pLname);
                if (mysqli_stmt_fetch($profStmt)) {
                    $parts = array_filter([$pFname, $pMname, $pLname], static function ($v) {
                        return trim((string) $v) !== '';
                    });
                    $docFullName = trim(implode(' ', $parts));
                }
            }
            mysqli_stmt_close($profStmt);
        }
    }

    if ($docFullName === '' && $adminCon && $docChoiceId !== '') {
        $docByChoiceStmt = mysqli_prepare(
            $adminCon,
            "SELECT doctor_name, name, specialization, specialty FROM doctors WHERE choice_id = ? LIMIT 1"
        );
        if ($docByChoiceStmt) {
            mysqli_stmt_bind_param($docByChoiceStmt, 's', $docChoiceId);
            if (mysqli_stmt_execute($docByChoiceStmt)) {
                $cRes = mysqli_stmt_get_result($docByChoiceStmt);
                if ($cRes && ($cRow = mysqli_fetch_assoc($cRes))) {
                    $docFullName = trim((string)($cRow['doctor_name'] ?? $cRow['name'] ?? ''));
                    if ($docSpecialization === '') {
                        $docSpecialization = trim((string)($cRow['specialization'] ?? $cRow['specialty'] ?? ''));
                    }
                }
            }
            mysqli_stmt_close($docByChoiceStmt);
        }
    }

    $doctor['id'] = $effectiveDocId;
    $doctor['hospital'] = !empty($scheduleRows[0]['hospital_name']) ? $scheduleRows[0]['hospital_name'] : 'Hospital';
    $doctor['name'] = $docFullName !== '' ? $docFullName : ($doctor['id'] > 0 ? 'Dr. #' . $doctor['id'] : 'Doctor');
    if ($docSpecialization !== '' && $docSpecialization !== '-') {
        $doctor['role'] = $docSpecialization;
    }
    $doctor['choice_id'] = $docChoiceId;
    $doctor['user_id2'] = $docUserId2;

    /* Profession photo by choice_id */
    $doctorProfessionPhoto = '';
    if ($multiCon && $docChoiceId !== '') {
        $photoStmt = mysqli_prepare(
            $multiCon,
            "SELECT up.profession_photo
             FROM user_register ur
             INNER JOIN user_professions up ON up.user_id = ur.user_id2
             WHERE ur.choice_id = ?
             ORDER BY up.id DESC
             LIMIT 1"
        );
        if ($photoStmt) {
            mysqli_stmt_bind_param($photoStmt, 's', $docChoiceId);
            if (mysqli_stmt_execute($photoStmt)) {
                $photoResult = mysqli_stmt_get_result($photoStmt);
                $photoRow = $photoResult ? mysqli_fetch_assoc($photoResult) : null;
                if (!empty($photoRow['profession_photo'])) {
                    $doctorProfessionPhoto = '../../' . ltrim($photoRow['profession_photo'], '/');
                    $doctor['image'] = $doctorProfessionPhoto;
                }
            }
            mysqli_stmt_close($photoStmt);
        }
    }

    /* Fetch active leave records for this doctor and hospital */
    $leaveRowsById = [];
    $leaveSql = "
        SELECT
            id,
            hospital_id,
            doctor_user_id,
            doctor_user_id2,
            doctor_choice_id,
            leave_date,
            start_date,
            end_date,
            slot1_off,
            slot2_off,
            slot3_off,
            slot4_off,
            whole_day_off,
            leave_timing
        FROM leave_records
        WHERE hospital_id = ?
          AND is_deleted = 0
          AND status = 'active'
          AND (
              doctor_user_id = ?
              OR doctor_user_id2 = ?
              OR doctor_choice_id = ?
          )
    ";

    $leaveStmt = mysqli_prepare($scheduleCon, $leaveSql);

    if ($leaveStmt) {
        $leaveHospitalId = (string) $firmId;
        $leaveDoctorId = $doctor['id'];
        $leaveDoctorId2 = (string) $docUserId2;
        $leaveChoiceId = (string) $docChoiceId;

        mysqli_stmt_bind_param(
            $leaveStmt,
            'siss',
            $leaveHospitalId,
            $leaveDoctorId,
            $leaveDoctorId2,
            $leaveChoiceId
        );

        if (mysqli_stmt_execute($leaveStmt)) {
            mysqli_stmt_bind_result(
                $leaveStmt,
                $leaveId,
                $leaveHospital,
                $leaveDoctor,
                $leaveDoctor2,
                $leaveChoice,
                $leaveDate,
                $leaveStartDate,
                $leaveEndDate,
                $slot1Off,
                $slot2Off,
                $slot3Off,
                $slot4Off,
                $wholeDayOff,
                $leaveTiming
            );

            while (mysqli_stmt_fetch($leaveStmt)) {
                $leaveRowsById[$leaveId] = [
                    'id' => (int) $leaveId,
                    'hospital_id' => (string) $leaveHospital,
                    'doctor_user_id' => (int) $leaveDoctor,
                    'doctor_user_id2' => (string) $leaveDoctor2,
                    'doctor_choice_id' => (string) $leaveChoice,
                    'leave_date' => (string) $leaveDate,
                    'start_date' => (string) $leaveStartDate,
                    'end_date' => (string) $leaveEndDate,
                    'slot1_off' => (int) $slot1Off,
                    'slot2_off' => (int) $slot2Off,
                    'slot3_off' => (int) $slot3Off,
                    'slot4_off' => (int) $slot4Off,
                    'whole_day_off' => (int) $wholeDayOff,
                    'leave_timing' => (string) $leaveTiming
                ];
            }
        }
        mysqli_stmt_close($leaveStmt);
    }

    $leaveRecords = array_values($leaveRowsById);

    /* Convert each saved weekly day/slot into the structure used by the UI */
    $shiftNumber = 0;
    $dayShiftCounts = [];

    foreach ($scheduleRows as $record) {
        foreach ($record['schedule_json'] as $dayEntry) {
            $dayName = isset($dayEntry['day']) ? (string) $dayEntry['day'] : 'Unspecified day';
            $dayKey  = strtolower(trim($dayName));
            if (!isset($dayShiftCounts[$dayKey])) {
                $dayShiftCounts[$dayKey] = 0;
            }

            $isDayOff = !empty($dayEntry['day_off']);
            $daySlots = (isset($dayEntry['slots']) && is_array($dayEntry['slots']))
                ? $dayEntry['slots']
                : [];

            if ($isDayOff || count($daySlots) === 0) {
                $shiftNumber++;
                $dayShiftCounts[$dayKey]++;
                $shifts[] = [
                    'id' => $shiftNumber,
                    'display_shift_number' => $dayShiftCounts[$dayKey],
                    'database_id' => $record['id'],
                    'doctor_user_id' => $record['doctor_user_id'],
                    'doctor_user_id2' => $record['doctor_user_id2'],
                    'doctor_choice_id' => $record['doctor_choice_id'],
                    'medical_firm_id' => $record['medical_firm_id'],
                    'day' => $dayName,
                    'day_off' => $isDayOff,
                    'name' => 'OPD - ' . $dayName,
                    'type' => $isDayOff ? 'Day Off' : 'No slots configured',
                    'is_test_report' => false,
                    'opd_fee' => (float) $opdBookingFee,
                    'shift_from' => '',
                    'shift_to' => '',
                    'opd_time' => $isDayOff ? 'Day Off' : 'Not specified',
                    'booking_time' => ($record['opd_booking_from'] && $record['opd_booking_to'])
                        ? substr($record['opd_booking_from'], 0, 5) . ' - ' . substr($record['opd_booking_to'], 0, 5)
                        : 'Not specified',
                    'status' => $isDayOff ? 'Day Off' : 'No slots configured',
                    'status_type' => 'closed',
                    'slots_available' => 0,
                    'hospital_name' => $record['hospital_name'],
                    'opd_booking_mode' => $record['opd_booking_mode'],
                    'patient_arrival_mode' => $record['patient_arrival_mode'],
                    'patient_arrival_before_minutes' => $record['patient_arrival_before_minutes'],
                    'slots' => []
                ];
                continue;
            }

            foreach ($daySlots as $savedSlot) {
                $shiftNumber++;
                $dayShiftCounts[$dayKey]++;
                $slotNum = (int)($savedSlot['slot'] ?? 0);
                $displayShiftNum = ($slotNum >= 1 && $slotNum <= 4) ? $slotNum : $dayShiftCounts[$dayKey];

                $from = isset($savedSlot['from']) ? (string) $savedSlot['from'] : '';
                $to = isset($savedSlot['to']) ? (string) $savedSlot['to'] : '';
                $patientCount = isset($savedSlot['patient_count']) ? (int) $savedSlot['patient_count'] : 0;
                $description = isset($savedSlot['description']) ? (string) $savedSlot['description'] : 'General Patient';
                $isTestReport = (strcasecmp(trim($description), 'Patient Test Report') === 0);
                $effectiveShiftFee = $isTestReport ? 0.0 : (float) $opdBookingFee;

                $generatedSlots = [];

                if (
                    preg_match('/^\d{2}:\d{2}$/', $from) &&
                    preg_match('/^\d{2}:\d{2}$/', $to)
                ) {
                    $fromMinutes = ((int) substr($from, 0, 2) * 60) + (int) substr($from, 3, 2);
                    $toMinutes   = ((int) substr($to, 0, 2) * 60) + (int) substr($to, 3, 2);
                    $totalMinutes = $toMinutes - $fromMinutes;

                    if ($patientCount > 0 && $totalMinutes > 0) {
                        for ($i = 0; $i < $patientCount; $i++) {
                            $startMinute = $fromMinutes + (int) floor($i * $totalMinutes / $patientCount);
                            $endMinute   = $fromMinutes + (int) floor(($i + 1) * $totalMinutes / $patientCount);

                            $generatedSlots[] = [
                                'time' => sprintf(
                                    '%02d.%02d - %02d.%02d',
                                    intdiv($startMinute, 60) % 24,
                                    $startMinute % 60,
                                    intdiv($endMinute, 60) % 24,
                                    $endMinute % 60
                                ),
                                'status' => 'Available',
                                'status_type' => 'available'
                            ];
                        }
                    }
                }

                $shifts[] = [
                    'id' => $shiftNumber,
                    'display_shift_number' => $displayShiftNum,
                    'database_id' => $record['id'],
                    'doctor_user_id' => $record['doctor_user_id'],
                    'doctor_user_id2' => $record['doctor_user_id2'],
                    'doctor_choice_id' => $record['doctor_choice_id'],
                    'medical_firm_id' => $record['medical_firm_id'],
                    'day' => $dayName,
                    'day_off' => false,
                    'name' => 'OPD - ' . $dayName,
                    'type' => $description,
                    'is_test_report' => $isTestReport,
                    'opd_fee' => $effectiveShiftFee,
                    'shift_from' => $from,
                    'shift_to' => $to,
                    'opd_time' => ($from !== '' && $to !== '') ? $from . ' - ' . $to : 'Not specified',
                    'booking_time' => ($record['opd_booking_from'] && $record['opd_booking_to'])
                        ? substr($record['opd_booking_from'], 0, 5) . ' - ' . substr($record['opd_booking_to'], 0, 5)
                        : 'Use configured shift time',
                    'status' => 'Schedule Available',
                    'status_type' => 'open',
                    'slots_available' => $patientCount,
                    'schedule_slot_number' => $slotNum,
                    'hospital_name' => $record['hospital_name'],
                    'opd_booking_mode' => $record['opd_booking_mode'],
                    'patient_arrival_mode' => $record['patient_arrival_mode'],
                    'patient_arrival_before_minutes' => $record['patient_arrival_before_minutes'],
                    'slots' => $generatedSlots
                ];
            }
        }
    }

    /* Deduplicate shifts per (weekday, shift number) and sort */
    $uniqueShiftsByDaySlot = [];
    foreach ($shifts as $oneShift) {
        $dayKey  = strtolower(trim((string) ($oneShift['day'] ?? '')));
        $slotKey = (int) ($oneShift['display_shift_number'] ?? $oneShift['id']);
        $uniqueShiftsByDaySlot[$dayKey . '_' . $slotKey] = $oneShift;
    }
    $shifts = array_values($uniqueShiftsByDaySlot);

    usort($shifts, function ($a, $b) {
        $shiftA = (int) ($a['display_shift_number'] ?? $a['schedule_slot_number'] ?? $a['id'] ?? 0);
        $shiftB = (int) ($b['display_shift_number'] ?? $b['schedule_slot_number'] ?? $b['id'] ?? 0);

        if ($shiftA !== $shiftB) {
            return $shiftA <=> $shiftB;
        }

        $startA = preg_match('/(\d{1,2}[:.]\d{2})/', (string) ($a['opd_time'] ?? ''), $mA)
            ? str_replace('.', ':', $mA[1])
            : '99:99';
        $startB = preg_match('/(\d{1,2}[:.]\d{2})/', (string) ($b['opd_time'] ?? ''), $mB)
            ? str_replace('.', ':', $mB[1])
            : '99:99';

        if ($startA !== $startB) {
            return strcmp($startA, $startB);
        }

        return ((int) ($a['id'] ?? 0)) <=> ((int) ($b['id'] ?? 0));
    });

    /* Load existing appointments for this doctor and hospital */
    $appointmentDoctorId = $requestedDoctorId > 0
        ? $requestedDoctorId
        : (int) ($scheduleRows[0]['doctor_user_id'] ?? 0);

    if ($pageError === '' && $appointmentDoctorId > 0 && $firmId > 0) {
        $appointmentSql = "
            SELECT appointment_date, slot_start, slot_end, status, patient_user_id
            FROM opd_appointments
            WHERE medical_firm_id = ?
              AND doctor_user_id = ?
              AND status <> 'cancelled'
        ";

        $appointmentStmt = mysqli_prepare($scheduleCon, $appointmentSql);
        if ($appointmentStmt) {
            mysqli_stmt_bind_param($appointmentStmt, 'ii', $firmId, $appointmentDoctorId);

            if (mysqli_stmt_execute($appointmentStmt)) {
                mysqli_stmt_bind_result(
                    $appointmentStmt,
                    $appointmentDate,
                    $appointmentStart,
                    $appointmentEnd,
                    $appointmentStatus,
                    $appointmentPatientUserId
                );

                while (mysqli_stmt_fetch($appointmentStmt)) {
                    $appointments[] = [
                        'date' => (string) $appointmentDate,
                        'start' => (string) $appointmentStart,
                        'end' => (string) $appointmentEnd,
                        'status' => (string) $appointmentStatus,
                        'patient_user_id' => (int) $appointmentPatientUserId
                    ];
                }
            }

            mysqli_stmt_close($appointmentStmt);
        }
    }

    /* Mark slots overlapping saved appointments for today's initially selected date */
    $initialAppointmentDate = date('Y-m-d');

    foreach ($shifts as &$shiftForStatus) {
        if (empty($shiftForStatus['slots']) || !is_array($shiftForStatus['slots'])) {
            continue;
        }

        $shiftStartMin = (preg_match('/^\d{2}:\d{2}$/', (string)($shiftForStatus['shift_from'] ?? '')))
            ? ((int)substr($shiftForStatus['shift_from'], 0, 2) * 60 + (int)substr($shiftForStatus['shift_from'], 3, 2))
            : null;
        $shiftEndMin = (preg_match('/^\d{2}:\d{2}$/', (string)($shiftForStatus['shift_to'] ?? '')))
            ? ((int)substr($shiftForStatus['shift_to'], 0, 2) * 60 + (int)substr($shiftForStatus['shift_to'], 3, 2))
            : null;

        $userAlreadyBookedShiftToday = false;
        if ($currentUserNumericId > 0 && $shiftStartMin !== null && $shiftEndMin !== null && $shiftEndMin > $shiftStartMin) {
            foreach ($appointments as $apptCheck) {
                if (($apptCheck['date'] ?? '') !== $initialAppointmentDate) continue;
                if (($apptCheck['status'] ?? '') === 'cancelled') continue;
                if ((int)($apptCheck['patient_user_id'] ?? 0) !== $currentUserNumericId) continue;

                $aStartText = substr((string)($apptCheck['start'] ?? ''), 0, 5);
                $aEndText   = substr((string)($apptCheck['end'] ?? ''), 0, 5);
                if (!preg_match('/^\d{2}:\d{2}$/', $aStartText) || !preg_match('/^\d{2}:\d{2}$/', $aEndText)) continue;

                $aStartMin = ((int)substr($aStartText, 0, 2) * 60) + (int)substr($aStartText, 3, 2);
                $aEndMin   = ((int)substr($aEndText, 0, 2) * 60) + (int)substr($aEndText, 3, 2);
                if ($aStartMin < $shiftEndMin && $aEndMin > $shiftStartMin) {
                    $userAlreadyBookedShiftToday = true;
                    break;
                }
            }
        }

        foreach ($shiftForStatus['slots'] as &$slotForStatus) {
            $slotTimeParts = preg_split('/\s*-\s*/', (string) ($slotForStatus['time'] ?? ''));
            if (!is_array($slotTimeParts) || count($slotTimeParts) !== 2) {
                continue;
            }

            $slotStartText = str_replace('.', ':', trim($slotTimeParts[0]));
            $slotEndText = str_replace('.', ':', trim($slotTimeParts[1]));

            if (!preg_match('/^\d{2}:\d{2}$/', $slotStartText) ||
                !preg_match('/^\d{2}:\d{2}$/', $slotEndText)) {
                continue;
            }

            $slotStartMinutes = ((int) substr($slotStartText, 0, 2) * 60) + (int) substr($slotStartText, 3, 2);
            $slotEndMinutes = ((int) substr($slotEndText, 0, 2) * 60) + (int) substr($slotEndText, 3, 2);

            $isBookedByAny = false;
            foreach ($appointments as $appointment) {
                if (($appointment['date'] ?? '') !== $initialAppointmentDate ||
                    ($appointment['status'] ?? '') === 'cancelled') {
                    continue;
                }

                $appointmentStartText = substr((string) ($appointment['start'] ?? ''), 0, 5);
                $appointmentEndText = substr((string) ($appointment['end'] ?? ''), 0, 5);

                if (!preg_match('/^\d{2}:\d{2}$/', $appointmentStartText) ||
                    !preg_match('/^\d{2}:\d{2}$/', $appointmentEndText)) {
                    continue;
                }

                $appointmentStartMinutes = ((int) substr($appointmentStartText, 0, 2) * 60) + (int) substr($appointmentStartText, 3, 2);
                $appointmentEndMinutes = ((int) substr($appointmentEndText, 0, 2) * 60) + (int) substr($appointmentEndText, 3, 2);

                if ($slotStartMinutes < $appointmentEndMinutes && $slotEndMinutes > $appointmentStartMinutes) {
                    $slotForStatus['status'] = 'Booked';
                    $slotForStatus['status_type'] = 'booked';
                    $isBookedByAny = true;
                    break;
                }
            }

            if (!$isBookedByAny && $userAlreadyBookedShiftToday) {
                $slotForStatus['status'] = 'Unavailable';
                $slotForStatus['status_type'] = 'unavailable';
            }
        }
        unset($slotForStatus);
    }
    unset($shiftForStatus);

    mysqli_close($scheduleCon);
}

if (count($shifts) === 0 && $pageError === '') {
    $pageError = $requestedDoctorId > 0
        ? 'No OPD schedule records were found for this doctor at this hospital.'
        : 'No OPD schedule records were found for this medical firm.';
}

$todayWeekday = strtolower(date('l'));
$availableSlotCount = 0;
foreach ($shifts as $oneShift) {
    if (empty($oneShift['day_off']) && strtolower(trim((string)($oneShift['day'] ?? ''))) === $todayWeekday) {
        if (!empty($oneShift['slots']) && is_array($oneShift['slots'])) {
            foreach ($oneShift['slots'] as $oneSlot) {
                if (($oneSlot['status_type'] ?? '') === 'available') {
                    $availableSlotCount++;
                }
            }
        } else {
            $availableSlotCount += (int) $oneShift['slots_available'];
        }
    }
}

if (isset($multiCon) && $multiCon instanceof mysqli) {
    mysqli_close($multiCon);
}

function opd_escape($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html class="light" lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport">
    <title>OPD Booking - Health Hub</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

    <!-- Tailwind Config -->
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "on-surface-variant": "#434654",
                        "surface-bright": "#f8f9ff",
                        "surface-tint": "#0c56d0",
                        "primary-fixed": "#dae2ff",
                        "on-error-container": "#93000a",
                        "error-container": "#ffdad6",
                        "on-error": "#ffffff",
                        "on-tertiary-container": "#ffc5c0",
                        "surface-container-high": "#dce9ff",
                        tertiary: "#8c0013",
                        "inverse-primary": "#b2c5ff",
                        "surface-container-low": "#eff4ff",
                        "tertiary-fixed-dim": "#ffb3ae",
                        "on-secondary": "#ffffff",
                        outline: "#737685",
                        "on-secondary-fixed-variant": "#004e5d",
                        "on-background": "#0b1c30",
                        "tertiary-container": "#b51220",
                        "tertiary-fixed": "#ffdad7",
                        "surface-dim": "#cbdbf5",
                        "surface-container-highest": "#d3e4fe",
                        "surface-container": "#e5eeff",
                        surface: "#f8f9ff",
                        "on-primary-container": "#c4d2ff",
                        "on-primary-fixed-variant": "#0040a2",
                        secondary: "#00687a",
                        "primary-fixed-dim": "#b2c5ff",
                        "on-tertiary-fixed": "#410004",
                        "on-tertiary": "#ffffff",
                        "secondary-fixed": "#adecff",
                        "inverse-surface": "#213145",
                        primary: "#003d9b",
                        "surface-container-lowest": "#ffffff",
                        "inverse-on-surface": "#eaf1ff",
                        error: "#ba1a1a",
                        background: "#f8f9ff",
                        "secondary-container": "#6ae1ff",
                        "on-surface": "#0b1c30",
                        "on-primary": "#ffffff",
                        "primary-container": "#0052cc",
                        "on-secondary-container": "#006374",
                        "on-primary-fixed": "#001848",
                        "surface-variant": "#d3e4fe",
                        "outline-variant": "#c3c6d6",
                        "on-secondary-fixed": "#001f26",
                        "secondary-fixed-dim": "#5dd6f3",
                        "on-tertiary-fixed-variant": "#930014"
                    },
                    borderRadius: {
                        DEFAULT: "0.25rem",
                        lg: "0.5rem",
                        xl: "0.75rem",
                        full: "9999px"
                    },
                    spacing: {
                        "margin-mobile": "8px",
                        "margin-desktop": "40px",
                        base: "8px",
                        gutter: "24px",
                        "container-max": "1280px"
                    },
                    fontFamily: {
                        "headline-md": ["Inter"],
                        "label-sm": ["Inter"],
                        "label-md": ["Inter"],
                        "display-lg": ["Inter"],
                        "headline-lg-mobile": ["Inter"],
                        "headline-lg": ["Inter"],
                        "body-md": ["Inter"],
                        "body-lg": ["Inter"]
                    }
                }
            }
        };
    </script>

    <!-- CSS -->
    <link rel="stylesheet" href="../css/opd-booking.css">
</head>

<body class="bg-background font-body-md text-on-surface min-h-screen flex flex-col overflow-x-hidden">

<!-- NAVBAR -->
<nav class="fixed top-0 w-full z-50 bg-surface/70 backdrop-blur-xl shadow-sm">
    <div class="opd-nav-inner relative flex justify-between items-center px-3 sm:px-4 md:px-margin-desktop py-3 sm:py-4 max-w-container-max mx-auto">
        <div class="flex items-center gap-8">
            <a href="index.php" class="font-headline-md text-headline-md font-bold text-primary">
                Health Hub
            </a>
        </div>

        <div class="hidden md:flex items-center gap-8 absolute left-1/2 -translate-x-1/2">
            <a class="text-primary dark:text-primary-fixed font-bold border-b-2 border-primary transition-colors duration-200 py-1" href="index.php">
                Home
            </a>
            <a class="text-on-surface-variant dark:text-outline-variant hover:text-primary transition-colors duration-200" href="specialists.php">
                Specialists
            </a>
            <a class="text-on-surface-variant dark:text-outline-variant hover:text-primary transition-colors duration-200" href="find-a-doctor.php">
                Find a Doctor
            </a>
        </div>
    </div>
</nav>

<!-- MAIN -->
<main class="opd-main mt-16 sm:mt-20 md:mt-24 px-2 sm:px-4 md:px-margin-desktop max-w-container-max mx-auto w-full pb-12 flex flex-col gap-4 sm:gap-6 md:gap-8">

    <!-- PAGE HEADER -->
    <header class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 sm:gap-6">
        <div class="flex flex-col gap-1 w-full">
            <h1 class="opd-title text-1xl sm:text-2xl md:text-3xl font-extrabold text-black leading-tight">
                OPD Booking - <?= htmlspecialchars($doctor["name"]) ?>
            </h1>
            <p class="text-on-surface-variant font-label-md text-xs sm:text-sm">
                Schedule clinical appointments with precision and ease.
            </p>
            <h2 id="availableSlotsCount" class="mt-2 text-lg sm:text-[20px] font-semibold text-green-700">
                Appointment Slots Available = <?= (int) $availableSlotCount ?>
            </h2>
        </div>

        <!-- DOCTOR CARD -->
        <div class="doctor-card bg-surface-container-lowest p-3 sm:p-5 rounded-xl shadow-sm border border-outline-variant flex flex-row items-center gap-3.5 sm:gap-5 w-full md:w-auto">
            <div class="w-14 h-14 sm:w-18 sm:h-18 rounded-xl overflow-hidden shadow-inner flex-shrink-0">
                <img class="w-full h-full object-cover" src="<?= htmlspecialchars($doctor["image"]) ?>" alt="<?= htmlspecialchars($doctor["name"]) ?>">
            </div>
            <div class="flex flex-col gap-1 min-w-0 flex-1">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="doctor-name font-headline-md text-primary text-base sm:text-xl font-bold truncate">
                        <?= htmlspecialchars($doctor["name"]) ?>
                    </span>
                </div>
            </div>
        </div>
    </header>

    <!-- DATE FILTER -->
    <section class="date-filter flex items-center justify-start bg-surface-container-low p-2 sm:p-4 rounded-xl border border-outline-variant/30 w-full overflow-hidden">
        <div class="date-picker flex items-center bg-surface-container-lowest rounded-lg border border-outline-variant p-1 shadow-sm w-full sm:w-auto justify-between">
            <button class="p-1 sm:p-2 hover:bg-surface-container rounded-md transition-colors text-on-surface-variant hover:text-primary flex items-center justify-center cursor-pointer" id="previousDateButton" type="button" aria-label="Previous date">
                <span class="material-symbols-outlined text-[18px] sm:text-[20px] font-bold">chevron_left</span>
            </button>

            <div class="date-display relative flex items-center px-2 sm:px-4 gap-2 sm:gap-4 border-x border-outline-variant/30 flex-grow sm:flex-grow-0 sm:min-w-[180px] justify-between">
                <div class="flex flex-col items-center flex-grow select-none">
                    <span class="text-[9px] sm:text-[10px] text-outline uppercase font-bold tracking-wider" id="selectedDateLabel">Today</span>
                    <span class="text-xs sm:text-label-md font-bold text-on-surface" data-selected-date><?= date('d M Y') ?></span>
                </div>
                <div class="relative cursor-pointer p-1 rounded-md hover:bg-surface-container text-primary flex items-center justify-center transition-colors">
                    <span class="material-symbols-outlined text-[18px] sm:text-[20px]">calendar_today</span>
                    <input class="absolute inset-0 opacity-0 cursor-pointer w-full h-full p-0 border-0" id="appointmentDateInput" type="date">
                </div>
            </div>

            <button class="p-1 sm:p-2 hover:bg-surface-container rounded-md transition-colors text-on-surface-variant hover:text-primary flex items-center justify-center cursor-pointer" id="nextDateButton" type="button" aria-label="Next date">
                <span class="material-symbols-outlined text-[18px] sm:text-[20px] font-bold">chevron_right</span>
            </button>
        </div>
    </section>
    
    <div id="leaveMessage" class="hidden bg-red-50 border border-red-200 rounded-xl p-5 text-center my-4">
        <div class="text-red-700 font-bold text-lg">
            Doctor Unavailable
        </div>
        <p id="leaveMessageText" class="text-red-600 text-sm mt-2">
            The doctor is unavailable on this date due to a scheduled full-day leave. Please select another date.
        </p>
    </div>
<p id="opdImportantNotice" class=" mt-[-10px] mb-[-10px] text-[13px] text-on-surface-variant leading-4">
                <strong class="text-on-surface font-semibold">Important:</strong> Please note that your scheduled OPD appointment time may be subject to change to facilitate the monitoring of critically ill patients.
            </p>
    <!-- SHIFT DROPDOWN -->
    <section id="shiftDropdownSection" class="flex flex-col gap-2 bg-surface-container-lowest p-2.5 sm:p-4 rounded-xl border border-outline-variant shadow-sm w-full overflow-hidden">
        <label for="shiftFilterDropdown" class="font-bold text-primary flex items-center gap-1.5 text-xs sm:text-base">
            <span class="material-symbols-outlined text-[18px] sm:text-[20px]">schedule</span>
            Select Shift:
        </label>
        
        
        <div class="relative w-full min-w-0">
            <select
                id="shiftFilterDropdown"
                onchange="handleShiftSelect(this.value)"
                class="w-full min-w-0 max-w-full text-ellipsis truncate px-2.5 py-2 sm:px-4 sm:py-2.5 bg-surface-container-low border border-outline-variant rounded-xl text-on-surface font-semibold text-xs sm:text-[15px] focus:outline-none focus:ring-2 focus:ring-primary shadow-sm cursor-pointer"
            >
                <?php foreach ($shifts as $idx => $s): ?>
                    <option
                        value="<?= $s["id"] ?>"
                        data-day="<?= strtolower($s["day"]) ?>"
                        <?= $idx === 0 ? 'selected' : '' ?>
                    >
                        <?= opd_escape($s["day"]) ?>  ●  Shift <?= (int) $s["display_shift_number"] ?>  ●  <?= opd_escape($s["type"]) ?>  ●  <?= opd_escape($s["opd_time"]) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </section>
    
    

    <!-- CONTENT -->
    <div id="shiftContentSection" class="w-full">
        <?php foreach ($shifts as $idx => $shift): ?>
            <?php $isInitialVisible = ($idx === 0); ?>

            <!-- SHIFT CONTAINER -->
            <div id="shift-container-<?= $shift["id"] ?>" class="shift-wrapper flex flex-col w-full <?= $isInitialVisible ? '' : 'hidden' ?>">

                <!-- VIEW DETAILS LINK -->
                <div class="flex justify-start mb-2">
                    <button
                        onclick="openBookingDetails(<?= $shift['id'] ?>)"
                        class="inline-flex items-center gap-1 px-2.5 py-1 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-800 font-bold text-xs sm:text-[15px] underline decoration-2 underline-offset-4 rounded-lg shadow-sm transition-all cursor-pointer"
                        type="button"
                    >
                        View Details
                    </button>
                </div>

                <!-- RESPONSIVE SLOT CONTAINER -->
                <div id="shift<?= $shift["id"] ?>" class="w-full mb-8">
                    <?php if (!empty($shift["slots"])): ?>
                        <div class="w-full bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant overflow-hidden">
                            
                            <!-- TABLE HEADER ROW -->
                            <div class="slot-row header-row bg-surface-container border-b border-outline-variant font-semibold text-xs sm:text-sm text-on-surface flex items-center justify-between px-3 sm:px-6 py-2.5">
                                <div class="col-time text-left">Time Slot</div>
                                <div class="col-status text-center">Status</div>
                                <div class="col-action text-right">Action</div>
                            </div>

                            <!-- ROWS LIST -->
                            <div class="divide-y divide-outline-variant/30">
                                <?php foreach ($shift["slots"] as $slot): ?>
                                    <?php
                                    $isAvailable = $slot["status_type"] === "available";
                                    $isChecked   = $slot["status_type"] === "checked";
                                    $isAbsent    = $slot["status_type"] === "absent";
                                    $isBooked    = $slot["status_type"] === "booked";
                                    ?>
                                    <div class="slot-row flex items-center justify-between px-3 sm:px-6 py-2.5 sm:py-3.5 <?= $isAvailable ? 'hover:bg-surface-container-low transition-colors' : 'bg-surface-container-lowest/50 opacity-80' ?>">
                                        
                                        <!-- TIME SLOT -->
                                        <div class="col-time flex items-center gap-1.5 sm:gap-2">
                                            <div class="w-2 h-2 rounded-full shrink-0 <?= $isAvailable ? 'bg-green-700' : ($isBooked ? 'bg-error' : ($isChecked ? 'bg-orange-700' : 'bg-slate-400')) ?>"></div>
                                            <span class="font-bold text-xs sm:text-base tracking-tight <?= $isAvailable ? 'text-green-700' : ($isChecked ? 'text-orange-700' : ($isBooked ? 'text-red-700' : 'text-slate-500')) ?>">
                                                <?= htmlspecialchars($slot["time"]) ?>
                                            </span>
                                        </div>

                                        <!-- STATUS BADGE -->
                                        <div class="col-status text-center">
                                            <?php if ($isAvailable): ?>
                                                <span class="inline-block px-1.5 sm:px-3 py-0.5 rounded-full text-[10px] sm:text-xs font-bold bg-green-100 text-green-700 border border-green-200">
                                                    Available
                                                </span>
                                            <?php elseif ($isChecked): ?>
                                                <span class="inline-block px-1.5 sm:px-3 py-0.5 rounded-full text-[10px] sm:text-xs font-bold bg-orange-100 text-orange-700 border border-orange-200">
                                                    Checked
                                                </span>
                                            <?php elseif ($isAbsent): ?>
                                                <span class="inline-block px-1.5 sm:px-3 py-0.5 rounded-full text-[10px] sm:text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                                    Absent
                                                </span>
                                            <?php elseif ($isBooked): ?>
                                                <span class="inline-block px-1.5 sm:px-3 py-0.5 rounded-full text-[10px] sm:text-xs font-bold bg-red-100 text-red-700 border border-red-200">
                                                    Booked
                                                </span>
                                            <?php else: ?>
                                                <span class="inline-block px-1.5 sm:px-3 py-0.5 rounded-full text-[10px] sm:text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                                    Unavailable
                                                </span>
                                            <?php endif; ?>
                                        </div>

                                        <!-- ACTION BUTTON -->
                                        <div class="col-action text-right">
                                            <?php if ($isAvailable): ?>
                                                <button
                                                    class="bg-green-700 text-white px-2 sm:px-4 py-1.5 rounded-md text-[11px] sm:text-xs font-semibold hover:bg-green-800 transition-all shadow-sm cursor-pointer"
                                                    onclick="
    setPatientArrivalMessage(
        this.dataset.arrivalMode,
        this.dataset.arrivalMinutes
    );
    openBookingModal(
        '<?= htmlspecialchars($slot["time"], ENT_QUOTES, "UTF-8") ?>',
        <?= (int)$shift["id"] ?>
    );
"
                                                    data-arrival-mode="<?= htmlspecialchars($shift['patient_arrival_mode'], ENT_QUOTES, 'UTF-8') ?>"
                                                    data-arrival-minutes="<?= (int)$shift['patient_arrival_before_minutes'] ?>"
                                                    type="button"
                                                >
                                                    Book Slot
                                                </button>
                                            <?php else: ?>
                                                <button
                                                    class="bg-outline-variant/30 text-on-surface-variant/40 px-2 sm:px-3 py-1.5 rounded-md text-[11px] sm:text-xs font-medium cursor-not-allowed"
                                                    disabled
                                                >
                                                    Unavailable
                                                </button>
                                            <?php endif; ?>
                                        </div>

                                    </div>
                                <?php endforeach; ?>
                            </div>

                        </div>
                    <?php else: ?>
                        <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant p-4 text-center text-on-surface-variant text-xs sm:text-sm">
                            <?= !empty($shift["day_off"]) ? "This doctor is marked off on " . opd_escape($shift["day"]) . "." : "No appointment intervals are configured for this shift." ?>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        <?php endforeach; ?>
    </div>
</main>

<!-- FOOTER -->
<footer class="opd-footer bg-surface-container-lowest py-6 sm:py-10 mt-auto border-t border-outline-variant">
    <div class="opd-footer-inner flex flex-col md:flex-row justify-between items-center px-3 sm:px-4 md:px-margin-desktop max-w-container-max mx-auto gap-4 sm:gap-8 text-center md:text-left">
        <div class="flex flex-col gap-0.5 items-center md:items-start">
            <span class="font-headline-md text-primary font-bold text-sm sm:text-base">Health Hub</span>
            <p class="text-on-surface-variant font-label-md text-[11px] sm:text-xs">
                Empowering healthcare through clinical precision.
            </p>
        </div>

        <div class="footer-links flex gap-4 sm:gap-8 flex-wrap justify-center text-[11px] sm:text-xs">
            <a class="text-on-surface-variant hover:text-primary transition-colors" href="#">Privacy Policy</a>
            <a class="text-on-surface-variant hover:text-primary transition-colors" href="#">Terms of Service</a>
            <a class="text-on-surface-variant hover:text-primary transition-colors" href="#">Support</a>
        </div>

        <p class="text-on-surface-variant text-[11px] sm:text-xs">
            © <?= date('Y') ?> Health Hub Medical Systems.
        </p>
    </div>
</footer>

<!-- MODAL OVERLAY -->
<div class="fixed inset-0 bg-on-background/60 backdrop-blur-sm z-[60] flex items-center justify-center hidden opacity-0 transition-opacity duration-300 p-3" id="modalOverlay">
    <div class="bg-surface-container-lowest rounded-2xl p-5 sm:p-7 max-w-md w-full shadow-2xl scale-95 transition-transform duration-300 hidden" id="confirmModal">
        <div class="flex flex-col items-center text-center gap-2.5">
            <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center">
                <span class="material-symbols-outlined text-primary text-2xl">book_online</span>
            </div>

            <h2 class="font-bold text-base sm:text-lg text-on-surface">Confirm OPD Booking</h2>
            <p class="text-xs text-on-surface-variant">
                Do you want to book this OPD slot for the following details?
            </p>
            
            <div class="w-full text-center mt-1">
                <p class="text-base sm:text-lg font-bold text-sky-500">
                    Patient: <?= opd_escape($patientName !== '' ? $patientName : 'Name unavailable') ?>
                </p>
                <?php if ($patientProfileError !== ''): ?>
                    <p class="text-xs text-red-600 mt-1" role="alert"><?= opd_escape($patientProfileError) ?></p>
                <?php endif; ?>
            </div>

            <input
                type="hidden"
                id="patientFullName"
                name="patientFullName"
                value="<?= opd_escape($patientName) ?>"
            >

            <p id="bookingError" class="hidden text-red-600 text-xs mt-2" role="alert"></p>

            <div class="w-full bg-slate-50 rounded-xl border border-slate-200 p-3 mt-1 text-left text-xs">
                <div class="flex justify-between mb-1.5">
                    <span class="text-gray-500">Doctor</span>
                    <span class="font-semibold text-gray-800" id="modalDoctorName"><?= htmlspecialchars($doctor["name"]) ?></span>
                </div>
                <div class="flex justify-between mb-1.5">
                    <span class="text-gray-500">Date</span>
                    <span class="font-semibold text-gray-800" data-selected-date><?= date('d M Y') ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Time</span>
                    <span class="font-bold text-blue-700" id="selectedTimeDisplay">13:00</span>
                </div>
            </div>

            <p
                id="patientArrivalMessage"
                class="mt-1 text-[11px] font-semibold text-red-600 leading-4"
            >
                Please arrive at your Appointment Time Slot.
            </p>

            <p id="opdBookingFeeNote" class="mt-2 text-[11px] font-semibold text-green-700 leading-4">
                Note: ₹<?= number_format((float) $opdBookingFee, 2) ?> will be debited from your DigiBalance account as a processing fee for confirmation of Appointment.
            </p>
            
            <p id="opdImportantNotice" class="mt-1.5 text-[11px] text-on-surface-variant leading-4">
                <strong class="text-on-surface font-semibold">Important:</strong> Please note that your scheduled OPD appointment time may be subject to change to facilitate the monitoring of critically ill patients.
            </p>

            <div class="grid grid-cols-2 gap-2.5 w-full mt-3">
                <button class="py-2 rounded-xl bg-surface-container-highest text-on-surface font-bold text-xs hover:bg-outline-variant transition-colors cursor-pointer" onclick="closeModals()" type="button">
                    Cancel
                </button>
                <button class="py-2 rounded-xl bg-green-600 text-white font-bold text-xs hover:bg-green-700 transition-colors shadow-md cursor-pointer"
                    id="confirmBookingButton"
                    onclick="confirmBooking()"
                    type="button" <?= $patientName === '' ? 'disabled title="Please sign in with a patient profile to book."' : '' ?>>
                    Confirm Booking
                </button>
            </div>
        </div>
    </div>

    <div class="bg-surface-container-lowest rounded-2xl p-5 sm:p-7 max-w-md w-full shadow-2xl scale-95 transition-transform duration-300 hidden" id="successModal">
        <div class="flex flex-col items-center text-center gap-2.5">
            <div class="w-14 h-14 rounded-full bg-green-100 flex items-center justify-center">
                <span class="material-symbols-outlined text-green-600 text-3xl font-bold">check_circle</span>
            </div>

            <h2 class="font-bold text-base sm:text-lg text-on-surface">Booking Successful!</h2>
            <p class="text-xs text-on-surface-variant">
                Your appointment has been confirmed.
            </p>

            <p
                id="successTimeSlot"
                class="mt-1 text-xs sm:text-sm font-bold text-green-600 leading-5"
            ></p>

            <p
                id="successArrivalMessage"
                class="text-xs font-semibold text-red-600 leading-5"
            ></p>

            <button class="w-full mt-3 py-2 rounded-xl bg-primary text-white font-bold text-xs hover:bg-primary-container transition-colors cursor-pointer" onclick="closeModals()" type="button">
                OK, Great!
            </button>
        </div>
    </div>
</div>

<!-- TOAST -->
<div class="fixed bottom-4 left-1/2 -translate-x-1/2 z-[100] px-3.5 py-2 bg-inverse-surface text-inverse-on-surface rounded-full shadow-xl flex items-center gap-2 translate-y-20 opacity-0 transition-all duration-300 max-w-[95%]" id="toast">
    <span class="material-symbols-outlined text-error text-[16px]">error</span>
    <span class="text-xs font-medium">Booking cancelled. Slot remains available.</span>
</div>

<!-- DETAILS MODAL -->
<div id="bookingDetailsModal" class="fixed inset-0 hidden bg-black/40 z-[70] items-center justify-center p-3">
    <div class="bg-white rounded-2xl p-5 w-[360px] max-w-[95%] shadow-2xl relative">
        <button
            onclick="closeBookingDetails()"
            class="absolute top-3.5 right-3.5 text-gray-400 hover:text-gray-600 transition-colors cursor-pointer"
            type="button"
            aria-label="Close"
        >
            <span class="material-symbols-outlined text-[20px]">close</span>
        </button>

        <h2 class="text-base sm:text-lg font-bold text-[#0B4DA2] mb-3">
            Booking Details
        </h2>

        <div class="space-y-2 text-xs">
            <div class="flex justify-between items-center">
                <span class="text-gray-500 font-medium">Allowed Booking Time</span>
                <span id="bookingTime" class="font-bold text-gray-900">
                    10.00 – 13.00
                </span>
            </div>

            <div class="flex justify-between items-center">
                <span class="text-gray-500 font-medium">Status</span>
                <span id="bookingStatus" class="font-semibold text-emerald-600">
                    Booking Open
                </span>
            </div>
        </div>
    </div>
</div>

<!-- INSUFFICIENT DIGIBALANCE MODAL -->
<div id="insufficientBalanceModal" class="fixed inset-0 hidden bg-black/50 backdrop-blur-xs z-[80] items-center justify-center p-4">
    <div class="bg-white rounded-2xl p-6 sm:p-7 w-[380px] max-w-[95%] shadow-2xl relative text-center">
        <button
            onclick="closeInsufficientBalanceModal()"
            class="absolute top-3.5 right-3.5 w-8 h-8 rounded-full flex items-center justify-center text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition-colors cursor-pointer"
            type="button"
            aria-label="Close"
        >
            <span class="material-symbols-outlined text-[20px]">close</span>
        </button>

        <div class="w-12 h-12 rounded-full bg-red-50 flex items-center justify-center mx-auto mb-3">
            <span class="material-symbols-outlined text-red-600 text-2xl">account_balance_wallet</span>
        </div>

        <h3 class="text-base sm:text-lg font-bold text-gray-900 mb-2">
            Insufficient DigiBalance
        </h3>

        <p id="insufficientBalanceText" class="text-xs sm:text-sm text-red-600 font-medium leading-relaxed mb-5">
            Insufficient DigiBalance. You need at least ₹110.00 to book this appointment.
        </p>

        <button
            onclick="closeInsufficientBalanceModal()"
            class="w-full py-2.5 rounded-xl bg-primary hover:bg-primary-container text-white font-bold text-xs sm:text-sm transition-colors cursor-pointer"
            type="button"
        >
            OK
        </button>
    </div>
</div>

<!-- PASS PHP DATA TO JS -->
<script>
    window.opdDoctorInfo = <?= json_encode($doctor, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    window.shiftsData = <?= json_encode($shifts, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    window.baseOpdBookingFee = <?= json_encode((float) $opdBookingFee, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    window.doctorChoiceId = <?= json_encode(isset($doctor['choice_id']) ? $doctor['choice_id'] : '', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    window.opdAppointmentsData = <?= json_encode($appointments, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    window.opdLeaveRecordsData = <?= json_encode($leaveRecords, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    window.opdPatientName = <?= json_encode($patientName, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    window.opdCurrentUserId = <?= json_encode((int) $currentUserNumericId, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
</script>

<script src="../js/opd-booking.js?v=30"></script>

</body>
</html>

<!--  -->