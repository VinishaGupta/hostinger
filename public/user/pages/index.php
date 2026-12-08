<?php
// Sequence: OPD, IPD, ICU (before adding)
/*
|--------------------------------------------------------------------------
| HEALTH HUB - INDEX PAGE
|--------------------------------------------------------------------------
| Dynamic database fetch using user/db.php
|--------------------------------------------------------------------------
*/

require_once __DIR__ . '/../db.php';

/* ==========================================================
                    DATABASE HOSPITAL FETCH
========================================================== */

$hospitals = [];

/*
|--------------------------------------------------------------------------
| PHOTO BANK CONFIGURATION
|--------------------------------------------------------------------------
| The Photo Bank stores its image list as JSON in hospital_photos_new.photos.
| Use the first published image that has not been deleted.
|--------------------------------------------------------------------------
*/

$photoBankImageBaseUrl =
    'https://livtara.in/superadmin/master/health-hub-admin/uploads/hospital/';

$photoStmt = mysqli_prepare(
    $con,
    "SELECT photos
     FROM hospital_photos_new
     WHERE LOWER(TRIM(registration_number)) = LOWER(TRIM(?))
     LIMIT 1"
);

// Fetch selected medical systems
$medicalSystemsStmt = mysqli_prepare(
    $con,
    "SELECT selected_medical_systems
     FROM hospital_medical_systems
     WHERE LOWER(TRIM(registration_number)) = LOWER(TRIM(?))
     LIMIT 1"
);

// Fetch selected medical firm types (Hospital & Clinic)
$medicalFirmTypesStmt = mysqli_prepare(
    $con,
    "SELECT selected_medical_firm_types
     FROM medical_firm_types
     WHERE LOWER(TRIM(registration_number)) = LOWER(TRIM(?))
     LIMIT 1"
);

// Fetch selected facilities from hospital_facilities
$facilitiesStmt = mysqli_prepare(
    $con,
    "SELECT selected_facilities
     FROM hospital_facilities
     WHERE LOWER(TRIM(registration_number)) = LOWER(TRIM(?))
     LIMIT 1"
);

$query = "
    SELECT *
    FROM medical_firm_registrations
    ORDER BY firm_name ASC
";

$result = mysqli_query($con, $query);

