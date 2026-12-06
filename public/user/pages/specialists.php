<?php
/**
 * Specialists Page - Health Hub
 */

// 1. Safe Database Connection Loading
$dbPaths = [
    __DIR__ . '/../db.php',
    __DIR__ . '/../../db.php',
    __DIR__ . '/../../../db.php'
];

foreach ($dbPaths as$path) {
    if (file_exists($path)) {
        require_once $path;
        break;
    }
}

if (!isset($con) && isset($conn)) {
    $con =$conn;
}

// 2. Resolve Active Registration Number (Supports ?reg= and ?id=)
$registrationNumber = trim((string)($_GET['reg'] ?? ''));
$hospitalId = trim((string)($_GET['id'] ?? ''));

if ($registrationNumber === '' &&$hospitalId !== '' && isset($con) &&$con instanceof mysqli) {
    $hStmt = mysqli_prepare($con, "SELECT registration_number FROM medical_firm_registrations WHERE id = ? OR registration_number = ? LIMIT 1");
    if ($hStmt) {
        mysqli_stmt_bind_param($hStmt, "ss", $hospitalId,$hospitalId);
        mysqli_stmt_execute($hStmt);
        mysqli_stmt_bind_result($hStmt,$resolvedReg);
        if (mysqli_stmt_fetch($hStmt)) {
            $registrationNumber = trim((string)$resolvedReg);
        }
        mysqli_stmt_close($hStmt);
    }
}

// 3. Connect to multidigibooks to fetch profession photos, short names, and specialist roles
$multiCon = @mysqli_connect(
    'localhost',
    'u117643329_multidigibooks',
    'Multi#@123!',
    'u117643329_multidigibooks'
);
if ($multiCon) {
    mysqli_set_charset($multiCon, 'utf8mb4');
}

$profStmt = null;
if ($multiCon) {
    $profStmt = mysqli_prepare($multiCon,
        "SELECT up.profession_photo, up.professions
         FROM user_register ur
         INNER JOIN user_professions up ON up.user_id = ur.user_id2
         WHERE ur.choice_id = ?
         ORDER BY up.id DESC"
    );
}

// 4. Dynamic Doctor Data Fetch via Superadmin API
$doctors = [];
$invalidSpecValues  = ['', '-', '–', '—', 'none', 'null', 'n/a', 'specialist'];$invalidShortValues = ['', '-', '–', '—', 'none', 'null', 'n/a'];

