<?php
require_once __DIR__ . '/otp-auth/bootstrap.php';
multiadmin_require_auth();

require_once __DIR__ . '/db/mainadmin_db_con.php';
?>
<!DOCTYPE html>

<html lang="en">

<head>
    <title>Admin Pannel Changes</title>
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

                        <div class="card">
                            <div class="card-body text-center text-capitalize">
                                <h1>Changes on landing page</h1>
                            </div>
                        </div>
                        <div class="separator border-light my-10"></div>

                        <div class="card">
                            <div class="card-body">
                                <div class="card shadow-sm">
                                    <div class="card-header border-0 p-5 d-flex justify-content-between ">
                                        <h3 class="card-title align-items-start flex-column">
                                            <span class="card-label fw-bold fs-3 mb-1">Todays Festival</span>
                                        </h3>
                                        <a href="NoteCreator.php" class="btn btn-primary ">Create Festival</a>
                                    </div>
                                </div>

                                <hr>

                                <div class="card shadow-sm">
                                    <div class="card-header border-0 pt-5 mb-5">
                                        <h3 class="card-title align-items-start flex-column">
                                            <span class="card-label fw-bold fs-3 mb-1">Create Good Thought</span>
                                        </h3>
                                    </div>
                                    <div class="card-body">
                                        <textarea id="goodThought" class="form-control" rows="3"
                                            placeholder="Enter good thought here..." required></textarea>

                                        <div class="d-flex justify-content-end mt-5 gap-2">
                                            <input type="input" placeholder="Enter Auther" class="form-control w-auto"
                                                id="thoughtAutherId" required>
                                            <input type="input" placeholder="Enter From" class="form-control w-auto"
                                                id="thoughtFromId" required>
                                            <input type="date" name="" class="form-control w-auto" id="thoughtDateId"
                                                required>
                                            <button type="button" class="btn btn-primary"
                                                id="goodThoughtButtonId">Submit</button>
                                        </div>

                                    </div>

                                </div>

                                <hr>

                                <div class="card">
                                    <div class="card-body">
                                        <ul class="nav row mb-lg-10">
                                            <li class="nav-item col-12 col-lg mb-5 mb-lg-0">
                                                <a class="nav-link btn btn-flex btn-color-muted btn-outline btn-outline-default btn-active-danger d-flex flex-grow-1 flex-column flex-center py-5 h-1250px h-lg-175px"
                                                    data-bs-toggle="tab" href="#kt_general_widget_1_1">
                                                    <i class="ki-duotone ki-abstract-26 fs-2x mb-5 mx-0">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                    </i>
                                                    <span class="fs-6 fw-bold">Festival</span>
                                                </a>
                                            </li>
                                            <li class="nav-item col-12 col-lg mb-5 mb-lg-0">
                                                <a class="nav-link btn btn-flex btn-color-muted btn-outline btn-outline-default btn-active-danger d-flex flex-grow-1 flex-column flex-center py-5 h-1250px h-lg-175px"
                                                    data-bs-toggle="tab" href="#kt_general_widget_1_2">
                                                    <i class="ki-duotone ki-element-11 fs-2x mb-5 mx-0">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                        <span class="path3"></span>
                                                        <span class="path4"></span>
                                                    </i>
                                                    <span class="fs-6 fw-bold">Goods Thought</span>
                                                </a>
                                            </li>
                                        </ul>

                                        <div class="tab-content">

                                            <div class="tab-pane fade" id="kt_general_widget_1_1">
                                                <div class="card">
                                                    <div class="card-header border-0 pt-5">
                                                        <h3 class="card-title align-items-start flex-column">
                                                            <span class="card-label fw-bold fs-3 mb-1">
                                                                Festival
                                                            </span>
                                                        </h3>
                                                    </div>

                                                    <div class="card-body py-3">
                                                        <div class="table-responsive">
                                                            <table class="table">
                                                                <thead>
                                                                    <tr>
                                                                        <th scope="col">Sr.No.</th>
                                                                        <th scope="col">Festival Name</th>
                                                                        <th scope="col">Date</th>
                                                                        <th scope="col">Message</th>
                                                                        <th scope="col">Delete</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php
                                                                    $select12 = "SELECT * FROM today_festival order by fest_id desc";
                                                                    $res12 = mysqli_query($con, $select12);
                                                                    $sr = 1;

                                                                    while ($row12 = mysqli_fetch_assoc($res12)) {
                                                                        ?>
                                                                        <tr>
                                                                            <th scope="row"><?= $sr ?></th>
                                                                            <td><?= $row12['fest_subject'] ?></td>
                                                                            <td><?= $row12['fest_showdate'] ?></td>
                                                                            <td> <button type="button" class="btn btn-info"
                                                                                    data-bs-toggle="modal"
                                                                                    data-bs-target="#exampleModal<?= $row12['fest_id'] ?>">
                                                                                    Massage
                                                                                </button></td>
                                                                            <!-- Modal -->
                                                                            <div class="modal fade"
                                                                                id="exampleModal<?= $row12['fest_id'] ?>"
                                                                                tabindex="-1"
                                                                                aria-labelledby="exampleModalLabel"
                                                                                aria-hidden="true">
                                                                                <div
                                                                                    class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                                                                                    <div class="modal-content">
                                                                                        <div class="modal-header">
                                                                                            <h1 class="modal-title fs-5"
                                                                                                id="exampleModalLabel">
                                                                                                Massage</h1>
                                                                                            <button type="button"
                                                                                                class="btn-close"
                                                                                                data-bs-dismiss="modal"
                                                                                                aria-label="Close"></button>
                                                                                        </div>
                                                                                        <div class="modal-body">
                                                                                            <?= $row12['fest_msg'] ?>
                                                                                        </div>
                                                                                        <div class="modal-footer">
                                                                                            <button type="button"
                                                                                                class="btn btn-secondary"
                                                                                                data-bs-dismiss="modal">Close</button>

                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <td>
                                                                                <button
                                                                                    class="btn btn-danger deleteFestival"
                                                                                    value="<?= $row12['fest_id'] ?>">
                                                                                    Delete
                                                                                </button>
                                                                            </td>
                                                                        </tr>
                                                                        <?php
                                                                        $sr++;
                                                                    }
                                                                    ?>
                                                                </tbody>
                                                            </table>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="tab-pane fade" id="kt_general_widget_1_2">
                                                <div class="card">
                                                    <div class="card-header border-0 pt-5">
                                                        <h3 class="card-title align-items-start flex-column">
                                                            <span class="card-label fw-bold fs-3 mb-1">
                                                                Goods Thought
                                                            </span>
                                                        </h3>
                                                    </div>

                                                    <div class="card-body py-3">
                                                        <div class="table-responsive">
                                                            <table class="table">
                                                                <thead>
                                                                    <tr>
                                                                        <th scope="col">Sr.No</th>
                                                                        <th scope="col">Message</th>
                                                                        <th scope="col">Auther</th>
                                                                        <th scope="col">From</th>
                                                                        <th scope="col">Date</th>
                                                                        <th scope="col">Delete</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php

                                                                    $select = "SELECT * FROM today_thought order by thought_id desc";
                                                                    $res = mysqli_query($con, $select);
                                                                    $sr = 1;
                                                                    while ($row = mysqli_fetch_assoc($res)) {
                                                                        ?>
                                                                        <tr>
                                                                            <th scope="row"> <?= $sr ?></th>
                                                                            <td> <?= $row['thought_msg'] ?></td>
                                                                            <td> <?= $row['thought_auther'] ?></td>
                                                                            <td> <?= $row['thought_from'] ?></td>
                                                                            <td> <?= $row['thought_showdate'] ?></td>
                                                                            <td>
                                                                                <button class="btn btn-danger deletethought"
                                                                                    value=" <?= $row['thought_id'] ?>">
                                                                                    Delete
                                                                                </button>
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


    <script>
        "use strict";

        // Class definition
        var KTDatatablesExample = function () {
            // Shared variables
            var table;
            var datatable;

            // Private functions
            var initDatatable = function () {
                // Set date data order
                const tableRows = table.querySelectorAll('tbody tr');

                tableRows.forEach(row => {
                    const dateRow = row.querySelectorAll('td');
                    const realDate = moment(dateRow[3].innerHTML, "DD MMM YYYY, LT").format(); // select date from 4th column in table
                    dateRow[3].setAttribute('data-order', realDate);
                });

                // Init datatable --- more info on datatables: https://datatables.net/manual/
                datatable = $(table).DataTable({
                    "info": false,
                    'order': [],
                    'pageLength': 10,
                });
            }

            // Hook export buttons
            var exportButtons = () => {
                const documentTitle = 'Customer Orders Report';
                var buttons = new $.fn.dataTable.Buttons(table, {
                    buttons: [{
                        extend: 'copyHtml5',
                        title: documentTitle
                    },
                    {
                        extend: 'excelHtml5',
                        title: documentTitle
                    },
                    {
                        extend: 'csvHtml5',
                        title: documentTitle
                    },
                    {
                        extend: 'pdfHtml5',
                        title: documentTitle
                    }
                    ]
                }).container().appendTo($('#kt_datatable_example_buttons'));

                // Hook dropdown menu click event to datatable export buttons
                const exportButtons = document.querySelectorAll('#kt_datatable_example_export_menu [data-kt-export]');
                exportButtons.forEach(exportButton => {
                    exportButton.addEventListener('click', e => {
                        e.preventDefault();

                        // Get clicked export value
                        const exportValue = e.target.getAttribute('data-kt-export');
                        const target = document.querySelector('.dt-buttons .buttons-' + exportValue);

                        // Trigger click event on hidden datatable export buttons
                        target.click();
                    });
                });
            }

            // Search Datatable --- official docs reference: https://datatables.net/reference/api/search()
            var handleSearchDatatable = () => {
                const filterSearch = document.querySelector('[data-kt-filter="search"]');
                filterSearch.addEventListener('keyup', function (e) {
                    datatable.search(e.target.value).draw();
                });
            }

            // Public methods
            return {
                init: function () {
                    table = document.querySelector('#kt_datatable_example');

                    if (!table) {
                        return;
                    }

                    initDatatable();
                    exportButtons();
                    handleSearchDatatable();
                }
            };
        }();

        // On document ready
        KTUtil.onDOMContentLoaded(function () {
            KTDatatablesExample.init();
        });
    </script>
    <script>
        $(document).ready(function () {
            $('#sendNot').click(function (event) {
                event.preventDefault();
                Swal.fire({
                    title: 'Are you sure?',
                    text: "Do you want to send this thought?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, send it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Create a FormData object
                        let formData = new FormData();


                        let fileInput = $("#kt_inbox_reply_attachments div div div div span").html();

                        // alert(fileInput);

                        formData.append('file', fileInput);

                        let messageContentfile = $("#kt_inbox_reply_attachments div div div div span").html();
                        let messageContent = $("#kt_inbox_form_editor div p").text();
                        // alert(messageContent);
                        let subject = $("#subject").val();
                        let festShowDate = $("#festShowDate").val();
                        // alert(subject);

                        formData.append('message', messageContent);
                        formData.append('subject', subject);
                        formData.append('festShowDate', festShowDate);
                        if (subject != '' && messageContent != '' && festShowDate != '') {
                            // Send the data via AJAX
                            $.ajax({
                                url: 'db/main_dbfile.php',
                                type: 'POST',
                                data: formData,
                                contentType: false,
                                processData: false,
                                success: function (response) {

                                    // console.log(response);
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Today Festival!',
                                        text: 'Today Festival has been sent successfully.',
                                        confirmButtonText: 'OK'
                                    });

                                }
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Check all filled!',
                                text: 'Today Festival has been not sent .',
                                confirmButtonText: 'OK'
                            });
                        }
                    }

                });
            });
        });
    </script>
    <script>
        $(document).ready(function () {
            $('#goodThoughtButtonId').click(function (event) {
                event.preventDefault(); // Prevent the default form submission

                var thought = $('#goodThought').val();
                var auther = $('#thoughtAutherId').val();
                var from = $('#thoughtFromId').val();
                var thoughtShowDate = $('#thoughtDateId').val();
                // alert(thought); // Uncomment if you need a debug alert
                // alert(auther); // Uncomment if you need a debug alert
                // alert(thoughtShowDate); // Uncomment if you need a debug alert

                // Show SweetAlert confirmation dialog
                Swal.fire({
                    title: 'Are you sure?',
                    text: "Do you want to send this thought?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, send it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Proceed with the AJAX request
                        if (thoughtShowDate != '') {


                            $.ajax({
                                url: 'db/thoughtSend.php',  // Your backend URL
                                type: 'POST',
                                data: {
                                    thought: thought,
                                    auther: auther,
                                    from: from,
                                    thoughtShowDate: thoughtShowDate
                                }, // Change key to 'thought' for clarity
                                success: function (response) {
                                    // console.log(response);
                                    // Show success alert

                                    Swal.fire(
                                        'Sent!',
                                        'Your thought has been sent successfully.',
                                        'success'
                                    ).then(() => {
                                        window.location.reload();
                                    });
                                },
                                error: function (xhr, status, error) {
                                    console.error("Error: ", error);
                                    // Show error alert
                                    Swal.fire(
                                        'Error!',
                                        'An error occurred while sending the thought. Please try again later.',
                                        'error'
                                    );
                                }

                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Check all filled!',
                                text: 'Today thought has been not sent .',
                                confirmButtonText: 'OK'
                            });
                        }
                    }
                });
            });
        });
    </script>
    <!-- delete festival -->
    <script>
        $(document).ready(function () {
            $(document).on('click', '.deleteFestival', function (event) {
                event.preventDefault();  // Prevent default behavior (like form submission)

                // Fetch the value of the clicked button
                var festId = $(this).val();
                // alert(festId);
                // Show SweetAlert confirmation dialog
                Swal.fire({
                    title: 'Are you sure?',
                    text: "Do you want to delete this festival?",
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
                                url: 'db/deleteFestival.php',  // Your backend URL
                                type: 'POST',
                                data: {
                                    checked: festId,

                                }, // Change key to 'thought' for clarity
                                success: function (response) {
                                    // console.log(response);
                                    // Show success alert
                                    Swal.fire({
                                        title: 'Deleted!',
                                        text: 'Your festival has been deleted successfully.',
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
                                        'An error occurred while deleting the festival. Please try again later.',
                                        'error'
                                    );
                                }
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Check !',
                                text: 'Today festival has been not delete.',
                                confirmButtonText: 'OK'
                            });
                        }
                    }
                });

            });
        });
    </script>
    <script>
        $(document).ready(function () {
            $(document).on('click', '.deletethought', function (event) {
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
                                url: 'db/deleteThought.php',  // Your backend URL
                                type: 'POST',
                                data: {
                                    checked: festId,

                                }, // Change key to 'thought' for clarity
                                success: function (response) {
                                    // console.log(response);
                                    // Show success alert
                                    Swal.fire({
                                        title: 'Sent!',
                                        text: 'Your thought has been deleted successfully.',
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
                                        'An error occurred while deleting the thought. Please try again later.',
                                        'error'
                                    );
                                }
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Check !',
                                text: 'Today thought has been not delete.',
                                confirmButtonText: 'OK'
                            });
                        }
                    }
                });

            });
        });
    </script>

    <script>
        $(document).ready(function () {
            // Initialize Summernote with image upload
            $('#summernote').summernote({
                height: 300, // Set editor height
                callbacks: {
                    onImageUpload: function (files) {
                        uploadImage(files[0]);
                    }
                }
            });

            // Function to handle image upload
            function uploadImage(file) {
                var data = new FormData();
                data.append("file", file);

                $.ajax({
                    url: 'upload_image.php', // PHP file to handle image upload
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: data,
                    type: "POST",
                    success: function (url) {
                        // Insert uploaded image into the editor
                        $('#summernote').summernote('insertImage', url);
                    },
                    error: function (data) {
                        console.error("Image upload failed.");
                    }
                });
            }

            // Form submission
            $('#saveForm').on('submit', function (e) {
                e.preventDefault();

                var content = $('#summernote').val(); // Get Summernote content

                $.ajax({
                    url: 'save_content.php', // PHP file to handle content save
                    type: 'POST',
                    data: { content: content },
                    success: function (response) {
                        alert("Content saved successfully!");
                        window.location.reload();
                    },
                    error: function (response) {
                        alert("Error saving content.");
                    }
                });
            });
        });
    </script>

</body>
<!--end::Body-->

</html>