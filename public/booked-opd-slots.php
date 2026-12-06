<?php
mysqli_report(MYSQLI_REPORT_OFF);
date_default_timezone_set('Asia/Kolkata');
include 'db/dbcon.php';

// Login protection
if (empty($_SESSION['id'])) {
    header("Location: authentication/sign-in.php");
    exit();
}

// Keep session ID as a string (e.g., "AD2208260267" or "FI1109260272")
$sessionUserId = trim((string) $_SESSION['id']);
$patientIds = [$sessionUserId];

// Also collect choice_id / user_id2 / numeric id from user_register if available
if (isset($con) && $con instanceof mysqli) {
    $userStmt = @mysqli_prepare(
        $con,
        "SELECT id, user_id, user_id2, choice_id
         FROM user_register
         WHERE id = ? OR user_id = ? OR user_id2 = ? OR choice_id = ?
         LIMIT 1"
    );
    if ($userStmt) {
        mysqli_stmt_bind_param($userStmt, "ssss", $sessionUserId, $sessionUserId, $sessionUserId, $sessionUserId);
        if (@mysqli_stmt_execute($userStmt)) {
            $userRes = mysqli_stmt_get_result($userStmt);
            if ($userRow = mysqli_fetch_assoc($userRes)) {
                foreach (['id', 'user_id', 'user_id2', 'choice_id'] as $k) {
                    $val = trim((string) ($userRow[$k] ?? ''));
                    if ($val !== '' && !in_array($val, $patientIds, true)) {
                        $patientIds[] = $val;
                    }
                }
            }
        }
        mysqli_stmt_close($userStmt);
    }
}

// 1. Include Hospital User DB config (u117643329_Hosp_user -> $hospitalUserConn)
$hospitalUserConfig = __DIR__ . '/user/config/hospital-user-db.php';
if (is_file($hospitalUserConfig)) {
    require_once $hospitalUserConfig;
}

$bookedOpdSlots = [];
$appointmentIds = [];
$txFallbackRows = [];

// 2. Fetch booked OPD appointment IDs from u117643329_Hosp_user.opd_transactions
if (isset($hospitalUserConn) && $hospitalUserConn instanceof mysqli) {
    mysqli_set_charset($hospitalUserConn, 'utf8mb4');

    $placeholders = implode(',', array_fill(0, count($patientIds), '?'));
    $types = str_repeat('s', count($patientIds));

    $txSql = "
        SELECT transaction_id, patient_id, appointment_id, description, status, created_at
        FROM opd_transactions
        WHERE patient_id IN ({$placeholders})
          AND transaction_type = 'debit'
          AND status = 'success'
        ORDER BY created_at DESC, transaction_id DESC
    ";

    $txStmt = mysqli_prepare($hospitalUserConn, $txSql);
    if ($txStmt) {
        mysqli_stmt_bind_param($txStmt, $types, ...$patientIds);
        if (mysqli_stmt_execute($txStmt)) {
            $txRes = mysqli_stmt_get_result($txStmt);
            while ($txRow = mysqli_fetch_assoc($txRes)) {
                $apptId = (int) ($txRow['appointment_id'] ?? 0);
                if ($apptId > 0) {
                    $appointmentIds[] = $apptId;
                }
                $txFallbackRows[$apptId] = $txRow;
            }
        }
        mysqli_stmt_close($txStmt);
    }

    // Also check if opd_appointments exists directly inside u117643329_Hosp_user
    $localApptCheck = @mysqli_query($hospitalUserConn, "SHOW TABLES LIKE 'opd_appointments'");
    if ($localApptCheck && mysqli_num_rows($localApptCheck) > 0 && !empty($appointmentIds)) {
        $idList = implode(',', array_map('intval', array_unique($appointmentIds)));
        $res = @mysqli_query($hospitalUserConn, "SELECT * FROM opd_appointments WHERE id IN ({$idList}) ORDER BY appointment_date DESC, id DESC");
        if ($res) {
            while ($row = mysqli_fetch_assoc($res)) {
                $bookedOpdSlots[(int)$row['id']] = $row;
            }
        }
    }
}