if ($registrationNumber !== '') {
    $apiUrl = 'https://superadmin.livtara.in/master/health-hub-admin/api/doctors/list.php?registration_number=' . urlencode($registrationNumber);

    if (function_exists('curl_init')) {
        $curl = curl_init($apiUrl);
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_HTTPHEADER     => [
                'Accept: application/json'
            ]
        ]);

        $response   = curl_exec($curl);
        $httpStatus = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if ($response !== false &&$httpStatus === 200) {
            $result = json_decode($response, true);
            if (is_array($result) && ($result['success'] ?? false) === true && is_array($result['data'] ?? null)) {
                foreach ($result['data'] as$doc) {
                    $resolvedDocId = trim((string)($doc['doctor_id'] ?? $doc['id'] ?? ''));$docChoiceId   = trim((string)($doc['choice_id'] ?? $doc['doctor_choice_id'] ?? ''));

                    // Fallback: look up choice_id from local doctors table if API didn't include it
                    if ($docChoiceId === '' &&$resolvedDocId !== '' && isset($con) &&$con instanceof mysqli) {
                        $cStmt = mysqli_prepare($con, "SELECT choice_id FROM doctors WHERE id = ? LIMIT 1");
                        if ($cStmt) {
                            mysqli_stmt_bind_param($cStmt, "s", $resolvedDocId);
                            if (mysqli_stmt_execute($cStmt)) {
                                mysqli_stmt_bind_result($cStmt,$dbChoiceId);
                                if (mysqli_stmt_fetch($cStmt)) {
                                    $docChoiceId = trim((string)$dbChoiceId);
                                }
                            }
                            mysqli_stmt_close($cStmt);
                        }
                    }

                    // 1st priority: profession_photo, short_name set, and specialist from user_professions via choice_id
                    $photo = '';
                    $specialistsList = [];$shortNamesSet   = []; // Keyed by lowercase token so duplicates like "Dr." only appear once

                    if ($profStmt &&$docChoiceId !== '') {
                        mysqli_stmt_bind_param($profStmt, 's',$docChoiceId);
                        if (mysqli_stmt_execute($profStmt)) {
                            $profResult = mysqli_stmt_get_result($profStmt);
                            while ($profResult && ($profRow = mysqli_fetch_assoc($profResult))) {
                                if ($photo === '' && !empty($profRow['profession_photo'])) {
                                    $photo = '../../' . ltrim($profRow['profession_photo'], '/');
                                }

                                if (!empty($profRow['professions'])) {
                                    $profList = json_decode((string)$profRow['professions'], true);
                                    if (is_array($profList)) {
                                        foreach ($profList as$item) {
                                            // Collect unique short_name prefixes (e.g., "Dr., Ar." -> "Dr.", "Ar.")
                                            $rawShort = trim((string)($item['short_name'] ?? ''));
                                            if ($rawShort !== '') {
                                                foreach (explode(',', $rawShort) as$part) {
                                                    $cleanShort = trim($part);
                                                    $lowerKey   = mb_strtolower($cleanShort, 'UTF-8');
                                                    if (
                                                        !in_array($lowerKey,$invalidShortValues, true) &&
                                                        !isset($shortNamesSet[$lowerKey])
                                                    ) {
                                                        $shortNamesSet[$lowerKey] =$cleanShort;
                                                    }
                                                }
                                            }

                                            // Collect unique specialists
                                            $specVal = trim((string)($item['specialist'] ?? ''));
                                            if (
                                                !in_array(strtolower($specVal),$invalidSpecValues, true) &&
                                                !in_array($specVal,$specialistsList, true)
                                            ) {
                                                $specialistsList[] =$specVal;
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }

                    $shortNamePrefix = !empty($shortNamesSet) ? implode(' ', array_values($shortNamesSet)) : '';$specialty       = !empty($specialistsList) ? implode('  ●  ', $specialistsList) : '';

                    // 2nd priority: API profile_photo / photo fallback
                    if ($photo === '') {$apiPhoto = trim((string)($doc['profile_photo'] ?? $doc['photo'] ?? ''));
                        if ($apiPhoto !== '') {
                            $photo = preg_match('~^https?://~i',$apiPhoto)
                                ? $apiPhoto
                                : 'https://superadmin.livtara.in/master/health-hub-admin/' . ltrim($apiPhoto, '/');
                        }
                    }

                    // Fallback for specialty from API only if valid (leave empty so JS hides the box if none)
                    if ($specialty === '') {$apiSpec = trim((string)($doc['specialization'] ?? $doc['department'] ?? ''));
                        if (!in_array(strtolower($apiSpec),$invalidSpecValues, true)) {
                            $specialty =$apiSpec;
                        }
                    }

                    $doctors[] = [
                        'id'            => $resolvedDocId,
                        'short_name'    => $shortNamePrefix,
                        'name'          => trim((string)($doc['doctor_name'] ?? $doc['name'] ?? 'Doctor')),
                        'specialty'     => $specialty,
                        'qualification' => trim((string)($doc['qualification'] ?? '')),
                        'experience'    => '',
                        'image'         => $photo,
                        'reg'           => $registrationNumber
                    ];
                }
            }
        }
    }
}

if ($profStmt) {
    mysqli_stmt_close($profStmt);
}
if ($multiCon instanceof mysqli) {
    mysqli_close($multiCon);
}
?>
<!doctype html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctors - Health Hub</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#003d9b",
                        "primary-container": "#0052cc",
                        background: "#f8f9ff",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-low": "#eff4ff",
                        "surface-container": "#e5eeff",
                        "surface-container-highest": "#d3e4fe",
                        "on-surface": "#0b1c30",
                        "on-surface-variant": "#434654",
                        outline: "#737685",
                        "outline-variant": "#c3c6d6",
                        "secondary-fixed": "#adecff",
                        "on-secondary-fixed": "#001f26"
                    },
                    fontFamily: {
                        inter: ["Inter", "sans-serif"]
                    }
                }
            }
        };
    </script>
    <link rel="stylesheet" href="../css/specialists.css">
    <style>
        /* Horizontal header row: photo on left, short name + doctor name beside it */
        .doctor-header-flex {
            display: flex;
            align-items: center;
            gap: 20px;
            width: 100%;
            margin-bottom: 14px;
        }

        .doctor-header-flex .doctor-image-wrapper {
            width: 88px;
            height: 88px;
            min-width: 88px;
            padding: 0;
            margin: 0;
            border-radius: 16px;
            overflow: hidden;
            flex-shrink: 0;
        }

        .doctor-header-flex .doctor-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            padding: 0;
            margin: 0;
            border-radius: 16px;
        }

        .doctor-header-text {
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-width: 0;
            flex: 1;
        }

        /* Short name prefix above doctor name in light blue */
        .doctor-short-name {
            display: block;
            font-size: 16px;
            font-weight: 700;
            color: #0ea5e9 !important;
            line-height: 1.3;
            margin-bottom: 4px;
        }

        /* Doctor name in light blue */
        .doctor-name {
            color: #0ea5e9 !important;
            font-size: 24px !important;
            font-weight: 800 !important;
            line-height: 1.2 !important;
            margin: 0 !important;
        }

        /* Allow specialty badge to wrap onto multiple lines with dark blue background & white text */
        .doctor-top-row {
            width: 100%;
            max-width: 100%;
            flex-wrap: wrap;
        }

        .doctor-specialty {
            display: block !important;
            width: 100%;
            background-color: #0052cc !important;
            color: #ffffff !important;
            white-space: normal !important;
            word-break: break-word;
            overflow-wrap: anywhere;
            line-height: 1.55 !important;
            padding: 12px 18px !important;
            border-radius: 14px !important;
            max-width: 100%;
            box-sizing: border-box;
        }

        .doctor-specialty-heading {
            display: block;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #ffffff;
            margin-bottom: 4px;
        }

        .doctor-specialty-list {
            display: block;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            color: #ffffff;
        }

        /* Hide the clock and availability text in the card footer */
        .doctor-availability,
        .availability-badge,
        .doctor-footer .availability {
            display: none !important;
        }
    </style>