if ($result && mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {

        $firmName = !empty($row["firm_name"])
            ? $row["firm_name"]
            : "Medical Facility";

        $type = !empty($row["firm_short_name"])
            ? $row["firm_short_name"]
            : "Hospital • Multi Speciality";

        $location = !empty($row["short_description"])
            ? $row["short_description"]
            : "Maharashtra";

        $registrationNumber = trim(
            (string) ($row["registration_number"] ?? "")
        );

        // Fetch selected medical systems
        $selectedMedicalSystems = [];

        if ($registrationNumber !== "" && $medicalSystemsStmt) {

            mysqli_stmt_bind_param(
                $medicalSystemsStmt,
                "s",
                $registrationNumber
            );

            if (mysqli_stmt_execute($medicalSystemsStmt)) {

                $systemsResult = mysqli_stmt_get_result($medicalSystemsStmt);
                $systemsRow = $systemsResult
                    ? mysqli_fetch_assoc($systemsResult)
                    : null;

                if ($systemsRow) {
                    $decodedSystems = json_decode(
                        $systemsRow["selected_medical_systems"] ?? "[]",
                        true
                    );

                    if (is_array($decodedSystems)) {
                        $selectedMedicalSystems = $decodedSystems;
                    }
                }
            }
        }

        // Fetch Hospital / Clinic with selected subtypes
        $selectedMedicalFirmCategories = [];

        if ($registrationNumber !== "" && $medicalFirmTypesStmt) {

            mysqli_stmt_bind_param(
                $medicalFirmTypesStmt,
                "s",
                $registrationNumber
            );

            if (mysqli_stmt_execute($medicalFirmTypesStmt)) {

                $firmTypesResult = mysqli_stmt_get_result($medicalFirmTypesStmt);
                $firmTypesRow = $firmTypesResult
                    ? mysqli_fetch_assoc($firmTypesResult)
                    : null;

                if ($firmTypesRow) {

                    $decodedFirmTypes = json_decode(
                        $firmTypesRow["selected_medical_firm_types"] ?? "{}",
                        true
                    );

                    if (is_array($decodedFirmTypes)) {

                        foreach (["Hospital", "Clinic"] as $category) {

                            if (
                                isset($decodedFirmTypes[$category]) &&
                                is_array($decodedFirmTypes[$category]) &&
                                !empty($decodedFirmTypes[$category])
                            ) {

                                $subtypes = array_filter(
                                    $decodedFirmTypes[$category],
                                    function ($value) {
                                        return is_string($value) &&
                                               trim($value) !== "";
                                    }
                                );

                                if (!empty($subtypes)) {

                                    $selectedMedicalFirmCategories[] =
                                        $category . " - " . implode(", ", $subtypes);
                                }
                            }
                        }
                    }
                }
            }
        }

        // Fetch all selected facilities from hospital_facilities (same cleaning as facilities.php)
        $selectedFacilities = [];

        if ($registrationNumber !== "" && $facilitiesStmt) {

            mysqli_stmt_bind_param(
                $facilitiesStmt,
                "s",
                $registrationNumber
            );

            if (mysqli_stmt_execute($facilitiesStmt)) {

                $facResult = mysqli_stmt_get_result($facilitiesStmt);
                $facRow = $facResult
                    ? mysqli_fetch_assoc($facResult)
                    : null;

                if ($facRow && !empty($facRow["selected_facilities"])) {
                    $decodedFacilities = json_decode(
                        $facRow["selected_facilities"],
                        true
                    );

                    if (is_array($decodedFacilities)) {
                        foreach ($decodedFacilities as $facItem) {
                            $rawVal = trim((string) $facItem);
                            if ($rawVal === '') {
                                continue;
                            }

                            // Remove leading numbering such as "2. ICU" or "1 OPD" or "11. Pharmacy"
                            $cleanName = trim(
                                preg_replace('/^\d+[\.\s]+/', '', $rawVal)
                            );

                            if ($cleanName !== '' && !in_array($cleanName, $selectedFacilities, true)) {
                                $selectedFacilities[] = $cleanName;
                            }
                        }
                    }
                }
            }
        }

        // Default image when no published Photo Bank image is available.
        $hospitalImage = "../best-hospital-in-bangalore.jpg";

        if ($registrationNumber !== "" && $photoStmt) {

            mysqli_stmt_bind_param(
                $photoStmt,
                "s",
                $registrationNumber
            );

            if (mysqli_stmt_execute($photoStmt)) {

                $photoResult = mysqli_stmt_get_result($photoStmt);

                if ($photoResult && $photoRow = mysqli_fetch_assoc($photoResult)) {

                    $photos = json_decode(
                        $photoRow["photos"] ?? "",
                        true
                    );

                    if (is_array($photos)) {

                        // Use the first published, non-deleted image in Photo Bank order.
                        foreach ($photos as $photo) {

                            $imagePath = trim(
                                (string) ($photo["image_path"] ?? "")
                            );

                            $isPublished = !empty($photo["is_published"]);
                            $isDeleted = !empty($photo["is_deleted"]);

                            if (
                                $imagePath !== "" &&
                                $isPublished &&
                                !$isDeleted
                            ) {

                                if (preg_match('#^https?://#i', $imagePath)) {
                                    $hospitalImage = $imagePath;
                                } else {
                                    $hospitalImage =
                                        $photoBankImageBaseUrl .
                                        rawurlencode(basename($imagePath));
                                }

                                // Stop after the first valid image.
                                break;
                            }
                        }
                    }
                }
            }
        }

        $hospitals[] = [
            "id"                      => $row["id"],
            "name"                    => $firmName,
            "type"                    => $type,
            "location"                => $location,
            "facilities"              => $selectedFacilities,
            "is_open_24_hours"        => isset($row["is_open_24_hours"]) && (int)$row["is_open_24_hours"] === 1,
            "image"                   => $hospitalImage,
            "image_alt"               => $firmName,
            "medical_systems"         => $selectedMedicalSystems,
            "medical_firm_categories" => $selectedMedicalFirmCategories
        ];
    }

    if ($photoStmt) {
        mysqli_stmt_close($photoStmt);
    }

    if ($medicalSystemsStmt) {
        mysqli_stmt_close($medicalSystemsStmt);
    }

    if ($medicalFirmTypesStmt) {
        mysqli_stmt_close($medicalFirmTypesStmt);
    }

    if ($facilitiesStmt) {
        mysqli_stmt_close($facilitiesStmt);
    }

} else {

    // Fallback mock records if the hospital table is empty or unavailable.
    $hospitals = [
        [
            "id"                      => 1,
            "name"                    => "Silver Line Clinics",
            "type"                    => "Clinic • Private",
            "location"                => "Sadar, Nagpur",
            "facilities"              => ["OPD", "Pharmacy"],
            "is_open_24_hours"        => false,
            "image"                   => "../best-hospital-in-bangalore.jpg",
            "image_alt"               => "Modern multi-story clinic building with glass windows and professional branding in Nagpur.",
            "medical_systems"         => ["Allopathy"],
            "medical_firm_categories" => ["Clinic - General Clinic"]
        ],
        [
            "id"                      => 2,
            "name"                    => "Life Care Multi Speciality",
            "type"                    => "Multi Speciality",
            "location"                => "Hinjewadi, Pune",
            "facilities"              => ["OPD", "ICU"],
            "is_open_24_hours"        => true,
            "image"                   => "../best-hospital-in-bangalore.jpg",
            "image_alt"               => "Large suburban multi-speciality hospital complex with a dedicated trauma center in Pune.",
            "medical_systems"         => ["Allopathy"],
            "medical_firm_categories" => ["Hospital - Multispeciality Hospitals"]
        ]
    ];

    if ($photoStmt) {
        mysqli_stmt_close($photoStmt);
    }

    if ($medicalSystemsStmt) {
        mysqli_stmt_close($medicalSystemsStmt);
    }

    if ($medicalFirmTypesStmt) {
        mysqli_stmt_close($medicalFirmTypesStmt);
    }

    if ($facilitiesStmt) {
        mysqli_stmt_close($facilitiesStmt);
    }
}

