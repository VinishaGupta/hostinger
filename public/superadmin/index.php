<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (!empty($_SESSION['doctorLogin']['user_id'])) {
    header('Location: https://superadmin.livtara.in/master/hospital-management/dashboard.php');
    exit;
}
?>

<!DOCTYPE html>


<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Livtara | Super Admin Portal</title>

    <style>
        /* =====================================
           GLOBAL STYLES
        ===================================== */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f0f6ff;
            color: #17345f;
            line-height: 1.6;
            min-height: 100vh;
        }

        a {
            text-decoration: none;
        }

        .page-wrapper {
            width: 100%;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* =====================================
           HEADER
        ===================================== */

        .header {
            width: 100%;
            background: #ffffff;
            border-bottom: 1px solid #dce8fa;
            padding: 18px 6%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .brand-logo {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: linear-gradient(135deg, #2563eb, #60a5fa);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 23px;
            font-weight: bold;
            box-shadow: 0 6px 15px rgba(37, 99, 235, 0.2);
        }

        .brand-name {
            font-size: 21px;
            font-weight: 800;
            color: #163b72;
            letter-spacing: 0.2px;
        }

        .brand-subtitle {
            color: #7185a5;
            font-size: 12px;
            margin-top: 1px;
        }

        .header-label {
            background: #eaf2ff;
            color: #1d4ed8;
            border: 1px solid #d3e3ff;
            padding: 8px 16px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* =====================================
           MAIN HERO SECTION
        ===================================== */

        .hero {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 50px;
            padding: 75px 8%;
            background:
                radial-gradient(
                    circle at 85% 20%,
                    rgba(96, 165, 250, 0.20),
                    transparent 35%
                ),
                linear-gradient(135deg, #f7faff 0%, #eaf2ff 100%);
        }

        .hero-content {
            flex: 1.2;
            max-width: 690px;
        }

        .welcome-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #dceaff;
            color: #1d4ed8;
            border: 1px solid #c6dcff;
            padding: 8px 15px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 23px;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            background: #3b82f6;
            border-radius: 50%;
        }

        .hero h1 {
            color: #102e5b;
            font-size: clamp(34px, 4.2vw, 57px);
            line-height: 1.16;
            letter-spacing: -1.5px;
            margin-bottom: 22px;
        }

        .hero h1 span {
            color: #2563eb;
        }

        .hero-description {
            max-width: 600px;
            color: #627795;
            font-size: 17px;
            line-height: 1.9;
            margin-bottom: 30px;
        }

        /* =====================================
           MAIN PORTAL BUTTON
        ===================================== */

        .portal-button {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 13px;
            min-height: 58px;
            padding: 16px 27px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.25);
            transition: all 0.25s ease;
            cursor: pointer;
            text-align: center;
        }

        .portal-button:hover {
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
            transform: translateY(-3px);
            box-shadow: 0 14px 30px rgba(37, 99, 235, 0.32);
            color: #ffffff;
        }

        .portal-button:focus-visible {
            outline: 3px solid #93c5fd;
            outline-offset: 4px;
        }

        .button-arrow {
            font-size: 21px;
            line-height: 1;
        }

        .security-note {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #7185a5;
            font-size: 13px;
            margin-top: 22px;
        }

        .security-icon {
            color: #2563eb;
            font-size: 17px;
        }

        /* =====================================
           RIGHT SIDE ILLUSTRATION CARD
        ===================================== */

        .hero-visual {
            flex: 0.8;
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 280px;
        }

        .admin-card {
            width: 100%;
            max-width: 410px;
            padding: 32px;
            border: 1px solid #d7e5fb;
            border-radius: 25px;
            background: rgba(255, 255, 255, 0.92);
            box-shadow: 0 25px 65px rgba(31, 78, 145, 0.12);
            position: relative;
            overflow: hidden;
        }

        .admin-card::before {
            content: "";
            position: absolute;
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background: #eaf2ff;
            top: -80px;
            right: -60px;
        }

        .illustration-icon {
            width: 100px;
            height: 100px;
            border-radius: 25px;
            background: linear-gradient(135deg, #2563eb, #60a5fa);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
            position: relative;
            box-shadow: 0 12px 25px rgba(37, 99, 235, 0.22);
        }

        .illustration-icon svg {
            width: 56px;
            height: 56px;
            stroke: #ffffff;
            fill: none;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .admin-card h2 {
            position: relative;
            color: #163b72;
            font-size: 24px;
            margin-bottom: 10px;
        }

        .admin-card p {
            position: relative;
            color: #7185a5;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .feature-line {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 0;
            border-top: 1px solid #e7eef9;
            color: #3d5679;
            font-size: 14px;
            font-weight: 600;
        }

        .feature-check {
            width: 29px;
            height: 29px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: #eaf2ff;
            color: #2563eb;
            font-size: 16px;
            font-weight: bold;
            flex-shrink: 0;
        }

        /* =====================================
           STATISTICS
        ===================================== */

        .stats-section {
            padding: 35px 6%;
            background: #ffffff;
            border-top: 1px solid #e1ebfa;
            border-bottom: 1px solid #e1ebfa;
        }

        .stats-grid {
            max-width: 1250px;
            margin: auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
        }

        .stat-item {
            text-align: center;
            padding: 12px;
        }

        .stat-number {
            font-size: 30px;
            font-weight: 800;
            color: #2563eb;
            line-height: 1.4;
        }

        .stat-label {
            font-size: 13px;
            color: #7185a5;
            margin-top: 5px;
        }

        /* =====================================
           INFORMATION SECTION
        ===================================== */

        .information-section {
            padding: 65px 7%;
            background: #f5f8ff;
        }

        .section-heading {
            text-align: center;
            max-width: 650px;
            margin: 0 auto 38px;
        }

        .section-heading h2 {
            color: #163b72;
            font-size: 30px;
            margin-bottom: 12px;
        }

        .section-heading p {
            color: #7185a5;
            font-size: 15px;
        }

        .information-grid {
            max-width: 1150px;
            margin: auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .info-card {
            background: #ffffff;
            padding: 28px;
            border-radius: 17px;
            border: 1px solid #e0eafb;
            box-shadow: 0 8px 24px rgba(31, 78, 145, 0.045);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(31, 78, 145, 0.09);
        }

        .info-icon {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eaf2ff;
            color: #2563eb;
            border-radius: 14px;
            margin-bottom: 19px;
            font-size: 24px;
        }

        .info-card h3 {
            font-size: 18px;
            color: #163b72;
            margin-bottom: 10px;
        }

        .info-card p {
            color: #7185a5;
            font-size: 14px;
            line-height: 1.8;
        }

        /* =====================================
           FOOTER
        ===================================== */

        .footer {
            background: #102e5b;
            color: #d6e5ff;
            text-align: center;
            padding: 23px 6%;
            font-size: 13px;
        }

        .footer p + p {
            margin-top: 5px;
            color: #a9c4ed;
        }

        /* =====================================
           TABLET RESPONSIVENESS
        ===================================== */

        @media (max-width: 992px) {
            .hero {
                padding: 60px 6%;
                gap: 30px;
            }

            .hero h1 {
                font-size: 42px;
            }

            .hero-description {
                font-size: 16px;
            }

            .hero-visual {
                min-width: 250px;
            }

            .admin-card {
                padding: 25px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }

            .information-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        /* =====================================
           MOBILE RESPONSIVENESS
        ===================================== */

        @media (max-width: 700px) {
            .header {
                padding: 15px 5%;
            }

            .brand-logo {
                width: 42px;
                height: 42px;
                font-size: 20px;
            }

            .brand-name {
                font-size: 17px;
            }

            .brand-subtitle {
                font-size: 11px;
            }

            .header-label {
                font-size: 11px;
                padding: 7px 10px;
            }

            .hero {
                flex-direction: column;
                align-items: stretch;
                padding: 48px 6% 42px;
                gap: 40px;
            }

            .hero-content {
                max-width: 100%;
            }

            .welcome-badge {
                font-size: 12px;
                margin-bottom: 18px;
            }

            .hero h1 {
                font-size: clamp(32px, 8vw, 43px);
                letter-spacing: -0.8px;
                margin-bottom: 18px;
            }

            .hero-description {
                font-size: 15px;
                line-height: 1.8;
                margin-bottom: 25px;
            }

            .portal-button {
                width: 100%;
                min-height: 58px;
                padding: 16px 18px;
                font-size: 15px;
            }

            .security-note {
                font-size: 12px;
                line-height: 1.6;
            }

            .hero-visual {
                min-width: 0;
                width: 100%;
            }

            .admin-card {
                max-width: 100%;
                padding: 25px;
                border-radius: 20px;
            }

            .illustration-icon {
                width: 82px;
                height: 82px;
                border-radius: 21px;
                margin-bottom: 20px;
            }

            .illustration-icon svg {
                width: 47px;
                height: 47px;
            }

            .admin-card h2 {
                font-size: 22px;
            }

            .stats-section {
                padding: 25px 4%;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .stat-item {
                padding: 12px 5px;
            }

            .stat-number {
                font-size: 25px;
            }

            .stat-label {
                font-size: 12px;
            }

            .information-section {
                padding: 45px 6%;
            }

            .section-heading {
                margin-bottom: 28px;
            }

            .section-heading h2 {
                font-size: 25px;
            }

            .section-heading p {
                font-size: 14px;
            }

            .information-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .info-card {
                padding: 24px;
            }

            .footer {
                padding: 22px 5%;
                font-size: 12px;
            }
        }

        /* =====================================
           SMALL MOBILE PHONES
        ===================================== */

        @media (max-width: 380px) {
            .header {
                align-items: flex-start;
                gap: 10px;
            }

            .brand {
                gap: 9px;
            }

            .brand-name {
                font-size: 15px;
            }

            .header-label {
                font-size: 10px;
                padding: 6px 8px;
            }

            .hero {
                padding-left: 5%;
                padding-right: 5%;
            }

            .hero h1 {
                font-size: 31px;
            }

            .portal-button {
                font-size: 14px;
                gap: 8px;
            }

            .stat-number {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

    <div class="page-wrapper">

        <!-- HEADER -->
        <header class="header">

            <div class="brand">

                <div class="brand-logo">L</div>

                <div>
                    <div class="brand-name">Livtara Administration</div>
                    <div class="brand-subtitle">
                        Organization Management Platform
                    </div>
                </div>

            </div>

            <div class="header-label">
                Super Admin Access
            </div>

        </header>


        <!-- HERO SECTION -->
        <main>

            <section class="hero">

                <div class="hero-content">

                    <div class="welcome-badge">
                        <span class="status-dot"></span>
                        Centralized Administration
                    </div>

                    <h1>
                        Welcome to<br>
                        Livtara <span>Admin Center</span>
                    </h1>

                    <p class="hero-description">
                        Manage and oversee your organization's administration
                        through one centralized platform. Access the Super Admin
                        Portal to continue to your management dashboard.
                    </p>

                    <!-- MAIN PORTAL BUTTON -->
                    <a
                        href="https://superadmin.livtara.in/master/index.php"
                        class="portal-button"
                    >
                        Go to Super Admin Portal
                        <span class="button-arrow" aria-hidden="true">
                            &rarr;
                        </span>
                    </a>

                    <div class="security-note">
                        <span class="security-icon" aria-hidden="true">
                            &#128274;
                        </span>
                        Secure portal access for authorized administrators
                    </div>

                </div>


                <!-- RIGHT SIDE CARD -->
                <div class="hero-visual">

                    <div class="admin-card">

                        <div class="illustration-icon">

                            <svg
                                viewBox="0 0 64 64"
                                xmlns="http://www.w3.org/2000/svg"
                                aria-hidden="true"
                            >
                                <rect
                                    x="9"
                                    y="10"
                                    width="46"
                                    height="42"
                                    rx="5"
                                />

                                <path d="M9 21h46" />

                                <circle cx="16" cy="16" r="1" />
                                <circle cx="22" cy="16" r="1" />
                                <circle cx="28" cy="16" r="1" />

                                <rect
                                    x="17"
                                    y="29"
                                    width="12"
                                    height="12"
                                    rx="2"
                                />

                                <path d="M36 30h11" />
                                <path d="M36 36h11" />
                                <path d="M17 46h30" />
                            </svg>

                        </div>

                        <h2>Administration Center</h2>

                        <p>
                            Your central entry point for administrative
                            operations and management.
                        </p>

                        <div class="feature-line">
                            <span class="feature-check">&#10003;</span>
                            Centralized Portal Access
                        </div>

                        <div class="feature-line">
                            <span class="feature-check">&#10003;</span>
                            Organized Management
                        </div>

                        <div class="feature-line">
                            <span class="feature-check">&#10003;</span>
                            Responsive User Interface
                        </div>

                    </div>

                </div>

            </section>


            <!-- STATIC SAMPLE STATISTICS -->
            <section class="stats-section">

                <div class="stats-grid">

                    <div class="stat-item">
                        <div class="stat-number">125+</div>
                        <div class="stat-label">Hospitals</div>
                    </div>

                    <div class="stat-item">
                        <div class="stat-number">4,500+</div>
                        <div class="stat-label">Doctors</div>
                    </div>

                    <div class="stat-item">
                        <div class="stat-number">2.3 Lakh</div>
                        <div class="stat-label">Citizens</div>
                    </div>

                    <div class="stat-item">
                        <div class="stat-number">99.9%</div>
                        <div class="stat-label">Platform Uptime</div>
                    </div>

                </div>

            </section>


            <!-- INFORMATION CARDS -->
            <section class="information-section">

                <div class="section-heading">

                    <h2>One Platform, Simplified Management</h2>

                    <p>
                        Access your administration portal through a clear,
                        organized, and responsive landing page.
                    </p>

                </div>


                <div class="information-grid">

                    <article class="info-card">

                        <div class="info-icon" aria-hidden="true">
                            &#128274;
                        </div>

                        <h3>Secure Access</h3>

                        <p>
                            Continue to the Super Admin Portal through the
                            designated access point for authorized users.
                        </p>

                    </article>


                    <article class="info-card">

                        <div class="info-icon" aria-hidden="true">
                            &#128202;
                        </div>

                        <h3>Centralized Platform</h3>

                        <p>
                            Use a single entry page to reach the organization's
                            administration system and its management tools.
                        </p>

                    </article>


                    <article class="info-card">

                        <div class="info-icon" aria-hidden="true">
                            &#128187;
                        </div>

                        <h3>Simple Navigation</h3>

                        <p>
                            Navigate easily from desktop, tablet, or mobile
                            with a layout designed to adapt to different screens.
                        </p>

                    </article>

                </div>

            </section>

        </main>


        <!-- FOOTER -->
        <footer class="footer">

            <p>
                &copy; 2026 Livtara Administration. All rights reserved.
            </p>

            <p>
                Organization Management Platform
            </p>

        </footer>

    </div>

</body>

</html>