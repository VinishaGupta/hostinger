<?php
/*
|--------------------------------------------------------------------------
| SERVICES - HEALTH HUB USER MODULE
|--------------------------------------------------------------------------
| Dynamic Database Data Fetch from:
| - medical_firm_registrations (hospital identity & details)
| - hospital_language (multilingual hospital names)
| - hospital_services (selected_services JSON array per hospital)
|--------------------------------------------------------------------------
*/

ini_set('display_errors', '0');
error_reporting(E_ALL);

require_once __DIR__ . '/../db.php';

/* ==========================================================
1. RESOLVE ACTIVE HOSPITAL
========================================================== */

$hospital_id = $_GET['id'] ?? null;
$reg_number  = $_GET['reg'] ?? null;
$hospitalData = null;

if (!empty($hospital_id) && isset($con)) {
    $stmt = mysqli_prepare(
        $con,
        "SELECT *
         FROM `medical_firm_registrations`
         WHERE `id` = ?
         LIMIT 1"
    );

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $hospital_id);
        mysqli_stmt_execute($stmt);

        $res = mysqli_stmt_get_result($stmt);

        if ($res && mysqli_num_rows($res) > 0) {
            $hospitalData = mysqli_fetch_assoc($res);
        }

        mysqli_stmt_close($stmt);
    }
}

if (!$hospitalData && !empty($reg_number) && isset($con)) {
    $stmt = mysqli_prepare(
        $con,
        "SELECT *
         FROM `medical_firm_registrations`
         WHERE TRIM(`registration_number`) = TRIM(?)
         LIMIT 1"
    );

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $reg_number);
        mysqli_stmt_execute($stmt);

        $res = mysqli_stmt_get_result($stmt);

        if ($res && mysqli_num_rows($res) > 0) {
            $hospitalData = mysqli_fetch_assoc($res);
        }

        mysqli_stmt_close($stmt);
    }
}

/* Fallback to the first registered hospital if no match is found. */
if (!$hospitalData && isset($con)) {
    $fallbackRes = mysqli_query(
        $con,
        "SELECT *
         FROM `medical_firm_registrations`
         ORDER BY `id` ASC
         LIMIT 1"
    );

    if ($fallbackRes && mysqli_num_rows($fallbackRes) > 0) {
        $hospitalData = mysqli_fetch_assoc($fallbackRes);
    }
}

/* ==========================================================
2. HOSPITAL DETAILS & LOGO PATH RESOLUTION
========================================================== */

$fullFirmName = trim(
    $hospitalData['firm_name'] ?? 'City Care Hospital'
);

$hospitalShortName = trim(
    $hospitalData['firm_short_name'] ?? 'Hospital'
);

$hospitalLocation = trim(
    ($hospitalData['district'] ?? 'Nagpur') . ', ' .
    ($hospitalData['state'] ?? 'Maharashtra'),
    ', '
);

$registrationNumber = trim(
    $hospitalData['registration_number'] ?? ''
);

$rawLogoPath = trim($hospitalData['firm_logo_path'] ?? '');
$hospitalLogo = null;

if (!empty($rawLogoPath)) {
    if (preg_match('#^https?://#i', $rawLogoPath)) {
        $hospitalLogo = $rawLogoPath;
    } else {
        $cleanedPath = ltrim($rawLogoPath, '/');

        if (file_exists(__DIR__ . '/../../superadmin/master/health-hub-admin/' . $cleanedPath)) {
            $hospitalLogo = '../../superadmin/master/health-hub-admin/' . $cleanedPath;
        } elseif (file_exists(__DIR__ . '/../../' . $cleanedPath)) {
            $hospitalLogo = '../../' . $cleanedPath;
        } elseif (file_exists(__DIR__ . '/../' . $cleanedPath)) {
            $hospitalLogo = '../' . $cleanedPath;
        } else {
            $hospitalLogo = '../../superadmin/master/health-hub-admin/' . $cleanedPath;
        }
    }
}

$logoFallbackText = !empty($hospitalShortName)
    ? substr($hospitalShortName, 0, 4)
    : substr($fullFirmName, 0, 4);

