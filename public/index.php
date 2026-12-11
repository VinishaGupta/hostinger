<?php

include 'db/dbcon.php';
session_start();

$outlineBlueButtons = [
    ["label" => "Why Online OPD Booking?", "href" => "javascript:void(0);"],
    ["label" => "Medical Disclaimer", "href" => "javascript:void(0);"],
    ["label" => "Button 3", "href" => "javascript:void(0);"],
    ["label" => "Dear Patient/User", "href" => "javascript:void(0);"],
    ["label" => "Are you Doctor?", "href" => "javascript:void(0);"],
    ["label" => "Button 6", "href" => "javascript:void(0);"],
];
?>
<!DOCTYPE html>
<html lang="en">
<!--begin::Head-->

<head>

<head>
    <title>LivTara | Hospital & Healthcare Management System</title>

    <meta charset="utf-8" />

    <meta name="description"
        content="LivTara is an integrated Hospital and Healthcare Management System designed to simplify hospital administration, OPD appointments, IPD management, doctor scheduling, patient records, staff management, reception operations, ICU, NICU, diagnostics and healthcare services." />

    <meta name="keywords"
        content="LivTara, Hospital Management System, Healthcare Management System, Hospital Administration, OPD Management, IPD Management, ICU Management, NICU Management, Doctor Management, Doctor Appointment Booking, Patient Management, Patient Registration, Reception Management, Hospital Staff Management, Medical Firm Management, Healthcare Services, Diagnostic Services, Pharmacy Management, Blood Bank, Ambulance Services, Hospital Room Management, Clinic Management, Healthcare Administration, Medical Systems" />

    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <meta property="og:locale" content="en_IN" />
    <meta property="og:type" content="website" />

    <meta property="og:title"
        content="LivTara | Integrated Hospital & Healthcare Management System" />

    <meta property="og:description"
        content="Manage hospital operations efficiently with LivTara. Explore OPD and IPD management, doctor appointments, patient records, hospital staff, reception, ICU, NICU and healthcare services." />

    <meta property="og:url"
        content="https://livtara.in/index.php" />

    <meta property="og:site_name" content="LivTara" />

</head>

    <link rel="canonical" href="http://index.html" />
    <link rel="shortcut icon" href="/livtara-logo.jpeg" />
    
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        .text-justify {
            text-align: justify;
        }
    </style>

</head>
<!--end::Head-->
<!--begin::Body-->


<body id="" data-kt-app-header-fixed="true" data-kt-app-header-fixed-mobile="true" data-kt-app-sidebar-enabled="true"
    data-kt-app-sidebar-fixed="true" data-kt-app-sidebar-hoverable="true" data-kt-app-sidebar-push-header="true"
    data-kt-app-sidebar-push-toolbar="true" data-kt-app-sidebar-push-footer="true" class="app-default">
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

            <!-- navbar -->
            <nav class="navbar navbar-expand-xl bg-body-tertiary p-5">
                <div class="container-fluid">
                    
                  <!--  <a class="navbar-brand fs-1 fw-bold " href="#">-->
                  <!--<img src="digi1.png" alt="" width="178px" height="60px" >-->
                  <!--  </a>-->
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false"
                        aria-label="Toggle navigation">
                        <span class="btn btn-light-danger btn-sm">Login</span> <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                        <div class="navbar-nav ms-auto lead gap-2">
                            <a class="btn btn-light-primary btn-sm" href="#home">Home</a>
                            <!-- <a class="btn btn-light-primary btn-sm" href="#About">About</a> -->
                            <!-- <a class="btn btn-light-primary btn-sm" href="#termsCondi">Terms & Conditions</a>
                            <a class="btn btn-light-primary btn-sm" href="#Disclaimer">Disclaimer</a>
                            <a class="btn btn-light-primary btn-sm" href="#Refund">Refund Policy</a> -->
                            <!--<a class="btn btn-light-primary btn-sm" href="#contact">Contact us</a>-->
                            <a class="btn btn-light-danger btn-sm" href="authentication/sign-in.php">login</a>
                            <!--<a class="btn btn-light-success btn-sm" href="authentication/sign-in.php">Instruction and-->
                                <!--Method</a>-->
                        </div>
                    </div>
                </div>
            </nav>


            <!-- main content -->
