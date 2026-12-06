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
    <title>Contact us</title>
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
    <link rel="shortcut icon" href="assets/media/logos/favicon.png" />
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

                                            <!-- Inquiry Box -->
                                            <div class="col-12">
                                                <div class="card shadow-sm">
                                                    <div class="card-header">
                                                        <h3 class="card-title">Inquiry Box</h3>
                                                    </div>
                                                    <div class="card-body">
                                                        <form action="submit_inquiry.php" method="POST">
                                                            <div class="mb-3">
                                                                <label for="inquiryName" class="form-label">Your
                                                                    Name</label>
                                                                <input type="text" class="form-control" id="inquiryName"
                                                                    name="inquiryName" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="inquiryEmail" class="form-label">Your
                                                                    Email</label>
                                                                <input type="email" class="form-control"
                                                                    id="inquiryEmail" name="inquiryEmail" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="inquiryMessage"
                                                                    class="form-label">Message</label>
                                                                <textarea class="form-control" id="inquiryMessage"
                                                                    name="inquiryMessage" rows="4" required></textarea>
                                                            </div>
                                                            <button type="submit" class="btn btn-primary">Submit
                                                                Inquiry</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Suggestions Box -->
                                            <div class="col-12 mt-5">
                                                <div class="card shadow-sm">
                                                    <div class="card-header">
                                                        <h3 class="card-title">Suggestions Box</h3>
                                                    </div>
                                                    <div class="card-body">
                                                        <form action="submit_suggestions.php" method="POST">
                                                            <div class="mb-3">
                                                                <label for="suggestionName" class="form-label">Your
                                                                    Name</label>
                                                                <input type="text" class="form-control"
                                                                    id="suggestionName" name="suggestionName" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="suggestionEmail" class="form-label">Your
                                                                    Email</label>
                                                                <input type="email" class="form-control"
                                                                    id="suggestionEmail" name="suggestionEmail"
                                                                    required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="suggestionMessage" class="form-label">Your
                                                                    Suggestion</label>
                                                                <textarea class="form-control" id="suggestionMessage"
                                                                    name="suggestionMessage" rows="4"
                                                                    required></textarea>
                                                            </div>
                                                            <button type="submit" class="btn btn-success">Submit
                                                                Suggestion</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Complaint Box -->
                                            <div class="col-12 mt-5">
                                                <div class="card shadow-sm">
                                                    <div class="card-header">
                                                        <h3 class="card-title">Complaint Box</h3>
                                                    </div>
                                                    <div class="card-body">
                                                        <form action="submit_complaint.php" method="POST">
                                                            <div class="mb-3">
                                                                <label for="complaintName" class="form-label">Your
                                                                    Name</label>
                                                                <input type="text" class="form-control"
                                                                    id="complaintName" name="complaintName" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="complaintEmail" class="form-label">Your
                                                                    Email</label>
                                                                <input type="email" class="form-control"
                                                                    id="complaintEmail" name="complaintEmail" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="complaintMessage" class="form-label">Your
                                                                    Complaint</label>
                                                                <textarea class="form-control" id="complaintMessage"
                                                                    name="complaintMessage" rows="4"
                                                                    required></textarea>
                                                            </div>
                                                            <button type="submit" class="btn btn-danger">Submit
                                                                Complaint</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>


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
</body>
<!--end::Body-->

</html>