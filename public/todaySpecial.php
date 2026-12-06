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
    <title>Todays Hightlight</title>
    <meta charset="utf-8" />
    <meta name="description"
        content="The most advanced Bootstrap 5 Admin Theme with 40 unique prebuilt layouts on Themeforest trusted by 100,000 beginners and professionals. Multi-demo, Dark Mode, RTL support and complete React, Angular, Vue, Asp.Net Core, Rails, Spring, Blazor, Django, Express.js, Node.js, Flask, Symfony & Laravel versions. Grab your copy now and get life-time updates for free." />
    <meta name="keywords"
        content="metronic, bootstrap, bootstrap 5, angular, VueJs, React, Asp.Net Core, Rails, Spring, Blazor, Django, Express.js, Node.js, Flask, Symfony & Laravel starter kits, admin themes, web design, figma, web development, free templates, free admin themes, bootstrap theme, bootstrap template, bootstrap dashboard, bootstrap dak mode, bootstrap button, bootstrap datepicker, bootstrap timepicker, fullcalendar, datatables, flaticon" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="article" />
    <meta property="og:title" content="" />
    <meta property="og:url" content="https://keenthemes.com/metronic" />
    <meta property="og:site_name" content="Metronic by Keenthemes" />
    <link rel="canonical" href="http://index.html" />
    <link rel="shortcut icon" href="assets/media/logos/favicon.ico" />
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
        // Frame-busting to prevent site from being loaded within a frame without permission (click-jacking) if (window.top != window.self) { window.top.location.replace(window.self.location.href); }
    </script>
</head>
<!--end::Head-->
<!--begin::Body-->

<body id="kt_app_body" data-kt-app-header-fixed="true" data-kt-app-header-fixed-mobile="true"
    data-kt-app-sidebar-enabled="true" data-kt-app-sidebar-fixed="true" data-kt-app-sidebar-hoverable="true"
    data-kt-app-sidebar-push-header="true" data-kt-app-sidebar-push-toolbar="true"
    data-kt-app-sidebar-push-footer="true" class="app-default">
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

    <div class="d-flex flex-column flex-root app-root" id="kt_app_root">
        <div class="app-page flex-column flex-column-fluid" id="kt_app_page">
            <?php include "navbar.php"; ?>
            <div class="app-wrapper flex-column flex-row-fluid" id="kt_app_wrapper">
                <?php include "sidebar.php"; ?>

                <!--begin::Main-->
                <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
                    <div class="d-flex flex-column flex-column-fluid">
                        <div id="kt_app_content" class="app-content flex-column-fluid">
                            <div id="kt_app_content_container" class="app-container container-fluid">
                                <div class="row g-5 gx-xl-10">
                                    <div class="col-xxl-6 mb-md-5 mb-xl-10">
                                        <div class="row g-5 g-xl-10">

                                            <!--  -->
                                            <div class="card">
                                                <div class="card-body">
                                                    <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
                                                        <div class="d-flex flex-column flex-column-fluid">
                                                            <div id="kt_app_content"
                                                                class="app-content flex-column-fluid">
                                                                <div id="kt_app_content_container"
                                                                    class="app-container container-fluid">
                                                                    <div class="card">
                                                                        <div class="card-body p-lg-17">

                                                                            <div id="goodThought">
                                                                                <h2
                                                                                    class="text-center text-warning fw-bolder fs-2hx my-5">
                                                                                    Good Thoughts
                                                                                </h2>
                                                                                <div class="row">
                                                                                    <div class="col-md-6 m-auto">
                                                                                        <div class="card">
                                                                                            <?php
                                                                                            $today = date('Y-m-d');
                                                                                            $select = "SELECT * FROM today_thought where thought_showdate='$today'";
                                                                                            $res = mysqli_query($con, $select);
                                                                                            $row = mysqli_fetch_assoc($res);
                                                                                            ?>
                                                                                            <div class="card-body">
                                                                                                <?= $row['thought_msg'] ?>
                                                                                                <div class="text-end">
                                                                                                    <small
                                                                                                        class="text-dark-50">
                                                                                                        <b>Auther</b>
                                                                                                        -<?= $row['thought_auther'] ?>
                                                                                                        <br>
                                                                                                        -<?= $row['thought_from'] ?>
                                                                                                    </small>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                            </div>
                                                                            <hr>
                                                                            <?php
                                                                            $today = date('Y-m-d');
                                                                            $select1 = "SELECT * FROM today_festival where fest_showdate='$today'";
                                                                            $res1 = mysqli_query($con, $select1);
                                                                            $row1 = mysqli_fetch_assoc($res1);
                                                                            ?>
                                                                            <div class="SpecialDay">
                                                                                <h2
                                                                                    class="text-center fw-bolder fs-3hx my-8">
                                                                                    <?= $row1['fest_subject'] ?>
                                                                                </h2>

                                                                                <div class="my-5 card">
                                                                                    <div class="card-body"
                                                                                        id="getImageTag">
                                                                                        <?= $row1['fest_msg'] ?>
                                                                                    </div>
                                                                                </div>
                                                                            </div>

                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--  -->

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!--begin::Footer-->
                    <?php include "footer.php"; ?>
                </div>
            </div>
        </div>
    </div>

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
    <!--end::Javascript-->
    <!-- change img src  -->
    <script>
        $(document).ready(function () {
            // Select the image inside the #getImageTag div
            var img = $('#getImageTag img');

            // Check if the image exists
            if (img.length) {
                // Get the current src path
                var currentSrc = img.attr('src');
                console.log("Current Image URL:", currentSrc); // Log the current image URL

                // Modify the src attribute to change "../uploads/" to "uploads/"
                var newSrc = currentSrc.replace('../uploads/', 'uploads/');

                // Update the src attribute of the image
                img.attr('src', newSrc);

                // Add a responsive class to make the image responsive
                img.addClass('img-fluid'); // Bootstrap class for responsiveness
                // OR apply CSS directly for responsiveness
                img.css({
                    'max-width': '100%',
                    'height': 'auto'
                });

                // Log the new image path
                console.log("New Image URL:", img.attr('src')); // Log the new image URL
            } else {
                console.log("No image found in #getImageTag.");
            }
        });
    </script>

</body>
<!--end::Body-->

</html>