/* ==========================================================
3. FETCH DYNAMIC HOSPITAL NAMES
      FROM hospital_language
========================================================== */

$hospitalNames = [];

if (isset($con)) {

    $langQuery = "
        SELECT
            `english_name`,
            `hindi_name`,
            `regional_name`
        FROM `hospital_language`
        WHERE
            (
                ? <> ''
                AND TRIM(`registration_number`) = TRIM(?)
            )
            OR
            (
                ? <> ''
                AND LOWER(TRIM(`english_name`)) =
                    LOWER(TRIM(?))
            )
        ORDER BY
            CASE
                WHEN
                    ? <> ''
                    AND TRIM(`registration_number`) = TRIM(?)
                THEN 0
                ELSE 1
            END,
            `id` DESC
        LIMIT 1
    ";

    $langStmt = mysqli_prepare($con, $langQuery);

    if ($langStmt) {
        mysqli_stmt_bind_param(
            $langStmt,
            "ssssss",
            $registrationNumber,
            $registrationNumber,
            $fullFirmName,
            $fullFirmName,
            $registrationNumber,
            $registrationNumber
        );

        if (mysqli_stmt_execute($langStmt)) {
            $langRes = mysqli_stmt_get_result($langStmt);

            if ($langRes && $langRow = mysqli_fetch_assoc($langRes)) {

                $candidates = [
                    $langRow['english_name'] ?? '',
                    $langRow['hindi_name'] ?? '',
                    $langRow['regional_name'] ?? ''
                ];

                foreach ($candidates as $candidate) {
                    $name = trim((string)$candidate);

                    // Ignore empty fields.
                    if ($name === '') {
                        continue;
                    }

                    // Ignore duplicate names.
                    if (!in_array($name, $hospitalNames, true)) {
                        $hospitalNames[] = $name;
                    }
                }
            }
        }

        mysqli_stmt_close($langStmt);
    }
}

/* Fallback if no usable language names were found. */
if (empty($hospitalNames)) {
    $hospitalNames[] = $fullFirmName;
}

/* Display the first available name initially. */
$hospitalName = $hospitalNames[0];

/* ==========================================================
4. FETCH SELECTED SERVICES
      FROM hospital_services
========================================================== */

$savedServicesRaw = [];

if ($registrationNumber !== '' && isset($con)) {
    $svcStmt = mysqli_prepare(
        $con,
        "SELECT `selected_services`
         FROM `hospital_services`
         WHERE TRIM(`registration_number`) = TRIM(?)
         LIMIT 1"
    );

    if ($svcStmt) {
        mysqli_stmt_bind_param(
            $svcStmt,
            "s",
            $registrationNumber
        );

        mysqli_stmt_execute($svcStmt);
        mysqli_stmt_bind_result($svcStmt, $jsonRaw);

        if (mysqli_stmt_fetch($svcStmt) && !empty($jsonRaw)) {
            $decoded = json_decode($jsonRaw, true);

            if (is_array($decoded)) {
                $savedServicesRaw = $decoded;
            }
        }

        mysqli_stmt_close($svcStmt);
    }
}

/* ==========================================================
5. FETCH MASTER SERVICE CATALOG
========================================================== */

$serviceMasterLookup = [];

$masterApiUrl =
    'https://livtara.in/multiadmin/Hospital-Admin_Backend/api/services/get.php';

$response = false;

if (function_exists('curl_init')) {
    $ch = curl_init($masterApiUrl);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_FOLLOWLOCATION => true
    ]);

    $response = curl_exec($ch);
    curl_close($ch);
}

if ($response !== false) {
    $result = json_decode($response, true);

    if (
        is_array($result) &&
        ($result['status'] ?? '') === 'success' &&
        is_array($result['data'] ?? null)
    ) {
        foreach ($result['data'] as $row) {
            $name = trim((string)(
                $row['name'] ?? $row['service_name'] ?? ''
            ));

            if ($name === '') {
                continue;
            }

            $key = strtolower(
                preg_replace('/\s+/', ' ', $name)
            );

            $serviceMasterLookup[$key] = $row;
        }
    }
}

/* ==========================================================
6. BUILD SELECTED SERVICES WITH ORIGINAL IMAGES
========================================================== */