// 3. Fetch full appointment details (Date, Doctor, Hospital, Time Slot) from u117643329_hos_management.opd_appointments
$hosCon = @mysqli_connect(
    'localhost',
    'u117643329_hos_management',
    'HospitalManagement@2026',
    'u117643329_hos_management'
);

$adminCon = @mysqli_connect('localhost', 'u117643329_healthhubadmin', 'Healthhubadmin@2026', 'u117643329_healthhubadmin');
if ($adminCon) {
    mysqli_set_charset($adminCon, 'utf8mb4');
}

$multiCon = @mysqli_connect('localhost', 'u117643329_multidigibooks', 'Multi#@123!', 'u117643329_multidigibooks');
if ($multiCon) {
    mysqli_set_charset($multiCon, 'utf8mb4');
}

$finalDisplayRows = [];

if ($hosCon) {
    mysqli_set_charset($hosCon, 'utf8mb4');

    $apptRows = [];
    if (!empty($appointmentIds)) {
        $idList = implode(',', array_map('intval', array_unique($appointmentIds)));
        $apptRes = @mysqli_query($hosCon, "SELECT * FROM opd_appointments WHERE id IN ({$idList}) ORDER BY appointment_date DESC, id DESC");
        if ($apptRes) {
            while ($r = mysqli_fetch_assoc($apptRes)) {
                $apptRows[] = $r;
            }
        }
    }

    // Fallback: also check opd_appointments directly by patient_id / patient_choice_id
    if (empty($apptRows)) {
        $escIds = array_map(static function ($v) use ($hosCon) {
            return "'" . mysqli_real_escape_string($hosCon, $v) . "'";
        }, $patientIds);
        $inClause = implode(',', $escIds);

        $cols = [];
        $colRes = @mysqli_query($hosCon, "SHOW COLUMNS FROM opd_appointments");
        if ($colRes) {
            while ($c = mysqli_fetch_assoc($colRes)) {
                $cols[] = $c['Field'];
            }
        }

        $conds = [];
        foreach (['patient_id', 'patient_choice_id', 'user_id', 'patient_user_id'] as $colName) {
            if (in_array($colName, $cols, true)) {
                $conds[] = "`{$colName}` IN ({$inClause})";
            }
        }

        if (!empty($conds)) {
            $apptRes = @mysqli_query($hosCon, "SELECT * FROM opd_appointments WHERE (" . implode(' OR ', $conds) . ") ORDER BY appointment_date DESC, id DESC");
            if ($apptRes) {
                while ($r = mysqli_fetch_assoc($apptRes)) {
                    $apptRows[] = $r;
                }
            }
        }
    }

    foreach ($apptRows as $row) {
        $apptDate = $row['appointment_date'] ?? $row['date'] ?? '';

        // Format Time Slot
        $timeSlot = trim((string) ($row['time_slot'] ?? ''));
        if ($timeSlot === '' && (!empty($row['slot_start']) || !empty($row['slot_end']))) {
            $sStart = str_replace(':', '.', substr((string) $row['slot_start'], 0, 5));
            $sEnd   = str_replace(':', '.', substr((string) $row['slot_end'], 0, 5));
            $timeSlot = trim($sStart . ' - ' . $sEnd, ' -');
        }
        if ($timeSlot === '') {
            $timeSlot = 'N/A';
        }

        // Resolve Doctor Name
        $docName = trim((string) ($row['doctor_name'] ?? ''));
        $docUserId = (int) ($row['doctor_user_id'] ?? $row['doctor_id'] ?? 0);
        $docChoice = trim((string) ($row['doctor_choice_id'] ?? ''));

        if ($docName === '' && $adminCon && ($docUserId > 0 || $docChoice !== '')) {
            $escChoice = mysqli_real_escape_string($adminCon, $docChoice);
            $dRes = @mysqli_query($adminCon, "SELECT doctor_name FROM doctors WHERE id = {$docUserId} OR (choice_id != '' AND choice_id = '{$escChoice}') LIMIT 1");
            if ($dRes && ($dRow = mysqli_fetch_assoc($dRes)) && trim((string) $dRow['doctor_name']) !== '') {
                $docName = trim((string) $dRow['doctor_name']);
            }
        }
        if ($docName === '' && $multiCon && ($docUserId > 0 || $docChoice !== '')) {
            $escChoice = mysqli_real_escape_string($multiCon, $docChoice);
            $dRes = @mysqli_query($multiCon, "SELECT CONCAT_WS(' ', user_fname, user_mname, user_lname) AS full_name FROM user_register WHERE id = {$docUserId} OR user_id = {$docUserId} OR (choice_id != '' AND choice_id = '{$escChoice}') LIMIT 1");
            if ($dRes && ($dRow = mysqli_fetch_assoc($dRes)) && trim((string) $dRow['full_name']) !== '') {
                $docName = trim((string) $dRow['full_name']);
            }
        }

        // Resolve Hospital Name
        $hospName = trim((string) ($row['hospital_name'] ?? ''));
        $firmId = (int) ($row['medical_firm_id'] ?? $row['hospital_id'] ?? 0);

        if ($hospName === '' && $firmId > 0) {
            $wRes = @mysqli_query($hosCon, "SELECT hospital_name FROM doctor_weekly_timings WHERE medical_firm_id = {$firmId} AND hospital_name != '' LIMIT 1");
            if ($wRes && ($wRow = mysqli_fetch_assoc($wRes)) && trim((string) $wRow['hospital_name']) !== '') {
                $hospName = trim((string) $wRow['hospital_name']);
            }
        }
        if ($hospName === '' && $adminCon && $firmId > 0) {
            $hRes = @mysqli_query($adminCon, "SELECT firm_name FROM medical_firm_registrations WHERE id = {$firmId} LIMIT 1");
            if ($hRes && ($hRow = mysqli_fetch_assoc($hRes)) && trim((string) $hRow['firm_name']) !== '') {
                $hospName = trim((string) $hRow['firm_name']);
            }
        }

        $finalDisplayRows[] = [
            'appointment_date' => $apptDate,
            'doctor_name'      => $docName !== '' ? $docName : 'Doctor',
            'hospital_name'    => $hospName !== '' ? $hospName : 'Hospital',
            'time_slot'        => $timeSlot,
            'slot_end'         => trim((string) ($row['slot_end'] ?? '')),
        ];
    }
}

