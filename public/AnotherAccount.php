<?php
include 'db/dbcon.php';

if (!isset($_SESSION['id'])) {
    # code...
    header("location:authentication/sign-in.php");
}
if (isset($_SESSION['loginmsg'])) {
    # code...
    echo "<script> alert('Login Successful!' ); </script>";
    unset($_SESSION['loginmsg']);
}
?>

<!DOCTYPE html>

<html lang="en">
<!--begin::Head-->

<head>
    <title>Add Anoder Account</title>
    <meta charset="utf-8" />
    <meta name="description"
        content="The most advanced Bootstrap 5 Admin Theme with 40 unique prebuilt layouts on Themeforest trusted by 100,000 beginners and professionals. Multi-demo, Dark Mode, RTL support and complete React, Angular, Vue, Asp.Net Core, Rails, Spring, Blazor, Django, Express.js, Node.js, Flask, Symfony & Laravel versions. Grab your copy now and get life-time updates for free." />
    <meta name="keywords"
        content="metronic, bootstrap, bootstrap 5, angular, VueJs, React, Asp.Net Core, Rails, Spring, Blazor, Django, Express.js, Node.js, Flask, Symfony & Laravel starter kits, admin themes, web design, figma, web development, free templates, free admin themes, bootstrap theme, bootstrap template, bootstrap dashboard, bootstrap dak mode, bootstrap button, bootstrap datepicker, bootstrap timepicker, fullcalendar, datatables, flaticon" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="article" />
    <meta property="og:title" content="Metronic - The World's #1 Selling Bootstrap Admin Template by KeenThemes" />
    <meta property="og:url" content="https://keenthemes.com/metronic" />
    <meta property="og:site_name" content="Metronic by Keenthemes" />
    <link rel="canonical" href="http://index.html" />
    <link rel="shortcut icon" href="assets/media/logos/favicon.png" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="assets/plugins/custom/fullcalendar/fullcalendar.bundle.css" rel="stylesheet" type="text/css" />
    <link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />

    <link href="assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/style.bundle.css" rel="stylesheet" type="text/css" />
    <script>
        // Frame-busting to prevent site from being loaded within a frame without permission (click-jacking) if (window.top != window.self) { window.top.location.replace(window.self.location.href); }
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<!--end::Head-->
<!--begin::Body-->

