<?php

/* =========================================================
   START SESSION
========================================================= */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


/* =========================================================
   CHECK LOGIN
========================================================= */

if (!isset($_SESSION['id'])) {
    header("Location: authentication/sign-in.php");
    exit();
}


/* =========================================================
   CURRENT USER ID
========================================================= */

$id = (string) $_SESSION['id'];

/* =========================================================
   GET CURRENT LOGIN USER
========================================================= */

$userStmt = $con->prepare("
    SELECT *
    FROM user_register
    WHERE id = ?
    LIMIT 1
");
$userStmt->bind_param('s', $id);
$userStmt->execute();
$userResult = $userStmt->get_result();
$row = $userResult->fetch_assoc() ?: [];
$userStmt->close();

/* =========================================================
   GET PROFILE DETAILS FROM user_profileinfo
   login_user_id matches $_SESSION['id']
========================================================= */

$profileStmt = $con->prepare("
    SELECT first_name, middle_name, last_name, profile_image
    FROM user_profileinfo
    WHERE login_user_id = ?
    LIMIT 1
");
$profileStmt->bind_param('s', $id);
$profileStmt->execute();
$profileResult = $profileStmt->get_result();
$profileData = $profileResult->fetch_assoc() ?: [];
$profileStmt->close();

/* =========================================================
   USERNAME - PREFER PROFILE INFORMATION
========================================================= */

$profileFullName = trim(
    ($profileData['first_name'] ?? '') . ' ' .
    ($profileData['middle_name'] ?? '') . ' ' .
    ($profileData['last_name'] ?? '')
);

if ($profileFullName !== '') {

    $displayUsername = $profileFullName;

} elseif (!empty($row['user_username'])) {

    $displayUsername = $row['user_username'];

} elseif (!empty($row['user_fname'])) {

    $displayUsername = trim(
        $row['user_fname'] . ' ' . ($row['user_lname'] ?? '')
    );

} else {

    $displayUsername = 'Guest';

}

/* =========================================================
   EMAIL - KEEP FROM user_register
========================================================= */

$displayEmail = $row['user_email'] ?? '';

/* =========================================================
   PROFILE IMAGE - PREFER user_profileinfo
========================================================= */

if (!empty($profileData['profile_image'])) {

    $profileImage = trim($profileData['profile_image']);

    // Keep external URLs unchanged; make stored relative paths root-relative.
    if (!preg_match('~^https?://~i', $profileImage)) {
        $profileImage = '/' . ltrim($profileImage, '/');
    }

} elseif (!empty($row['user_profile'])) {

    // Backward-compatible fallback to the old user_register image.
    $profileImage = '/digi/uploads/' . rawurlencode($row['user_profile']);

} else {

    $profileImage = '/assets/media/avatars/300-1.jpg';

}

?>


<!-- =========================================================
     JQUERY
========================================================= -->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<!-- =========================================================
     HEADER
========================================================= -->

<div id="kt_app_header" class="app-header">

    <div
        class="app-container container-fluid d-flex align-items-stretch flex-stack"
        id="kt_app_header_container">


        <!-- =====================================================
             MOBILE SIDEBAR TOGGLE
        ====================================================== -->

        <div
            class="d-flex align-items-center d-block d-lg-none ms-n3"
            title="Show sidebar menu">

            <div
                class="btn btn-icon btn-active-color-primary w-35px h-35px me-2"
                id="kt_app_sidebar_mobile_toggle">

                <i class="ki-outline ki-abstract-14 fs-2"></i>

            </div>

        </div>


        <!-- =====================================================
             NAVBAR
        ====================================================== -->

        <div
            class="app-navbar flex-lg-grow-1"
            id="kt_app_header_navbar">


            <!-- =================================================
                 SEARCH
            ================================================== -->

            <div
                class="app-navbar-item d-flex align-items-stretch flex-lg-grow-1">

                <div
                    id="kt_header_search"
                    class="header-search d-flex align-items-center w-lg-200px"

                    data-kt-search-keypress="true"
                    data-kt-search-min-length="2"
                    data-kt-search-enter="enter"
                    data-kt-search-layout="menu"
                    data-kt-search-responsive="true"
                    data-kt-menu-trigger="auto"
                    data-kt-menu-permanent="true"
                    data-kt-menu-placement="bottom-start">


                    <!-- Mobile search -->

                    <div
                        data-kt-search-element="toggle"
                        class="search-toggle-mobile d-flex d-lg-none align-items-center">

                        <div class="d-flex">

                            <i class="ki-outline ki-magnifier fs-1"></i>

                        </div>

                    </div>


                    <!-- Desktop search -->

                    <form
                        data-kt-search-element="form"
                        class="d-none d-lg-block w-100 position-relative mb-5 mb-lg-0"
                        autocomplete="off">

                        <input type="hidden">


                        <i
                            class="ki-outline ki-magnifier search-icon fs-2 text-gray-500 position-absolute top-50 translate-middle-y ms-5">
                        </i>


                        <input
                            type="text"
                            class="search-input form-control form-control rounded-1 ps-13"
                            name="search"
                            value=""
                            placeholder="Search..."
                            data-kt-search-element="input">


                        <!-- Search spinner -->

                        <span
                            class="search-spinner position-absolute top-50 end-0 translate-middle-y lh-0 d-none me-5"
                            data-kt-search-element="spinner">

                            <span
                                class="spinner-border h-15px w-15px align-middle text-gray-500">
                            </span>

                        </span>


                        <!-- Search reset -->

                        <span
                            class="search-reset btn btn-flush btn-active-color-primary position-absolute top-50 end-0 translate-middle-y lh-0 d-none me-4"
                            data-kt-search-element="clear">

                            <i
                                class="ki-outline ki-cross fs-2 fs-lg-1 me-0">
                            </i>

                        </span>

                    </form>

                </div>

            </div>


            <!-- =================================================
                 USER AREA
            ================================================== -->

            <div
                class="app-navbar-item ms-1 ms-md-3"
                id="kt_header_user_menu_toggle">


                <!-- =================================================
                     DIGIBALANCE
                ================================================== -->

                <a
                    href="digi/cash-send.php"
                    class="btn btn-icon w-95px h-35px mx-3 text-white"
                    style="background-color: #146C43;">

                    DigiBalance

                </a>


                <!-- =================================================
                     PROFILE PHOTO - HEADER
                ================================================== -->

                <div
                    class="cursor-pointer symbol symbol-circle symbol-35px symbol-md-45px"

                    data-kt-menu-trigger="{default: 'click', lg: 'hover'}"

                    data-kt-menu-attach="parent"

                    data-kt-menu-placement="bottom-end">


                    <img
                        alt="Profile"
                        src="<?= htmlspecialchars($profileImage, ENT_QUOTES, 'UTF-8'); ?>"
                        class="bg-dark">

                </div>


                <!-- =================================================
                     PROFILE DROPDOWN
                ================================================== -->

                <div
                    class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg menu-state-color fw-semibold py-4 fs-6 w-275px"

                    data-kt-menu="true">


                    <!-- =================================================
                         CURRENT USER
                    ================================================== -->

                    <button
                        type="button"
                        class="nav-link d-flex align-items-center changeUserId"
                        value="<?= htmlspecialchars($id); ?>">

                        <div class="menu-item px-3">

                            <div
                                class="menu-content d-flex align-items-center px-3">


                                <!-- Profile Photo -->

                                <div
                                    class="symbol symbol-50px me-5">

                                    <img
                                        alt="Profile"
                                        src="<?= htmlspecialchars($profileImage, ENT_QUOTES, 'UTF-8'); ?>"
                                        class="bg-dark">

                                </div>


                                <!-- Username + Email -->

                               <div class="d-flex flex-column align-items-start text-start"
     style="min-width:0; flex:1;">

    <div class="fw-bold fs-5 text-start w-100"
         style="text-align:left; line-height:1.4; overflow-wrap:anywhere;">

        <?= htmlspecialchars($displayUsername); ?>

    </div>


                                    <!-- Email -->

                                    <?php if (!empty($displayEmail)) { ?>

                                        <a
                                            href="#"
                                            class="fw-semibold text-muted text-hover-primary fs-7">

                                            <?= htmlspecialchars($displayEmail, ENT_QUOTES, 'UTF-8'); ?>

                                        </a>

                                    <?php } ?>

                                </div>


                            </div>

                        </div>

                    </button>


                    <div class="separator my-2"></div>


                    <!-- =================================================
                         OTHER ACCOUNTS
                    ================================================== -->

                    <?php

                    $currentEmail = $row['user_email'] ?? '';

                    // Also fetch each linked account's profile name and photo.
                    $otherStmt = $con->prepare("
                        SELECT
                            ur.*,
                            up.first_name AS profile_first_name,
                            up.middle_name AS profile_middle_name,
                            up.last_name AS profile_last_name,
                            up.profile_image AS profile_table_image
                        FROM user_register ur
                        LEFT JOIN user_profileinfo up
                            ON up.login_user_id = ur.id
                        WHERE ur.id <> ?
                          AND ur.user_email = ?
                    ");
                    $otherStmt->bind_param('ss', $id, $currentEmail);
                    $otherStmt->execute();
                    $otherResult = $otherStmt->get_result();

                    if ($otherResult) {

                        while ($data = mysqli_fetch_assoc($otherResult)) {


                            /* -----------------------------------------
                               OTHER USERNAME
                            ----------------------------------------- */

                            $otherProfileFullName = trim(
                                ($data['profile_first_name'] ?? '') . ' ' .
                                ($data['profile_middle_name'] ?? '') . ' ' .
                                ($data['profile_last_name'] ?? '')
                            );

                            if ($otherProfileFullName !== '') {

                                $otherUsername = $otherProfileFullName;

                            } elseif (!empty($data['user_username'])) {

                                $otherUsername = $data['user_username'];

                            } elseif (!empty($data['user_fname'])) {

                                $otherUsername = trim(
                                    $data['user_fname'] . ' ' .
                                    ($data['user_lname'] ?? '')
                                );

                            } else {

                                $otherUsername = 'Guest';

                            }


                            /* -----------------------------------------
                               OTHER EMAIL
                            ----------------------------------------- */

                            $otherEmail =
                                $data['user_email'] ?? '';


                            /* -----------------------------------------
                               OTHER PROFILE IMAGE
                            ----------------------------------------- */

                            if (!empty($data['profile_table_image'])) {

                                $otherProfileImage = trim($data['profile_table_image']);

                                if (!preg_match('~^https?://~i', $otherProfileImage)) {
                                    $otherProfileImage = '/' . ltrim($otherProfileImage, '/');
                                }

                            } elseif (!empty($data['user_profile'])) {

                                $otherProfileImage =
                                    '/digi/uploads/' .
                                    rawurlencode($data['user_profile']);

                            } else {

                                $otherProfileImage =
                                    '/assets/media/avatars/300-1.jpg';

                            }

                    ?>


                            <!-- Other Account -->

                            <button
                                type="button"
                                class="nav-link d-flex align-items-center changeUserId"
                                value="<?= htmlspecialchars($data['id']); ?>">


                                <div class="menu-item px-3">


                                    <div
                                        class="menu-content d-flex align-items-center px-3">


                                        <!-- Photo -->

                                        <div
                                            class="symbol symbol-50px me-5">

                                            <img
                                                alt="Profile"
                                                src="<?= htmlspecialchars($otherProfileImage, ENT_QUOTES, 'UTF-8'); ?>"
                                                class="bg-dark">

                                        </div>


                                        <!-- Username + Email -->

                                        <div
                                            class="d-flex flex-column">


                                            <!-- Username -->

                                            <div
                                                class="fw-bold d-flex align-items-center fs-5">

                                                <?= htmlspecialchars($otherUsername, ENT_QUOTES, 'UTF-8'); ?>

                                            </div>


                                            <!-- Email -->

                                            <?php if (!empty($otherEmail)) { ?>

                                                <a
                                                    href="#"
                                                    class="fw-semibold text-muted text-hover-primary fs-7">

                                                    <?= htmlspecialchars($otherEmail, ENT_QUOTES, 'UTF-8'); ?>

                                                </a>

                                            <?php } ?>


                                        </div>


                                    </div>


                                </div>


                            </button>


                            <div class="separator my-2"></div>


                    <?php

                        }

                    }

                    $otherStmt->close();

                    ?>


                    <!-- =================================================
                         HOME
                    ================================================== -->

                    <div class="menu-item px-5">

                        <a
                            href="#"
                            class="menu-link px-5">

                            Home

                        </a>

                    </div>


                    <!-- =================================================
                         MY SUBSCRIPTION
                    ================================================== -->

                    <div
                        class="menu-item px-5"

                        data-kt-menu-trigger="{default: 'click', lg: 'hover'}"

                        data-kt-menu-placement="left-start"

                        data-kt-menu-offset="-15px, 0">


                        <a
                            href="#"
                            class="menu-link px-5">

                            <span class="menu-title">

                                My Subscription

                            </span>

                            <span class="menu-arrow"></span>

                        </a>


                        <div
                            class="menu-sub menu-sub-dropdown w-175px py-4">


                            <div class="menu-item px-3">

                                <a
                                    href="#"
                                    class="menu-link px-5">

                                    Referrals

                                </a>

                            </div>


                        </div>


                    </div>


                    <div class="separator my-2"></div>


                    <!-- =================================================
                         MODE
                    ================================================== -->

                    <div
                        class="menu-item px-5"

                        data-kt-menu-trigger="{default: 'click', lg: 'hover'}"

                        data-kt-menu-placement="left-start"

                        data-kt-menu-offset="-15px, 0">


                        <a
                            href="#"
                            class="menu-link px-5">


                            <span
                                class="menu-title position-relative">

                                Mode


                                <span
                                    class="ms-5 position-absolute translate-middle-y top-50 end-0">

                                    <i
                                        class="ki-outline ki-night-day theme-light-show fs-2">
                                    </i>

                                    <i
                                        class="ki-outline ki-moon theme-dark-show fs-2">
                                    </i>

                                </span>


                            </span>


                        </a>


                        <div
                            class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-title-gray-700 menu-icon-gray-500 menu-active-bg menu-state-color fw-semibold py-4 fs-base w-150px"

                            data-kt-menu="true"

                            data-kt-element="theme-mode-menu">


                            <!-- Light -->

                            <div
                                class="menu-item px-3 my-0">

                                <a
                                    href="#"
                                    class="menu-link px-3 py-2"

                                    data-kt-element="mode"
                                    data-kt-value="light">


                                    <span
                                        class="menu-icon"
                                        data-kt-element="icon">

                                        <i
                                            class="ki-outline ki-night-day fs-2">
                                        </i>

                                    </span>


                                    <span class="menu-title">

                                        Light

                                    </span>


                                </a>

                            </div>


                            <!-- Dark -->

                            <div
                                class="menu-item px-3 my-0">

                                <a
                                    href="#"
                                    class="menu-link px-3 py-2"

                                    data-kt-element="mode"
                                    data-kt-value="dark">


                                    <span
                                        class="menu-icon"
                                        data-kt-element="icon">

                                        <i
                                            class="ki-outline ki-moon fs-2">
                                        </i>

                                    </span>


                                    <span class="menu-title">

                                        Dark

                                    </span>


                                </a>

                            </div>


                            <!-- System -->

                            <div
                                class="menu-item px-3 my-0">

                                <a
                                    href="#"
                                    class="menu-link px-3 py-2"

                                    data-kt-element="mode"
                                    data-kt-value="system">


                                    <span
                                        class="menu-icon"
                                        data-kt-element="icon">

                                        <i
                                            class="ki-outline ki-screen fs-2">
                                        </i>

                                    </span>


                                    <span class="menu-title">

                                        System

                                    </span>


                                </a>

                            </div>


                        </div>


                    </div>


                    <!-- =================================================
                         ACCOUNT SETTINGS
                    ================================================== -->

                    <div
                        class="menu-item px-5 my-1">

                        <a
                            href="#"
                            class="menu-link px-5">

                            Account Settings

                        </a>

                    </div>


                    <!-- =================================================
                         SIGN OUT
                    ================================================== -->

                    <div
                        class="menu-item px-5">

                        <a
                            href="authentication/sign-out.php"
                            class="menu-link px-5">

                            Sign Out

                        </a>

                    </div>


                </div>

            </div>


        </div>


        <!-- Header separator -->

        <div
            class="app-navbar-separator separator d-none d-lg-flex">
        </div>


    </div>

</div>


<!-- =========================================================
     CHANGE USER ACCOUNT
========================================================= -->

<script>

$(document).ready(function () {

    $('.changeUserId').on('click', function () {

        var userId = $(this).val();

        $.ajax({

            type: "POST",

            url: "db/changeUser.php",

            data: {
                userChangeId: userId
            },

            success: function (response) {

                location.reload();

            },

            error: function (xhr) {

                console.error(
                    "Change user failed:",
                    xhr.responseText
                );

            }

        });

    });

});

</script>