/*
|--------------------------------------------------------------------------
| DUPLICATE CARDS FOR CONTINUOUS CAROUSEL
|--------------------------------------------------------------------------
*/

$carouselHospitals = array_merge(
    $hospitals,
    $hospitals
);

?>
<!DOCTYPE html>
<html
    class="scroll-smooth"
    lang="en"
>

<head>

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Health Hub
    </title>

    <!-- ======================================================
                            TAILWIND
    ======================================================= -->

    <script
        src="https://cdn.tailwindcss.com?plugins=forms,container-queries"
    ></script>

    <!-- ======================================================
                            FONTS
    ======================================================= -->

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="../css/user-instructions.css?v=1">

    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet"
    >

    <!-- ======================================================
                        TAILWIND CONFIG
    ======================================================= -->

    <script>

        tailwind.config = {

            darkMode: "class",

            theme: {

                extend: {

                    colors: {

                        "tertiary-container": "#b51220",
                        "outline-variant": "#c3c6d6",
                        "secondary-container": "#6ae1ff",
                        "on-tertiary": "#ffffff",
                        "surface-container-highest": "#d3e4fe",
                        "primary-fixed": "#dae2ff",
                        "primary": "#003d9b",
                        "inverse-primary": "#b2c5ff",
                        "secondary": "#00687a",
                        "on-primary": "#ffffff",
                        "surface-bright": "#f8f9ff",
                        "surface-container": "#e5eeff",
                        "error": "#ba1a1a",
                        "on-error": "#ffffff",
                        "surface-container-lowest": "#ffffff",
                        "surface-dim": "#cbdbf5",
                        "surface": "#f8f9ff",
                        "on-secondary-fixed-variant": "#004e5d",
                        "on-primary-fixed-variant": "#0040a2",
                        "inverse-on-surface": "#eaf1ff",
                        "primary-fixed-dim": "#b2c5ff",
                        "on-error-container": "#93000a",
                        "on-background": "#0b1c30",
                        "tertiary-fixed-dim": "#ffb3ae",
                        "outline": "#737685",
                        "on-surface-variant": "#434654",
                        "on-primary-fixed": "#001848",
                        "tertiary": "#8c0013",
                        "surface-variant": "#d3e4fe",
                        "surface-tint": "#0c56d0",
                        "secondary-fixed-dim": "#5dd6f3",
                        "on-tertiary-fixed": "#410004",
                        "on-surface": "#0b1c30",
                        "on-secondary": "#ffffff",
                        "on-tertiary-container": "#ffc5c0",
                        "on-secondary-container": "#006374",
                        "surface-container-low": "#eff4ff",
                        "secondary-fixed": "#adecff",
                        "surface-container-high": "#dce9ff",
                        "on-tertiary-fixed-variant": "#930014",
                        "on-secondary-fixed": "#001f26",
                        "error-container": "#ffdad6",
                        "tertiary-fixed": "#ffdad7",
                        "primary-container": "#0052cc",
                        "background": "#f8f9ff",
                        "on-primary-container": "#c4d2ff",
                        "inverse-surface": "#213145"
                    },

                    borderRadius: {

                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"

                    },

                    spacing: {

                        "gutter": "24px",
                        "base": "8px",
                        "margin-mobile": "16px",
                        "margin-desktop": "40px",
                        "container-max": "1280px"

                    },

                    fontFamily: {

                        "label-sm": ["Inter"],
                        "body-lg": ["Inter"],
                        "headline-lg": ["Inter"],
                        "display-lg": ["Inter"],
                        "body-md": ["Inter"],
                        "headline-md": ["Inter"],
                        "label-md": ["Inter"],
                        "headline-lg-mobile": ["Inter"]

                    },

                    fontSize: {

                        "headline-lg-mobile": [
                            "24px",
                            {
                                lineHeight: "32px",
                                fontWeight: "600"
                            }
                        ],

                        "headline-md": [
                            "24px",
                            {
                                lineHeight: "32px",
                                fontWeight: "600"
                            }
                        ],

                        "display-lg": [
                            "48px",
                            {
                                lineHeight: "56px",
                                letterSpacing: "-0.02em",
                                fontWeight: "700"
                            }
                        ],

                        "label-md": [
                            "14px",
                            {
                                lineHeight: "20px",
                                letterSpacing: "0.01em",
                                fontWeight: "500"
                            }
                        ],

                        "body-lg": [
                            "18px",
                            {
                                lineHeight: "28px",
                                fontWeight: "400"
                            }
                        ],

                        "label-sm": [
                            "12px",
                            {
                                lineHeight: "16px",
                                fontWeight: "600"
                            }
                        ],

                        "headline-lg": [
                            "32px",
                            {
                                lineHeight: "40px",
                                letterSpacing: "-0.01em",
                                fontWeight: "600"
                            }
                        ],

                        "body-md": [
                            "16px",
                            {
                                lineHeight: "24px",
                                fontWeight: "400"
                            }
                        ]

                    }

                }

            }

        };

    </script>

    <!-- ======================================================
                            CSS
    ======================================================= -->

    <link
        rel="stylesheet"
        href="../css/index.css?v=2"
    >

    <style>
        /* High-visibility scrollbar for tag / card scroll areas */
        .thin-tag-scroll,
        .custom-scrollbar {
            scrollbar-width: auto;
            scrollbar-color: #003d9b #e2e8f0;
        }

        .thin-tag-scroll::-webkit-scrollbar,
        .custom-scrollbar::-webkit-scrollbar {
            width: 10px;
        }

        .thin-tag-scroll::-webkit-scrollbar-track,
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #e2e8f0;
            border-radius: 9999px;
        }

        .thin-tag-scroll::-webkit-scrollbar-thumb,
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background-color: #0052cc;
            border: 2px solid #e2e8f0;
            border-radius: 9999px;
        }

        .thin-tag-scroll::-webkit-scrollbar-thumb:hover,
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background-color: #003d9b;
        }
    </style>