// If opd_transactions had rows but opd_appointments wasn't reachable, show transaction rows so nothing is lost
if (empty($finalDisplayRows) && !empty($txFallbackRows)) {
    foreach ($txFallbackRows as $apptId => $tx) {
        $finalDisplayRows[] = [
            'appointment_date' => !empty($tx['created_at']) ? date('Y-m-d', strtotime($tx['created_at'])) : '',
            'doctor_name'      => 'Appointment #' . $apptId,
            'hospital_name'    => 'OPD Clinic',
            'time_slot'        => !empty($tx['created_at']) ? date('H.i', strtotime($tx['created_at'])) : 'Confirmed',
            'slot_end'         => !empty($tx['created_at']) ? date('H:i:s', strtotime($tx['created_at'])) : '',
        ];
    }
}

/**
 * Check whether an appointment's date and time slot have already passed.
 */
function isAppointmentPassed(string $apptDate, string $timeSlot, string $slotEnd = ''): bool
{
    $datePart = substr(trim($apptDate), 0, 10);
    if ($datePart === '' || strtotime($datePart) === false) {
        return false;
    }

    $today = date('Y-m-d');
    if ($datePart < $today) {
        return true;
    }
    if ($datePart > $today) {
        return false;
    }

    // Appointment is today: compare end time (or start time if single value) with current time
    $timeToCheck = trim($slotEnd);
    if ($timeToCheck === '' && $timeSlot !== '' && $timeSlot !== 'N/A') {
        $parts = preg_split('/\s*-\s*/', $timeSlot);
        $rawTime = count($parts) === 2 ? trim($parts[1]) : trim($parts[0]);
        $timeToCheck = str_replace('.', ':', $rawTime);
    }

    if ($timeToCheck !== '') {
        $apptTimestamp = strtotime($datePart . ' ' . $timeToCheck);
        if ($apptTimestamp !== false) {
            return time() >= $apptTimestamp;
        }
    }

    return false;
}

