
<?php

require_once __DIR__ . '/../db.php';

// Get the hospital registration number from the page URL.
$registrationNumber = trim(
    $_GET['registration_number']
    ?? $_GET['reg']
    ?? ''
);

// Default content for all three languages.
$rightsData = [
    'english' => '',
    'hindi' => '',
    'regional' => ''
];

if ($registrationNumber !== '') {

    $stmt = $con->prepare(
        "SELECT rights_json
         FROM hospital_rights_json
         WHERE registration_number = ?
         LIMIT 1"
    );

    if ($stmt) {

        $stmt->bind_param('s', $registrationNumber);
        $stmt->execute();

        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if ($row) {

            $savedRights = json_decode(
                $row['rights_json'],
                true
            );

            if (is_array($savedRights)) {

                $rightsData['english'] =
                    $savedRights['english'] ?? '';

                $rightsData['hindi'] =
                    $savedRights['hindi'] ?? '';

                $rightsData['regional'] =
                    $savedRights['regional'] ?? '';
            }
        }

        $stmt->close();
    }
}

/*
 * Render the HTML saved by Health Hub Admin.
 * The content is authored by your hospital administrators.
 */
function displayRights($html)
{
    if (trim($html) === '') {
        echo '<p class="text-gray-500">No rights available.</p>';
        return;
    }

    echo $html;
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

    <title>Patient's Rights</title>


    <!-- Tailwind -->

    <script src="https://cdn.tailwindcss.com"></script>


    <!-- Google Font -->

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >


    <!-- Rights CSS -->

    <link
        rel="stylesheet"
        href="../css/rights.css"
    >


    <style>

        .language-navigation {

            display: flex;

            flex-wrap: nowrap;

            justify-content: center;

            align-items: center;

            gap: 16px;

            width: 100%;
        }


        .lang-btn {

            flex: 1;

            min-width: 0;

            white-space: nowrap;

            overflow: hidden;

            text-overflow: ellipsis;
        }


        .rights-content {

            display: none;
        }


        .rights-content.active {

            display: block;
        }


        .rights-section-heading {

            font-size: 28px;

            font-weight: 700;

            color: #0284c7;

            margin-top: 28px;

            margin-bottom: 12px;
        }


        .rights-list {

            list-style-type: disc;

            padding-left: 28px;

            margin-bottom: 25px;
        }


        .rights-list li {

            margin-bottom: 12px;

            line-height: 1.7;
        }


        .active-tab {

            background: #0ea5e9 !important;

            color: white !important;
        }


        @media (max-width: 600px) {

            .language-navigation {

                gap: 8px;
            }


            .lang-btn {

                padding-left: 6px !important;

                padding-right: 6px !important;

                padding-top: 12px !important;

                padding-bottom: 12px !important;

                font-size: 15px !important;
            }


            .page-title {

                font-size: 2rem !important;
            }


            .page-description {

                font-size: 1rem !important;
            }


            .rights-card {

                padding: 22px !important;
            }


            .rights-section-heading {

                font-size: 22px;
            }
        }


        @media (max-width: 360px) {

            .language-navigation {

                gap: 5px;
            }


            .lang-btn {

                padding-left: 3px !important;

                padding-right: 3px !important;

                font-size: 12px !important;
            }
        }

    </style>

</head>


<body>


<div class="max-w-6xl mx-auto px-6 py-12">


    <!-- ======================================================
                         PAGE TITLE
    ======================================================= -->

    <div class="text-center mb-10">

        <h1
            class="text-5xl font-bold text-blue-700 page-title"
        >
            Patient's Rights
        </h1>


        <p
            class="text-gray-500 text-xl mt-3 page-description"
        >
            Please read the following patient rights carefully.
        </p>

    </div>



    <!-- ======================================================
                       LANGUAGE BUTTONS
    ======================================================= -->

    <div class="language-navigation mb-10">


        <button
            id="englishBtn"
            onclick="showRights('english')"
            class="lang-btn active-tab px-8 py-3 rounded-2xl border-2 border-sky-500 font-bold text-lg transition-all"
        >
            English
        </button>


        <button
            id="hindiBtn"
            onclick="showRights('hindi')"
            class="lang-btn bg-white text-sky-500 px-8 py-3 rounded-2xl border-2 border-sky-500 font-bold text-lg transition-all"
        >
            हिंदी
        </button>


        <button
            id="regionalBtn"
            onclick="showRights('regional')"
            class="lang-btn bg-white text-sky-500 px-8 py-3 rounded-2xl border-2 border-sky-500 font-bold text-lg transition-all"
        >
            Regional Language
        </button>

    </div>



    <!-- ======================================================
                         RIGHTS CARD
    ======================================================= -->

    <div
        class="bg-white rounded-3xl shadow-lg p-10 rights-card"
    >


        <!-- ==================================================
                           ENGLISH
        =================================================== -->

        <div
            id="english"
            class="rights-content active"
        >

            <h2
                class="text-3xl font-bold text-sky-500 mb-8"
            >
                Rights
            </h2>


            <div class="rights-data text-lg text-gray-700">

                <?php

                displayRights($rightsData['english']);

                ?>

            </div>

        </div>



        <!-- ==================================================
                            HINDI
        =================================================== -->

        <div
            id="hindi"
            class="rights-content"
        >

            <h2
                class="text-3xl font-bold text-green-600 mb-8"
            >
                अधिकार
            </h2>


            <div class="rights-data text-lg text-gray-700">

                <?php

                displayRights($rightsData['hindi']);

                ?>

            </div>

        </div>



        <!-- ==================================================
                        REGIONAL LANGUAGE
        =================================================== -->

        <div
            id="regional"
            class="rights-content"
        >

            <h2
                class="text-3xl font-bold text-purple-600 mb-8"
            >
                Regional Language
            </h2>


            <div class="rights-data text-lg text-gray-700">

                <?php

                displayRights($rightsData['regional']);

                ?>

            </div>

        </div>


    </div>

</div>



<!-- ==========================================================
                       LANGUAGE SWITCH
=========================================================== -->

<script>

function showRights(language) {

    /*
    ----------------------------------------------------------
    HIDE ALL CONTENT
    ----------------------------------------------------------
    */

    document
        .querySelectorAll(".rights-content")
        .forEach(function(section) {

            section.classList.remove("active");

        });


    /*
    ----------------------------------------------------------
    SHOW SELECTED LANGUAGE
    ----------------------------------------------------------
    */

    const selectedSection =
        document.getElementById(language);

    if (selectedSection) {

        selectedSection.classList.add("active");

    }


    /*
    ----------------------------------------------------------
    RESET BUTTON STYLE
    ----------------------------------------------------------
    */

    document
        .querySelectorAll(".lang-btn")
        .forEach(function(button) {

            button.classList.remove("active-tab");

            button.classList.add("bg-white");

        });


    /*
    ----------------------------------------------------------
    ACTIVE BUTTON
    ----------------------------------------------------------
    */

    const selectedButton =
        document.getElementById(language + "Btn");

    if (selectedButton) {

        selectedButton.classList.add("active-tab");

        selectedButton.classList.remove("bg-white");

    }

}

</script>


</body>

</html>