$services = [];

foreach ($savedServicesRaw as $idx => $item) {
    $itemKey = trim((string)$item);

    if ($itemKey === '') {
        continue;
    }

    $key = strtolower(
        preg_replace('/\s+/', ' ', $itemKey)
    );

    $master = $serviceMasterLookup[$key] ?? [];

    $svcName = trim((string)(
        $master['name'] ??
        $master['service_name'] ??
        $itemKey
    ));

    $svcDesc = trim((string)(
        $master['description'] ?? ''
    ));

    // Remove HTML tags and decode stored HTML entities.
    $svcDesc = html_entity_decode(
        strip_tags($svcDesc),
        ENT_QUOTES | ENT_HTML5,
        'UTF-8'
    );

    $img = trim((string)(
        $master['image']
        ?? $master['service_image']
        ?? $master['image_path']
        ?? ''
    ));

    // Build the correct URL for uploaded master images.
    if (
        $img !== '' &&
        !preg_match('~^(https?:)?//~i', $img) &&
        !str_starts_with($img, 'data:')
    ) {
        $img = 'https://livtara.in/multiadmin/Hospital-Admin_Backend/'
             . ltrim(str_replace('\\', '/', $img), '/');
    }

    $services[] = [
        'id' => $master['id'] ?? ($idx + 1),
        'name' => $svcName,
        'description' => $svcDesc,
        'image' => $img
    ];
}
?>
<!DOCTYPE html>
<html class="scroll-smooth" lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($hospitalName) ?> - Services | Health Hub</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <!-- Fonts & Icons -->
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet"
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0"
        rel="stylesheet"
    >

    <!-- Tailwind Configuration -->
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#003d9b",
                        "primary-container": "#0052cc",
                        "on-primary-container": "#c4d2ff",
                        "on-surface": "#0b1c30",
                        "on-surface-variant": "#434654",
                        "secondary-fixed": "#adecff",
                        "on-secondary-fixed": "#001f26",
                        "surface-container-high": "#dce9ff",
                        "surface-container-lowest": "#ffffff",
                        "outline-variant": "#c3c6d6",
                        "background": "#f8f9ff"
                    },
                    spacing: {
                        "margin-desktop": "40px",
                        "margin-mobile": "16px",
                        "container-max": "1280px",
                        "gutter": "24px"
                    },
                    fontFamily: {
                        "body-md": ["Inter"],
                        "body-lg": ["Inter"],
                        "headline-lg": ["Inter"],
                        "headline-md": ["Inter"],
                        "display-lg": ["Inter"],
                        "label-sm": ["Inter"]
                    }
                }
            }
        };
    </script>

    <!-- CSS -->
    <link rel="stylesheet" href="../css/services.css?v=<?= time() ?>">

    <style>
        .hospital-logo-mark {
            width: 120px;
            height: 120px;
            min-width: 120px;
            padding: 0;
            overflow: hidden;
            border: none;
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            color: #003d9b;
            font-weight: 800;
            box-shadow: 0 8px 20px rgba(0, 61, 155, 0.1);
            flex-shrink: 0;
        }

        .hospital-logo-mark img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        @media (max-width: 768px) {
            .hospital-logo-mark {
                width: 80px;
                height: 80px;
                min-width: 80px;
            }
        }
    </style>
</head>

<body class="bg-background text-on-surface font-body-md overflow-x-hidden">

<!-- ==========================================================
                     TOP NAVIGATION
========================================================== -->