</head>
<body class="bg-background text-on-surface">

<header class="bg-white shadow-sm sticky top-0 z-50">
    <nav class="relative flex items-center justify-between px-4 md:px-10 h-20 max-w-7xl mx-auto">
        <a href="home.php<?= $registrationNumber !== '' ? '?reg=' . urlencode($registrationNumber) : '' ?>" class="flex items-center gap-2 text-primary text-2xl md:text-3xl font-bold">
            <span>Health Hub</span>
        </a>

        <div class="hidden md:flex gap-10 absolute left-1/2 -translate-x-1/2">
            <a href="home.php<?= $registrationNumber !== '' ? '?reg=' . urlencode($registrationNumber) : '' ?>" class="text-gray-700 hover:text-primary font-medium">Home</a>
            <a href="specialists.php<?= $registrationNumber !== '' ? '?reg=' . urlencode($registrationNumber) : '' ?>" class="text-primary font-bold border-b-2 border-primary pb-1">Find A Doctor</a>
        </div>
    </nav>
</header>

<main class="max-w-7xl mx-auto px-4 md:px-10 py-10">
    <header class="mb-10">
        <h1 class="text-4xl md:text-5xl font-bold text-blue-900 mb-2">Our Specialists</h1>
        <p class="text-lg text-gray-600 max-w-2xl">
            Connect with our world-class medical professionals. Expert care across medical specialties focused on your long-term health and wellbeing.
        </p>
    </header>

    <div id="specialists-section" class="carousel-active">
        <section>
            <!-- Filter Bar -->
            <div class="flex justify-between items-center bg-[#eff4ff] p-4 rounded-xl mb-5 flex-wrap gap-4">
                <div class="flex items-center gap-3 flex-wrap">
                    <select id="specialty-filter" class="bg-white border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-primary focus:border-primary">
                        <option value="all">All Specialities</option>
                        <option value="Cardiology">Cardiology</option>
                        <option value="Neurology">Neurology</option>
                        <option value="Pediatrics">Pediatrics</option>
                        <option value="Orthopedics">Orthopedics</option>
                        <option value="General Physician">General Physician</option>
                    </select>
                </div>

                <span id="doctor-count" class="text-sm text-gray-600 font-semibold">
                    Showing <?= count($doctors) ?> Specialists
                </span>
            </div>

            <!-- Carousel Display -->
            <div id="carousel-container" class="carousel-container relative">
                <div id="carousel-track" class="carousel-track"></div>

                <div class="carousel-arrow-container">
                    <button id="carousel-prev" type="button" class="carousel-arrow" aria-label="Previous doctor">
                        <span class="material-symbols-outlined">arrow_back_ios_new</span>
                    </button>
                    <button id="carousel-next" type="button" class="carousel-arrow" aria-label="Next doctor">
                        <span class="material-symbols-outlined">arrow_forward_ios</span>
                    </button>
                </div>
            </div>

            <!-- Grid Display -->
            <div id="grid-container" class="grid-container grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"></div>

            <!-- Empty State Fallback -->
            <div id="no-results" class="<?= empty($doctors) ? '' : 'hidden' ?> text-center py-16">
                <span class="material-symbols-outlined text-5xl text-gray-400">search_off</span>
                <h2 class="text-xl font-bold mt-4 text-gray-700">No specialists found</h2>
                <p class="text-gray-500 mt-2">Try adjusting your filters or check back later.</p>
            </div>
        </section>
    </div>
</main>

<script>
    window.doctorData = <?= json_encode($doctors, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
    window.registrationNumber = <?= json_encode($registrationNumber, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
</script>
<script src="../js/specialists.js?v=14"></script>
</body>
</html>