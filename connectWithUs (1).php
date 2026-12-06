<?php
include 'db/dbcon.php';

if (!isset($_SESSION['id'])) {
    # code...
    header("location:authentication/sign-in.php");
    exit;
}

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

$sessionUserId = trim((string) $_SESSION['id']);
$sessionChoiceId = trim((string) ($_SESSION['choice_id'] ?? ''));
$inquiryUserStatement = mysqli_prepare(
    $con,
    "SELECT id, choice_id, user_fname, user_mname, user_lname, user_email, user_mobile
     FROM user_register
     WHERE id = ?
     LIMIT 1"
);
if ($inquiryUserStatement === false) {
    throw new RuntimeException('Unable to prepare inquiry form details: ' . mysqli_error($con));
}
mysqli_stmt_bind_param($inquiryUserStatement, 's', $sessionUserId);
if (!mysqli_stmt_execute($inquiryUserStatement)) {
    throw new RuntimeException('Unable to load inquiry form details: ' . mysqli_stmt_error($inquiryUserStatement));
}
$inquiryUserResult = mysqli_stmt_get_result($inquiryUserStatement);
if ($inquiryUserResult === false) {
    mysqli_stmt_close($inquiryUserStatement);
    throw new RuntimeException('Unable to read inquiry form details: ' . mysqli_error($con));
}
$inquiryUser = mysqli_fetch_assoc($inquiryUserResult) ?: [];
mysqli_stmt_close($inquiryUserStatement);
if (!$inquiryUser) {
    $inquiryUserStatement = mysqli_prepare(
        $con,
        'SELECT id, choice_id, user_fname, user_mname, user_lname, user_email, user_mobile
         FROM user_register
         WHERE choice_id = ?
         LIMIT 1'
    );
    if ($inquiryUserStatement === false) {
        throw new RuntimeException('Unable to prepare inquiry Choice ID lookup: ' . mysqli_error($con));
    }
    mysqli_stmt_bind_param($inquiryUserStatement, 's', $sessionUserId);
    if (!mysqli_stmt_execute($inquiryUserStatement)) {
        throw new RuntimeException('Unable to load inquiry user by Choice ID: ' . mysqli_stmt_error($inquiryUserStatement));
    }
    $inquiryUserResult = mysqli_stmt_get_result($inquiryUserStatement);
    $inquiryUser = $inquiryUserResult ? (mysqli_fetch_assoc($inquiryUserResult) ?: []) : [];
    mysqli_stmt_close($inquiryUserStatement);
}
if (!$inquiryUser && $sessionChoiceId !== '') {
    $inquiryUserStatement = mysqli_prepare(
        $con,
        'SELECT id, choice_id, user_fname, user_mname, user_lname, user_email, user_mobile
         FROM user_register
         WHERE choice_id = ?
         LIMIT 1'
    );
    if ($inquiryUserStatement === false) {
        throw new RuntimeException('Unable to prepare inquiry Choice ID lookup: ' . mysqli_error($con));
    }
    mysqli_stmt_bind_param($inquiryUserStatement, 's', $sessionChoiceId);
    if (!mysqli_stmt_execute($inquiryUserStatement)) {
        throw new RuntimeException('Unable to load inquiry user by Choice ID: ' . mysqli_stmt_error($inquiryUserStatement));
    }
    $inquiryUserResult = mysqli_stmt_get_result($inquiryUserStatement);
    $inquiryUser = $inquiryUserResult ? (mysqli_fetch_assoc($inquiryUserResult) ?: []) : [];
    mysqli_stmt_close($inquiryUserStatement);
}
if (!$inquiryUser) {
    $_SESSION['loginerr'] = 'Your signed-in account could not be found. Please sign in again before submitting an inquiry.';
    header('Location: authentication/sign-in.php');
    exit;
}
$inquiryUserId = (string) $inquiryUser['id'];
$inquiryChoiceId = trim((string) ($inquiryUser['choice_id'] ?? ''));
if ($inquiryChoiceId === '') {
    $inquiryChoiceId = $sessionChoiceId;
}
$inquiryFullName = trim(implode(' ', array_filter([
    $inquiryUser['user_fname'] ?? '',
    $inquiryUser['user_mname'] ?? '',
    $inquiryUser['user_lname'] ?? '',
])));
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
    <title>Connect With Us</title>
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
    <!--<link rel="shortcut icon" href="assets/media/logos/favicon.png" />-->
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
    <style>
        .tab-content > .tab-pane:not(.active) {
            display: none;
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
                <?php

                if (isset($_SESSION['msg'])) {
                    echo '<script>Swal.fire(' . json_encode([
                        'title' => 'Success!',
                        'text' => $_SESSION['msg'],
                        'icon' => 'success',
                        'confirmButtonText' => 'OK',
                    ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) . ');</script>';
                    unset($_SESSION['msg']);
                }
                if (isset($_SESSION['error_msg'])) {
                    echo '<script>Swal.fire(' . json_encode([
                        'title' => 'Unable to submit inquiry',
                        'text' => $_SESSION['error_msg'],
                        'icon' => 'error',
                        'confirmButtonText' => 'OK',
                    ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) . ');</script>';
                    unset($_SESSION['error_msg']);
                }
                ?>
                <!--begin::Main-->
                <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
                    <div class="d-flex flex-column flex-column-fluid">
                        <div id="kt_app_content" class="app-content flex-column-fluid">
                            <div id="kt_app_content_container" class="app-container container-fluid">
                                <div class="row g-5 gx-xl-10">
                                    <div class="col-xxl-10 mb-md-5 mb-xl-10">
                                        <div class="row g-5 g-xl-10">

                                            <ul class="nav row mb-lg-10">
                                                <li class="nav-item col-12 col-sm-4 mb-2 mb-sm-0">
                                                    <a class="nav-link active btn btn-flex btn-color-muted btn-outline btn-outline-default btn-active-info d-flex flex-grow-1 flex-column flex-center py-5 h-1250px h-lg-175px"
                                                        data-bs-toggle="tab" href="#kt_general_widget_1_1">
                                                        <i class="ri-mail-open-line fs-6x mb-2 mx-0"></i>
                                                        <span class="fs-6 fw-bold">Inquiry Box</span>
                                                    </a>
                                                </li>
                                                <li class="nav-item col-12 col-sm-4 mb-2 mb-sm-0">
                                                    <a class="nav-link btn btn-flex btn-color-muted btn-outline btn-outline-default btn-active-success d-flex flex-grow-1 flex-column flex-center py-5 h-1250px h-lg-175px"
                                                        data-bs-toggle="tab" href="#kt_general_widget_1_2">
                                                        <i class="ri-mail-open-line fs-6x mb-2 mx-0"></i>
                                                        <span class="fs-6 fw-bold">Suggestions Box</span>
                                                    </a>
                                                </li>
                                                <li class="nav-item col-12 col-sm-4 mb-2 mb-sm-0">
                                                    <a class="nav-link btn btn-flex btn-color-muted btn-outline btn-outline-default btn-active-danger d-flex flex-grow-1 flex-column flex-center py-5 h-1250px h-lg-175px"
                                                        data-bs-toggle="tab" href="#kt_general_widget_1_3">
                                                        <i class="ri-mail-open-line fs-6x mb-2 mx-0"></i>
                                                        <span class="fs-6 fw-bold">Complaint Box</span>
                                                    </a>
                                                </li>
                                            </ul>

                                            <div class="tab-content">

                                                <div class="tab-pane fade show active" id="kt_general_widget_1_1">
                                                    <div class="card shadow-sm">
                                                        <div class="card-header">
                                                            <h3 class="card-title">Inquiry Box</h3>
                                                        </div>
                                                        <div class="card-body">
                                                            <form action="db/connectwithus_dbfile.php" method="POST"
                                                                enctype="multipart/form-data">
                                                                <div class="mb-3">
                                                                    <label for="inquiryName" class="form-label">Full Name</label>
                                                                    <input type="text" class="form-control" id="inquiryName"
                                                                        name="inquiryName" maxlength="255"
                                                                        value="<?= htmlspecialchars($inquiryFullName, ENT_QUOTES, 'UTF-8') ?>"
                                                                        required>
                                                                </div>

                                                                <div class="mb-3">
                                                                    <label for="inquiryMessage"
                                                                        class="form-label">Message</label>
                                                                    <textarea class="form-control" id="inquiryMessage"
                                                                        name="inquiryMessage" rows="4" maxlength="5000"
                                                                        required></textarea>
                                                                </div>

                                                                <div class="mb-3">
                                                                    <label for="inquiryPdf" class="form-label">Attachment</label>
                                                                    <input type="file" class="form-control"
                                                                        id="inquiryPdf" name="inquiryPdf"
                                                                        accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf">
                                                                    <div class="form-text">JPG, PNG, or PDF. Optional; maximum file size: 5 MB.</div>
                                                                </div>

                                                                <button type="submit" name="Inquirysubmit"
                                                                    class="btn btn-success">Submit Inquiry</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    <?php if (false) { ?>
                                                    <div class="card shadow-sm mt-5">
                                                        <div class="card-header">
                                                            <h3 class="card-title">My Inquiry History</h3>
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="table-responsive">
                                                                <table class="table align-middle table-row-dashed fs-6 g-5">
                                                                    <thead>
                                                                        <tr class="text-start text-gray-900 fw-bold fs-7 text-uppercase">
                                                                            <th class="min-w-100px">Sr.No.</th>
                                                                            <th class="min-w-100px">Choice ID</th>
                                                                            <th class="min-w-100px">Full Name</th>
                                                                            <th class="min-w-100px">Email</th>
                                                                            <th class="min-w-100px">Text Message</th>
                                                                            <th class="min-w-100px">Attachment</th>
                                                                            <th class="min-w-100px">Date &amp; Time</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody class="fw-semibold text-gray-600">
                                                                        <?php foreach ($inquiryHistory as $historyIndex => $historyRow) {
                                                                            $historyId = (int) $historyRow['enquiry_id'];
                                                                            $historyPdf = $historyRow['enquiry_pdf'] ?? '';
                                                                            ?>
                                                                            <tr class="odd">
                                                                                <td><?= $historyIndex + 1 ?></td>
                                                                                <td><?= htmlspecialchars($inquiryChoiceId, ENT_QUOTES, 'UTF-8') ?></td>
                                                                                <td><?= htmlspecialchars($inquiryRow['enquiry_name'] ?: $inquiryFullName, ENT_QUOTES, 'UTF-8') ?></td>
                                                                                <td><?= htmlspecialchars($inquiryRow['enquiry_email'] ?: ($inquiryUser['user_email'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                                                                <td>
                                                                                    <button type="button" class="btn btn-info"
                                                                                        data-bs-toggle="modal"
                                                                                        data-bs-target="#userInquiryMessage<?= $historyId ?>">
                                                                                        Inquiry Msg
                                                                                    </button>
                                                                                </td>
                                                                                <td>
                                                                                    <?php if (preg_match('/\Ainquiry_[A-Za-z0-9-]+_[a-f0-9]{32}\.(?:pdf|jpg|png)\z/', $historyPdf)) { ?>
                                                                                        <button type="button" class="btn btn-info"
                                                                                            data-bs-toggle="modal"
                                                                                            data-bs-target="#userInquiryPdf<?= $historyId ?>">
                                                                                            View File
                                                                                        </button>
                                                                                    <?php } else {
                                                                                        echo '-';
                                                                                    } ?>
                                                                                </td>
                                                                                <td><?= htmlspecialchars($historyRow['enquiry_dt'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                                                            </tr>
                                                                            <?php
                                                                        }
                                                                        if (!$inquiryHistory) {
                                                                            ?>
                                                                            <tr>
                                                                                <td colspan="7" class="text-center text-muted">No new inquiries submitted yet.</td>
                                                                            </tr>
                                                                            <?php
                                                                        }
                                                                        ?>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                            <?php foreach ($inquiryHistory as $historyRow) {
                                                                $historyId = (int) $historyRow['enquiry_id'];
                                                                $historyPdf = $historyRow['enquiry_pdf'] ?? '';
                                                                ?>
                                                                <div class="modal fade" id="userInquiryMessage<?= $historyId ?>"
                                                                    tabindex="-1" aria-hidden="true">
                                                                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                                                                        <div class="modal-content">
                                                                            <div class="modal-header">
                                                                                <h5 class="modal-title">Inquiry Message</h5>
                                                                                <button type="button" class="btn-close"
                                                                                    data-bs-dismiss="modal" aria-label="Close"></button>
                                                                            </div>
                                                                            <div class="modal-body">
                                                                                <?= nl2br(htmlspecialchars($historyRow['enquiry_msg'] ?? '', ENT_QUOTES, 'UTF-8')) ?>
                                                                            </div>
                                                                            <?php } ?>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <?php if (preg_match('/\Ainquiry_[A-Za-z0-9-]+_[a-f0-9]{32}\.(?:pdf|jpg|png)\z/', $historyPdf)) {
                                                                    $attachmentUrl = 'uploads/inquiries/' . rawurlencode($historyPdf);
                                                                    $attachmentIsPdf = strtolower(pathinfo($historyPdf, PATHINFO_EXTENSION)) === 'pdf';
                                                                    ?>
                                                                    <div class="modal fade" id="userInquiryPdf<?= $historyId ?>"
                                                                        tabindex="-1" aria-hidden="true">
                                                                        <div class="modal-dialog modal-xl modal-dialog-centered">
                                                                            <div class="modal-content">
                                                                                <div class="modal-header">
                                                                                    <h5 class="modal-title">Inquiry Attachment</h5>
                                                                                    <button type="button" class="btn-close"
                                                                                        data-bs-dismiss="modal" aria-label="Close"></button>
                                                                                </div>
                                                                                <div class="modal-body p-0">
                                                                                    <?php if ($attachmentIsPdf) { ?>
                                                                                        <iframe src="<?= $attachmentUrl ?>" title="Inquiry PDF"
                                                                                            style="width: 100%; height: 75vh; border: 0;"></iframe>
                                                                                    <?php } else { ?>
                                                                                        <img src="<?= $attachmentUrl ?>" alt="Inquiry attachment"
                                                                                            class="img-fluid d-block mx-auto" style="max-height: 75vh;">
                                                                                    <?php } ?>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                <?php } ?>
                                                                <?php
                                                            } ?>
                                                </div>

                                                <div class="tab-pane fade" id="kt_general_widget_1_2">
                                                    <div class="card shadow-sm">
                                                        <div class="card-header">
                                                            <h3 class="card-title">Suggestions Box</h3>
                                                        </div>
                                                        <div class="card-body">
                                                            <form action="db/connectwithus_dbfile.php" method="POST"
                                                                enctype="multipart/form-data">
                                                                <div class="mb-3">
                                                                    <label for="suggestionName" class="form-label">Full Name</label>
                                                                    <input type="text" class="form-control"
                                                                        id="suggestionName" name="suggestionName"
                                                                        maxlength="255"
                                                                        value="<?= htmlspecialchars($inquiryFullName, ENT_QUOTES, 'UTF-8') ?>"
                                                                        required>
                                                                </div>
                                                                
                                                                <div class="mb-3">
                                                                    <label for="suggestionMessage"
                                                                        class="form-label">Message</label>
                                                                    <textarea class="form-control"
                                                                        id="suggestionMessage" name="suggestionMessage"
                                                                        rows="4" maxlength="5000" required></textarea>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="suggestionAttachment" class="form-label">Attachment</label>
                                                                    <input type="file" class="form-control"
                                                                        id="suggestionAttachment" name="suggestionAttachment"
                                                                        accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf">
                                                                    <div class="form-text">JPG, PNG, or PDF. Optional; maximum file size: 5 MB.</div>
                                                                </div>
                                                                <button type="submit" name="SuggestionSubmit" class="btn btn-success">Submit Suggestion</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="tab-pane fade" id="kt_general_widget_1_3">
                                                    <div class="card shadow-sm">
                                                        <div class="card-header">
                                                            <h3 class="card-title">Complaint Box</h3>
                                                        </div>
                                                        <div class="card-body">
                                                            <form action="db/connectwithus_dbfile.php" method="POST"
                                                                enctype="multipart/form-data">
                                                                <div class="mb-3">
                                                                    <label for="complaintName" class="form-label">Full Name</label>
                                                                    <input type="text" class="form-control"
                                                                        id="complaintName" name="complaintName"
                                                                        maxlength="255"
                                                                        value="<?= htmlspecialchars($inquiryFullName, ENT_QUOTES, 'UTF-8') ?>"
                                                                        required>
                                                                </div>
                                                                
                                                                <div class="mb-3">
                                                                    <label for="complaintMessage"
                                                                        class="form-label">Message</label>
                                                                    <textarea class="form-control" id="complaintMessage"
                                                                        name="complaintMessage" rows="4" maxlength="5000"
                                                                        required></textarea>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="complaintAttachment" class="form-label">Attachment</label>
                                                                    <input type="file" class="form-control"
                                                                        id="complaintAttachment" name="complaintAttachment"
                                                                        accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf">
                                                                    <div class="form-text">JPG, PNG, or PDF. Optional; maximum file size: 5 MB.</div>
                                                                </div>
                                                                <button type="submit" name="ComplaintSubmit" class="btn btn-danger">Submit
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