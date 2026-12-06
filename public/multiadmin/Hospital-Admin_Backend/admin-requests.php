<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Admin Requests</title>

    <link
        rel="stylesheet"
        href="assets/css/style.css">

    <link
        rel="stylesheet"
        href="assets/css/admin-requests.css">

    <link
        rel="stylesheet"
        href="assets/css/responsive.css">

</head>

<body>

<div class="container">

    <!-- ==========================================
                    PAGE HEADER
    ========================================== -->

<!-- ==========================================
                PAGE HEADER
========================================== -->

<div class="top-bar">
<a
    href="index.php"
    class="back-btn">

    ← Back

</a>

</div>


<div class="page-header">

    <div>

        <h1>
            Admin Requests
        </h1>

        <p>
            Manage requests received from different administrators.
        </p>

    </div>

</div>


    <!-- ==========================================
                    ADMIN CARDS
    ========================================== -->

    <div class="admin-request-grid">


        <!-- ======================================
                    HOSPITAL ADMIN
        ======================================= -->

        <a
            href="request-for-admin.php"
            class="admin-request-card">

            <div class="admin-request-icon">

                🏥

            </div>

            <div class="admin-request-content">

                <h2>

                    Hospital Admin

                </h2>

                <p>

                    Manage requests for access
                    to the Hospital Admin Portal.

                </p>

                <span class="open-module">

                    Open Requests →

                </span>

            </div>

        </a>


        <!-- ======================================
                    FUTURE ADMIN
        ======================================= -->

        <div class="admin-request-card disabled-card">

            <div class="admin-request-icon">

                👨‍💼

            </div>

            <div class="admin-request-content">

                <h2>

                    Job Seeker Admin

                </h2>

                <p>

                    Job Seeker Admin requests
                    will be available here.

                </p>

                <span class="coming-soon">

                    Coming Soon

                </span>

            </div>

        </div>


        <!-- ======================================
                    FUTURE ADMIN
        ======================================= -->

        <div class="admin-request-card disabled-card">

            <div class="admin-request-icon">

                👨‍⚕️

            </div>

            <div class="admin-request-content">

                <h2>

                    Doctor Admin

                </h2>

                <p>

                    Doctor Admin requests
                    will be available here.

                </p>

                <span class="coming-soon">

                    Coming Soon

                </span>

            </div>

        </div>


    </div>

</div>

</body>

</html>