<nav class="relative flex justify-between items-center px-margin-mobile md:px-margin-desktop h-20 w-full max-w-container-max mx-auto">

    <!-- LOGO -->
    <a
        href="home.php?id=<?= urlencode((string)($hospitalData['id'] ?? '')) ?>&reg=<?= urlencode($registrationNumber) ?>"
        class="text-2xl font-bold text-primary flex items-center gap-2"
    >
        <span class="material-symbols-outlined text-[#006878]">
            medical_services
        </span>

        <span>Health Hub</span>
    </a>

    <!-- LINKS -->
    <div class="hidden md:flex items-center gap-8 absolute left-1/2 -translate-x-1/2">

        <a
            class="text-on-surface-variant hover:text-primary transition-colors duration-200"
            href="home.php?id=<?= urlencode((string)($hospitalData['id'] ?? '')) ?>&reg=<?= urlencode($registrationNumber) ?>"
        >
            Home
        </a>

        <a
            class="text-on-surface-variant hover:text-primary transition-colors duration-200"
            href="specialists.php"
        >
            Doctors
        </a>

        <a
            class="text-primary font-bold border-b-2 border-primary transition-colors duration-200 py-1"
            href="services.php?id=<?= urlencode((string)($hospitalData['id'] ?? '')) ?>&reg=<?= urlencode($registrationNumber) ?>"
        >
            Services
        </a>

        <a
            class="text-on-surface-variant hover:text-primary transition-colors duration-200"
            href="departments.php?id=<?= urlencode((string)($hospitalData['id'] ?? '')) ?>&reg=<?= urlencode($registrationNumber) ?>"
        >
            Departments
        </a>

    </div>
</nav>

<!-- ==========================================================
                     HOSPITAL HEADER IDENTITY
========================================================== -->

<section class="hospital-identity bg-white border-b border-outline-variant/40 py-6 mb-8">

    <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop flex items-center gap-6">

        <!-- Logo -->
        <div class="hospital-logo-mark">
            <?php if (!empty($hospitalLogo)): ?>
                <img
                    src="<?= htmlspecialchars($hospitalLogo) ?>"
                    alt="<?= htmlspecialchars($hospitalName) ?> Logo"
                    onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.classList.remove('hidden');"
                >
                <span class="hidden text-2xl font-bold text-primary">
                    <?= htmlspecialchars($logoFallbackText) ?>
                </span>
            <?php else: ?>
                <span class="text-2xl font-bold text-primary">
                    <?= htmlspecialchars($logoFallbackText) ?>
                </span>
            <?php endif; ?>
        </div>

        <!-- Hospital Details -->
        <div>

            <p class="text-xs uppercase font-bold text-sky-600 tracking-wider mb-1">
                <?= htmlspecialchars($hospitalShortName) ?>
            </p>

            <h1
                id="hospitalName"
                class="text-3xl font-extrabold text-primary leading-tight"
                style="transition: opacity 0.4s ease;"
            >
                <?= htmlspecialchars($hospitalName) ?>
            </h1>

            <p class="text-sm font-medium text-gray-500 mt-1">
                <?= htmlspecialchars($hospitalLocation) ?>
            </p>

        </div>

    </div>
</section>

<!-- ==========================================================
                            MAIN
========================================================== -->

