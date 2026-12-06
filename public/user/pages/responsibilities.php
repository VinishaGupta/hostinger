
<?php

require_once __DIR__ . '/../db.php';

// Get hospital registration number from URL.
$registrationNumber = trim(
    $_GET['registration_number'] ?? $_GET['reg'] ?? ''
);

// Default values for all three languages.
$responsibilitiesData = [
    'english'  => '',
    'hindi'    => '',
    'regional'  => ''
];

// Default regional language name.
$regionalLanguageName = 'Regional Language';

if ($registrationNumber !== '') {

    $stmt = $con->prepare(
        "SELECT responsibilities_json
         FROM hospital_responsibilities
         WHERE registration_number = ?
         LIMIT 1"
    );

    if ($stmt) {

        $stmt->bind_param('s', $registrationNumber);
        $stmt->execute();

        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if ($row) {

            $savedData = json_decode(
                $row['responsibilities_json'],
                true
            );

            if (is_array($savedData)) {

                $responsibilitiesData['english'] =
                    $savedData['english'] ?? '';

                $responsibilitiesData['hindi'] =
                    $savedData['hindi'] ?? '';

                $responsibilitiesData['regional'] =
                    $savedData['regional'] ?? '';
            }
        }

        $stmt->close();
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Responsibilities</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Inter Font -->
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <!-- Custom CSS -->
    <link
        rel="stylesheet"
        href="../css/responsibilities.css"
    >

    <!-- Responsive Button CSS -->
    <style>

        /* LANGUAGE TABS */

        .language-tabs {
            display: flex;
            flex-wrap: nowrap;
            justify-content: center;
            align-items: center;
            gap: 16px;
            width: 100%;
        }

        .language-btn {
            flex: 1;
            min-width: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* MOBILE */

        @media (max-width: 600px) {

            .language-tabs {
                gap: 8px;
            }

            .language-btn {
                flex: 1;
                min-width: 0;

                padding-left: 6px !important;
                padding-right: 6px !important;

                padding-top: 12px !important;
                padding-bottom: 12px !important;

                font-size: 15px !important;

                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .page-title {
                font-size: 2rem !important;
                line-height: 1.2;
            }

            .page-description {
                font-size: 1rem !important;
                line-height: 1.5;
            }

            .responsibilities-card {
                padding: 22px !important;
            }

            .responsibility-title {
                font-size: 1.5rem !important;
            }

            .responsibilities-data {
                font-size: 1rem !important;
                line-height: 1.6;
            }

        }

        /* VERY SMALL MOBILE */

        @media (max-width: 360px) {

            .language-tabs {
                gap: 5px;
            }

            .language-btn {
                padding-left: 3px !important;
                padding-right: 3px !important;

                padding-top: 10px !important;
                padding-bottom: 10px !important;

                font-size: 12px !important;
                border-radius: 12px !important;
            }

            .responsibilities-card {
                padding: 18px !important;
            }

        }

    </style>

</head>

<body>

<div class="max-w-6xl mx-auto px-6 py-12">

    <!-- PAGE HEADING -->

    <div class="text-center mb-10">

        <h1 class="text-5xl font-bold text-blue-700 page-title">
            Patient's Responsibilities
        </h1>

        <p class="text-gray-500 text-xl mt-3 page-description">
            Please follow the responsibilities mentioned below
            during your hospital visit.
        </p>

    </div>

    <!-- LANGUAGE NAVIGATION -->

    <div class="language-tabs mb-10">

        <!-- ENGLISH -->

        <button
            type="button"
            id="englishBtn"
            onclick="showResponsibilities('english')"
            class="language-btn px-8 py-3 rounded-2xl border-2 border-sky-500 font-bold text-lg transition-all"
        >
            English
        </button>

        <!-- HINDI -->

        <button
            type="button"
            id="hindiBtn"
            onclick="showResponsibilities('hindi')"
            class="language-btn px-8 py-3 rounded-2xl border-2 border-sky-500 font-bold text-lg transition-all"
        >
            हिंदी
        </button>

        <!-- REGIONAL LANGUAGE -->

        <button
            type="button"
            id="regionalBtn"
            onclick="showResponsibilities('regional')"
            class="language-btn px-8 py-3 rounded-2xl border-2 border-sky-500 font-bold text-lg transition-all"
        >
            <?= htmlspecialchars(
                !empty($regionalLanguageName)
                    ? $regionalLanguageName
                    : 'Regional Language',
                ENT_QUOTES,
                'UTF-8'
            ) ?>
        </button>

    </div>

    <!-- RESPONSIBILITIES CARD -->

    <div class="bg-white rounded-3xl shadow-lg p-10 responsibilities-card">

        <!-- ENGLISH -->

        <div
            id="english"
            class="responsibilities-content active"
        >

            <h2 class="text-3xl font-bold text-sky-500 mb-8 responsibility-title">
                Responsibilities
            </h2>

            <div class="responsibilities-data text-lg text-gray-700">

                <?php
                if (!empty($responsibilitiesData['english'])) {
                    echo $responsibilitiesData['english'];
                } else {
                    echo '<p>No responsibilities available.</p>';
                }
                ?>

            </div>

        </div>

        <!-- HINDI -->

        <div
            id="hindi"
            class="responsibilities-content"
        >

            <h2 class="text-3xl font-bold text-green-600 mb-8 responsibility-title">
                जिम्मेदारियाँ
            </h2>

            <div class="responsibilities-data text-lg text-gray-700">

                <?php
                if (!empty($responsibilitiesData['hindi'])) {
                    echo $responsibilitiesData['hindi'];
                } else {
                    echo '<p>कोई जिम्मेदारियाँ उपलब्ध नहीं हैं।</p>';
                }
                ?>

            </div>

        </div>

        <!-- REGIONAL LANGUAGE -->

        <div
            id="regional"
            class="responsibilities-content"
        >

            <h2 class="text-3xl font-bold text-purple-600 mb-8 responsibility-title">

                <?= htmlspecialchars(
                    !empty($regionalLanguageName)
                        ? $regionalLanguageName
                        : 'Regional Language',
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>

                

            </h2>

            <div class="responsibilities-data text-lg text-gray-700">

                <?php
                if (!empty($responsibilitiesData['regional'])) {
                    echo $responsibilitiesData['regional'];
                } else {
                    echo '<p>Regional language responsibilities are not available.</p>';
                }
                ?>

            </div>

        </div>

    </div>

</div>

<!-- JAVASCRIPT -->

<script src="../js/responsibilities.js?v=3"></script>

</body>
</html>