</head>


<body
    class="bg-background text-on-background font-body-md overflow-x-hidden leaf-pattern"
>

<div id="userInstructionsContainer"></div>

<script>
fetch("user-instructions.php")
    .then(response => response.text())
    .then(html => {
        document.getElementById("userInstructionsContainer").innerHTML = html;

        const script = document.createElement("script");
        script.src = "../js/user-instructions.js?v=1";
        document.body.appendChild(script);
    });
</script>


<!-- ==========================================================
                        TOP NAVIGATION
========================================================== -->

<header
    class="bg-white/70 dark:bg-on-background/70 backdrop-blur-md shadow-sm sticky top-0 z-50"
>

    <nav
        class="relative flex justify-between items-center px-margin-mobile md:px-margin-desktop h-20 w-full"
    >

        <!-- ==================================================
                            HEALTH HUB
        =================================================== -->

        <a
            href="./home.php"
            class="font-headline-md font-bold text-primary dark:text-primary-fixed flex items-center gap-2"
        >

            <span
                class="material-symbols-outlined"
                style="font-variation-settings: 'FILL' 1"
            >
                medical_services
            </span>

            <span>
                Health Hub
            </span>

        </a>

        <!-- ==================================================
                            HOME
        =================================================== -->

        <div
            class="hidden md:flex items-center gap-8 absolute left-1/2 -translate-x-1/2"
        >

            <a
                href="/dashboard.php"
                class="text-primary dark:text-primary-fixed font-bold border-b-2 border-primary transition-colors duration-200 py-1"
            >
                Dashboard
            </a>

            <a
                href="#"
                class="text-primary dark:text-primary-fixed font-bold border-b-2 border-primary transition-colors duration-200 py-1"
            >
                Home
            </a>

        </div>

        <!-- ==================================================
                        HEALTH INSIGHTS
        =================================================== -->

        <a
            href="#"
            class="ml-auto border-2 border-[#159F00] text-[#159F00] px-8 py-3 rounded-xl font-bold hover:bg-[#107800] hover:text-white transition-all duration-300"
        >
            Health Insights
        </a>

    </nav>

