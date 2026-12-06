<?php
require_once __DIR__ . '/otp-auth/bootstrap.php';
multiadmin_require_auth();

require_once __DIR__ . '/db/mainadmin_db_con.php';
?>

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');
?>
<!DOCTYPE html>

<html lang="en">

<head>
    <title>User Inquiry Box</title>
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
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet" />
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
                        <div class="row gy-0 gx-10">
                            <div class="col-xl-12">
                                <div class="mb-5 mb-lg-10">
                                    <div class="card">
                                        <div class="card-body mt-10">

                                            <!--begin::Main-->
                                            <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
                                                <div class="d-flex flex-column flex-column-fluid">
                                                    <div id="kt_app_content" class="app-content flex-column-fluid">
                                                        <div id="kt_app_content_container"
                                                            class="app-container container-fluid">
                                                            <div class="row g-5 gx-xl-10">
                                                                <div class="col-xxl-12 mb-md-5 mb-xl-10">
                                                                    <div class="row g-5 g-xl-10">

                                                                        <ul class="nav row mb-lg-10">
                                                                            <li
                                                                                class="nav-item col-12 col-lg mb-2 mb-lg-0">
                                                                                <a class="nav-link active btn btn-flex btn-color-muted btn-outline btn-outline-default btn-active-info d-flex flex-grow-1 flex-column flex-center py-5 h-1250px h-lg-175px"
                                                                                    data-bs-toggle="tab"
                                                                                    href="#kt_general_widget_1_1">
                                                                                    <i
                                                                                        class="ri-mail-open-line fs-6x mb-2 mx-0"></i>
                                                                                    <span class="fs-6 fw-bold">Inquiry
                                                                                        Box</span>
                                                                                </a>
                                                                            </li>
                                                                            <li
                                                                                class="nav-item col-12 col-lg mb-2 mb-lg-0">
                                                                                <a class="nav-link btn btn-flex btn-color-muted btn-outline btn-outline-default btn-active-success d-flex flex-grow-1 flex-column flex-center py-5 h-1250px h-lg-175px"
                                                                                    data-bs-toggle="tab"
                                                                                    href="#kt_general_widget_1_2">
                                                                                    <i
                                                                                        class="ri-mail-open-line fs-6x mb-2 mx-0"></i>
                                                                                    <span
                                                                                        class="fs-6 fw-bold">Suggestions
                                                                                        Box</span>
                                                                                </a>
                                                                            </li>
                                                                            <li
                                                                                class="nav-item col-12 col-lg mb-2 mb-lg-0">
                                                                                <a class="nav-link btn btn-flex btn-color-muted btn-outline btn-outline-default btn-active-danger d-flex flex-grow-1 flex-column flex-center py-5 h-1250px h-lg-175px"
                                                                                    data-bs-toggle="tab"
                                                                                    href="#kt_general_widget_1_3">
                                                                                    <i
                                                                                        class="ri-mail-open-line fs-6x mb-2 mx-0"></i>
                                                                                    <span class="fs-6 fw-bold">Complaint
                                                                                        Box</span>
                                                                                </a>
                                                                            </li>
                                                                            <li class="nav-item col-12 col-lg mb-2 mb-lg-0">
                                                                                <a class="nav-link btn btn-flex btn-color-muted btn-outline btn-outline-default btn-active-primary d-flex flex-grow-1 flex-column flex-center py-5 h-1250px h-lg-175px"
                                                                                   data-bs-toggle="tab" href="#kt_general_widget_1_4">
                                                                                    <i class="ri-contacts-line fs-6x mb-2 mx-0"></i>
                                                                                    <span class="fs-6 fw-bold">Contact Box</span>
                                                                                </a>
                                                                            </li>
                                                                        </ul>

                                                                        <div class="tab-content">

                                                                            <div class="tab-pane fade show active"
                                                                                id="kt_general_widget_1_1">
                                                                                <div class="card shadow-sm">
                                                                                    <div class="card-header">
                                                                                        <h3 class="card-title">Inquiry
                                                                                            Box</h3>
                                                                                    </div>
                                                                                    <div class="card-body">
                                                                                        <table
                                                                                            class="table align-middle table-row-dashed fs-6 g-5"
                                                                                            id="kt_datatable_example">
                                                                                            <thead>
                                                                                                <tr
                                                                                                    class="text-start text-gray-900 fw-bold fs-7 text-uppercase">
                                                                                                    <th
                                                                                                        class="min-w-100px">
                                                                                                        Sr.No.</th>
                                                                                                    <th
                                                                                                        class="min-w-100px">
                                                                                                        Choice ID</th>

                                                                                                    <th
                                                                                                        class="min-w-100px">
                                                                                                        Full Name</th>
                                                                                                    <th
                                                                                                        class="min-w-100px"
                                                                                                        style="display: table-cell !important; visibility: visible !important; min-width: 150px;">
                                                                                                        Mobile No</th>
                                                                                                    <th
                                                                                                        class="min-w-100px">
                                                                                                        Email</th>
                                                                                                    <th
                                                                                                        class="min-w-100px">
                                                                                                        Text Message</th>
                                                                                                    <th
                                                                                                        class="min-w-100px">
                                                                                                        Attachment</th>
                                                                                                    <th
                                                                                                        class="min-w-100px">
                                                                                                        Date &amp; Time
                                                                                                    </th>

                                                                                                </tr>
                                                                                            </thead>
                                                                                            <tbody
                                                                                                class="fw-semibold text-gray-600">
                                                                                                <?php
                                                                                                $select = "SELECT e.*, u.choice_id, u.user_fname, u.user_mname, u.user_lname, u.user_email, u.user_mobile
                                                                                                    FROM enquiry_box e
                                                                                                    LEFT JOIN user_register u ON u.id = e.id OR u.choice_id = e.id
                                                                                                    ORDER BY e.enquiry_id DESC";
                                                                                                $res = mysqli_query($con, $select);
                                                                                                if ($res === false) {
                                                                                                    throw new RuntimeException('Unable to load user inquiries: ' . mysqli_error($con));
                                                                                                }
                                                                                                $sr = 1;
                                                                                                while ($row = mysqli_fetch_assoc($res)) {
                                                                                                                    $fullName = trim((string) ($row['enquiry_name'] ?? ''));
                                                                                                                    if ($fullName === '') {
                                                                                                                        $fullName = trim(implode(' ', array_filter([
                                                                                                                            $row['user_fname'] ?? '',
                                                                                                                            $row['user_mname'] ?? '',
                                                                                                                            $row['user_lname'] ?? '',
                                                                                                                        ])));
                                                                                                                    }
                                                                                                                    $email = $row['enquiry_email'] ?? '';
                                                                                                                    if ($email === '') {
                                                                                                                        $email = $row['user_email'] ?? '';
                                                                                                                    }
                                                                                                                    $mobile = $row['enquiry_mobile'] ?? '';
                                                                                                                    if ($mobile === '') {
                                                                                                                        $mobile = $row['user_mobile'] ?? '';
                                                                                                                    }
                                                                                                    ?>
                                                                                                    <tr class="odd">
                                                                                                        <td>
                                                                                                            <p
                                                                                                                class="text-gray-900 text-hover-primary">
                                                                                                                <?= $sr ?>
                                                                                                            </p>
                                                                                                        </td>
                                                                                                        <td class="pe-0">
                                                                                                            <?= htmlspecialchars(trim((string) ($row['choice_id'] ?? '')) !== '' ? $row['choice_id'] : ($row['id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                                                                                        </td>
                                                                                                        <td>
                                                                                                            <?= htmlspecialchars($fullName !== '' ? $fullName : trim(implode(' ', array_filter([
                                                                                                                $row['user_fname'] ?? '',
                                                                                                                $row['user_mname'] ?? '',
                                                                                                                $row['user_lname'] ?? '',
                                                                                                            ]))), ENT_QUOTES, 'UTF-8') ?>
                                                                                                        </td>
                                                                                                        <td style="display: table-cell !important; visibility: visible !important; min-width: 150px; white-space: nowrap;">
                                                                                                            <?= htmlspecialchars($mobile !== '' ? $mobile : ($row['user_mobile'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                                                                                        </td>
                                                                                                        <td><?= htmlspecialchars($email !== '' ? $email : ($row['user_email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                                                                                        </td>

                                                                                                        <td><button
                                                                                                                type="button"
                                                                                                                class="btn btn-info"
                                                                                                                data-bs-toggle="modal"
                                                                                                                data-bs-target="#inquiryMessageModal"
                                                                                                                data-inquiry-message="<?= htmlspecialchars($row['enquiry_msg'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                                                                                                Inquiry Msg
                                                                                                            </button></td>
                                                                                                        <td>
                                                                                                            <?php
                                                                                                            $pdfFileName = $row['enquiry_pdf'] ?? '';
                                                                                                            if (preg_match('/\Ainquiry_[A-Za-z0-9-]+_[a-f0-9]{32}\.(?:pdf|jpg|png)\z/', $pdfFileName)) {
                                                                                                                ?>
                                                                                                                <a class="btn btn-light-success btn-sm"
                                                                                                                    href="../uploads/inquiries/<?= rawurlencode($pdfFileName) ?>"
                                                                                                                    target="_blank" rel="noopener">
                                                                                                                    View File
                                                                                                                </a>
                                                                                                                <?php
                                                                                                            } else {
                                                                                                                echo '-';
                                                                                                            }
                                                                                                            ?>
                                                                                                        </td>
                                                                                                        <td>
                                                                                                            <?= htmlspecialchars($row['enquiry_dt'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                                                                                        </td>
                                                                                                    </tr>
                                                                                                    <?php $sr++;
                                                                                                }
                                                                                                ?>
                                                                                            </tbody>
                                                                                        </table>
                                                                                    </div>
                                                                                    <div class="modal fade" id="inquiryMessageModal" tabindex="-1" aria-hidden="true">
                                                                                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                                                                                            <div class="modal-content">
                                                                                                <div class="modal-header">
                                                                                                    <h5 class="modal-title">Inquiry Message</h5>
                                                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                                                </div>
                                                                                                <div class="modal-body" id="inquiryMessageModalBody" style="white-space: pre-wrap;"></div>
                                                                                                <div class="modal-footer">
                                                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>

                                                                            <div class="tab-pane fade"
                                                                                id="kt_general_widget_1_2">
                                                                                <div class="card shadow-sm">
                                                                                    <div class="card-header">
                                                                                        <h3 class="card-title">
                                                                                            Suggestions Box</h3>
                                                                                    </div>
                                                                                    <div class="card-body">
                                                                                        <table
                                                                                            class="table align-middle table-row-dashed fs-6 g-5"
                                                                                            id="kt_datatable_example">
                                                                                            <thead>
                                                                                                <tr
                                                                                                    class="text-start text-gray-900 fw-bold fs-7 text-uppercase">
                                                                                                    <th
                                                                                                        class="min-w-100px">
                                                                                                        Sr.No.</th>
                                                                                                    <th
                                                                                                        class="min-w-100px">
                                                                                                        Choice ID</th>

                                                                                                    <th
                                                                                                        class="min-w-100px">
                                                                                                        Full Name</th>
                                                                                                    <th
                                                                                                        class="min-w-100px">
                                                                                                        Mobile No</th>
                                                                                                    <th
                                                                                                        class="min-w-100px">
                                                                                                        Email</th>
                                                                                                    <th
                                                                                                        class="min-w-100px">
                                                                                                        Suggestion Message</th>
                                                                                                    <th
                                                                                                        class="min-w-100px">
                                                                                                        Attachment</th>
                                                                                                    <th
                                                                                                        class="min-w-100px">
                                                                                                        Date &amp; Time
                                                                                                    </th>

                                                                                                </tr>
                                                                                            </thead>
                                                                                            <tbody
                                                                                                class="fw-semibold text-gray-600">
                                                                                                <?php
                                                                                                $select = "SELECT s.*, u.choice_id, u.user_mobile
                                                                                                    FROM suggestions_box s
                                                                                                    LEFT JOIN user_register u ON u.id = s.id OR u.choice_id = s.id
                                                                                                    ORDER BY s.suggestions_id DESC";
                                                                                                $res = mysqli_query($con, $select);
                                                                                                if ($res === false) {
                                                                                                    throw new RuntimeException('Unable to load suggestions: ' . mysqli_error($con));
                                                                                                }
                                                                                                $sr = 1;
                                                                                                while ($row = mysqli_fetch_assoc($res)) {
                                                                                                    $suggestionAttachment = $row['suggestions_pdf'] ?? '';
                                                                                                    $suggestionMobile = $row['suggestions_mobile'] ?? $row['user_mobile'] ?? '';
                                                                                                    ?>
                                                                                                    <tr class="odd">
                                                                                                        <td>
                                                                                                            <p
                                                                                                                class="text-gray-900 text-hover-primary">
                                                                                                                <?= $sr ?>
                                                                                                            </p>
                                                                                                        </td>
                                                                                                        <td class="pe-0">
                                                                                                            <?= htmlspecialchars(trim((string) ($row['choice_id'] ?? '')) !== '' ? $row['choice_id'] : ($row['id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                                                                                        </td>
                                                                                                        <td data-bs-toggle="modal"
                                                                                                            data-bs-target="#exampleModal">
                                                                                                            <?= htmlspecialchars($row['suggestions_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                                                                                        </td>
                                                                                                        <td><?= htmlspecialchars($suggestionMobile, ENT_QUOTES, 'UTF-8') ?>
                                                                                                        </td>
                                                                                                        <td><?= htmlspecialchars($row['suggestions_email'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                                                                                        </td>
                                                                                                        <td> <button
                                                                                                                type="button"
                                                                                                                class="btn btn-info"
                                                                                                                data-bs-toggle="modal"
                                                                                                                data-bs-target="#exampleModal1<?= $row['suggestions_id'] ?>">
                                                                                                                Suggestions
                                                                                                                Msg
                                                                                                            </button></td>
                                                                                                        <td>
                                                                                                            <?php if (preg_match('/\Asuggestion_[a-f0-9]{32}\.(?:pdf|jpg|png)\z/', $suggestionAttachment)) { ?>
                                                                                                                <a class="btn btn-light-success btn-sm" href="../uploads/suggestions/<?= rawurlencode($suggestionAttachment) ?>" target="_blank" rel="noopener">View File</a>
                                                                                                            <?php } else {
                                                                                                                echo '-';
                                                                                                            } ?>
                                                                                                        </td>
                                                                                                        <!-- Modal -->
                                                                                                        <div class="modal fade"
                                                                                                            id="exampleModal1<?= $row['suggestions_id'] ?>"
                                                                                                            tabindex="-1"
                                                                                                            aria-labelledby="exampleModalLabel"
                                                                                                            aria-hidden="true">
                                                                                                            <div
                                                                                                                class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                                                                                                                <div
                                                                                                                    class="modal-content">
                                                                                                                    <div
                                                                                                                        class="modal-header">
                                                                                                                        <h1 class="modal-title fs-5"
                                                                                                                            id="exampleModalLabel">
                                                                                                                            Suggestions
                                                                                                                            Massage
                                                                                                                        </h1>
                                                                                                                        <button
                                                                                                                            type="button"
                                                                                                                            class="btn-close"
                                                                                                                            data-bs-dismiss="modal"
                                                                                                                            aria-label="Close"></button>
                                                                                                                    </div>
                                                                                                                    <div
                                                                                                                        class="modal-body">
                                                                                                                        <?= nl2br(htmlspecialchars($row['suggestions_msg'] ?? '', ENT_QUOTES, 'UTF-8')) ?>
                                                                                                                    </div>
                                                                                                                    <div
                                                                                                                        class="modal-footer">
                                                                                                                        <button
                                                                                                                            type="button"
                                                                                                                            class="btn btn-secondary"
                                                                                                                            data-bs-dismiss="modal">Close</button>

                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>

                                                                                                        <td>
                                                                                                            <?= htmlspecialchars($row['suggestions_dt'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                                                                                        </td>
                                                                                                    </tr>
                                                                                                    <?php $sr++;
                                                                                                } ?>
                                                                                            </tbody>
                                                                                        </table>
                                                                                    </div>
                                                                                </div>
                                                                            </div>

                                                                            <div class="tab-pane fade" id="kt_general_widget_1_4">
                                                                                <div class="card shadow-sm">
                                                                                    <div class="card-header">
                                                                                        <h3 class="card-title">Contact Box</h3>
                                                                                    </div>
                                                                                    <div class="card-body">
                                                                                        <div class="table-responsive">
                                                                                            <table class="table align-middle table-row-dashed fs-6 g-5">
                                                                                                <thead>
                                                                                                    <tr class="text-start text-gray-900 fw-bold fs-7 text-uppercase">
                                                                                                        <th>Sr.No.</th>
                                                                                                        <!--<th>Choice ID</th>-->
                                                                                                        <th>Full Name</th><th>Mobile No.</th><th>Email</th><th>Subject</th><th>Message</th><th>Date &amp; Time</th>
                                                                                                    </tr>
                                                                                                </thead>
                                                                                                <tbody class="fw-semibold text-gray-600">
                                                                                                    <?php
                                                                                                    $contactSql = "SELECT * FROM contact_box ORDER BY contact_id DESC";
                                                                                                    $contactResult = mysqli_query($con, $contactSql);
                                                                                                    if ($contactResult && mysqli_num_rows($contactResult) > 0) {
                                                                                                        $contactSr = 1;
                                                                                                        while ($contactRow = mysqli_fetch_assoc($contactResult)) {
                                                                                                            ?>
                                                                                                            <tr>
                                                                                                                <td><?= $contactSr++ ?></td>
                                                                                                            
                                                                                                                <td><?= htmlspecialchars($contactRow['contact_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                                                                                                <td><?= htmlspecialchars($contactRow['contact_mobile'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                                                                                                <td><?= htmlspecialchars($contactRow['contact_email'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                                                                                                <td><?= htmlspecialchars($contactRow['contact_subject'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                                                                                                <td>
                                                                                                                    <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#contactMessage<?= (int)$contactRow['contact_id'] ?>">View Message</button>
                                                                                                                    <div class="modal fade" id="contactMessage<?= (int)$contactRow['contact_id'] ?>" tabindex="-1" aria-hidden="true">
                                                                                                                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable"><div class="modal-content">
                                                                                                                            <div class="modal-header"><h5 class="modal-title">Contact Message</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                                                                                                                            <div class="modal-body" style="white-space:pre-wrap;"><?= nl2br(htmlspecialchars($contactRow['contact_msg'] ?? '', ENT_QUOTES, 'UTF-8')) ?></div>
                                                                                                                            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button></div>
                                                                                                                        </div></div>
                                                                                                                    </div>
                                                                                                                </td>
                                                                                                                <td><?= htmlspecialchars($contactRow['contact_dt'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                                                                                            </tr>
                                                                                                            <?php
                                                                                                        }
                                                                                                    } elseif ($contactResult) {
                                                                                                        echo '<tr><td colspan="8" class="text-center">No contact submissions found.</td></tr>';
                                                                                                    } else {
                                                                                                        echo '<tr><td colspan="8" class="text-center text-danger">Unable to load contact submissions. Check the contact_box table columns and database connection.</td></tr>';
                                                                                                    }
                                                                                                    ?>
                                                                                                </tbody>
                                                                                            </table>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>

                                                                            <div class="tab-pane fade"
                                                                                id="kt_general_widget_1_3">
                                                                                <div class="card shadow-sm">
                                                                                    <div class="card-header">
                                                                                        <h3 class="card-title">Complaint
                                                                                            Box</h3>
                                                                                    </div>
                                                                                    <div class="card-body">
                                                                                        <table
                                                                                            class="table align-middle table-row-dashed fs-6 g-5"
                                                                                            id="kt_datatable_example">
                                                                                            <thead>
                                                                                                <tr
                                                                                                    class="text-start text-gray-900 fw-bold fs-7 text-uppercase">
                                                                                                    <th
                                                                                                        class="min-w-100px">
                                                                                                        Sr.No.</th>
                                                                                                    <!--<th-->
                                                                                                    <!--    class="min-w-100px">-->
                                                                                                    <!--    Choice ID</th>-->

                                                                                                    <th
                                                                                                        class="min-w-100px">
                                                                                                        Full Name</th>
                                                                                                    <th
                                                                                                        class="min-w-100px">
                                                                                                        Mobile No</th>
                                                                                                    <th
                                                                                                        class="min-w-100px">
                                                                                                        Email</th>
                                                                                                    <th
                                                                                                        class="min-w-100px">
                                                                                                        Complaint Message</th>
                                                                                                    <th
                                                                                                        class="min-w-100px">
                                                                                                        Attachment</th>
                                                                                                    <th
                                                                                                        class="min-w-100px">
                                                                                                        Date &amp; Time
                                                                                                    </th>

                                                                                                </tr>
                                                                                            </thead>
                                                                                            <tbody
                                                                                                class="fw-semibold text-gray-600">
                                                                                                <?php
                                                                                                $select = "SELECT c.*, u.choice_id, u.user_mobile
                                                                                                    FROM complaint_box c
                                                                                                    LEFT JOIN user_register u ON u.id = c.id OR u.choice_id = c.id
                                                                                                    ORDER BY c.complaint_id DESC";
                                                                                                $res = mysqli_query($con, $select);
                                                                                                if ($res === false) {
                                                                                                    throw new RuntimeException('Unable to load complaints: ' . mysqli_error($con));
                                                                                                }
                                                                                                $sr = 1;
                                                                                                while ($row = mysqli_fetch_assoc($res)) {
                                                                                                    $complaintAttachment = $row['complaint_pdf'] ?? '';
                                                                                                    $complaintMobile = $row['complaint_mobile'] ?? $row['user_mobile'] ?? '';
                                                                                                    ?>
                                                                                                    <tr class="odd">
                                                                                                        <td>
                                                                                                            <p
                                                                                                                class="text-gray-900 text-hover-primary">
                                                                                                                <?= $sr ?>
                                                                                                            </p>
                                                                                                        </td>
                                                                                                        
<td class="pe-0"> <?= htmlspecialchars(trim((string) ($row['choice_id'] ?? '')) !== '' ? $row['choice_id'] : ($row['id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                                                                                        </td>
                                                                                                        <td data-bs-toggle="modal"
                                                                                                            data-bs-target="#exampleModal">
                                                                                                            <?= htmlspecialchars($row['complaint_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                                                                                        </td>
                                                                                                        <td><?= htmlspecialchars($complaintMobile, ENT_QUOTES, 'UTF-8') ?>
                                                                                                        </td>
                                                                                                        <td><?= htmlspecialchars($row['complaint_email'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                                                                                        </td>
                                                                                                        <td> <button                                                                                                                type="button"
                                                                                                                class="btn btn-info"
                                                                                                                data-bs-toggle="modal"
                                                                                                                data-bs-target="#exampleModal2<?= $row['complaint_id'] ?>">
                                                                                                                Complaint
                                                                                                                Msg
                                                                                                            </button></td>
                                                                                                        <td>
                                                                                                            <?php if (preg_match('/\Acomplaint_[a-f0-9]{32}\.(?:pdf|jpg|png)\z/', $complaintAttachment)) { ?>
                                                                                                                <a class="btn btn-light-success btn-sm" href="../uploads/complaints/<?= rawurlencode($complaintAttachment) ?>" target="_blank" rel="noopener">View File</a>
                                                                                                            <?php } else {
                                                                                                                echo '-';
                                                                                                            } ?>
                                                                                                        </td>
                                                                                                        <!-- Modal -->
                                                                                                        <div class="modal fade"
                                                                                                            id="exampleModal2<?= $row['complaint_id'] ?>"
                                                                                                            tabindex="-1"
                                                                                                            aria-labelledby="exampleModalLabel"
                                                                                                            aria-hidden="true">
                                                                                                            <div
                                                                                                                class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                                                                                                                <div
                                                                                                                    class="modal-content">
                                                                                                                    <div
                                                                                                                        class="modal-header">
                                                                                                                        <h1 class="modal-title fs-5"
                                                                                                                            id="exampleModalLabel">
                                                                                                                            Complaint
                                                                                                                            Massage
                                                                                                                        </h1>
                                                                                                                        <button
                                                                                                                            type="button"
                                                                                                                            class="btn-close"
                                                                                                                            data-bs-dismiss="modal"
                                                                                                                            aria-label="Close"></button>
                                                                                                                    </div>
                                                                                                                    <div
                                                                                                                        class="modal-body">
                                                                                                                        <?= nl2br(htmlspecialchars($row['complaint_msg'] ?? '', ENT_QUOTES, 'UTF-8')) ?>

                                                                                                                    </div>
                                                                                                                    <div
                                                                                                                        class="modal-footer">
                                                                                                                        <button
                                                                                                                            type="button"
                                                                                                                            class="btn btn-secondary"
                                                                                                                            data-bs-dismiss="modal">Close</button>

                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>

                                                                                                        <td>
                                                                                                            <?= htmlspecialchars($row['complaint_dt'] ?? '', ENT_QUOTES, 'UTF-8') ?>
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


    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    inquiry
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Save changes</button>
                </div>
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

    <script>
        document.getElementById('inquiryMessageModal').addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            document.getElementById('inquiryMessageModalBody').textContent =
                button.getAttribute('data-inquiry-message') || '';
        });
    </script>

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
</body>
<!--end::Body-->

</html>