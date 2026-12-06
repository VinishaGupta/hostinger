<?php
require_once __DIR__ . '/otp-auth/bootstrap.php';
multiadmin_require_auth();

require_once __DIR__ . '/db/mainadmin_db_con.php';
?>
<!DOCTYPE html>

<html lang="en">

<head>
    <title>Todays Update</title>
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
    <?php
    session_start();
    if (isset($_SESSION['msg'])) {
        // Retrieve the message and message type from the session
        $msg = $_SESSION['msg'];
        $msg_type = $_SESSION['msg_type'] ?? 'success';  // Default to 'success' if not set
    
        // Show the SweetAlert popup
        echo "
    <script>
        Swal.fire({
            title: '" . ($msg_type === 'success' ? 'Success!' : 'Error!') . "',
            text: '$msg',
            icon: '$msg_type',
            timer: 2000,
            showConfirmButton: false
        }).then(function() {
            // Optionally, add code to run after the alert closes
        });
    </script>
    ";

        // Clear the session message to avoid repeated alerts
        unset($_SESSION['msg']);
        unset($_SESSION['msg_type']);
    }
    ?>
    <div class="d-flex flex-column flex-root">
        <div class="page d-flex flex-row flex-column-fluid">
            <?php include 'sidebar.php'; ?>
            <div class="wrapper d-flex flex-column flex-row-fluid" id="kt_wrapper">
                <?php include 'header.php'; ?>
                <div id="kt_content_container" class="d-flex flex-column-fluid align-items-start container-xxl">
                    <div class="content flex-row-fluid" id="kt_content">
                        <div class="row gy-0 gx-10">
                            <div class="col-xl-12">
                                <div class="mb-5 mb-lg-10">
                                    <div class="tab-content">

                                        <div class="card">
                                            <div class="card-body py-3">
                                                <div class="card-header border-0 p-5 d-flex justify-content-between ">
                                                    <h3 class="card-title align-items-start flex-column">
                                                        <span class="card-label fw-bold fs-3 mb-1">
                                                            Instruction & Method</span>
                                                    </h3>
                                                    <a href="instructionandmethodNote.php"
                                                        class="btn btn-primary ">Create
                                                    </a>
                                                </div>
                                                <hr>
                                            </div>
                                        </div>
                                        <div class="card mt-3">
                                            <div class="card-body py-3">
                                                <div class="table-responsive">
                                                    <table class="table">
                                                        <thead>
                                                            <tr>
                                                                <th scope="col">Sr.No</th>
                                                                <th scope="col">Message</th>
                                                                <th scope="col">Date & Time</th>
                                                                <th scope="col">Delete</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php

                                                            $select = "SELECT * FROM instruction_method order by instruction_method_id desc";
                                                            $res = mysqli_query($con, $select);
                                                            $sr = 1;
                                                            while ($row = mysqli_fetch_assoc($res)) {

                                                                ?>
                                                                <tr>
                                                                    <td><?= $sr ?></td>
                                                                    <td><?= $row['instruction_method_msg'] ?></td>
                                                                    <td><?= $row['instruction_method_dt'] ?></td>
                                                                    <td>
                                                                        <button
                                                                            class="btn btn-sm btn-danger deleteInstructionMethod"
                                                                            value="<?= $row['instruction_method_id'] ?>">Delete</button>
                                                                    </td>
                                                                </tr>

                                                                <?php $sr++;
                                                            } ?>
                                                        </tbody>
                                                    </table>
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
    <script>
        $(document).ready(function () {
            setInterval(function () {
            }, 5000);
        });
    </script>
    <script>
        $(document).ready(function () {
            $(document).on('click', '.deleteInstructionMethod', function (event) {
                event.preventDefault();  // Prevent default behavior (like form submission)

                // Fetch the value of the clicked button
                var festId = $(this).val();
                // alert(festId);
                // Show SweetAlert confirmation dialog
                Swal.fire({
                    title: 'Are you sure?',
                    text: "Do you want to delete this thought?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, send it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Proceed with the AJAX request
                        if (festId != '') {


                            $.ajax({
                                url: 'db/deleteInstructionMethod.php',  // Your backend URL
                                type: 'POST',
                                data: {
                                    checked: festId,

                                }, // Change key to 'thought' for clarity
                                success: function (response) {
                                    // console.log(response);
                                    // Show success alert
                                    Swal.fire({
                                        title: 'Deleted!',
                                        text: 'Your instruction and method has been deleted successfully.',
                                        icon: 'success',
                                        timer: 2000,  // Auto close after 2 seconds
                                        showConfirmButton: false
                                    }).then(function () {
                                        // Reload the page after the alert is shown and closed
                                        window.location.reload();


                                    });

                                },

                                error: function (xhr, status, error) {
                                    console.error("Error: ", error);
                                    // Show error alert
                                    Swal.fire(
                                        'Error!',
                                        'An error occurred while deleting the instruction and method. Please try again later.',
                                        'error'
                                    );
                                }
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Check !',
                                text: 'Today instruction and method has been not delete.',
                                confirmButtonText: 'OK'
                            });
                        }
                    }
                });

            });
        });
    </script>

</body>
<!--end::Body-->

</html>