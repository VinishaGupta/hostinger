<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/opd-booking-error.log');
error_reporting(E_ALL);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

ob_start();

function respond(int $status, array $data): void
{
    if (ob_get_level() > 0) {
        ob_clean();
    }

    http_response_code($status);
    echo json_encode(
        $data,
        JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
    );
    exit;
}

function normalizeHm(string $timeVal): string
{
    $cleaned = str_replace('.', ':', trim($timeVal));
    if (preg_match('/^(\d{1,2}):(\d{2})(?::\d{2})?$/', $cleaned, $m)) {
        return sprintf('%02d:%02d', (int)$m[1], (int)$m[2]);
    }
    return '';
}

function hmToMinutes(string $hm): ?int
{
    if (!preg_match('/^(\d{2}):(\d{2})$/', $hm, $m)) {
        return null;
    }
    return ((int)$m[1]) * 60 + ((int)$m[2]);
}

function findShiftWindowAndTestReport(
    array $scheduleJson,
    string $reqStartHm,
    string $reqEndHm,
    string $weekdayName = ''
): array {
    $reqStartMin = hmToMinutes($reqStartHm);
    $reqEndMin   = hmToMinutes($reqEndHm);

    foreach ($scheduleJson as $dayEntry) {
        if (!is_array($dayEntry) || !empty($dayEntry['day_off'])) {
            continue;
        }

        $entryDay = trim((string)($dayEntry['day'] ?? ''));
        if ($weekdayName !== '' && $entryDay !== '' && strcasecmp($entryDay, $weekdayName) !== 0) {
            continue;
        }

        $slots = $dayEntry['slots'] ?? [];
        if (!is_array($slots)) {
            continue;
        }

        foreach ($slots as $slot) {
            if (!is_array($slot)) {
                continue;
            }
            $sFromHm  = normalizeHm((string)($slot['from'] ?? ''));
            $sToHm    = normalizeHm((string)($slot['to'] ?? ''));
            $sFromMin = hmToMinutes($sFromHm);
            $sToMin   = hmToMinutes($sToHm);

            if ($reqStartMin !== null && $sFromMin !== null && $sToMin !== null && $sToMin > $sFromMin) {
                $slotEndCheck = ($reqEndMin !== null && $reqEndMin > $reqStartMin) ? $reqEndMin : $reqStartMin;
                if ($reqStartMin >= $sFromMin && $slotEndCheck <= $sToMin) {
                    $desc = strtolower(trim((string)($slot['description'] ?? '')));
                    return [
                        'matched'        => true,
                        'shift_from_hm'  => $sFromHm,
                        'shift_to_hm'    => $sToHm,
                        'is_test_report' => ($desc === 'patient test report')
                    ];
                }
            }
        }
    }

    return [
        'matched'        => false,
        'shift_from_hm'  => '',
        'shift_to_hm'    => '',
        'is_test_report' => false
    ];
}

$scheduleCon = null;
$multiDigiConn = null;
$hospitalUserConn = null;
$walletTransactionStarted = false;
$scheduleTransactionStarted = false;
$historyTransactionStarted = false;