<main class="pt-8 pb-20 relative">

    <!-- HERO SECTION -->
    <section class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop mb-20 relative">

        <div class="flex flex-col md:flex-row items-center gap-12">

            <!-- HERO TEXT -->
            <div class="flex-1 space-y-6">

                <span class="bg-secondary-fixed text-on-secondary-fixed px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider inline-block">
                    Advanced Medical Facility
                </span>

                <h1 class="text-4xl md:text-5xl font-extrabold text-on-surface leading-tight">
                    Patient-Centered <br>
                    <span class="text-primary">Healthcare Solutions</span>
                </h1>

                <p class="text-base md:text-lg text-on-surface-variant max-w-xl leading-relaxed">
                    Health Hub provides comprehensive medical care through our state-of-the-art facilities and a team of globally recognized clinical specialists.
                </p>

            </div>

            <!-- HERO IMAGE & 500+ FLOATING BADGE -->
            <div class="flex-1 relative">

                <div class="rounded-3xl overflow-hidden shadow-2xl aspect-[4/3]">

                    <img
                        class="w-full h-full object-cover"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuDfjVeu9oi-JVGSMEW1JUiba_nXphU_cJPcHFx922m3IstaRuKpUTPB-66uXqpF1hF4V3deR8uu05l9JKP3okYKsWniDndpjUwx0N0Zev8HHwGWNEL2iud6mYoF5w4aw5p7JPz0UklOM5KLZb5dah2wxC8NVzuYWFccHAIcRh1FZ8VUynH7bg9FIH3Ll-vytqCXEjSNYFN14R6v9HwyqPEyMCX69wX0Gol0WV578IWpH7WqoIzGNghZ7wbiEzFmSaCuSjbpI4LLjJ8"
                        alt="Modern Hospital Lobby"
                    >

                </div>

                <!-- FLOATING STAT CARD -->
                <div class="absolute -bottom-6 -left-6 bg-white/90 backdrop-blur-md p-5 rounded-2xl shadow-xl border border-white/60">

                    <div class="flex items-center gap-4">

                        <div class="w-12 h-12 bg-primary-container rounded-full flex items-center justify-center">
                            <span class="material-symbols-outlined text-white text-2xl">
                                groups
                            </span>
                        </div>

                        <div>
                            <div class="text-2xl font-bold text-primary">500+</div>
                            <div class="text-xs font-semibold text-on-surface-variant">
                                Specialist Doctors
                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </div>
    </section>

    <!-- HEALTHCARE SERVICES SECTION -->
    <section class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop mb-24">

        <!-- SECTION HEADING -->
        <div class="text-center mb-12">

            <h2 class="text-3xl md:text-4xl font-bold text-on-surface mb-2">
                Our Healthcare Services
            </h2>

            <p class="text-base text-on-surface-variant">
                Round-the-clock medical assistance for all your health needs.
            </p>

        </div>

        <!-- SERVICE GRID -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

            <?php if (!empty($services)): ?>

                <?php foreach ($services as $service): ?>

                    <div
                        class="service-card group bg-white rounded-2xl shadow-sm border border-blue-100 hover:shadow-lg hover:border-primary transition-all duration-300 overflow-hidden flex flex-col"
                        data-service-id="<?= htmlspecialchars((string)$service['id']) ?>"
                    >

                        <!-- Original image from Health Hub Admin -->
                        <div class="w-full h-56 bg-gray-100 overflow-hidden">

                            <?php if (!empty($service['image'])): ?>

                                <img
                                    src="<?= htmlspecialchars($service['image']) ?>"
                                    alt="<?= htmlspecialchars($service['name']) ?>"
                                    class="w-full h-full object-cover"
                                    onerror="this.style.display='none'"
                                >

                            <?php endif; ?>

                        </div>

                        <!-- Service details -->
                        <div class="p-5 flex flex-col flex-1">

                            <h3 class="text-xl font-bold text-[#0284c7] mb-3">
                                <?= htmlspecialchars($service['name']) ?>
                            </h3>

                            <p class="text-sm text-on-surface-variant leading-relaxed">
                                <?= htmlspecialchars($service['description']) ?>
                            </p>

                            <div class="pt-4 mt-6 border-t border-gray-100 flex items-center justify-between text-xs font-semibold mt-auto">
                                <span class="text-emerald-600">Active Service</span>
                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="col-span-full py-16 text-center text-gray-500 font-semibold bg-white rounded-2xl border border-gray-200">

                    No active services registered for
                    <?= htmlspecialchars($hospitalName) ?>.

                </div>

            <?php endif; ?>

        </div>

    </section>

</main>

<!-- ==========================================================
                            FOOTER
========================================================== -->

<footer class="bg-surface-container-highest border-t border-outline-variant w-full rounded-t-xl">

    <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-12 flex flex-col md:flex-row justify-between items-center gap-6">

        <div>
            <div class="text-xl font-black text-on-surface">
                Health Hub
            </div>

            <p class="text-sm text-on-surface-variant mt-1">
                Setting the standard in healthcare excellence through innovation and empathy.
            </p>
        </div>

        <div class="text-sm text-on-surface-variant">
            © 2026 Health Hub Medical Systems. All rights reserved.
        </div>

    </div>
</footer>

<!-- DYNAMIC DATA FOR JAVASCRIPT -->
<script>
    window.servicesData = {
        hospitalNames: <?= json_encode(
            $hospitalNames,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        ) ?>
    };

    console.log(
        "Hospital names loaded:",
        window.servicesData.hospitalNames
    );
</script>

<script src="../js/services.js?v=<?= time() ?>"></script>

</body>
</html>