<div class="text-center jumbo mt-10" id="home">
    <img
        src="image/livtara.png"
        alt="LivTara"
        class="my-5 mx-auto d-block"
        style="max-height: 190px; width: auto; max-width: 90%; object-fit: contain;"
    >
                <small class="m-5">
                    <!-- <marquee behavior="" direction=""> -->
                    Indias largest service industry that caters to Indias daily needs, cherishes the sentiments of
                    Indians, understands the joys and sorrows of Indians.
                    <!-- </marquee> -->
                </small>
                <p class="bg-info-subtle mt-5">
                    <span id="kt_typedjs_example_1" class="fs-1 fw-bold bg-info-subtle"></span>
                </p>
            </div>

            <div class="separator border-2 my-5"></div>


            <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
                <div class="d-flex flex-column flex-column-fluid">
                    <div id="kt_app_content" class="app-content flex-column-fluid">
                        <div id="kt_app_content_container" class="app-container container-fluid">
                            <div class="card">
                                <div class="card-body p-lg-17">

                                    <div id="goodThought">
                                        <h2 class="text-center text-warning fw-bolder fs-2hx my-5">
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
                                                            <small class="text-dark-50">
                                                                <b>Auther</b> -<?= $row['thought_auther'] ?>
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
                                        <h2 class="text-center fw-bolder fs-3hx my-8">
                                            <?= $row1['fest_subject'] ?>
                                        </h2>

                                        <div class="my-5 card">
                                            <div class="card-body" id="getImageTag">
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
            
            
<!-- ADDED SECTION STYLES -->
<style>
.livtara-added {
    font-family: Inter, sans-serif;
    color: #17233b;
}
.livtara-added .lv-label {
    display: inline-block;
    padding: 5px 12px;
    border-radius: 30px;
    background: #e7f8ed;
    color: #087a36;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
}
.livtara-added .lv-title {
    color: #17233b;
    font-size: clamp(25px, 3vw, 34px);
    line-height: 1.2;
    font-weight: 750;
    letter-spacing: -.025em;
}
.livtara-added .lv-subtitle,
.livtara-added .lv-description {
    color: #657086;
    font-size: 13px;
    line-height: 1.7;
}
.livtara-added .lv-card {
    display: flex;
    align-items: flex-start;
    gap: 13px;
    height: 100%;
    padding: 19px;
    background: #fff;
    border: 1px solid #e8eaf3;
    border-radius: 14px;
    box-shadow: 0 3px 10px rgba(25,35,65,.025);
    transition: transform .2s ease, box-shadow .2s ease;
}
.livtara-added .lv-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 24px rgba(25,35,65,.07);
}
.livtara-added .lv-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    min-width: 42px;
    border-radius: 12px;
}
.livtara-added .lv-icon .material-symbols-outlined {
    font-size: 23px;
}
.livtara-added .lv-card h3 {
    margin: 0 0 5px;
    color: #202b40;
    font-size: 15px;
    line-height: 1.4;
    font-weight: 700;
}
.livtara-added .lv-card p {
    margin: 0;
    color: #657086;
    font-size: 12px;
    line-height: 1.65;
}
.livtara-about {
    background: #ffffff;
    padding: 58px 0;
}
.livtara-about .lv-value-card {
    display: flex;
    align-items: flex-start;
    gap: 13px;
    padding: 15px;
    background: #fff;
    border: 1px solid #eeedf8;
    border-radius: 13px;
}
.livtara-about .lv-network {
    padding: 24px;
    background: #fff;
    border: 1px solid #e9eaf3;
    border-radius: 20px;
    box-shadow: 0 8px 22px rgba(25,35,65,.07);
}
.livtara-about .lv-network-card {
    height: 100%;
    padding: 16px;
    border-radius: 14px;
    background: #eef0ff;
}
.livtara-about .lv-network-card h3 {
    margin: 0 0 5px;
    color: #202b40;
    font-size: 14px;
    line-height: 1.4;
    font-weight: 700;
}
.livtara-about .lv-network-card p {
    margin: 0;
    color: #657086;
    font-size: 11px;
    line-height: 1.6;
}

/* Soft Mint-Green Pill Buttons Above Specialized Categories */
/* 3 Buttons Up, 3 Buttons Down Above Specialized Categories */
.livtara-outline-blue-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 36px;
}

@media (max-width: 767.98px) {
    .livtara-outline-blue-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 28px;
    }
}

