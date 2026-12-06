<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Hospital Administration</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/cards.css">
    <link rel="stylesheet" href="assets/css/responsive.css">

    <style>

        .index-back-button {
            position: relative;
            z-index: 10;
            margin-bottom: 12px;
        }

        .back-btn {
            display: inline-block;
            padding: 8px 18px;
            background: #2864e8;
            color: #fff;
            text-decoration: none;
            font-size: 18px;
            font-weight: 600;
            border-radius: 10px;
            transition: background 0.2s ease;
        }

        .back-btn:hover {
            background: #1d55cf;
        }

        .page-header {
            position: relative;
            margin-top: 0;
        }

    </style>

</head>


<body>


<div class="container">


    <!-- BACK BUTTON -->

    <div class="index-back-button">

        <a
            href="../index.php"
            class="back-btn">

            ← Back

        </a>

    </div>


    <!-- PAGE HEADER -->

    <div class="page-header">

        <div>

            <h1>
                Hospital Administration
            </h1>

            <p>
                Manage Hospital Master Data
            </p>

        </div>

    </div>


    <!-- MENU GRID -->

    <div class="menu-grid">


        <!-- TYPES OF MEDICAL AND HEALTH SYSTEMS -->

        <a
            href="medical-system.php"
            class="menu-card">

            <div class="card-icon">
                🩺
            </div>

            <div>

                <h2>
                    Types of Medical and Health Systems
                </h2>

                <p>
                    Manage Medical Systems
                </p>

            </div>

        </a>


        <!-- CONTROLLED BY -->

        <a
            href="controlled-by.php"
            class="menu-card">

            <div class="card-icon">
                📝
            </div>

            <div>

                <h2>
                    Controlled By
                </h2>

                <p>
                    Manage Healthcare Ownership
                </p>

            </div>

        </a>


        <!-- TYPE OF MEDICAL FIRM -->

        <a
            href="type-of-medical-firm.php"
            class="menu-card">

            <div class="card-icon">
                🏥
            </div>

            <div>

                <h2>
                    Type of Medical Firm
                </h2>

                <p>
                    Manage Medical Firm Types
                </p>

            </div>

        </a>


        <!-- DEPARTMENTS -->

        <a
            href="department.php"
            class="menu-card">

            <div class="card-icon">
                🏢
            </div>

            <div>

                <h2>
                    Departments
                </h2>

                <p>
                    Manage Hospital Departments
                </p>

            </div>

        </a>


        <!-- FACILITIES -->

        <a
            href="facilities.php"
            class="menu-card">

            <div class="card-icon">
                ⚕️
            </div>

            <div>

                <h2>
                    Facilities
                </h2>

                <p>
                    Manage OPD, IPD and ICU
                </p>

            </div>

        </a>


        <!-- SERVICES -->

        <a
            href="services.php"
            class="menu-card">

            <div class="card-icon">
                🌐
            </div>

            <div>

                <h2>
                    Services
                </h2>

                <p>
                    Manage Healthcare Services
                </p>

            </div>

        </a>


        <!-- LIST OF THERAPIES -->

        <a
            href="list-of-therapies.php"
            class="menu-card">

            <div class="card-icon">
                💆
            </div>

            <div>

                <h2>
                    List of Therapies
                </h2>

                <p>
                    Manage Therapy List
                </p>

            </div>

        </a>


        <!-- HEALTH INSURANCE COMPANY -->

        <a
            href="health-insurance-company.php"
            class="menu-card">

            <div class="card-icon">
                🛡️
            </div>

            <div>

                <h2>
                    Health Insurance Company
                </h2>

                <p>
                    Manage Health Insurance Companies
                </p>

            </div>

        </a>


        <!-- ADMIN REQUESTS -->

        <a
            href="admin-requests.php"
            class="menu-card">

            <div class="card-icon">
                📩
            </div>

            <div>

                <h2>
                    Admin Requests
                </h2>

                <p>
                    Manage Administrator Access Requests
                </p>

            </div>

        </a>


        <!-- PHOTO BANK -->

        <a
            href="photo-bank.php"
            class="menu-card">

            <div class="card-icon">
                🖼️
            </div>

            <div>

                <h2>
                    Fees Structure
                </h2>

                <p>
                    Manage OPD, Registration, Photo, Duration and Rates
                </p>

            </div>

        </a>


    </div>

</div>


</body>

</html>