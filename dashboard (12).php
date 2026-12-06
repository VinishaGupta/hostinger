<?php
mysqli_report(MYSQLI_REPORT_OFF);
date_default_timezone_set('Asia/Kolkata');
include 'db/dbcon.php';

// Login protection
if (empty($_SESSION['id'])) {
    header("Location: authentication/sign-in.php");
    exit();
}

// Reception card visibility
$showReceptionCard = !empty($_SESSION['show_reception']);

// =========================================================================
// COUNT UPCOMING OPD APPOINTMENTS FOR SIGNED-IN USER
// =========================================================================
$sessionUserId = trim((string) $_SESSION['id']);
$patientIds = [$sessionUserId];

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

$hospitalUserConfig = __DIR__ . '/user/config/hospital-user-db.php';
if (is_file($hospitalUserConfig)) {
    require_once $hospitalUserConfig;
}

$appointmentIds = [];
if (isset($hospitalUserConn) && $hospitalUserConn instanceof mysqli) {
    mysqli_set_charset($hospitalUserConn, 'utf8mb4');
    $placeholders = implode(',', array_fill(0, count($patientIds), '?'));
    $types = str_repeat('s', count($patientIds));

    $txSql = "
        SELECT appointment_id
        FROM opd_transactions
        WHERE patient_id IN ({$placeholders})
          AND transaction_type = 'debit'
          AND status = 'success'
    ";
    $txStmt = @mysqli_prepare($hospitalUserConn, $txSql);
    if ($txStmt) {
        mysqli_stmt_bind_param($txStmt, $types, ...$patientIds);
        if (@mysqli_stmt_execute($txStmt)) {
            $txRes = mysqli_stmt_get_result($txStmt);
            while ($txRow = mysqli_fetch_assoc($txRes)) {
                $apptId = (int) ($txRow['appointment_id'] ?? 0);
                if ($apptId > 0) {
                    $appointmentIds[] = $apptId;
                }
            }
        }
        mysqli_stmt_close($txStmt);
    }
    mysqli_close($hospitalUserConn);
}

function isOpdSlotPassed(string $apptDate, string $timeSlot, string $slotEnd = ''): bool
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

$upcomingCount = 0;
$hosCon = @mysqli_connect(
    'localhost',
    'u117643329_hos_management',
    'HospitalManagement@2026',
    'u117643329_hos_management'
);

if ($hosCon) {
    mysqli_set_charset($hosCon, 'utf8mb4');
    $apptRows = [];

    if (!empty($appointmentIds)) {
        $idList = implode(',', array_map('intval', array_unique($appointmentIds)));
        $apptRes = @mysqli_query($hosCon, "SELECT * FROM opd_appointments WHERE id IN ({$idList})");
        if ($apptRes) {
            while ($r = mysqli_fetch_assoc($apptRes)) {
                $apptRows[] = $r;
            }
        }
    }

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
            $apptRes = @mysqli_query($hosCon, "SELECT * FROM opd_appointments WHERE (" . implode(' OR ', $conds) . ")");
            if ($apptRes) {
                while ($r = mysqli_fetch_assoc($apptRes)) {
                    $apptRows[] = $r;
                }
            }
        }
    }

    foreach ($apptRows as $row) {
        if (($row['status'] ?? '') === 'cancelled') {
            continue;
        }
        $apptDate = (string) ($row['appointment_date'] ?? $row['date'] ?? '');
        $timeSlot = trim((string) ($row['time_slot'] ?? ''));
        $slotEnd  = trim((string) ($row['slot_end'] ?? ''));

        if (!isOpdSlotPassed($apptDate, $timeSlot, $slotEnd)) {
            $upcomingCount++;
        }
    }

    mysqli_close($hosCon);
}
?>
<!DOCTYPE html>
<html lang="en">
<!--begin::Head-->