if ($hosCon) mysqli_close($hosCon);
if ($adminCon) mysqli_close($adminCon);
if ($multiCon) mysqli_close($multiCon);
if (isset($hospitalUserConn) && $hospitalUserConn instanceof mysqli) mysqli_close($hospitalUserConn);
?>
<!DOCTYPE html>
<html lang="en">
<!--begin::Head-->

<head>
    <title>My Booked OPD Slots</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!--begin::Fonts(mandatory for all pages)-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <!--end::Fonts-->

    <!--begin::Global Stylesheets Bundle(mandatory for all pages)-->
    <link href="assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/style.bundle.css" rel="stylesheet" type="text/css" />
    <!--end::Global Stylesheets Bundle-->

    <style>
        .ticket-modal-content {
            border-radius: 20px;
            border: none;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            position: relative;
        }
        .ticket-close-btn {
            position: absolute;
            top: 14px;
            right: 18px;
            border: none;
            background: transparent;
            color: #000000;
            font-size: 26px;
            font-weight: 400;
            line-height: 1;
            padding: 4px;
            cursor: pointer;
            transition: opacity 0.2s ease;
            z-index: 10;
        }
        .ticket-close-btn:hover {
            opacity: 0.65;
        }
        .ticket-check-circle {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background-color: #dcfce7;
            color: #16a34a;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 14px auto;
        }
        .ticket-link-text {
            color: #6488ea;
            text-decoration: underline;
            font-weight: 600;
        }
        .ticket-ok-btn {
            background-color: #05389b;
            color: #ffffff;
            font-weight: 700;
            border-radius: 10px;
            padding: 12px 24px;
            width: 100%;
            border: none;
            transition: background-color 0.2s ease;
        }
        .ticket-ok-btn:hover {
            background-color: #042b7a;
            color: #ffffff;
        }
        /* Grey styling for past appointments */
        .past-appointment-row {
            background-color: #f1f5f9 !important;
        }
        .past-appointment-row td {
            background-color: #f1f5f9 !important;
            color: #64748b !important;
        }
    </style>
</head>
<!--end::Head-->

