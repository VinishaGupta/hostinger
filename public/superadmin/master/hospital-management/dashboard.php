<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

/*
- Allow only authenticated users whose login was
- verified by doctor-login.php.
 */
if (empty($_SESSION['doctorLogin']['user_id'])) {
    header('Location: https://superadmin.livtara.in/master/index.php');
    exit;
}

/* Verify that the account is still active and Medical */
require_once __DIR__ . '/../api/auth-db.php';

$userId = (int) $_SESSION['doctorLogin']['user_id'];
$professionUserId = (string) (
    $_SESSION['doctorLogin']['user_id2'] ?? ''
);

$sql = "
    SELECT ur.user_id
    FROM user_register ur
    WHERE ur.user_id = ?
      AND ur.deactivate = 0
      AND ur.user_id2 = ?
      AND EXISTS (
          SELECT 1
          FROM user_professions up
          WHERE up.user_id = ur.user_id2
            AND JSON_VALID(up.professions)
            AND JSON_SEARCH(
                up.professions,
                'one',
                'Medical',
                NULL,
                '$[*].main_category'
            ) IS NOT NULL
      )
    LIMIT 1
";

$stmt = mysqli_prepare($authCon, $sql);

if (!$stmt) {
    http_response_code(500);
    exit('Unable to verify your account.');
}

