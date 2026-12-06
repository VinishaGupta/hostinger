<?php
include 'db/dbcon.php';
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Contact Us - LivTara</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/style.bundle.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="app-default bg-light">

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

    <!-- Navbar -->
    <nav class="navbar navbar-expand-xl bg-body-tertiary p-5 shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fs-1 fw-bolder" href="index.php" style="color: #20B34B;">LivTara</a>
            <div class="navbar-nav ms-auto gap-2">
                <a class="btn btn-light-primary btn-sm" href="index.php">Home</a>
                <a class="btn btn-light-danger btn-sm" href="authentication/sign-in.php">Login</a>
            </div>
        </div>
    </nav>

    <!-- Standalone Contact Page Content -->
    <div class="container my-10 py-5">
        <div class="row">
            <div class="col-lg-8 col-md-10 mx-auto">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body p-8 p-lg-12">
                        
<form action="db/contact_file.php" class="form" method="post" id="kt_contact_form">   
<h1 class="fw-bold text-gray-900 mb-8 bg-warning-subtle p-3 text-center rounded-3">
                                Contact Us
                            </h1>

                            <div class="row mb-5">
                                <div class="col-12 fv-row">
                                    <label class="fs-5 fw-semibold mb-2 required">Name</label>
                                    <input type="text" class="form-control form-control-solid" placeholder="Enter your full name" name="name" required />
                                </div>
                            </div>

                            <div class="row mb-5">
                                <div class="col-md-6 fv-row">
                                    <label class="fs-5 fw-semibold mb-2 required">Mobile No.</label>
                                    <input type="tel" class="form-control form-control-solid" maxlength="10" placeholder="Enter mobile" name="number" inputmode="numeric" pattern="[0-9]*" required />
                                </div>
                                <div class="col-md-6 fv-row">
                                    <label class="fs-5 fw-semibold mb-2 required">Email</label>
                                    <input type="email" class="form-control form-control-solid" placeholder="Enter your email" name="email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" title="Please enter a valid email address." required />
                                </div>
                            </div>

                            <div class="d-flex flex-column mb-5 fv-row">
                                <label class="fs-5 fw-semibold mb-2">Subject</label>
                                <input type="text" class="form-control form-control-solid" placeholder="Enter subject" name="subject" />
                            </div>

                            <div class="d-flex flex-column mb-8 fv-row">
                                <label class="fs-6 fw-semibold mb-2 required">Message</label>
                                <textarea class="form-control form-control-solid" rows="6" name="message" placeholder="Type your message here..." required></textarea>
                            </div>

                            <div class="text-center">
                                <button type="submit" name="contactSave" class="btn btn-primary px-8">
                                    <span class="indicator-label">Send Feedback</span>
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include "landingFooter.php"; ?>

    <script src="assets/plugins/global/plugins.bundle.js"></script>
    <script src="assets/js/scripts.bundle.js"></script>
</body>
</html>