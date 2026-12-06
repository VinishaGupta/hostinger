<!DOCTYPE html>
<html lang="en">

<head>
    <title>Hospital</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <meta name="description" content="Hospital Management" />
    <meta name="keywords" content="hospital, hospital management, admin dashboard" />

    <link rel="shortcut icon" href="assets/media/logos/favicon.ico" />

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />

    <link href="assets/plugins/custom/fullcalendar/fullcalendar.bundle.css" rel="stylesheet" type="text/css" />
    <link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
    <link href="assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/style.bundle.css" rel="stylesheet" type="text/css" />

    <script>
        if (window.top !== window.self) {
            window.top.location.replace(window.self.location.href);
        }
    </script>
</head>

<body id="kt_body" class="header-fixed header-tablet-and-mobile-fixed aside-enabled">

    <script>
        var defaultThemeMode = "light";
        var themeMode;

        if (document.documentElement) {
            if (document.documentElement.hasAttribute("data-bs-theme-mode")) {
                themeMode = document.documentElement.getAttribute("data-bs-theme-mode");
            } else if (localStorage.getItem("data-bs-theme") !== null) {
                themeMode = localStorage.getItem("data-bs-theme");
            } else {
                themeMode = defaultThemeMode;
            }

            if (themeMode === "system") {
                themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches
                    ? "dark"
                    : "light";
            }

            document.documentElement.setAttribute("data-bs-theme", themeMode);
        }
    </script>


    <div class="d-flex flex-column flex-root">

        <div class="page d-flex flex-row flex-column-fluid">

            <?php include 'sidebar.php'; ?>

            <div class="wrapper d-flex flex-column flex-row-fluid" id="kt_wrapper">

                <?php include 'header.php'; ?>


                <div id="kt_content_container"
                    class="d-flex flex-column-fluid align-items-start container-xxl">

                    <div class="content flex-row-fluid" id="kt_content">

                        <div class="row gy-0 gx-10">

                            <div class="col-xl-12">


                                <!-- PAGE TITLE -->
                                <div class="card mb-5">

                                    <div class="card-body">

                                        <h2 class="card-title text-center fs-1xh">
                                            List Of All Hospitals
                                        </h2>

                                    </div>

                                </div>



                                <!-- HOSPITAL MAIN CARD -->
                                <div class="card card-flush">


                                    <!-- ==========================================
                                         LOCATION SELECTION SECTION
                                    =========================================== -->

                                    <div class="card-body border-bottom">

                                        <h4 class="mb-5">
                                            Select Hospital Location
                                        </h4>


                                        <div class="row g-4">


                                            <!-- STATE -->
                                            <div class="col-md-3">

                                                <label for="hospitalState" class="form-label fw-bold">
                                                    Select State
                                                </label>

                                                <select id="hospitalState"
                                                    class="form-select form-select-solid">

                                                    <option value="">Select State</option>

                                                </select>

                                            </div>



                                            <!-- DISTRICT -->
                                            <div class="col-md-3">

                                                <label for="hospitalDistrict" class="form-label fw-bold">
                                                    Select District
                                                </label>

                                                <select id="hospitalDistrict"
                                                    class="form-select form-select-solid"
                                                    disabled>

                                                    <option value="">Select District</option>

                                                </select>

                                            </div>



                                            <!-- TALUKA / CITY -->
                                            <div class="col-md-3">

                                                <label for="hospitalTaluka" class="form-label fw-bold">
                                                    Select Taluka / City
                                                </label>

                                                <select id="hospitalTaluka"
                                                    class="form-select form-select-solid"
                                                    disabled>

                                                    <option value="">Select Taluka / City</option>

                                                </select>

                                            </div>



                                            <!-- VILLAGE -->
                                            <div class="col-md-3">

                                                <label for="hospitalVillage" class="form-label fw-bold">
                                                    Select Village
                                                </label>

                                                <select id="hospitalVillage"
                                                    class="form-select form-select-solid"
                                                    disabled>

                                                    <option value="">Select Village</option>

                                                </select>

                                            </div>

                                        </div>


                                        
                                    <!--<div class="d-flex flex-wrap gap-3 mt-5 justify-content-center align-items-center w-100">-->
                                    
                                    <!--    <button type="button"-->
                                    <!--        id="unsetHospitalDetails"-->
                                    <!--        class="btn btn-light-danger"-->
                                    <!--        disabled>-->
                                    <!--        <i class="ki-duotone ki-cross fs-4 me-1"></i>-->
                                    <!--        Unset Details-->
                                    <!--    </button>-->
                                    
                                    <!--    <button type="button"-->
                                    <!--        id="setHospitalDetails"-->
                                    <!--        class="btn btn-success">-->
                                    <!--        <i class="ki-duotone ki-check fs-4 me-1"></i>-->
                                    <!--        Set Details-->
                                    <!--    </button>-->
                                    
                                    <!--</div>-->



                                        <!-- LOCATION MESSAGE -->
                                        <div id="hospitalLocationMessage"
                                            class="text-muted fs-7 mt-3">

                                            Select all four location details and click Set Details.

                                        </div>

                                    </div>



                                    <!-- ==========================================
                                         SEARCH AND SORT SECTION
                                    =========================================== -->

                                    <div class="card-header align-items-center py-5 gap-3 flex-wrap">


                                        <!-- HOSPITAL SEARCH -->
                                        <div class="card-title">

                                            <div class="d-flex align-items-center position-relative my-1">

                                                <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-4">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>

                                                <input type="text"
                                                    id="hospitalSearch"
                                                    class="form-control form-control-solid w-250px ps-12"
                                                    placeholder="Search Hospital Name" />

                                            </div>

                                        </div>



                                        <!-- SORTING -->
                                        <div class="card-toolbar">

                                            <div class="w-200px">

                                                <select id="hospitalSort"
                                                    class="form-select form-select-solid">

                                                    <option value="none">No Sorting</option>

                                                    <option value="asc">Ascending</option>

                                                    <option value="desc">Descending</option>

                                                </select>

                                            </div>

                                        </div>

                                    </div>



                                    <!-- ==========================================
                                         HOSPITAL TABLE
                                    =========================================== -->

                                    <div class="card-body pt-0">

                                        <div class="table-responsive">

                                            <table class="table align-middle table-row-dashed fs-6 gy-5"
                                                id="kt_hospitals_table">

                                                <thead>

                                                    <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">

                                                        <th class="min-w-50px">
                                                            Sr. No.
                                                        </th>

                                                        <th class="min-w-200px">
                                                            Hospital Name
                                                        </th>

                                                        <th class="min-w-200px">
                                                            Address
                                                        </th>

                                                        <th class="min-w-120px">
                                                            Contact
                                                        </th>

                                                        <th class="min-w-180px">
                                                            Email
                                                        </th>

                                                        <th class="min-w-150px">
                                                            Active / Inactive
                                                        </th>

                                                        <th class="min-w-100px">
                                                            Status
                                                        </th>

                                                        <th class="min-w-100px">
                                                            Action
                                                        </th>

                                                    </tr>

                                                </thead>



                                                <tbody class="fw-semibold text-gray-600">


                                                    <!--
                                                        DEMO HOSPITAL RECORD

                                                        BACKEND DEVELOPER NOTE:

                                                        Each hospital row must contain these location attributes:

                                                        data-state
                                                        data-district
                                                        data-taluka
                                                        data-village

                                                        These values must come from the hospital database record.

                                                        Also add a unique hospital ID to data-hospital-id.
                                                    -->


                                                    <!-- HOSPITAL 1 -->
                                                    <tr
                                                        data-hospital-id="1"
                                                        data-state="Maharashtra"
                                                        data-district="Amravati"
                                                        data-taluka="Amravati"
                                                        data-village="Badnera">

                                                        <td>1</td>

                                                        <td>
                                                            <span class="text-gray-800 fw-bold">
                                                                City Care Hospital
                                                            </span>
                                                        </td>

                                                        <td>
                                                            Badnera, Amravati, Maharashtra
                                                        </td>

                                                        <td>
                                                            2255467572
                                                        </td>

                                                        <td>
                                                            info@citycare.com
                                                        </td>

                                                        <td>

                                                            <select class="form-select form-select-sm hospital-active-select">

                                                                <option value="Active" selected>
                                                                    Active
                                                                </option>

                                                                <option value="Inactive">
                                                                    Inactive
                                                                </option>

                                                            </select>

                                                        </td>

                                                        <td>
                                                            <div class="badge badge-light-success hospital-status-badge">
                                                                Active
                                                            </div>
                                                        </td>

                                                        <td>

                                                            <a href="#"
                                                                class="btn btn-sm btn-light-primary hospital-view-btn">

                                                                View

                                                            </a>

                                                        </td>

                                                    </tr>



                                                    <!-- HOSPITAL 2 -->
                                                    <tr
                                                        data-hospital-id="2"
                                                        data-state="Maharashtra"
                                                        data-district="Amravati"
                                                        data-taluka="Amravati"
                                                        data-village="Morshi">

                                                        <td>2</td>

                                                        <td>
                                                            <span class="text-gray-800 fw-bold">
                                                                Lifeline Hospital
                                                            </span>
                                                        </td>

                                                        <td>
                                                            Morshi, Amravati, Maharashtra
                                                        </td>

                                                        <td>
                                                            9876543210
                                                        </td>

                                                        <td>
                                                            contact@lifeline.com
                                                        </td>

                                                        <td>

                                                            <select class="form-select form-select-sm hospital-active-select">

                                                                <option value="Active" selected>
                                                                    Active
                                                                </option>

                                                                <option value="Inactive">
                                                                    Inactive
                                                                </option>

                                                            </select>

                                                        </td>

                                                        <td>
                                                            <div class="badge badge-light-success hospital-status-badge">
                                                                Active
                                                            </div>
                                                        </td>

                                                        <td>

                                                            <a href="#"
                                                                class="btn btn-sm btn-light-primary hospital-view-btn">

                                                                View

                                                            </a>

                                                        </td>

                                                    </tr>



                                                    <!-- HOSPITAL 3 -->
                                                    <tr
                                                        data-hospital-id="3"
                                                        data-state="Maharashtra"
                                                        data-district="Nagpur"
                                                        data-taluka="Nagpur"
                                                        data-village="Nagpur">

                                                        <td>3</td>

                                                        <td>
                                                            <span class="text-gray-800 fw-bold">
                                                                Sunshine Hospital
                                                            </span>
                                                        </td>

                                                        <td>
                                                            Nagpur, Maharashtra
                                                        </td>

                                                        <td>
                                                            9988776655
                                                        </td>

                                                        <td>
                                                            info@sunshine.com
                                                        </td>

                                                        <td>

                                                            <select class="form-select form-select-sm hospital-active-select">

                                                                <option value="Active" selected>
                                                                    Active
                                                                </option>

                                                                <option value="Inactive">
                                                                    Inactive
                                                                </option>

                                                            </select>

                                                        </td>

                                                        <td>
                                                            <div class="badge badge-light-success hospital-status-badge">
                                                                Active
                                                            </div>
                                                        </td>

                                                        <td>

                                                            <a href="#"
                                                                class="btn btn-sm btn-light-primary hospital-view-btn">

                                                                View

                                                            </a>

                                                        </td>

                                                    </tr>



                                                    <!-- HOSPITAL 4 -->
                                                    <tr
                                                        data-hospital-id="4"
                                                        data-state="Gujarat"
                                                        data-district="Ahmedabad"
                                                        data-taluka="Ahmedabad"
                                                        data-village="Ahmedabad">

                                                        <td>4</td>

                                                        <td>
                                                            <span class="text-gray-800 fw-bold">
                                                                Green Valley Hospital
                                                            </span>
                                                        </td>

                                                        <td>
                                                            Ahmedabad, Gujarat
                                                        </td>

                                                        <td>
                                                            9123456780
                                                        </td>

                                                        <td>
                                                            care@greenvalley.com
                                                        </td>

                                                        <td>

                                                            <select class="form-select form-select-sm hospital-active-select">

                                                                <option value="Active" selected>
                                                                    Active
                                                                </option>

                                                                <option value="Inactive">
                                                                    Inactive
                                                                </option>

                                                            </select>

                                                        </td>

                                                        <td>
                                                            <div class="badge badge-light-success hospital-status-badge">
                                                                Active
                                                            </div>
                                                        </td>

                                                        <td>

                                                            <a href="#"
                                                                class="btn btn-sm btn-light-primary hospital-view-btn">

                                                                View

                                                            </a>

                                                        </td>

                                                    </tr>


                                                </tbody>

                                            </table>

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



    <!-- SCROLL TO TOP -->
    <div id="kt_scrolltop"
        class="scrolltop"
        data-kt-scrolltop="true">

        <i class="ki-duotone ki-arrow-up">
            <span class="path1"></span>
            <span class="path2"></span>
        </i>

    </div>



    <!-- ==========================================
         JAVASCRIPT LIBRARIES
    =========================================== -->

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


    <!-- DATATABLES -->
    <script src="assets/plugins/custom/datatables/datatables.bundle.js"></script>


    <!-- CUSTOM HOSPITAL JAVASCRIPT -->
    <script src="hospitallist301.js"></script>


<style>
    .hospital-filter-buttons {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 15px;
    width: 100%;
    margin-top: 20px;
}
</style>
</body>

</html>