mysqli_stmt_bind_param(
    $stmt,
    'is',
    $userId,
    $professionUserId
);

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$isAuthorized = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$isAuthorized) {
    unset($_SESSION['doctorLogin']);
    header('Location: https://superadmin.livtara.in/master/index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Hospital Management | Doctor Dashboard</title>

    <!-- ==================================================
                        FONT AWESOME
    =================================================== -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <!-- ==================================================
                        MAIN CSS
    =================================================== -->

    <link
        rel="stylesheet"
        href="css/hospital-management.css"
    >
    <link rel="stylesheet" href="css/weekly-timings.css">
    <link rel="stylesheet" href="css/leave-records.css">
    <link rel="stylesheet" href="css/special-occurrence.css">
    <link rel="stylesheet" href="css/allotted-to.css">
    <link rel="stylesheet" href="css/opd-fees.css">
    <link rel="stylesheet" href="css/mr-schedule.css">
    <link rel="stylesheet" href="css/appointments.css">
    <link rel="stylesheet" href="css/booking-duration.css">
    <link rel="stylesheet" href="css/patient-list.css">
    <link rel="stylesheet" href="css/specialization.css">

</head>

<body>

<!-- ==========================================================
                        DASHBOARD
=========================================================== -->

<div class="hm-dashboard">

    <!-- ======================================================
                            SIDEBAR
    ======================================================= -->

    <aside class="hm-sidebar">

        <div class="hm-sidebar-header">
            <div class="hm-logo">
                <div class="hm-logo-icon">
                    <i class="fa-solid fa-heart-pulse"></i>
                </div>
                <div>
                    <h2>HospitalCare</h2>
                    <span>Doctor Portal</span>
                </div>
            </div>
        </div>

        <button type="button"
                class="hm-doctor-mini-profile"
                id="sidebarDoctorProfileButton">
            <div class="hm-doctor-avatar">
                <i class="fa-solid fa-user-doctor"></i>
            </div>
            <div class="hm-doctor-info">
                <strong id="sidebarDoctorName">loading</strong>
                <span>Medical Professional</span>
            </div>
        </button>

        <nav class="hm-navigation">

            <div class="hm-nav-label">
                MAIN MENU
            </div>

            <button
                type="button"
                class="hm-nav-item active"
                data-section="appointments"
            >
                <span class="hm-nav-icon">
                    <i class="fa-regular fa-calendar-check"></i>
                </span>
                <span class="hm-nav-text">
                    Appointments
                </span>
            </button>

            <button
                type="button"
                class="hm-nav-item hm-schedule-parent"
                id="scheduleMenuButton"
            >
                <span class="hm-nav-icon">
                    <i class="fa-regular fa-calendar-days"></i>
                </span>
                <span class="hm-nav-text">
                    Schedule
                </span>
                <i
                    class="fa-solid fa-chevron-down hm-nav-arrow"
                    id="scheduleArrow"
                ></i>
            </button>

            <div
                class="hm-submenu"
                id="scheduleSubmenu"
            >
                <button type="button" class="hm-submenu-item" data-section="weekly-timings">
                    <span class="hm-submenu-dot"></span>
                    Weekly Timings
                </button>
                <button type="button" class="hm-submenu-item" data-section="leave-records">
                    <span class="hm-submenu-dot"></span>
                    Leave Records
                </button>
                <button type="button" class="hm-submenu-item" data-section="special-occurrence">
                    <span class="hm-submenu-dot"></span>
                    Special Occurrence
                </button>
                <button type="button" class="hm-submenu-item" data-section="booking-duration">
                    <span class="hm-submenu-dot"></span>
                    Booking Duration
                </button>
                <button type="button" class="hm-submenu-item" data-section="patient-list">
                    <span class="hm-submenu-dot"></span>
                    Patient List
                </button>
                <button type="button" class="hm-submenu-item" data-section="allotted-to">
                    <span class="hm-submenu-dot"></span>
                    Allotted To
                </button>
                <button type="button" class="hm-submenu-item" data-section="opd-fees">
                    <span class="hm-submenu-dot"></span>
                    OPD Fees
                </button>
                <button type="button" class="hm-submenu-item" data-section="specialization">
                    <span class="hm-submenu-dot"></span>
                    <span class="hm-nav-text">
                        Specialization
                    </span>
                </button>
            </div>

            <div class="hm-nav-divider"></div>

            <div class="hm-nav-label">
                ACCOUNT
            </div>

            <button
                type="button"
                class="hm-nav-item hm-logout-button"
                id="logoutButton"
            >
                <span class="hm-nav-icon">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                </span>
                <span class="hm-nav-text">
                    Logout
                </span>
            </button>

        </nav>

        <div class="hm-sidebar-footer">
            <div class="hm-secure-status">
                <span class="hm-secure-dot"></span>
                <span>
                    Secure Session
                </span>
            </div>
            <small>
                Hospital Management Portal
            </small>
        </div>

    </aside>

    <!-- ======================================================
                        MAIN CONTENT
    ======================================================= -->

    <main class="hm-main">

        <header class="hm-topbar">
            <div class="hm-page-heading">
                <div>
                    <span
                        class="hm-page-kicker"
                        id="pageKicker"
                    >
                        DOCTOR DASHBOARD
                    </span>
                    <h1 id="pageTitle">
                        Appointments
                    </h1>
                    <p id="pageDescription">
                        View and manage appointments received from patients.
                    </p>
                </div>
            </div>

            <div class="hm-topbar-right">
                <div class="hm-current-date">
                    <i class="fa-regular fa-calendar"></i>
                    <span id="currentDate">
                        --
                    </span>
                </div>

                <div class="hm-notification">
                    <button
                        type="button"
                        class="hm-icon-button"
                        title="Notifications"
                    >
                        <i class="fa-regular fa-bell"></i>
                        <span class="hm-notification-dot"></span>
                    </button>
                </div>

                <button
                    type="button"
                    class="hm-top-avatar hm-top-avatar-button"
                    id="doctorProfileButton"
                    title="My Profile"
                    aria-label="Open My Profile"
                >
                    <i class="fa-solid fa-user-doctor"></i>
                </button>
            </div>
        </header>

        <section
            class="hm-content"
            id="hmContent"
        >
        </section>

    </main>

</div>

<!-- ==========================================================
                        JAVASCRIPT
=========================================================== -->

<script src="js/appointments.js?v=5"></script>
<script src="js/dashboard.js?v=4"></script>
<script src="js/doctor-profile.js?v=12"></script>
<script src="js/weekly-timings.js?v=18"></script>
<script src="js/leave-records.js?v=16"></script>
<script src="js/special-occurrence.js?v=12"></script>
<script src="js/allotted-to.js?v=7"></script>
<script src="js/opd-fees.js"></script>
<script src="js/mr-schedule.js"></script>
<script src="js/booking-duration.js?v=3"></script>
<script src="js/patient-list.js?v=4"></script>
<script src="js/specialization.js?v=5"></script>

<script>
    (function () {
        const lockUrl = window.location.pathname + window.location.search + "#hm-dashboard";
        window.history.replaceState({ hmGuard: true }, "", lockUrl);
        window.history.pushState({ hmGuard: true }, "", lockUrl);
        window.history.pushState({ hmGuard: true }, "", lockUrl);

        window.addEventListener("popstate", function () {
            window.history.pushState({ hmGuard: true }, "", lockUrl);
        });

        window.addEventListener("pageshow", function (event) {
            if (event.persisted) {
                window.location.replace(lockUrl);
            }
        });

        const logoutBtn = document.getElementById("logoutButton");
        if (logoutBtn) {
            logoutBtn.addEventListener("click", async function (event) {
                event.preventDefault();
                event.stopImmediatePropagation();
                logoutBtn.disabled = true;
                try {
                    await fetch("../api/doctor-logout.php", {
                        method: "POST",
                        credentials: "include"
                    });
                } catch (err) {
                    console.error("Logout error:", err);
                }
                window.location.replace("https://superadmin.livtara.in/master/index.php");
            }, true);
        }
    })();
</script>

</body>

</html>