<head>
    <title>Home</title>
    <meta charset="utf-8" />
    <meta name="description"
        content="The most advanced Bootstrap 5 Admin Theme with 40 unique prebuilt layouts on Themeforest trusted by 100,000 beginners and professionals. Multi-demo, Dark Mode, RTL support and complete React, Angular, Vue, Asp.Net Core, Rails, Spring, Blazor, Django, Express.js, Node.js, Flask, Symfony & Laravel versions. Grab your copy now and get life-time updates for free." />
    <meta name="keywords"
        content="metronic, bootstrap, bootstrap 5, angular, VueJs, React, Asp.Net Core, Rails, Spring, Blazor, Django, Express.js, Node.js, Flask, Symfony & Laravel starter kits, admin themes, web design, figma, web development, free templates, free admin themes, bootstrap theme, bootstrap template, bootstrap dashboard, bootstrap dak mode, bootstrap button, bootstrap datepicker, bootstrap timepicker, fullcalendar, datatables, flaticon" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="article" />
    <meta property="og:title"
        content="Metronic - The World's #1 Selling Bootstrap Admin Template by KeenThemes" />
    <meta property="og:url" content="https://keenthemes.com/metronic" />
    <meta property="og:site_name" content="Metronic by Keenthemes" />
    <link rel="canonical" href="http://index.html" />

    <!--begin::Fonts(mandatory for all pages)-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <!--end::Fonts-->

    <!--begin::Vendor Stylesheets(used for this page only)-->
    <link href="assets/plugins/custom/fullcalendar/fullcalendar.bundle.css" rel="stylesheet" type="text/css" />
    <link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
    <!--end::Vendor Stylesheets-->

    <!--begin::Global Stylesheets Bundle(mandatory for all pages)-->
    <link href="assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/style.bundle.css" rel="stylesheet" type="text/css" />
    <!--end::Global Stylesheets Bundle-->

    <script>
        if (window.top != window.self) {
            window.top.location.replace(window.self.location.href);
        }
    </script>

    <!-- Include SweetAlert via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

    <!--begin::Theme mode setup on page load-->
    <script>
        var defaultThemeMode = "light";
        var themeMode;
        if (document.documentElement) {
            if (document.documentElement.hasAttribute("data-bs-theme-mode")) {
                themeMode = document.documentElement.getAttribute("data-bs-theme-mode");
            } else {
                if (localStorage.getItem("data-bs-theme") !== null) {
                    themeMode = localStorage.getItem("data-bs-theme");
                } else {
                    themeMode = defaultThemeMode;
                }
            }
            if (themeMode === "system") {
                themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
            }
            document.documentElement.setAttribute("data-bs-theme", themeMode);
        }
    </script>
    <!--end::Theme mode setup on page load-->

    <!--begin::Login Success Message-->
    <?php
    if (isset($_SESSION['loginmsg'])) {
        echo "
        <script>
            Swal.fire({
                title: 'Success!',
                text: 'Login Successful!',
                icon: 'success',
                confirmButtonText: 'OK'
            });
        </script>";
        unset($_SESSION['loginmsg']);
    }
    ?>
    <!--end::Login Success Message-->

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

                                <!-- Button below the top line -->
                                <div class="pt-4 pb-2">
                                    <div class="d-flex flex-wrap align-items-center gap-3">
                                        <a href="booked-opd-slots.php"
                                           class="btn btn-sm fw-bold text-white shadow-sm d-inline-flex align-items-center gap-2"
                                           style="background-color: #159fd0; border-radius: 8px; padding: 9px 18px;">
                                            <i class="fa-solid fa-calendar-check text-white"></i>
                                            <span>My Booked OPD Slots</span>
                                            <?php if ($upcomingCount > 0): ?>
                                                <span class="badge bg-white text-dark ms-1"><?= $upcomingCount ?></span>
                                            <?php endif; ?>
                                        </a>

                                        <?php if ($upcomingCount > 0): ?>
                                            <span class="text-muted fw-semibold fs-6">
                                                View your upcoming appointments &amp; booking tickets
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="row g-5 gx-xl-10 justify-content-center my-6">

                                    <div class="col-12">

                                        <!-- Centered Card Container -->
                                        <div class="d-flex flex-wrap gap-6 justify-content-center align-items-center">

                                            <!-- =================================================
                                                 HOSPITAL OPD
                                            ================================================== -->
                                            <a class="card shadow-sm border border-gray-200 text-center p-6 text-hover-primary text-decoration-none transition-hover"
                                               href="user/pages/index.php"
                                               style="width: 250px; min-height: 220px; border-radius: 16px; background-color: #ffffff; display: flex; flex-direction: column; align-items: center; justify-content: center;">

                                                <!-- Icon -->
                                                <div class="mb-4 d-flex align-items-center justify-content-center rounded-circle"
                                                     style="width: 64px; height: 64px; background-color: #e8f7fd;">
                                                    <i class="fa-solid fa-hospital" style="font-size: 28px; color: #159fd0;"></i>
                                                </div>

                                                <!-- Title -->
                                                <span class="fw-bolder fs-4 mb-2 d-block" style="color: #159fd0;">
                                                    Hospital OPD
                                                </span>

                                                <!-- Description -->
                                                <span class="text-muted fw-semibold fs-7 lh-sm">
                                                    Medical examination by a doctor in a completely uncrowded setting.
                                                </span>

                                            </a>

                                            <!-- =================================================
                                                 BIRTHDAY PROFILE CHECK
                                            ================================================== -->
                                            <?php
                                            $userId = (int) $_SESSION['id'];
                                            $birthdayProfileComplete = false;

                                            $birthdayQuery = "
                                                SELECT user_fname, user_mname, user_lname, user_email,
                                                       user_dob, user_mobile, user_gender, user_state,
                                                       user_district, user_city, user_village
                                                FROM user_register
                                                WHERE id = ?
                                                LIMIT 1
                                            ";

                                            $birthdayStatement = mysqli_prepare($con, $birthdayQuery);

                                            if ($birthdayStatement) {
                                                mysqli_stmt_bind_param($birthdayStatement, "i", $userId);
                                                mysqli_stmt_execute($birthdayStatement);
                                                $birthdayResult = mysqli_stmt_get_result($birthdayStatement);
                                                $birthdayUser = $birthdayResult ? mysqli_fetch_assoc($birthdayResult) : null;

                                                if ($birthdayUser) {
                                                    $birthdayProfileComplete =
                                                        !empty($birthdayUser['user_fname']) &&
                                                        !empty($birthdayUser['user_mname']) &&
                                                        !empty($birthdayUser['user_lname']) &&
                                                        !empty($birthdayUser['user_email']) &&
                                                        !empty($birthdayUser['user_dob']) &&
                                                        !empty($birthdayUser['user_mobile']) &&
                                                        !empty($birthdayUser['user_gender']) &&
                                                        !empty($birthdayUser['user_state']) &&
                                                        !empty($birthdayUser['user_district']) &&
                                                        !empty($birthdayUser['user_city']) &&
                                                        !empty($birthdayUser['user_village']);
                                                }

                                                mysqli_stmt_close($birthdayStatement);
                                            }

                                            $birthdayLink = $birthdayProfileComplete
                                                ? 'digi/index.php'
                                                : 'digi/page_profile.php';
                                            ?>

                                            <!-- =================================================
                                                 DONOR BANK
                                            ================================================== -->
                                            <a class="card shadow-sm border border-gray-200 text-center p-6 text-hover-primary text-decoration-none transition-hover"
                                               href="user/donor.html"
                                               style="width: 250px; min-height: 220px; border-radius: 16px; background-color: #ffffff; display: flex; flex-direction: column; align-items: center; justify-content: center;">

                                                <!-- Icon -->
                                                <div class="mb-4 d-flex align-items-center justify-content-center rounded-circle"
                                                     style="width: 64px; height: 64px; background-color: #fdf0f7;">
                                                    <i class="fa-solid fa-droplet" style="font-size: 28px; color: #b7478c;"></i>
                                                </div>

                                                <!-- Title -->
                                                <span class="fw-bolder fs-4 mb-2 d-block" style="color: #b7478c;">
                                                    Donor Bank
                                                </span>

                                                <!-- Description -->
                                                <span class="text-muted fw-semibold fs-7 lh-sm">
                                                    Essential Donations for Human body structure.
                                                </span>

                                            </a>

                                            <?php if ($showReceptionCard): ?>
                                                <!-- =================================================
                                                     RECEPTION
                                                ================================================== -->
                                                <a class="card shadow-sm border border-gray-200 text-center p-6 text-hover-primary text-decoration-none transition-hover"
                                                   href="hospital-reception-portal/index.php"
                                                   style="width: 250px; min-height: 220px; border-radius: 16px; background-color: #ffffff; display: flex; flex-direction: column; align-items: center; justify-content: center;">

                                                    <!-- Icon -->
                                                    <div class="mb-4 d-flex align-items-center justify-content-center rounded-circle"
                                                         style="width: 64px; height: 64px; background-color: #f3e8ff;">
                                                        <i class="fa-solid fa-clipboard-list" style="font-size: 28px; color: #9333ea;"></i>
                                                    </div>

                                                    <!-- Title -->
                                                    <span class="fw-bolder fs-4 mb-2 d-block" style="color: #9333ea;">
                                                        Reception
                                                    </span>

                                                    <!-- Description -->
                                                    <span class="text-muted fw-semibold fs-7 lh-sm">
                                                        Manage patient registrations, appointments, and reception activities.
                                                    </span>

                                                </a>
                                            <?php endif; ?>
                                            
                                            