.livtara-outline-blue-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 48px;
    padding: 8px 18px;
    background-color: #e5f8eb !important;
    color: #087a36 !important;
    border: 1px solid #ccefd7;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 800;
    letter-spacing: 0.04em;
    text-decoration: none !important;
    text-align: center;
    transition: background-color 0.2s ease, color 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
}
.livtara-outline-blue-btn:hover {
    background-color: #d4f4de !important;
    color: #06632b !important;
    border-color: #16b34a;
    transform: translateY(-2px);
}

@media (max-width: 1199.98px) {
    .livtara-outline-blue-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}
@media (max-width: 767.98px) {
    .livtara-added .lv-card {
        padding: 15px;
    }
    .livtara-about {
        padding: 40px 0;
    }
    .livtara-about .lv-network {
        padding: 17px;
    }
    .livtara-outline-blue-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 28px;
    }
    .livtara-outline-blue-btn {
        min-height: 46px;
        font-size: 13px;
    }
}
</style>



<style>
    .livtara-opd-highlight {
        margin: 30px auto;
        padding: 3px;
        border-radius: 20px;
        background: linear-gradient(
            135deg,
            #16b34a,
            #b9f3ce,
            #16b34a
        );
        background-size: 200% 200%;
        animation: livtara-soft-glow 5s ease infinite;
        box-shadow: 0 0 18px rgba(22, 179, 74, 0.16);
    }

    .livtara-opd-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 28px;
        padding: 32px 36px;
        border-radius: 17px;
        background: linear-gradient(120deg, #ffffff, #f4f3ff);
        color: #17233b;
    }

    .livtara-opd-content {
        display: flex;
        align-items: flex-start;
        gap: 18px;
    }

    .livtara-opd-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 58px;
        height: 58px;
        border-radius: 15px;
        background: #e2f8e9;
        color: #078536;
        font-size: 30px;
    }

    .livtara-opd-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 12px;
        padding: 6px 12px;
        border-radius: 30px;
        background: #e5f8eb;
        color: #087a36;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1px;
    }

    .livtara-opd-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #16b34a;
        box-shadow: 0 0 7px rgba(22, 179, 74, .45);
        animation: livtara-dot-pulse 1.8s infinite;
    }

    .livtara-opd-title {
        margin: 0 0 10px;
        color: #17233b;
        font-size: clamp(23px, 3vw, 34px);
        font-weight: 800;
        line-height: 1.25;
    }

    .livtara-opd-title span {
        color: #16a34a;
    }

    .livtara-opd-description {
        max-width: 650px;
        margin: 0;
        color: #59677d;
        font-size: 14px;
        line-height: 1.8;
    }

    .livtara-opd-action {
        flex-shrink: 0;
        text-align: center;
    }

    .livtara-opd-hours {
        display: block;
        margin-bottom: 15px;
        color: #078536;
        font-size: 30px;
        font-weight: 900;
        line-height: 1;
    }

    .livtara-opd-hours small {
        display: block;
        margin-top: 8px;
        color: #59677d;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.5px;
    }

    .livtara-opd-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 12px 21px;
        border-radius: 10px;
        background: #087a36;
        color: #ffffff !important;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none !important;
        transition: all .25s ease;
    }

    .livtara-opd-button:hover {
        background: #16a34a;
        box-shadow: 0 0 15px rgba(22, 179, 74, .22);
        transform: translateY(-2px);
    }

    @keyframes livtara-soft-glow {
        0%, 100% {
            background-position: 0% 50%;
            box-shadow: 0 0 12px rgba(22, 179, 74, .12);
        }
        50% {
            background-position: 100% 50%;
            box-shadow: 0 0 22px rgba(22, 179, 74, .24);
        }
    }

    @keyframes livtara-dot-pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: .4; }
    }

    @media (max-width: 767.98px) {
        .livtara-opd-highlight {
            margin: 22px 12px;
        }

        .livtara-opd-inner {
            flex-direction: column;
            align-items: stretch;
            padding: 24px 20px;
            gap: 22px;
        }

        .livtara-opd-content {
            gap: 13px;
        }

        .livtara-opd-icon {
            width: 46px;
            height: 46px;
            font-size: 24px;
        }

        .livtara-opd-description {
            font-size: 13px;
        }

        .livtara-opd-action {
            text-align: left;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .livtara-opd-highlight,
        .livtara-opd-dot {
            animation: none;
        }
    }
</style>

<section class="livtara-opd-highlight">
    <div class="livtara-opd-inner">

        <div class="livtara-opd-content">
            <div class="livtara-opd-icon">
                <span class="material-symbols-outlined">
                    medical_services
                </span>
            </div>

            <div>
                <div class="livtara-opd-badge">
                    <span class="livtara-opd-dot"></span>
                    ONLINE OPD SERVICES
                </div>

                <h2 class="livtara-opd-title">
                    India's <span>24-Hour Online OPD</span>
                </h2>

                <p class="livtara-opd-description">
                    Healthcare access made simpler. Explore medical
                    services, connect with doctors, and find information
                    about outpatient consultations through LivTara.
                </p>
            </div>
        </div>

        <!--<div class="livtara-opd-action">-->
        <!--    <div class="livtara-opd-hours">-->
        <!--        24 × 7-->
        <!--        <small>HEALTHCARE ACCESS</small>-->
        <!--    </div>-->

            <!--<a href="#contact" class="livtara-opd-button">-->
            <!--    Explore OPD →-->
            <!--</a>-->
        </div>

    </div>
</section>


<link rel="stylesheet"
 href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400,0,0">

<!-- SECTION 2: About LivTara -->
<section class="livtara-added livtara-about">
 <div class="container">
  <div class="row g-8 g-lg-12 align-items-center">

   <div class="col-12 col-lg-6">
    <span class="lv-label">About LivTara</span>
    <h2 class="lv-title mt-4 mb-4">
     Bridging Healthcare &amp; Daily Digital Needs
    </h2>

    <p class="lv-description mb-5">
     LivTara, is a digital platform
     designed to make essential services more accessible and
     convenient for people. It aims to connect individuals with
     healthcare information, medical facilities, doctors, and other
     useful services through a single online platform. Our goal is
     to simplify access to information, help people discover relevant
     services, and make everyday needs easier to manage.
    </p>

    <div class="d-flex flex-column gap-3">

     <div class="lv-value-card">
      <div class="lv-icon" style="background:#d9fbe4;color:#087a36">
       <span class="material-symbols-outlined">accessibility_new</span>
      </div>
      <div>
       <h3>Universal Accessibility</h3>
       <p class="mb-0 lv-description">
        Easy search mechanisms structured for individuals and
        families in urban and rural regions alike.
       </p>
      </div>
     </div>

     <div class="lv-value-card">
      <div class="lv-icon" style="background:#eee5ff;color:#7541c8">
       <span class="material-symbols-outlined">verified_user</span>
      </div>
      <div>
       <h3>Verified Information</h3>
       <p class="mb-0 lv-description">
        Medical departments, laboratory contacts, and community
        resources presented in an organized way.
       </p>
      </div>
     </div>

     <div class="lv-value-card">
      <div class="lv-icon" style="background:#dff1ff;color:#0875b7">
       <span class="material-symbols-outlined">diversity_1</span>
      </div>
      <div>
       <h3>Community Focus</h3>
       <p class="mb-0 lv-description">
        Supporting citizens with useful resources, birthday wishes,
        and community donor information.
       </p>
      </div>
     </div>

    </div>
   </div>

   <div class="col-12 col-lg-6">
    <div class="lv-network">
     <div class="mb-5">
      <span class="text-uppercase fw-bold"
       style="font-size:10px;letter-spacing:.1em;color:#7541c8">
       Service Ecosystem
      </span>
      <h3 class="fw-bold mt-1 mb-0"
       style="font-size:22px;color:#202b40">
       Connected Health Network
      </h3>
     </div>

     <div class="row g-3">

      <div class="col-6">
       <div class="lv-network-card">
        <div class="lv-icon mb-3"
         style="background:#16b34a;color:#fff">
         <span class="material-symbols-outlined">apartment</span>
        </div>
        <h3>Hospitals &amp; Clinics</h3>
        <p>Healthcare facilities, clinics, and diagnostic services.</p>
       </div>
      </div>

      <div class="col-6">
       <div class="lv-network-card">
        <div class="lv-icon mb-3"
         style="background:#7541c8;color:#fff">
         <span class="material-symbols-outlined">stethoscope</span>
        </div>
        <h3>Qualified Doctors</h3>
        <p>Doctor information and OPD scheduling assistance.</p>
       </div>
      </div>

      <div class="col-6">
       <div class="lv-network-card">
        <div class="lv-icon mb-3"
         style="background:#0875b7;color:#fff">
         <span class="material-symbols-outlined">water_drop</span>
        </div>
        <h3>Donor Support</h3>
        <p>Donation-related information and donor resources.</p>
       </div>
      </div>

      <div class="col-6">
       <div class="lv-network-card">
        <div class="lv-icon mb-3"
         style="background:#202b40;color:#fff">
         <span class="material-symbols-outlined">family_restroom</span>
        </div>
        <h3>Citizen Services</h3>
        <p>Everyday digital services and personal milestone wishes.</p>
       </div>
      </div>

     </div>
    </div>
   </div>

  </div>
 </div>
</section>
<!-- END ADDED SECTIONS -->

<!-- SECTION 1: Healthcare Services Available -->
<section class="livtara-added py-15 py-lg-20"
 style="background:#ffffff;">
 <div class="container">
  <div class="livtara-outline-blue-grid">
   <?php foreach ($outlineBlueButtons as $btn): ?>
    <a href="<?= htmlspecialchars($btn["href"], ENT_QUOTES, 'UTF-8') ?>" class="livtara-outline-blue-btn">
     <?= htmlspecialchars($btn["label"], ENT_QUOTES, 'UTF-8') ?>
    </a>
   <?php endforeach; ?>
  </div>
  <div class="text-center mb-10 mb-lg-12">
   <span class="lv-label">Specialized Categories</span>
   <h2 class="lv-title mt-4 mb-3">
    Healthcare Services Available
   </h2>
   <p class="lv-subtitle mb-0">
    Comprehensive medical categories and specialized support departments.
   </p>
  </div>

  <div class="row g-4">
   <div class="col-12 col-md-6 col-lg-4">
    <div class="lv-card">
     <div class="lv-icon" style="background:#d9fbe4;color:#087a36">
      <span class="material-symbols-outlined">domain</span>
     </div>
     <div>
      <h3>Medical Facilities</h3>
      <p>Hospitals, clinics, and pathology laboratories.</p>
     </div>
    </div>
   </div>

   <div class="col-12 col-md-6 col-lg-4">
    <div class="lv-card">
     <div class="lv-icon" style="background:#f0e7ff;color:#7541c8">
      <span class="material-symbols-outlined">monitor_heart</span>
     </div>
     <div>
      <h3>Medical Departments</h3>
      <p>Cardiology, neurology, dentistry, and general medicine.</p>
     </div>
    </div>
   </div>

   <div class="col-12 col-md-6 col-lg-4">
    <div class="lv-card">
     <div class="lv-icon" style="background:#dff1ff;color:#0875b7">
      <span class="material-symbols-outlined">biotech</span>
     </div>
     <div>
      <h3>Diagnostic Services</h3>
      <p>X-ray, mobile X-ray, radiology, CT, 3D CT, MRI, and diagnostics.</p>
     </div>
    </div>
   </div>

   <div class="col-12 col-md-6 col-lg-4">
    <div class="lv-card">
     <div class="lv-icon" style="background:#dcfce7;color:#168044">
      <span class="material-symbols-outlined">healing</span>
     </div>
     <div>
      <h3>Treatment &amp; Care</h3>
      <p>Surgery, rehabilitation, physiotherapy, and electrotherapy.</p>
     </div>
    </div>
   </div>

   <div class="col-12 col-md-6 col-lg-4">
    <div class="lv-card">
     <div class="lv-icon" style="background:#ffe4e6;color:#c62838">
      <span class="material-symbols-outlined">emergency</span>
     </div>
     <div>
      <h3>Essential Healthcare Support</h3>
      <p>Pharmacy, blood bank, and ambulance services.</p>
     </div>
    </div>
   </div>

   <div class="col-12 col-md-6 col-lg-4">
    <div class="lv-card">
     <div class="lv-icon" style="background:#e6e9ff;color:#454ab2">
      <span class="material-symbols-outlined">hotel</span>
     </div>
     <div>
      <h3>Hospital Facilities</h3>
      <p>OPD, IPD, ICU, NICU, and patient admission facilities.</p>
     </div>
    </div>
   </div>
  </div>
 </div>
</section>




            <hr>

            <!--<div id="kt_app_content" class="app-content flex-column-fluid">-->
            <!--    <div id="kt_app_content_container" class="app-container container-fluid">-->
            <!--       <div class="card" id="contact" style="display: none;">-->
            <!--            <div class="card-body p-lg-17">-->
            <!--                <div class="row mb-3">-->
            <!--                    <div class="col-md-6 pe-lg-10 m-auto">-->
            <!--                        <form action="db/contactdb_file.php" class="form mb-15" method="post"-->
            <!--                            id="kt_contact_form">-->
            <!--                            <h1 class="fw-bold text-gray-900 mb-9 bg-warning-subtle p-2 text-center">-->
            <!--                                Contact Us-->
            <!--                            </h1>-->
            <!--                            <div class="row mb-5">-->
            <!--                                <div class="col-12 fv-row">-->
            <!--                                    <label class="fs-5 fw-semibold mb-2 required">Name</label>-->
            <!--                                    <input type="text" class="form-control form-control-solid"-->
            <!--                                        placeholder="" name="name" required />-->
            <!--                                </div>-->
            <!--                            </div>-->
            <!--                            <div class="row mb-5">-->
            <!--                                <div class="col-md-6 fv-row">-->
            <!--                                    <label class="fs-5 fw-semibold mb-2 required">Mobile No.</label>-->
            <!--                                    <input type="number" class="form-control form-control-solid"-->
            <!--                                        maxlength="10" placeholder="Enter mobile" name="number"-->
            <!--                                        inputmode="numeric" pattern="[0-9]*" required />-->

            <!--                                </div>-->
            <!--                                <div class="col-md-6 fv-row">-->
            <!--                                    <label class="fs-5 fw-semibold mb-2 required ">Email</label>-->
            <!--                                    <input type="email" class="form-control form-control-solid"-->
            <!--                                        placeholder="Enter your email" name="email"-->
            <!--                                        pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"-->
            <!--                                        title="Please enter a valid email address." required />-->

            <!--                                </div>-->
            <!--                            </div>-->
            <!--                            <div class="d-flex flex-column mb-5 fv-row">-->
            <!--                                <label class="fs-5 fw-semibold mb-2">Subject</label>-->
            <!--                                <input type="text" class="form-control form-control-solid" placeholder=""-->
            <!--                                    name="subject" />-->
            <!--                            </div>-->
            <!--                            <div class="d-flex flex-column mb-10 fv-row">-->
            <!--                                <label class="fs-6 fw-semibold mb-2 required">Message</label>-->
            <!--                                <textarea class="form-control form-control-solid" rows="6" name="message"-->
            <!--                                    placeholder="" required></textarea>-->
            <!--                            </div>-->
            <!--                            <button type="submit" name="contactSave" class="btn btn-primary">-->
            <!--                                <span class="indicator-label">Send Feedback</span>-->
            <!--                                <span class="indicator-progress">Please wait...-->
            <!--                                    <span-->
            <!--                                        class="spinner-border spinner-border-sm align-middle ms-2"></span></span>-->
            <!--                            </button>-->
            <!--                        </form>-->
            <!--                    </div>-->
            <!--                </div>-->
            <!--            </div>-->
            <!--        </div>-->
            <!--    </div>-->
            <!--</div>-->
            <?php include "landingFooter.php" ?>
        </div>
    </div>

    <div id="kt_scrolltop" class="scrolltop" data-kt-scrolltop="true">
        <i class="ki-duotone ki-arrow-up">
            <span class="path1"></span>
            <span class="path2"></span>
        </i>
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
    <script src="assets/plugins/custom/typedjs/typedjs.bundle.js"></script>
    <!--end::Custom Javascript-->
    <!--end::Javascript-->

    <script>
        var typed = new Typed("#kt_typedjs_example_1", {
            strings: ["Hospital OPD,","Hospital Structure,", "Festival,", "Job Seeker", "and some more coming soon..."],
            //  "Birthday Wishes,", "Hospital,",
            typeSpeed: 80,
            loop: true,

        });
    </script>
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
                console.log("New Image URL:", img.attr('src')); // Log the new image UL
            } else {
                console.log("No image found in #getImageTag.");
            }
        });
    </script>
 <script>
// document.addEventListener("DOMContentLoaded", function () {
//     const contactForm = document.getElementById("contact");

//     if (!contactForm) return;

//     const contactButton = document.querySelector(
//         'a[href="index.php#contact"]'
//     );

//     if (!contactButton) return;

//     contactButton.addEventListener("click", function (event) {
//         event.preventDefault();

//         contactForm.style.display = "block";

//         contactForm.scrollIntoView({
//             behavior: "smooth",
//             block: "start"
//         });
//     });
// });
</script>
</body>
<!--end::Body-->

</html>