<body id="kt_app_body" data-kt-app-header-fixed="true" data-kt-app-header-fixed-mobile="true"
    data-kt-app-sidebar-enabled="true" data-kt-app-sidebar-fixed="true" data-kt-app-sidebar-hoverable="true"
    data-kt-app-sidebar-push-header="true" data-kt-app-sidebar-push-toolbar="true"
    data-kt-app-sidebar-push-footer="true" class="app-default">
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
    <?php

    if (isset($_SESSION['msg'])) {

        echo "<script>
Swal.fire({
title: 'Success!',
text: '" . $_SESSION['msg'] . "', 
icon: 'success', 
confirmButtonText: 'OK'
});</script>";

        unset($_SESSION['msg']);
    }
    ?>
    <div class="d-flex flex-column flex-root app-root" id="kt_app_root">
        <div class="app-page flex-column flex-column-fluid" id="kt_app_page">
            <?php include "navbar.php"; ?>
            <div class="app-wrapper flex-column flex-row-fluid" id="kt_app_wrapper">
                <?php include "sidebar.php"; ?>

                <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
                    <div class="d-flex flex-column flex-column-fluid">
                        <div id="kt_app_content" class="app-content flex-column-fluid">
                            <div id="kt_app_content_container" class="app-container container-fluid">
                                <div class="row g-5 gx-xl-10">
                                    <div class="col-xxl-6 mb-md-5 mb-xl-10">
                                        <div class="row g-5 g-xl-10">

                                            <form action="db/addOtherAccount.php" method="POST"
                                                onsubmit="return validatePassword()">
                                                <div class="card mb-5 mb-xl-10">
                                                    <div class="card-body">
                                                        <div class="row mb-5 text-center">
                                                            <h1>Email & Mobile number of current account enter.</h1>
                                                        </div>
                                                        <span style="color: red;" >**Note:- You should register an ignorant child (below 18 years) of your family here. Please note that  your account will be blocked if an outsider's registration is detected here.</span>
                                                        <div class="row">
                                                            <?php
                                                            $id = $_SESSION['id'];
                                                            $selectdata = "SELECT * from user_register where id='$id'";
                                                            $result = mysqli_query($con, $selectdata);
                                                            $row = mysqli_fetch_assoc($result);
                                                            ?>

                                                            <!-- Email Field -->
                                                            <div class="col-md-6 mb-3">
                                                                <label for="inputEmail4"
                                                                    class="form-label">Email</label>
                                                                <input type="email" class="form-control" name="email"
                                                                    id="inputEmail4" placeholder="Email" required>
                                                                <input type="hidden" class="form-control"
                                                                    value="<?= $row['user_email'] ?>" id="actualEmail"
                                                                    placeholder="Email">
                                                                <!-- Error Message -->
                                                                <div id="EmailMobile" style="color:red; display:none;">
                                                                    Email And Mobile do not match with current account!
                                                                </div>
                                                            </div>

                                                            <!-- Mobile Field -->
                                                            <div class="col-md-6 mb-3">
                                                                <label for="mobId" class="form-label">Mobile</label>
                                                                <input type="text" class="form-control" name="mobile"
                                                                    maxlength="10" id="mobId" placeholder="Mobile"
                                                                    required>
                                                                <input type="hidden" class="form-control" maxlength="10"
                                                                    value="<?= $row['user_mobile'] ?>" id="actualMobile"
                                                                    placeholder="Mobile">
                                                            </div>

                                                            <!-- Password Field -->
                                                            <div class="col-md-6 mb-3">
                                                                <label for="password"
                                                                    class="form-label">Password</label>
                                                                <input type="password" name="password"
                                                                    class="form-control" id="password"
                                                                    placeholder="Password" required>
                                                                <input type="hidden" class="form-control"
                                                                    value="<?= $row['user_password'] ?>"
                                                                    id="actualPassword" placeholder="Password">
                                                                <!-- Error Message -->
                                                                <div id="comPassError" style="color:red; display:none;">
                                                                    New password cannot be the same as the current
                                                                    password.!</div>
                                                            </div>

                                                            <!-- Confirm Password Field -->
                                                            <div class="col-md-6 mb-3">
                                                                <label for="confirmPassword" class="form-label">Confirm
                                                                    Password</label>
                                                                <input type="password" class="form-control"
                                                                    id="confirmPassword" placeholder="Confirm Password"
                                                                    required>
                                                                <!-- Error Message -->
                                                                <div id="passwordError"
                                                                    style="color:red; display:none;">Passwords do not
                                                                    match!</div>
                                                            </div>
                                                        </div>

                                                        <!-- Submit Button -->
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <button type="submit" name="addOther"
                                                                    class="btn btn-primary">Submit</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>



                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php include "footer.php"; ?>
                </div>
            </div>
        </div>
    </div>

    <!--begin::Javascript-->
    <script>
        var hostUrl = "assets/";
    </script>
    <script src="assets/plugins/global/plugins.bundle.js"></script>
    <script src="assets/js/scripts.bundle.js"></script>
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
    <script src="assets/js/widgets.bundle.js"></script>
    <script src="assets/js/custom/widgets.js"></script>
    <script src="assets/js/custom/apps/chat/chat.js"></script>
    <script src="assets/js/custom/utilities/modals/upgrade-plan.js"></script>
    <script src="assets/js/custom/utilities/modals/users-search.js"></script>
    <script src="assets/plugins/custom/formrepeater/formrepeater.bundle.js"></script>

    <script>
        $('#kt_docs_repeater_basic').repeater({
            initEmpty: false,

            defaultValues: {
                'text-input': 'foo'
            },

            show: function () {
                $(this).slideDown();
            },

            hide: function (deleteElement) {
                $(this).slideUp(deleteElement);
            }
        });
    </script>
    <script>
        function validatePassword() {
            // Get values of password fields, email, and mobile
            var password = document.getElementById('password').value;
            var actualPassword = document.getElementById('actualPassword').value;
            var confirmPassword = document.getElementById('confirmPassword').value;
            var email = document.getElementById('inputEmail4').value;
            var actualEmail = document.getElementById('actualEmail').value;
            var mobile = document.getElementById('mobId').value;
            var actualMobile = document.getElementById('actualMobile').value;

            // Ensure email and mobile match the actual values
            if (email === actualEmail && mobile === actualMobile) {
                // Check if the new password is not the same as the actual one
                if (password != actualPassword) {
                    // Check if passwords match
                    if (password === confirmPassword) {
                        // All validations pass, hide any error messages
                        document.getElementById('passwordError').style.display = 'none';
                        document.getElementById('EmailMobile').style.display = 'none';
                        return true; // Allow form submission
                    } else {
                        // If passwords do not match, show error message
                        document.getElementById('passwordError').style.display = 'block';
                        return false; // Prevent form submission
                    }
                } else {
                    // If the new password matches the current one, show error message
                    document.getElementById('comPassError').style.display = 'block';
                    return false; // Prevent form submission
                }
            } else {
                // If email or mobile do not match, show error message
                document.getElementById('EmailMobile').style.display = 'block';
                return false; // Prevent form submission
            }
        }
    </script>


</body>

</html>