<!-- =================================================
     AMBULANCE
================================================== -->
<a class="card shadow-sm border border-gray-200 text-center p-6 text-hover-primary text-decoration-none transition-hover"
   href="#"
   style="width: 250px; min-height: 220px; border-radius: 16px; background-color: #ffffff; display: flex; flex-direction: column; align-items: center; justify-content: center;">

    <!-- Icon -->
    <div class="mb-4 d-flex align-items-center justify-content-center rounded-circle"
         style="width: 64px; height: 64px; background-color: #dff3fa;">
        <i class="fa-solid fa-truck-medical" style="font-size: 28px; color: #0c94c8;"></i>
    </div>

    <!-- Title -->
    <span class="fw-bolder fs-4 mb-2 d-block" style="color: #0c94c8;">
        Ambulance
    </span>

    <!-- Description -->
    <span class="text-muted fw-semibold fs-7 lh-sm">
        24/7 emergency ambulance booking and rapid medical transport.
    </span>

</a>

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

    <!--begin::Javascript-->
    <script>
        var hostUrl = "assets/";
    </script>

    <!--begin::Global Javascript Bundle(mandatory for all pages)-->
    <script src="assets/plugins/global/plugins.bundle.js"></script>
    <script src="assets/js/scripts.bundle.js"></script>
    <!--end::Global Javascript Bundle-->

    <!--begin::Vendors Javascript(used for this page only)-->
    <script src="assets/plugins/custom/fullcalendar/fullcalendar.bundle.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/index.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/xy.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/percent.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/radar.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/map.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/geodata/worldLow.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/geodata/continentsLow.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/geodata/usaLow.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/geodata/worldTimeZonesLow.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/geodata/worldTimeZoneAreasLow.js"></script>
    <script src="assets/plugins/custom/datatables/datatables.bundle.js"></script>
    <!--end::Vendors Javascript-->

    <!--begin::Custom Javascript(used for this page only)-->
    <script src="assets/js/widgets.bundle.js"></script>
    <script src="assets/js/custom/widgets.js"></script>
    <script src="assets/js/custom/apps/chat/chat.js"></script>
    <script src="assets/js/custom/utilities/modals/upgrade-plan.js"></script>
    <script src="assets/js/custom/utilities/modals/users-search.js"></script>
    <!--end::Custom Javascript-->

    <script>
        (function () {
            if (window.location.hash !== "#home") {
                window.history.replaceState({ page: "dashboard" }, "", window.location.pathname + window.location.search + "#home");
            }
            window.history.pushState({ page: "dashboard-lock" }, "", window.location.pathname + window.location.search + "#home");

            window.addEventListener("popstate", function () {
                window.history.pushState({ page: "dashboard-lock" }, "", window.location.pathname + window.location.search + "#home");
            });

            window.addEventListener("pageshow", function (event) {
                if (event.persisted) {
                    window.location.replace(window.location.href);
                }
            });
        })();
    </script>
    <!--end::Javascript-->
</body>
<!--end::Body-->
</html>