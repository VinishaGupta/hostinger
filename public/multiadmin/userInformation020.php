<!DOCTYPE html>

<html lang="en">

<head>
    <title>Todays Update</title>
    <meta charset="utf-8" />
    <meta name="description" content="The most advanced Bootstrap 5 Admin Theme with 40 unique prebuilt layouts on Themeforest trusted by 100,000 beginners and professionals. Multi-demo, Dark Mode, RTL support and complete React, Angular, Vue, Asp.Net Core, Rails, Spring, Blazor, Django, Express.js, Node.js, Flask, Symfony & Laravel versions. Grab your copy now and get life-time updates for free." />
    <meta name="keywords" content="metronic, bootstrap, bootstrap 5, angular, VueJs, React, Asp.Net Core, Rails, Spring, Blazor, Django, Express.js, Node.js, Flask, Symfony & Laravel starter kits, admin themes, web design, figma, web development, free templates, free admin themes, bootstrap theme, bootstrap template, bootstrap dashboard, bootstrap dak mode, bootstrap button, bootstrap datepicker, bootstrap timepicker, fullcalendar, datatables, flaticon" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="article" />
    <meta property="og:title" content="Metronic - The World's #1 Selling Bootstrap Admin Template by KeenThemes" />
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

<body id="kt_body" class="header-fixed header-tablet-and-mobile-fixed aside-enabled">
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

    <div class="d-flex flex-column flex-root">
        <div class="page d-flex flex-row flex-column-fluid">
            <?php include 'sidebar.php'; ?>
            <div class="wrapper d-flex flex-column flex-row-fluid" id="kt_wrapper">
                <?php include 'header.php'; ?>
                <div id="kt_content_container" class="d-flex flex-column-fluid align-items-start container-xxl">
                    <div class="content flex-row-fluid" id="kt_content">

                        <div class="card mb-5 mb-lg-10">
                            <div class="card-body">
                                <form action="">
                                    <div class="input-group input-group-solid mb-5">
                                        <span class="input-group-text" id="basic-addon1">ENTER USER-ID</span>
                                        <input type="text" class="form-control" placeholder="Userid" aria-label="UserID" aria-describedby="basic-addon1" />
                                        <button class="btn btn-light-success"><i class="fa fa-search" aria-hidden="true"></i> </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="separator border-light my-10"></div>

                        <div class="row gy-0 gx-10">

                            <div class="col-xl-4 ">
                                <div class="card">
                                    <div class="card-body pt-15 px-0">
                                        <div class="d-flex flex-column text-center mb-9 px-9">
                                            <div class="symbol symbol-125px symbol-lg-150px mb-4">
                                                <img src="assets/media/avatars/300-3.jpg" class="" alt="" />
                                            </div>
                                            <div class="text-center">
                                                <a href="pages/user-profile/overview.html" class="text-gray-800 fw-bold text-hover-primary fs-4">Jerry Kane</a>
                                                <span class="text-muted d-block fw-semibold">Grade 8, AE3 Student</span>
                                            </div>
                                        </div>
                                        <div class="row px-9 mb-4">
                                            <div class="col-md-4 text-center">
                                                <div class="text-gray-800 fw-bold fs-3">
                                                    <span class="m-0" data-kt-countup="true" data-kt-countup-value="642">0</span>
                                                </div>
                                                <span class="text-gray-500 fs-8 d-block fw-bold">POSTS</span>
                                            </div>
                                            <div class="col-md-4 text-center">
                                                <div class="text-gray-800 fw-bold fs-3">
                                                    <span class="m-0" data-kt-countup="true" data-kt-countup-value="24">0</span>K
                                                </div>
                                                <span class="text-gray-500 fs-8 d-block fw-bold">FOLLOWERS</span>
                                            </div>
                                            <div class="col-md-4 text-center">
                                                <div class="text-gray-800 fw-bold fs-3">
                                                    <span class="m-0" data-kt-countup="true" data-kt-countup-value="12">0</span>K
                                                </div>
                                                <span class="text-gray-500 fs-8 d-block fw-bold">FOLLOWING</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-8">
                                <div class="card mb-5 mb-lg-10">
                                    <div class="card-body">
                                        <div class="row">

                                            <div class="col-md-4 mb-3">
                                                <label for="first-name">First Name</label>
                                                <input type="text" id="first-name" class="form-control form-control-solid" placeholder="First Name" />
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label for="middle-name">Middle Name</label>
                                                <input type="text" id="middle-name" class="form-control form-control-solid" placeholder="Middle Name" />
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label for="last-name">Last Name</label>
                                                <input type="text" id="last-name" class="form-control form-control-solid" placeholder="Last Name" />
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="username">Username</label>
                                                <input type="text" id="username" class="form-control form-control-solid" placeholder="Username" />
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="email">Email</label>
                                                <input type="text" id="email" class="form-control form-control-solid" placeholder="Email" />
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="gender">Gender</label>
                                                <input type="text" id="gender" class="form-control form-control-solid" placeholder="Gender" />
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="mobile-no">Mobile No.</label>
                                                <input type="text" id="mobile-no" class="form-control form-control-solid" placeholder="Mobile No." />
                                            </div>

                                            <div class="col-12 mb-3">
                                                <label for="mobile-no">Address</label>
                                                <textarea name="" id="" class="form-control form-control-solid"></textarea>
                                            </div>

                                            <div class="col-12 mt-5">
                                                <div class="d-flex justify-content-center align-items-center gap-3">
                                                    <a href="#" class="btn btn-sm rounded-1 btn-light-primary">Active</a>
                                                    <a href="#" class="btn btn-sm rounded-1 btn-light-danger">Diactive</a>
                                                </div>
                                            </div>

                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <?php include 'footer.php'; ?>
            </div>
        </div>
    </div>





    <div id="kt_scrolltop" class="scrolltop" data-kt-scrolltop="true">
        <i class="ki-duotone ki-arrow-up">
            <span class="path1"></span>
            <span class="path2"></span>
        </i>
    </div>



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
    <script src="assets/js/custom/apps/inbox/compose.js"></script>
    <script src="assets/js/widgets.bundle.js"></script>
    <script src="assets/js/custom/widgets.js"></script>
    <script src="assets/js/custom/apps/chat/chat.js"></script>
    <script src="assets/js/custom/utilities/modals/create-project/type.js"></script>
    <script src="assets/js/custom/utilities/modals/create-project/budget.js"></script>
    <script src="assets/js/custom/utilities/modals/create-project/settings.js"></script>
    <script src="assets/js/custom/utilities/modals/create-project/team.js"></script>
    <script src="assets/js/custom/utilities/modals/create-project/targets.js"></script>
    <script src="assets/js/custom/utilities/modals/create-project/files.js"></script>
    <script src="assets/js/custom/utilities/modals/create-project/complete.js"></script>
    <script src="assets/js/custom/utilities/modals/create-project/main.js"></script>
    <script src="assets/js/custom/utilities/modals/create-app.js"></script>

    <script src="assets/js/custom/utilities/modals/users-search.js"></script>
    <!--end::Custom Javascript-->
    <!--end::Javascript-->
</body>
<!--end::Body-->

</html>