</header>
<main>


<!-- ==========================================================
                            HERO
========================================================== -->

<section
    class="relative min-h-[870px] flex items-center overflow-hidden"
>

    <!-- BACKGROUND IMAGE -->

    <div
        class="absolute inset-0 z-0"
    >

        <img
            class="w-full h-full object-cover"
            src="../image.png"
            alt="Hospital"
        >

        <div
            class="absolute inset-0 bg-gradient-to-r from-surface/40 via-surface/10 to-transparent"
        ></div>

    </div>

    <!-- HERO CONTENT -->

    <div
        class="relative z-10 w-full max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop"
    >

        <div
            class="max-w-2xl space-y-8"
        >

            <!-- BADGE -->

            <div
                class="inline-flex items-center gap-2 px-4 py-2 bg-secondary-container/30 border border-secondary/20 rounded-full text-secondary font-label-sm"
            >

                <span
                    class="material-symbols-outlined text-[16px]"
                >
                    eco
                </span>

                A safe healthcare place for every generation

            </div>

            <!-- TITLE -->

            <h1
                class="text-display-lg font-display-lg text-primary tracking-tight"
            >

                Health Hub -

                <br>

                <span class="text-on-surface">
                    Caring For Every Life
                </span>

            </h1>

            <!-- DESCRIPTION -->

            <p
                class="text-body-lg font-body-lg text-on-surface-variant max-w-lg"
            >

                Advanced healthcare with compassion, comfort, and trust.
                Experience a new standard of medical excellence designed
                around your well-being.

            </p>

        </div>

    </div>

</section>



<!-- ==========================================================
                    HOSPITALS ACROSS INDIA
========================================================== -->

<section
    class="py-16 px-margin-mobile md:px-margin-desktop w-full"