<!--begin::Body-->
<body id="kt_app_body"
    data-kt-app-header-fixed="true"
    data-kt-app-header-fixed-mobile="true"
    data-kt-app-sidebar-enabled="true"
    data-kt-app-sidebar-fixed="true"
    data-kt-app-sidebar-hoverable="true"
    data-kt-app-sidebar-push-header="true"
    data-kt-app-sidebar-push-toolbar="true"
    data-kt-app-sidebar-push-footer="true"
    class="app-default">

    <script>
        var defaultThemeMode = "light";
        var themeMode = localStorage.getItem("data-bs-theme") || defaultThemeMode;
        if (themeMode === "system") {
            themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
        }
        document.documentElement.setAttribute("data-bs-theme", themeMode);
    </script>

    <!--begin::Root-->
    <div class="d-flex flex-column flex-root app-root" id="kt_app_root">

        <!--begin::Page-->
        <div class="app-page flex-column flex-column-fluid" id="kt_app_page">

            <!--begin::Header / Navbar-->
            <?php include "navbar.php"; ?>
            <!--end::Header / Navbar-->

            <!--begin::Wrapper-->
            <div class="app-wrapper flex-column flex-row-fluid" id="kt_app_wrapper">

                <!--begin::Sidebar-->
                <?php include "sidebar.php"; ?>
                <!--end::Sidebar-->

                <!--begin::Main-->
                <div class="app-main flex-column flex-row-fluid" id="kt_app_main">

                    <!--begin::Content wrapper-->
                    <div class="d-flex flex-column flex-column-fluid">

                        <!--begin::Content-->
                        <div id="kt_app_content" class="app-content flex-column-fluid">

                            <!--begin::Content container-->
                            <div id="kt_app_content_container" class="app-container container-fluid">

                                <!-- Header & Back Button -->
                                <div class="pt-4 pb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
                                    <div>
                                        <h2 class="fw-bolder text-gray-900 fs-3 mb-1">My Booked OPD Slots</h2>
                                        <span class="text-muted fw-semibold fs-7">All OPD appointments booked from your signed-in account</span>
                                    </div>
                                    <a href="dashboard.php" class="btn btn-sm btn-light-primary fw-bold d-inline-flex align-items-center gap-2">
                                        <i class="fa-solid fa-arrow-left"></i>
                                        <span>Back to Dashboard</span>
                                    </a>
                                </div>

                                <!-- Booked OPD Slots Table Card -->
                                <div class="card shadow-sm border border-gray-200 mb-8" style="border-radius: 16px;">
                                    <div class="card-body p-6">
                                        <div class="table-responsive">
                                            <table class="table table-row-bordered table-row-gray-200 align-middle gs-0 gy-4 mb-0">
                                                <thead>
                                                    <tr class="fw-bold text-muted bg-light">
                                                        <th class="ps-4 rounded-start">Date</th>
                                                        <th>Doctor Name</th>
                                                        <th>Hospital Name</th>
                                                        <th>Time Slot</th>
                                                        <th class="text-end pe-4 rounded-end">Ticket</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php if (!empty($finalDisplayRows)): ?>
                                                        <?php foreach ($finalDisplayRows as $slot): ?>
                                                            <?php
                                                            $formattedDate = !empty($slot['appointment_date'])
                                                                ? date('d M Y', strtotime($slot['appointment_date']))
                                                                : 'N/A';
                                                            $docName = $slot['doctor_name'];
                                                            $hospName = $slot['hospital_name'];
                                                            $timeSlot = $slot['time_slot'];
                                                            $isPast = isAppointmentPassed(
                                                                (string) $slot['appointment_date'],
                                                                (string) $timeSlot,
                                                                (string) ($slot['slot_end'] ?? '')
                                                            );
                                                            ?>
                                                            <tr class="<?= $isPast ? 'past-appointment-row' : '' ?>">
                                                                <td class="ps-4 fw-semibold <?= $isPast ? 'text-muted' : 'text-gray-800' ?>">
                                                                    <?= htmlspecialchars($formattedDate, ENT_QUOTES, 'UTF-8') ?>
                                                                </td>
                                                                <td class="fw-bold <?= $isPast ? 'text-muted' : 'text-gray-900' ?>">
                                                                    <?= htmlspecialchars($docName, ENT_QUOTES, 'UTF-8') ?>
                                                                </td>
                                                                <td class="<?= $isPast ? 'text-muted' : 'text-gray-700' ?> fw-semibold">
                                                                    <?= htmlspecialchars($hospName, ENT_QUOTES, 'UTF-8') ?>
                                                                </td>
                                                                <td>
                                                                    <span class="badge <?= $isPast ? 'badge-secondary text-muted' : 'badge-light-success' ?> fw-bold px-3 py-2">
                                                                        <?= htmlspecialchars($timeSlot, ENT_QUOTES, 'UTF-8') ?>
                                                                    </span>
                                                                </td>
                                                                <td class="text-end pe-4">
                                                                    <button type="button"
                                                                            class="btn btn-sm <?= $isPast ? 'btn-secondary' : 'btn-primary' ?> fw-bold"
                                                                            style="<?= $isPast ? '' : 'background-color: #05389b;' ?>"
                                                                            onclick="openTicketModal(
                                                                                '<?= htmlspecialchars($docName, ENT_QUOTES, 'UTF-8') ?>',
                                                                                '<?= htmlspecialchars($hospName, ENT_QUOTES, 'UTF-8') ?>',
                                                                                '<?= htmlspecialchars($timeSlot, ENT_QUOTES, 'UTF-8') ?>',
                                                                                '<?= htmlspecialchars($formattedDate, ENT_QUOTES, 'UTF-8') ?>'
                                                                            )">
                                                                        View Ticket
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    <?php else: ?>
                                                        <tr>
                                                            <td colspan="5" class="text-center text-muted py-10 fw-semibold fs-6">
                                                                No booked OPD slots found for your account.
                                                            </td>
                                                        </tr>
                                                    <?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <!--end::Content container-->

                        </div>
                        <!--end::Content-->

                    </div>
                    <!--end::Content wrapper-->

                    <!--begin::Footer-->
                    <?php include "footer.php"; ?>
                    <!--end::Footer-->

                </div>
                <!--end::Main-->

            </div>
            <!--end::Wrapper-->

        </div>
        <!--end::Page-->

    </div>
    <!--end::Root-->

    <!-- =========================================================================
         TICKET POPUP MODAL (SMALL WINDOW WITH TOP-RIGHT CROSS)
    ========================================================================== -->
    <div class="modal fade" id="opdTicketModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 420px;">
            <div class="modal-content ticket-modal-content p-6 text-center">

                <!-- Circular Cross Button on Top Right -->
                <button type="button" class="ticket-close-btn" data-bs-dismiss="modal" aria-label="Close">
                    &times;
                </button>

                <!-- Green Check Circle -->
                <div class="ticket-check-circle mt-2">
                    <i class="fa-regular fa-circle-check" style="font-size: 28px; color: #16a34a;"></i>
                </div>

                <!-- Heading -->
                <h4 class="fw-bolder text-gray-900 fs-3 mb-3">
                    Booking Successful!
                </h4>

                <!-- Appointment Summary Text -->
                <p class="fs-6 text-gray-600 lh-base mb-4 px-2">
                    Your appointment of <span id="ticketDoctorName" class="ticket-link-text">Dr. Name</span>
                    at <span id="ticketHospitalName" class="ticket-link-text">Hospital Name</span>
                    has been confirmed.
                </p>

                <!-- Date -->
                <div class="text-muted fw-semibold fs-7 mb-1">
                    Date: <span id="ticketDate" class="text-gray-800 fw-bold"></span>
                </div>

                <!-- Green Time Slot -->
                <div class="fw-bolder fs-5 mb-2" style="color: #16a34a;">
                    Your confirmed appointment Time Slot: <span id="ticketTimeSlot"></span>
                </div>

                <!-- Red Arrival Warning -->
                <p class="fw-semibold fs-7 mb-5" style="color: #dc2626;">
                    Please arrive on the right time of your appointment Time Slot.
                </p>

                <!-- Dark Blue OK Button -->
                <button type="button" class="ticket-ok-btn fs-6" data-bs-dismiss="modal">
                    OK, Great!
                </button>

            </div>
        </div>
    </div>

    <!--begin::Javascript-->
    <script>
        var hostUrl = "assets/";

        function openTicketModal(doctorName, hospitalName, timeSlot, appointmentDate) {
            document.getElementById('ticketDoctorName').textContent = doctorName;
            document.getElementById('ticketHospitalName').textContent = hospitalName;
            document.getElementById('ticketTimeSlot').textContent = timeSlot;
            document.getElementById('ticketDate').textContent = appointmentDate;

            const modalEl = document.getElementById('opdTicketModal');
            const ticketModal = bootstrap.Modal.getOrCreateInstance(modalEl);
            ticketModal.show();
        }
    </script>

    <!--begin::Global Javascript Bundle(mandatory for all pages)-->
    <script src="assets/plugins/global/plugins.bundle.js"></script>
    <script src="assets/js/scripts.bundle.js"></script>
    <!--end::Global Javascript Bundle-->
</body>
<!--end::Body-->
</html>