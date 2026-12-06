<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (empty($_SESSION['healthHubApprovedUser'])) {
    header('Location: https://superadmin.livtara.in/master/index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health Hub Admin</title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="css/health-hub-admin.css">
    <link rel="stylesheet" href="css/medical-system.css">
    <link rel="stylesheet" href="css/services.css">
    <link rel="stylesheet" href="css/facilities.css">
    <link rel="stylesheet" href="css/therapies.css">
    <link rel="stylesheet" href="css/insurance.css">
    <link rel="stylesheet" href="css/medical-firm-type.css">
    <link rel="stylesheet" href="css/hospital-language.css">
    <link rel="stylesheet" href="css/instructions.css">
    <link rel="stylesheet" href="css/advice.css">
    <link rel="stylesheet" href="css/responsibilities.css">
    <link rel="stylesheet" href="css/rights.css">
    <link rel="stylesheet" href="css/departments.css">
    <link rel="stylesheet" href="css/hospital-photos.css?v=14">
    <link rel="stylesheet" href="css/awarded-by.css">
    <link rel="stylesheet" href="css/emergency.css">
    <link rel="stylesheet" href="css/add-doctor.css">
    <link rel="stylesheet" href="css/payment.css">
    <link rel="stylesheet" href="css/staff.css">
    <link rel="stylesheet" href="css/staff-list.css">
</head>

<body>

<div class="page-wrapper">

    <!-- ===========================================
                    TOP BAR
    ============================================ -->
    <div class="top-bar">
        <button
            type="button"
            class="logout-btn"
            id="logoutBtn">
            <i class="fa-solid fa-right-from-bracket"></i>
            Logout
        </button>
    </div>

    <!-- ===========================================
                    HERO
    ============================================ -->
    <section class="hero-section">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <span class="hero-badge">
                Health Hub Administration
            </span>
            <h1>
                Healthcare Management Portal
            </h1>
            <p>
                Register hospitals, manage doctors, update facilities,
                maintain records and monitor healthcare services from one place.
            </p>
        </div>
    </section>

    <!-- ===========================================
                    MODULE NAVIGATION
    ============================================ -->
    <div class="dashboard-layout">

        <aside class="sidebar">

            <div class="sidebar-group">

                <button
                    type="button"
                    class="module-btn dropdown-btn active"
                    id="basicToggle">
                    <div>
                        <i class="fa-solid fa-layer-group"></i>
                        Basic Information
                    </div>
                    <i class="fa-solid fa-chevron-down dropdown-arrow" id="basicArrow"></i>
                </button>

                <div class="submenu" id="basicMenu">

                    <button type="button" class="module-btn submenu-btn active" data-section="registration">
                        <i class="fa-solid fa-hospital"></i>
                        Registration
                    </button>

                    <button type="button" class="module-btn submenu-btn" data-section="payment">
                        <i class="fa-solid fa-credit-card"></i>
                        Payment
                    </button>

                    <button type="button" class="module-btn submenu-btn" data-section="hospital-language">
                        <i class="fa-solid fa-language"></i>
                        Hospital Name Language
                    </button>

                    <button type="button" class="module-btn submenu-btn" data-section="medical-system">
                        <i class="fa-solid fa-heart-pulse"></i>
                        Distinct Medical System
                    </button>

                    <button type="button" class="module-btn submenu-btn" data-section="controlled-by">
                        <i class="fa-solid fa-sitemap"></i>
                        Controlled By
                    </button>

                    <button type="button" class="module-btn submenu-btn" data-section="medical-firm-type">
                        <i class="fa-solid fa-hospital-user"></i>
                        Type of Medical Firm
                    </button>

                    <button type="button" class="module-btn submenu-btn" data-section="departments">
                        <i class="fa-solid fa-building"></i>
                        Departments
                    </button>

                    <button type="button" class="module-btn submenu-btn" data-section="facilities">
                        <i class="fa-solid fa-building-circle-check"></i>
                        Features
                    </button>

                    <button type="button" class="module-btn submenu-btn" data-section="services">
                        <i class="fa-solid fa-hand-holding-medical"></i>
                        Services
                    </button>

                    <button type="button" class="module-btn submenu-btn" data-section="instructions">
                        <i class="fa-solid fa-circle-info"></i>
                        Instructions
                    </button>

                    <button type="button" class="module-btn submenu-btn" data-section="advice">
                        <i class="fa-solid fa-lightbulb"></i>
                        Advice
                    </button>

                    <button type="button" class="module-btn submenu-btn" data-section="responsibilities">
                        <i class="fa-solid fa-user-check"></i>
                        Responsibilities
                    </button>

                    <button type="button" class="module-btn submenu-btn" data-section="rights">
                        <i class="fa-solid fa-scale-balanced"></i>
                        Rights
                    </button>

                    <button type="button" class="module-btn submenu-btn" data-section="therapies">
                        <i class="fa-solid fa-spa"></i>
                        List of Therapies
                    </button>

                    <button type="button" class="module-btn submenu-btn" data-section="insurance">
                        <i class="fa-solid fa-file-medical"></i>
                        Health Insurance Company
                    </button>

                    <button type="button" class="module-btn submenu-btn" data-section="hospital-photos">
                        <i class="fa-solid fa-images"></i>
                        Photo Bank
                    </button>

                    <button type="button" class="module-btn submenu-btn" data-section="awarded-by">
                        <i class="fa-solid fa-award"></i>
                        Awarded By
                    </button>

                    <button type="button" class="module-btn submenu-btn" data-section="emergency">
                        <i class="fa-solid fa-truck-medical"></i>
                        Emergency
                    </button>

                </div>

            </div>

            <button type="button" class="module-btn" data-section="add-doctor">
                <i class="fa-solid fa-user-doctor"></i>
                Add Doctor
            </button>

            <button type="button" class="module-btn" data-section="doctor-records">
                <i class="fa-solid fa-notes-medical"></i>
                Doctor Records
            </button>

            <button type="button" class="module-btn" data-section="staff">
                <i class="fa-solid fa-user-plus"></i>
                Add Staff
            </button>

            <button type="button" class="module-btn" data-section="staff-list">
                <i class="fa-solid fa-users"></i>
                Staff List
            </button>

            <button type="button" class="module-btn" data-section="settings">
                <i class="fa-solid fa-gear"></i>
                Settings
            </button>

        </aside>

        <main class="content-area">
        </main>

    </div>

</div>

<script src="js/api.js?v=3"></script>
<script src="js/admin-profile.js?v=3"></script>
<script src="js/modal.js?v=3"></script>
<script src="js/registration.js?v=8"></script>
<script src="js/medical-system.js"></script>
<script src="js/controlled-by.js?v=3"></script>
<script src="js/services.js?v=12"></script>
<script src="js/therapies.js?v=5"></script>
<script src="js/insurance.js?v=5"></script>
<script src="js/facilities.js?v=13"></script>
<script src="js/payment.js?v=12"></script>
<script src="js/section-loader.js?v=7"></script>
<script src="js/add-doctor.js?v=22"></script>
<script src="js/doctor-records.js?v=8"></script>
<script src="js/staff.js?v=7"></script>
<script src="js/staff-list.js?v=3"></script>
<script src="js/medical-firm-type.js?v=100"></script>
<script src="js/hospital-language.js?v=2"></script>
<script src="js/instructions.js"></script>
<script src="js/advice.js?v=7"></script>
<script src="js/rights.js?v=2"></script>
<script src="js/responsibilities.js?v=2"></script>
<script src="js/departments.js?v=7"></script>
<script src="js/hospital-photos.js?v=30"></script>
<script src="js/awarded-by.js?v=1"></script>
<script src="js/emergency.js"></script>
<script src="js/logout.js?v=4"></script>

<script>
    (function () {
        const lockUrl = window.location.pathname + window.location.search + "#health-hub-admin";
        window.history.replaceState({ hhaGuard: true }, "", lockUrl);
        window.history.pushState({ hhaGuard: true }, "", lockUrl);
        window.history.pushState({ hhaGuard: true }, "", lockUrl);

        window.addEventListener("popstate", function () {
            window.history.pushState({ hhaGuard: true }, "", lockUrl);
        });

        window.addEventListener("pageshow", function (event) {
            if (event.persisted) {
                window.location.replace(lockUrl);
            }
        });
    })();
</script>



</body>
</html>