>

    <!-- SECTION HEADING -->

    <header
        class="mb-12 border-l-4 border-primary pl-6"
    >

        <h1
            class="text-headline-lg font-headline-lg text-primary mb-2"
        >
            Hospitals across India
        </h1>

        <p
            class="text-body-lg text-on-surface-variant max-w-2xl"
        >
            Explore trusted hospitals and healthcare centers
            across India with 24/7 medical support.
        </p>

    </header>

    <!-- ======================================================
                        FIND A DOCTOR
    ======================================================= -->

    <a
        href="./specialists.php"
        class="bg-[#006878] text-white border border-[#006878]/20 px-[50px] py-4 rounded-full text-label-md font-bold hover:bg-[#00889b] hover:text-white transition-all shadow-medical transform hover:-translate-y-1 w-fit mr-auto text-center block my-6"
    >
        Find a Doctor
    </a>

    <!-- ======================================================
                            SEARCH
    ======================================================= -->

    <section
        class="mb-10 bg-white p-6 rounded-2xl shadow-sm border border-outline-variant/30 flex flex-col md:flex-row gap-4 items-center"
    >

        <div
            class="relative flex-grow w-full"
        >

            <span
                class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline"
            >
                search
            </span>

            <input
                class="w-full pl-12 pr-4 py-3 bg-surface-container-low border-none rounded-xl focus:ring-2 focus:ring-primary placeholder:text-outline text-body-md transition-all"
                placeholder="Hospital Name, Location, Speciality, Services, Doctor's Name..."
                type="text"
            >

        </div>

        <button
            class="bg-primary-container text-on-primary-container px-6 py-3 rounded-xl font-label-md flex items-center gap-2 hover:opacity-90 transition-all"
            type="button"
        >

            <span
                class="material-symbols-outlined text-[20px]"
            >
                filter_list
            </span>

            Search

        </button>

    </section>

    <!-- ======================================================
                        HOSPITAL CAROUSEL
    ======================================================= -->

    <div
        class="flex gap-gutter"
    >

        <div
            class="flex-grow relative carousel-wrapper"
        >

            <!-- CAROUSEL -->

            <div
                id="hospitalSlider"
                class="auto-scroll"
            >

                <?php foreach ($carouselHospitals as $hospital): ?>

                    <!-- HOSPITAL CARD -->

                    <a
                        href="./home.php?id=<?= urlencode($hospital["id"]) ?>"
                        class="hospital-card-link"
                    >

                        <article
                            class="hospital-card min-w-0 bg-white rounded-2xl overflow-hidden border border-outline-variant/30 shadow-sm transition-all duration-300 flex flex-col h-auto min-h-full"
                        >

                            <!-- IMAGE -->

                            <div
                                class="relative h-48 w-full bg-surface-dim flex-shrink-0"
                            >

                                <img
                                    src="<?= htmlspecialchars($hospital["image"] ?? "../best-hospital-in-bangalore.jpg", ENT_QUOTES, "UTF-8") ?>"
                                    alt="<?= htmlspecialchars($hospital["image_alt"] ?? $hospital["name"], ENT_QUOTES, "UTF-8") ?>"
                                    class="w-full h-full object-cover"
                                    loading="lazy"
                                    onerror="this.onerror=null; this.src='../best-hospital-in-bangalore.jpg';"
                                >

                            </div>

                            <!-- CARD CONTENT -->
                            <div class="p-5 pb-6 flex-grow flex flex-col min-w-0">

                                <!-- TYPE, SELECTED FACILITIES & 24H STATUS -->
                                <div class="mb-3 flex items-start justify-between gap-3 flex-shrink-0">

                                    <!-- Left: Short Name + Selected Facilities, Title & Location -->
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-1.5 min-w-0">
                                            <span
                                                class="text-label-sm font-label-sm text-secondary uppercase tracking-widest truncate"
                                            >
                                                <?= htmlspecialchars($hospital["type"]) ?>
                                            </span>

                                            <?php if (!empty($hospital["facilities"])): ?>
                                                <?php foreach ($hospital["facilities"] as $facilityBadge): ?>
                                                    <span
                                                        class="px-2 py-0.5 bg-surface-container text-primary rounded-md text-[11px] font-semibold flex-shrink-0"
                                                    >
                                                        <?= htmlspecialchars($facilityBadge, ENT_QUOTES, "UTF-8") ?>
                                                    </span>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </div>

                                        <h3
                                            class="text-headline-md font-headline-md text-on-surface mt-1 leading-tight line-clamp-2"
                                        >
                                            <?= htmlspecialchars($hospital["name"]) ?>
                                        </h3>

                                        <div
                                            class="flex items-start gap-1 text-on-surface-variant text-label-md mt-1.5"
                                        >
                                            <span
                                                class="material-symbols-outlined text-[16px] mt-0.5 flex-shrink-0"
                                            >
                                                location_on
                                            </span>
                                            <span class="line-clamp-2"><?= htmlspecialchars($hospital["location"]) ?></span>
                                        </div>
                                    </div>

                                    <!-- Right: 24H Status Indicator -->
                                    <div class="flex flex-col items-center flex-shrink-0 pt-0.5">
                                        <?php if (!empty($hospital["is_open_24_hours"])): ?>
                                            <span class="w-6 h-6 rounded-md bg-emerald-50 border border-emerald-200 flex items-center justify-center shadow-xs">
                                                <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                                            </span>
                                            <span class="text-[13px] font-bold text-emerald-700 mt-1 tracking-tight">
                                                24 H
                                            </span>
                                        <?php else: ?>
                                            <span class="w-6 h-6 rounded-md bg-rose-50 border border-rose-200 flex items-center justify-center shadow-xs">
                                                <span class="w-3 h-3 rounded-full bg-rose-500"></span>
                                            </span>
                                            <span class="text-[13px] font-bold text-rose-700 mt-1 tracking-tight">
                                                24 H
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                </div>

                                <!-- SCROLLABLE BLUE & GREEN TAGS CONTAINER -->
                                <div
                                    class="max-h-24 overflow-y-auto thin-tag-scroll pr-3 mb-4 space-y-1.5 min-w-0"
                                    onmousedown="event.stopPropagation();"
                                >

                                    <!-- DISTINCT MEDICAL SYSTEM TAGS (BLUE) -->
                                    <?php if (!empty($hospital["medical_systems"])): ?>
                                        <div class="flex flex-wrap gap-1.5">
                                            <?php foreach ($hospital["medical_systems"] as $system): ?>
                                                <span
                                                    title="<?= htmlspecialchars($system, ENT_QUOTES, "UTF-8") ?>"
                                                    class="max-w-full truncate rounded-full bg-blue-50 border border-blue-100 px-2.5 py-1 text-[11px] font-semibold text-blue-700"
                                                >
                                                    <?= htmlspecialchars($system, ENT_QUOTES, "UTF-8") ?>
                                                </span>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>

                                    <!-- HOSPITAL & CLINIC CATEGORY TAGS (GREEN) -->
                                    <?php if (!empty($hospital["medical_firm_categories"])): ?>
                                        <?php
                                            $firmTypeChips = [];
                                            $allCategoryTags = [];
                                            foreach ($hospital["medical_firm_categories"] as $categoryStr) {
                                                $parts = explode(" - ", (string)$categoryStr, 2);
                                                $prefix = trim($parts[0]);
                                                if ($prefix !== "" && !in_array($prefix, $firmTypeChips, true)) {
                                                    $firmTypeChips[] = $prefix;
                                                }
                                                if (count($parts) === 2) {
                                                    $items = array_filter(array_map("trim", explode(",", $parts[1])));
                                                    foreach ($items as $item) {
                                                        $allCategoryTags[] = $prefix . ": " . $item;
                                                    }
                                                } else {
                                                    $allCategoryTags[] = trim($categoryStr);
                                                }
                                            }
                                        ?>
                                        <div class="flex flex-wrap gap-1.5">
                                            <?php foreach ($firmTypeChips as $chip): ?>
                                                <span
                                                    title="<?= htmlspecialchars($chip, ENT_QUOTES, "UTF-8") ?>"
                                                    class="max-w-full truncate rounded-full bg-emerald-50 border border-emerald-200/80 px-2.5 py-1 text-[11px] font-semibold text-emerald-700"
                                                >
                                                    <?= htmlspecialchars($chip, ENT_QUOTES, "UTF-8") ?>
                                                </span>
                                            <?php endforeach; ?>

                                            <?php foreach ($allCategoryTags as $tag): ?>
                                                <span
                                                    title="<?= htmlspecialchars($tag, ENT_QUOTES, "UTF-8") ?>"
                                                    class="max-w-full truncate rounded-lg bg-emerald-50 border border-emerald-200/80 px-2.5 py-1 text-[11px] font-semibold text-emerald-800"
                                                >
                                                    <?= htmlspecialchars($tag, ENT_QUOTES, "UTF-8") ?>
                                                </span>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>

                                </div>

                                <!-- DETAILS BUTTON (PINNED AT BOTTOM) -->
                                <span
                                    class="w-full py-2.5 rounded-xl border border-primary text-primary font-label-md text-center block mt-auto flex-shrink-0"
                                >
                                    Details
                                </span>

                            </div>

                        </article>

                    </a>

                <?php endforeach; ?>

            </div>

            <!-- ==================================================
                            PREVIOUS BUTTON
            =================================================== -->

            <button
                class="hospital-arrow hospital-arrow-left"
                id="prevBtn"
                type="button"
                aria-label="Previous hospitals"
            >

                <span
                    class="material-symbols-outlined"
                >
                    arrow_back_ios_new
                </span>

            </button>

            <!-- ==================================================
                            NEXT BUTTON
            =================================================== -->

            <button
                class="hospital-arrow hospital-arrow-right"
                id="nextBtn"
                type="button"
                aria-label="Next hospitals"
            >

                <span
                    class="material-symbols-outlined"
                >
                    arrow_forward_ios
                </span>

            </button>

        </div>

    </div>