try {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        respond(405, [
            'success' => false,
            'message' => 'Only POST requests are allowed.'
        ]);
    }

    $sessionLoginId = trim((string)($_SESSION['id'] ?? ''));

    if ($sessionLoginId === '') {
        respond(401, [
            'success' => false,
            'message' => 'Patient login session not found. Please login again.'
        ]);
    }

    $rawInput = file_get_contents('php://input');
    $input = json_decode($rawInput ?: '', true);

    if (!is_array($input)) {
        respond(400, [
            'success' => false,
            'message' => 'Invalid request data.'
        ]);
    }

    $patientName = trim((string)($input['patient_full_name'] ?? ''));

    $scheduleId = filter_var(
        $input['schedule_id'] ?? null,
        FILTER_VALIDATE_INT
    );

    $doctorId = filter_var(
        $input['doctor_user_id'] ?? null,
        FILTER_VALIDATE_INT
    );

    $doctorId2 = trim((string)($input['doctor_user_id2'] ?? ''));
    $choiceId = trim((string)($input['doctor_choice_id'] ?? ''));

    $hospitalId = filter_var(
        $input['medical_firm_id'] ?? null,
        FILTER_VALIDATE_INT
    );

    $appointmentDate = trim((string)($input['appointment_date'] ?? ''));
    $slotStart = trim((string)($input['slot_start'] ?? ''));
    $slotEnd = trim((string)($input['slot_end'] ?? ''));
    $slotDescription = trim((string)($input['slot_description'] ?? ''));
    $isTestReport = (strtolower($slotDescription) === 'patient test report')
        || !empty($input['is_test_report']);

    if (
        $patientName === '' ||
        $scheduleId === false || $scheduleId === null || $scheduleId <= 0 ||
        $doctorId === false || $doctorId === null || $doctorId <= 0 ||
        $choiceId === '' ||
        $hospitalId === false || $hospitalId === null || $hospitalId <= 0 ||
        !preg_match('/^\d{4}-\d{2}-\d{2}$/', $appointmentDate) ||
        !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $slotStart) ||
        !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $slotEnd)
    ) {
        respond(400, [
            'success' => false,
            'message' => 'Please provide all required booking details.'
        ]);
    }

    if (!preg_match('/^[A-Za-z ]+$/', $patientName)) {
        respond(400, [
            'success' => false,
            'message' => 'Patient name can contain only letters and spaces.'
        ]);
    }

    $nameLength = function_exists('mb_strlen')
        ? mb_strlen($patientName, 'UTF-8')
        : strlen($patientName);

    if ($nameLength > 200) {
        respond(400, [
            'success' => false,
            'message' => 'Patient name must be 200 characters or fewer.'
        ]);
    }

    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $appointmentDate);
    $startDateTime = DateTimeImmutable::createFromFormat('!H:i', $slotStart);
    $endDateTime = DateTimeImmutable::createFromFormat('!H:i', $slotEnd);

    if (!$date || $date->format('Y-m-d') !== $appointmentDate) {
        respond(400, [
            'success' => false,
            'message' => 'Invalid appointment date.'
        ]);
    }

    if (!$startDateTime || !$endDateTime || $endDateTime <= $startDateTime) {
        respond(400, [
            'success' => false,
            'message' => 'Invalid appointment time range.'
        ]);
    }

    $weekdayName = $date->format('l');
    $slotStartDb = $slotStart . ':00';
    $slotEndDb = $slotEnd . ':00';

    // Fetch dynamic OPD fee from Project Admin DB (photo_bank.opd_total)
    $opdFee = 110.00;
    $projectAdminConfig = __DIR__ . '/../../config/hos_projadmin_db.php';
    if (is_file($projectAdminConfig)) {
        require_once $projectAdminConfig;
        if ((!isset($projectAdminConn) || !($projectAdminConn instanceof mysqli)) && isset($conn) && $conn instanceof mysqli) {
            $projectAdminConn = $conn;
        }
        if (isset($projectAdminConn) && $projectAdminConn instanceof mysqli) {
            $feeRes = $projectAdminConn->query("SELECT opd_total FROM photo_bank WHERE id = 1 LIMIT 1");
            if ($feeRes && ($feeRow = $feeRes->fetch_assoc())) {
                $opdFee = (float)$feeRow['opd_total'];
                $feeRes->free();
            }
        }
    }

    // Open all three existing database connections.
    require_once __DIR__ . '/../../config/db.php';
    require_once __DIR__ . '/../../config/multidigi-db.php';
    require_once __DIR__ . '/../../config/hospital-user-db.php';

    if (
        !isset($scheduleCon) || !($scheduleCon instanceof mysqli) ||
        !isset($multiDigiConn) || !($multiDigiConn instanceof mysqli) ||
        !isset($hospitalUserConn) || !($hospitalUserConn instanceof mysqli)
    ) {
        throw new RuntimeException('One or more database connections are unavailable.');
    }

    $scheduleCon->set_charset('utf8mb4');
    $multiDigiConn->set_charset('utf8mb4');
    $hospitalUserConn->set_charset('utf8mb4');

    /* Verify schedule and extract shift window + test report flag */
    $scheduleSql = "
        SELECT hospital_name, schedule_json
        FROM doctor_weekly_timings
        WHERE id = ?
          AND doctor_user_id = ?
          AND doctor_choice_id = ?
          AND medical_firm_id = ?
        LIMIT 1
    ";

    $scheduleStmt = $scheduleCon->prepare($scheduleSql);
    $scheduleStmt->bind_param(
        'iisi',
        $scheduleId,
        $doctorId,
        $choiceId,
        $hospitalId
    );
    $scheduleStmt->execute();
    $scheduleStmt->bind_result($hospitalName, $scheduleJsonRaw);

    if (!$scheduleStmt->fetch()) {
        $scheduleStmt->close();
        respond(400, [
            'success' => false,
            'message' => 'The selected doctor schedule was not found for this hospital.'
        ]);
    }
    $scheduleStmt->close();

    $decodedSchedule = json_decode((string)$scheduleJsonRaw, true);
    $shiftMatch = is_array($decodedSchedule)
        ? findShiftWindowAndTestReport($decodedSchedule, $slotStart, $slotEnd, $weekdayName)
        : ['matched' => false, 'shift_from_hm' => '', 'shift_to_hm' => '', 'is_test_report' => false];

    if ($shiftMatch['is_test_report']) {
        $isTestReport = true;
    }

    if ($isTestReport) {
        $opdFee = 0.00;
    }

    /* Check slot availability */
    $duplicateSql = "
        SELECT id
        FROM opd_appointments
        WHERE medical_firm_id = ?
          AND doctor_user_id = ?
          AND appointment_date = ?
          AND slot_start = ?
          AND status <> 'cancelled'
        LIMIT 1
    ";

    $duplicateStmt = $scheduleCon->prepare($duplicateSql);
    $duplicateStmt->bind_param(
        'iiss',
        $hospitalId,
        $doctorId,
        $appointmentDate,
        $slotStartDb
    );
    $duplicateStmt->execute();
    $duplicateStmt->store_result();

    if ($duplicateStmt->num_rows > 0) {
        $duplicateStmt->close();
        respond(409, [
            'success' => false,
            'message' => 'This appointment slot has already been booked.'
        ]);
    }
    $duplicateStmt->close();

    /* Resolve internal numeric patient_user_id */
    $userSql = "
        SELECT user_id
        FROM user_register
        WHERE id = ?
        LIMIT 1
    ";

    $userStmt = $multiDigiConn->prepare($userSql);
    $userStmt->bind_param('s', $sessionLoginId);
    $userStmt->execute();
    $userStmt->bind_result($patientUserId);

    if (!$userStmt->fetch()) {
        $userStmt->close();
        respond(400, [
            'success' => false,
            'message' => 'Patient registration record not found.'
        ]);
    }
    $userStmt->close();
    $patientUserId = (int)$patientUserId;

    /* Enforce one slot per shift per user on this date (for this shift only) */
    $windowStartDb = ($shiftMatch['shift_from_hm'] !== '' ? $shiftMatch['shift_from_hm'] : $slotStart) . ':00';
    $windowEndDb   = ($shiftMatch['shift_to_hm'] !== '' ? $shiftMatch['shift_to_hm'] : $slotEnd) . ':00';

    $userShiftLimitSql = "
        SELECT id
        FROM opd_appointments
        WHERE medical_firm_id = ?
          AND doctor_user_id = ?
          AND appointment_date = ?
          AND status <> 'cancelled'
          AND patient_user_id = ?
          AND slot_start >= ?
          AND slot_end <= ?
        LIMIT 1
    ";

    $userShiftStmt = $scheduleCon->prepare($userShiftLimitSql);
    $userShiftStmt->bind_param(
        'iisiss',
        $hospitalId,
        $doctorId,
        $appointmentDate,
        $patientUserId,
        $windowStartDb,
        $windowEndDb
    );
    $userShiftStmt->execute();
    $userShiftStmt->store_result();

    if ($userShiftStmt->num_rows > 0) {
        $userShiftStmt->close();
        respond(409, [
            'success' => false,
            'message' => 'You can only book one slot per shift for this date.'
        ]);
    }
    $userShiftStmt->close();

    $chargeFee = $opdFee > 0.0;
    $balanceBefore = 0.0;
    $balanceAfter = 0.0;

    if ($chargeFee) {
        $multiDigiConn->begin_transaction();
        $walletTransactionStarted = true;
    }

    $scheduleCon->begin_transaction();
    $scheduleTransactionStarted = true;

    if ($chargeFee) {
        $hospitalUserConn->begin_transaction();
        $historyTransactionStarted = true;

        $walletSql = "
            SELECT pay_id, main_balance
            FROM payment
            WHERE id = ?
              AND payment_status IN ('Complete', 'Debited')
            ORDER BY pay_id DESC
            LIMIT 1
            FOR UPDATE
        ";

        $walletStmt = $multiDigiConn->prepare($walletSql);
        $walletStmt->bind_param('s', $sessionLoginId);
        $walletStmt->execute();
        $walletStmt->bind_result($walletPayId, $balanceBeforeRaw);

        if (!$walletStmt->fetch()) {
            $walletStmt->close();

            $multiDigiConn->rollback();
            $walletTransactionStarted = false;
            $scheduleCon->rollback();
            $scheduleTransactionStarted = false;
            $hospitalUserConn->rollback();
            $historyTransactionStarted = false;

            respond(402, [
                'success' => false,
                'message' => 'Your DigiBalance is ₹0.00. Please add money before booking.'
            ]);
        }
        $walletStmt->close();

        $balanceBefore = (float)$balanceBeforeRaw;

        if ($balanceBefore < $opdFee) {
            $multiDigiConn->rollback();
            $walletTransactionStarted = false;
            $scheduleCon->rollback();
            $scheduleTransactionStarted = false;
            $hospitalUserConn->rollback();
            $historyTransactionStarted = false;

            respond(402, [
                'success' => false,
                'message' => 'Insufficient DigiBalance. You need at least ₹' . number_format($opdFee, 2) . ' to book this appointment.',
                'balance' => number_format($balanceBefore, 2, '.', ''),
                'required_amount' => number_format($opdFee, 2, '.', '')
            ]);
        }

        $balanceAfter = round($balanceBefore - $opdFee, 2);
    }

    /* Create the appointment */
    $insertAppointmentSql = "
        INSERT INTO opd_appointments (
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
            status
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'booked')
    ";

    $appointmentStmt = $scheduleCon->prepare($insertAppointmentSql);
    $appointmentStmt->bind_param(
        'iisssissss',
        $hospitalId,
        $doctorId,
        $doctorId2,
        $choiceId,
        $hospitalName,
        $patientUserId,
        $patientName,
        $appointmentDate,
        $slotStartDb,
        $slotEndDb
    );
    $appointmentStmt->execute();
    $appointmentId = (int)$scheduleCon->insert_id;
    $appointmentStmt->close();

    $opdRefId = '';

    if ($chargeFee) {
        $description = 'OPD appointment booking fee';
        $transactionType = 'debit';
        $transactionStatus = 'success';

        $historySql = "
            INSERT INTO opd_transactions (
                patient_id,
                appointment_id,
                transaction_type,
                amount,
                balance_before,
                balance_after,
                description,
                status
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ";

        $historyStmt = $hospitalUserConn->prepare($historySql);
        $historyStmt->bind_param(
            'sisdddss',
            $sessionLoginId,
            $appointmentId,
            $transactionType,
            $opdFee,
            $balanceBefore,
            $balanceAfter,
            $description,
            $transactionStatus
        );
        $historyStmt->execute();
        $transactionId = (int)$hospitalUserConn->insert_id;
        $historyStmt->close();

        $payStatus  = 'Debited';
        $opdRefId   = 'OPD-' . $transactionId;
        $addedOnStr = date('d-m-Y H:i:s');

        $insertPaymentSql = "
            INSERT INTO payment (
                id,
                amount,
                payment_status,
                payment_id,
                added_on,
                main_balance
            ) VALUES (?, ?, ?, ?, ?, ?)
        ";

        $insertPaymentStmt = $multiDigiConn->prepare($insertPaymentSql);
        $insertPaymentStmt->bind_param(
            'sdsssd',
            $sessionLoginId,
            $opdFee,
            $payStatus,
            $opdRefId,
            $addedOnStr,
            $balanceAfter
        );
        $insertPaymentStmt->execute();
        $insertPaymentStmt->close();
    } else {
        $balSql = "
            SELECT main_balance
            FROM payment
            WHERE id = ?
              AND payment_status IN ('Complete', 'Debited')
            ORDER BY pay_id DESC
            LIMIT 1
        ";
        $balStmt = $multiDigiConn->prepare($balSql);
        $balStmt->bind_param('s', $sessionLoginId);
        $balStmt->execute();
        $balStmt->bind_result($currentBal);
        if ($balStmt->fetch()) {
            $balanceBefore = (float)$currentBal;
            $balanceAfter  = (float)$currentBal;
        }
        $balStmt->close();
    }

    if ($walletTransactionStarted) {
        $multiDigiConn->commit();
        $walletTransactionStarted = false;
    }

    $scheduleCon->commit();
    $scheduleTransactionStarted = false;

    if ($historyTransactionStarted) {
        $hospitalUserConn->commit();
        $historyTransactionStarted = false;
    }

    $successMessage = $chargeFee
        ? ('Appointment booked successfully. ₹' . number_format($opdFee, 2) . ' has been deducted from your DigiBalance.')
        : 'Appointment booked successfully. No OPD charges apply for Patient Test Report.';

    respond(201, [
        'success' => true,
        'message' => $successMessage,
        'appointment_id' => $appointmentId,
        'transaction_id' => $opdRefId,
        'amount_deducted' => number_format($chargeFee ? $opdFee : 0.0, 2, '.', ''),
        'balance_before' => number_format($balanceBefore, 2, '.', ''),
        'balance_after' => number_format($balanceAfter, 2, '.', '')
    ]);

} catch (Throwable $e) {
    error_log(
        'OPD BOOKING ERROR: ' . $e->getMessage() .
        ' in ' . $e->getFile() .
        ' on line ' . $e->getLine()
    );

    if ($walletTransactionStarted && $multiDigiConn instanceof mysqli) {
        try {
            $multiDigiConn->rollback();
        } catch (Throwable $rollbackError) {
            error_log('Wallet rollback error: ' . $rollbackError->getMessage());
        }
    }

    if ($scheduleTransactionStarted && $scheduleCon instanceof mysqli) {
        try {
            $scheduleCon->rollback();
        } catch (Throwable $rollbackError) {
            error_log('Appointment rollback error: ' . $rollbackError->getMessage());
        }
    }

    if ($historyTransactionStarted && $hospitalUserConn instanceof mysqli) {
        try {
            $hospitalUserConn->rollback();
        } catch (Throwable $rollbackError) {
            error_log('OPD history rollback error: ' . $rollbackError->getMessage());
        }
    }

    respond(500, [
        'success' => false,
        'message' => 'The appointment could not be completed. If your balance changed, please check your DigiBalance before trying again.'
    ]);
}