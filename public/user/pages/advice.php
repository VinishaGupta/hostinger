
<?php

require_once __DIR__ . '/../db.php';

// Get the hospital registration number.
$registrationNumber = trim(
    $_GET['registration_number']
    ?? $_GET['reg']
    ?? ''
);

// Default content for all three languages.
$adviceData = [
    'english' => '',
    'hindi' => '',
    'regional' => ''
];

if ($registrationNumber !== '') {

    $stmt = $con->prepare(
        "SELECT advice_json
         FROM hospital_advice
         WHERE registration_number = ?
         LIMIT 1"
    );

    if ($stmt) {

        $stmt->bind_param('s', $registrationNumber);
        $stmt->execute();

        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if ($row) {

            $savedAdvice = json_decode(
                $row['advice_json'],
                true
            );

            if (is_array($savedAdvice)) {
                $adviceData['english'] =
                    $savedAdvice['english'] ?? '';

                $adviceData['hindi'] =
                    $savedAdvice['hindi'] ?? '';

                $adviceData['regional'] =
                    $savedAdvice['regional'] ?? '';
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

    <title>Hospital Advice</title>


    <!-- ==========================================================
                        TAILWIND CSS
    ========================================================== -->

    <script src="https://cdn.tailwindcss.com"></script>


    <!-- ==========================================================
                        INTER FONT
    ========================================================== -->

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >


    <!-- ==========================================================
                        CUSTOM CSS
    ========================================================== -->

    <link
        rel="stylesheet"
        href="../css/advice.css"
    >


    <style>

        /* ==========================================================
                        LANGUAGE TABS
        ========================================================== */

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
        }


        /* ==========================================================
                            MOBILE
        ========================================================== */

        @media (max-width: 600px) {

            .language-tabs {
                gap: 8px;
            }


            .language-btn {
                flex: 1;
                min-width: 0;
                padding: 12px 7px !important;
                font-size: 16px !important;
                white-space: nowrap;
                border-radius: 14px !important;
            }

        }


        /* ==========================================================
                        VERY SMALL MOBILE
        ========================================================== */

        @media (max-width: 360px) {

            .language-tabs {
                gap: 5px;
            }


            .language-btn {

                padding-left: 4px !important;
                padding-right: 4px !important;

                font-size: 14px !important;

                border-radius: 12px !important;
            }

        }


        /* ==========================================================
                        LOADING / EMPTY MESSAGE
        ========================================================== */

        .advice-loading,
        .advice-empty,
        .advice-error {
            padding: 20px;
            text-align: center;
            color: #666;
        }

    </style>

</head>


<body>


<div class="advice-page">


    <!-- ==================================================
                    PAGE HEADING
    =================================================== -->

    <div class="page-heading">

        <h1>
            Hospital Advice
        </h1>


        <p>
            Please read the following advice carefully
            before your visit.
        </p>

    </div>



    <!-- ==================================================
                    LANGUAGE TABS
    =================================================== -->

    <div class="language-tabs">


        <!-- ==================================================
                            ENGLISH
        =================================================== -->

        <button
            type="button"
            id="englishBtn"
            class="language-btn active"
            onclick="showAdvice('english')"
        >

            English

        </button>



        <!-- ==================================================
                            HINDI
        =================================================== -->

        <button
            type="button"
            id="hindiBtn"
            class="language-btn"
            onclick="showAdvice('hindi')"
        >

            हिंदी

        </button>



        <!-- ==================================================
                        REGIONAL LANGUAGE
        =================================================== -->

<button
    type="button"
    id="regionalBtn"
    class="language-btn"
    onclick="showAdvice('regional')"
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



    <!-- ==================================================
                    ADVICE CARD
    =================================================== -->

    <div class="advice-card">


        <!-- ==================================================
                        ENGLISH
        ================================================== -->

        <div
            id="english"
            class="advice-content active"
        >

            <h2 class="english-title">
                English Advice
            </h2>


            <div id="englishAdviceData">

                <p class="advice-loading">
                    Loading advice...
                </p>

            </div>

        </div>



        <!-- ==================================================
                        HINDI
        ================================================== -->

        <div
            id="hindi"
            class="advice-content"
        >

            <h2 class="hindi-title">
                हिंदी सलाह
            </h2>


            <div id="hindiAdviceData">

                <p class="advice-loading">
                    सलाह लोड हो रही है...
                </p>

            </div>

        </div>



        <!-- ==================================================
                    REGIONAL LANGUAGE
        ================================================== -->

        <div
            id="regional"
            class="advice-content"
        >

            <h2 class="regional-title">

                <?= htmlspecialchars($regionalLanguageName, ENT_QUOTES, 'UTF-8') ?>

                Advice

            </h2>


            <div id="regionalAdviceData">

                <p class="advice-loading">
                    सल्ला लोड होत आहे...
                </p>

            </div>

        </div>


    </div>

</div>



<!-- ==========================================================
                        JAVASCRIPT
========================================================== -->

<script>


/* ==========================================================
                    SHOW ADVICE TAB
========================================================== */

function showAdvice(language) {

    /*
    |------------------------------------------------------------------
    | Hide all advice sections
    |------------------------------------------------------------------
    */

    document
        .querySelectorAll(".advice-content")
        .forEach(function(section) {

            section.classList.remove("active");

        });


    /*
    |------------------------------------------------------------------
    | Remove active button
    |------------------------------------------------------------------
    */

    document
        .querySelectorAll(".language-btn")
        .forEach(function(button) {

            button.classList.remove("active");

        });


    /*
    |------------------------------------------------------------------
    | Show selected advice
    |------------------------------------------------------------------
    */

    const selectedAdvice =
        document.getElementById(language);


    if (selectedAdvice) {

        selectedAdvice.classList.add("active");

    }


    /*
    |------------------------------------------------------------------
    | Active language button
    |------------------------------------------------------------------
    */

    const selectedButton =
        document.getElementById(language + "Btn");


    if (selectedButton) {

        selectedButton.classList.add("active");

    }

}



/* ==========================================================
                    LOAD HOSPITAL ADVICE
========================================================== */


function loadHospitalAdvice() {
    const adviceData = <?= json_encode(
        $adviceData,
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    ) ?>;

    document.getElementById("englishAdviceData").innerHTML =
        adviceData.english || "<p class='advice-empty'>No advice available.</p>";

    document.getElementById("hindiAdviceData").innerHTML =
        adviceData.hindi || "<p class='advice-empty'>सलाह उपलब्ध नहीं है।</p>";

    document.getElementById("regionalAdviceData").innerHTML =
        adviceData.regional || "<p class='advice-empty'>सल्ला उपलब्ध नाही.</p>";
}



/* ==========================================================
                    NO DATA MESSAGE
========================================================== */

function showAdviceEmpty() {

    const englishAdvice =
        document.getElementById("englishAdviceData");


    if (englishAdvice) {

        englishAdvice.innerHTML =
            "<p class='advice-empty'>No advice available.</p>";

    }


    const hindiAdvice =
        document.getElementById("hindiAdviceData");


    if (hindiAdvice) {

        hindiAdvice.innerHTML =
            "<p class='advice-empty'>सलाह उपलब्ध नहीं है।</p>";

    }


    const regionalAdvice =
        document.getElementById("regionalAdviceData");


    if (regionalAdvice) {

        regionalAdvice.innerHTML =
            "<p class='advice-empty'>सल्ला उपलब्ध नाही.</p>";

    }

}



/* ==========================================================
                    API ERROR MESSAGE
========================================================== */

function showAdviceError() {

    const englishAdvice =
        document.getElementById("englishAdviceData");


    if (englishAdvice) {

        englishAdvice.innerHTML =
            "<p class='advice-error'>Unable to load advice.</p>";

    }


    const hindiAdvice =
        document.getElementById("hindiAdviceData");


    if (hindiAdvice) {

        hindiAdvice.innerHTML =
            "<p class='advice-error'>सलाह लोड नहीं हो सकी।</p>";

    }


    const regionalAdvice =
        document.getElementById("regionalAdviceData");


    if (regionalAdvice) {

        regionalAdvice.innerHTML =
            "<p class='advice-error'>सल्ला लोड करता आला नाही.</p>";

    }

}



/* ==========================================================
                    LOAD WHEN PAGE OPENS
========================================================== */

document.addEventListener(
    "DOMContentLoaded",
    function() {

        loadHospitalAdvice();

    }
);

</script>


</body>

</html>