</section>

</main>



<!-- ==========================================================
                            FOOTER
========================================================== -->

<footer
    class="w-full rounded-t-xl bg-surface-container-highest border-t border-outline-variant"
>

    <div
        class="grid grid-cols-1 md:grid-cols-4 gap-gutter px-margin-desktop py-12 w-full max-w-container-max mx-auto"
    >

        <!-- BRAND -->

        <div
            class="space-y-4"
        >

            <span
                class="text-headline-md font-headline-md font-black text-on-surface"
            >
                Health Hub
            </span>

            <p
                class="text-body-md text-on-surface-variant"
            >
                Providing accessible healthcare discovery
                across India. Your health, our priority.
            </p>

        </div>

        <!-- QUICK LINKS -->

        <div>

            <h4
                class="text-label-md font-bold text-on-surface mb-6"
            >
                Quick Links
            </h4>

            <ul class="space-y-3">

                <li>

                    <a
                        href="./specialists.php"
                        class="text-label-sm text-on-surface-variant hover:text-primary transition-all"
                    >
                        Find a Doctor
                    </a>

                </li>

                <li>

                    <a
                        href="health-insights/index.php"
                        class="text-label-sm text-on-surface-variant hover:text-primary transition-all"
                    >
                        Health Insights
                    </a>

                </li>

            </ul>

        </div>

        <!-- SUPPORT -->

        <div>

            <h4
                class="text-label-md font-bold text-on-surface mb-6"
            >
                Support
            </h4>

            <ul class="space-y-3">

                <li>
                    <a
                        href="#"
                        class="text-label-sm text-on-surface-variant hover:text-primary transition-all"
                    >
                        Contact Support
                    </a>
                </li>

                <li>
                    <a
                        href="#"
                        class="text-label-sm text-on-surface-variant hover:text-primary transition-all"
                    >
                        Privacy Policy
                    </a>
                </li>

                <li>
                    <a
                        href="#"
                        class="text-label-sm text-on-surface-variant hover:text-primary transition-all"
                    >
                        Terms of Service
                    </a>
                </li>

            </ul>

        </div>

        <!-- NEWSLETTER -->

        <div>

            <h4
                class="text-label-md font-bold text-on-surface mb-6"
            >
                Newsletter
            </h4>

            <p
                class="text-label-sm text-on-surface-variant mb-4"
            >
                Stay updated with latest health news.
            </p>

            <div
                class="flex gap-2"
            >

                <input
                    class="bg-surface border border-outline-variant rounded-lg px-3 py-2 text-label-sm w-full"
                    placeholder="Email address"
                    type="email"
                >

                <button
                    class="bg-primary text-on-primary px-4 py-2 rounded-lg text-label-sm font-bold"
                    type="button"
                >
                    Join
                </button>

            </div>

        </div>

    </div>

    <!-- COPYRIGHT -->

    <div
        class="px-margin-desktop py-6 border-t border-outline-variant/30"
    >

        <span
            class="text-label-sm text-on-surface-variant"
        >
            © 2024 Health Hub Medical Systems.
            All rights reserved.
        </span>

    </div>

</footer>



<!-- ==========================================================
                        JAVASCRIPT
========================================================== -->

<script
    src="../js/index.js?v=6"
></script>


</body>

</html>