<?php
/*
|--------------------------------------------------------------------------
| AVAILABLE FACILITIES - USER MODULE
|--------------------------------------------------------------------------
| Live Database Data Fetch from:
| - medical_firm_registrations (hospital identity)
| - hospital_facilities (selected_facilities JSON array per hospital)
| No mock data, no emojis.
|--------------------------------------------------------------------------
*/

ini_set('display_errors', 0);
error_reporting(E_ALL);

require_once __DIR__ . '/../db.php';

// 1. Identify active hospital (?id= or ?reg=)
$hospital_id = $_GET['id'] ?? null;
$reg_number  = $_GET['reg'] ?? null;
$hospitalData = null;

if ($hospital_id && isset($con)) {
    $stmt = mysqli_prepare($con, "SELECT * FROM `medical_firm_registrations` WHERE `id` = ? LIMIT 1");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $hospital_id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if ($res && mysqli_num_rows($res) > 0) {
            $hospitalData = mysqli_fetch_assoc($res);
        }
        mysqli_stmt_close($stmt);
    }
} elseif ($reg_number && isset($con)) {
    $stmt = mysqli_prepare($con, "SELECT * FROM `medical_firm_registrations` WHERE `registration_number` = ? LIMIT 1");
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

// Fallback to the first registered hospital if none specified
if (!$hospitalData && isset($con)) {
    $fallbackRes = mysqli_query($con, "SELECT * FROM `medical_firm_registrations` ORDER BY `id` ASC LIMIT 1");
    if ($fallbackRes && mysqli_num_rows($fallbackRes) > 0) {
        $hospitalData = mysqli_fetch_assoc($fallbackRes);
    }
}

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

/* ==========================================================
   RESOLVE LOGO FILE PATH ACCURATELY FOR THE BROWSER
========================================================== */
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
   FETCH DYNAMIC HOSPITAL NAMES
========================================================== */

$hospitalNames = [];

if (isset($con)) {
    $langQuery = "
        SELECT english_name, hindi_name, regional_name
        FROM hospital_language
        WHERE (
            ? <> ''
            AND TRIM(registration_number) = TRIM(?)
        )
        OR (
            ? <> ''
            AND LOWER(TRIM(english_name)) =
                LOWER(TRIM(?))
        )
        ORDER BY
            CASE
                WHEN ? <> ''
                 AND TRIM(registration_number) = TRIM(?)
                THEN 0
                ELSE 1
            END,
            id DESC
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

                    if ($name === '') {
                        continue;
                    }

                    // Skip duplicate names.
                    if (!in_array($name, $hospitalNames, true)) {
                        $hospitalNames[] = $name;
                    }
                }
            }
        }

        mysqli_stmt_close($langStmt);
    }
}

/* Fallback if no language names are available. */
if (empty($hospitalNames)) {
    $hospitalNames[] = $fullFirmName;
}

$hospitalName = $hospitalNames[0];

// 2. Fetch Selected Facilities directly from `hospital_facilities` table
$savedFacilitiesRaw = [];
if (!empty($registrationNumber) && isset($con)) {
    $facStmt = mysqli_prepare(
        $con,
        "SELECT `selected_facilities` FROM `hospital_facilities` WHERE `registration_number` = ? LIMIT 1"
    );

    if ($facStmt) {
        mysqli_stmt_bind_param($facStmt, "s", $registrationNumber);
        mysqli_stmt_execute($facStmt);
        mysqli_stmt_bind_result($facStmt, $jsonRaw);

        if (mysqli_stmt_fetch($facStmt) && !empty($jsonRaw)) {
            $decoded = json_decode($jsonRaw, true);
            if (is_array($decoded)) {
                $savedFacilitiesRaw = $decoded;
            }
        }
        mysqli_stmt_close($facStmt);
    }
}

// 3. Fetch original facility images from Multiadmin master API
$facilityMasterLookup = [];

$masterApiUrl =
    'https://livtara.in/multiadmin/Hospital-Admin_Backend/api/facilities/get.php';

$masterResponse = false;

// Fetch master facility data using cURL
if (function_exists('curl_init')) {
    $ch = curl_init($masterApiUrl);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_FOLLOWLOCATION => true
    ]);

    $masterResponse = curl_exec($ch);
    curl_close($ch);
}

if ($masterResponse !== false) {
    $masterResult = json_decode($masterResponse, true);

    if (
        is_array($masterResult) &&
        ($masterResult['status'] ?? '') === 'success' &&
        is_array($masterResult['data'] ?? null)
    ) {
        foreach ($masterResult['data'] as $row) {
            $masterName = trim(
                (string)($row['name'] ?? $row['facility_name'] ?? '')
            );

            // Remove leading numbers: "2 ICU" becomes "ICU"
            $masterName = preg_replace('/^\d+\s+/', '', $masterName);

            if ($masterName !== '') {
                $key = strtolower(
                    preg_replace('/\s+/', ' ', trim($masterName))
                );

                $facilityMasterLookup[$key] = $row;

                // Match common facility abbreviations
                if (strpos($key, 'intensive care unit') !== false) {
                    $facilityMasterLookup['icu'] = $row;
                }

                if (
                    strpos($key, 'intensive coronary care unit') !== false ||
                    strpos($key, 'coronary care unit') !== false
                ) {
                    $facilityMasterLookup['iccu'] = $row;
                }

                if (
                    strpos($key, 'outpatient department') !== false ||
                    strpos($key, 'out patient department') !== false ||
                    strpos($key, 'out-patient department') !== false
                ) {
                    $facilityMasterLookup['opd'] = $row;
                }
            }
        }
    }
}

// 4. Build facility cards using original master images
$facilities = [];

foreach ($savedFacilitiesRaw as $idx => $item) {
    $rawVal = trim((string)$item);

    if ($rawVal === '') {
        continue;
    }

    // Remove numbering such as "2 ICU" or "1 OPD"
    $cleanName = preg_replace('/^\d+\s+/', '', $rawVal);

    $key = strtolower(
        preg_replace('/\s+/', ' ', trim($cleanName))
    );

    // Find the original facility in the master catalog
    $master = $facilityMasterLookup[$key] ?? [];

    $name = trim(
        (string)($master['name'] ?? $master['facility_name'] ?? $cleanName)
    );

    $img = trim((string)($master['image'] ?? ''));

    $desc = trim(
        (string)($master['description'] ?? $master['facility_description'] ?? '')
    );

    // Convert relative image paths to the Multiadmin base URL
    if (
        $img !== '' &&
        !preg_match('~^https?://~i', $img) &&
        !str_starts_with($img, 'data:')
    ) {
        $img = 'https://livtara.in/multiadmin/Hospital-Admin_Backend/'
             . ltrim($img, '/');
    }

    // Do not substitute a different image if the master image is missing
    $facilities[] = [
        'id'          => $idx + 1,
        'name'        => $name,
        'image'       => $img,
        'description' => $desc
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($hospitalName) ?> - Facilities</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Inter Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="../css/facilities.css?v=<?= time() ?>">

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

<body class="bg-[#fcfdfd] text-[#1c1b1f] font-sans antialiased">

<!-- ==========================================================
                    HOSPITAL HEADER
========================================================== -->
<section class="hospital-identity bg-white border-b border-gray-100 py-6">
    <div class="max-w-7xl mx-auto px-6 flex items-center gap-6">
        <!-- Logo -->
        <div class="hospital-logo-mark">
            <?php if (!empty($hospitalLogo)): ?>
                <img
                    src="<?= htmlspecialchars($hospitalLogo) ?>"
                    alt="<?= htmlspecialchars($hospitalName) ?> Logo"
                    onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.classList.remove('hidden');"
                >
                <span class="hidden text-2xl font-bold text-[#003d9b]">
                    <?= htmlspecialchars($logoFallbackText) ?>
                </span>
            <?php else: ?>
                <span class="text-2xl font-bold text-[#003d9b]">
                    <?= htmlspecialchars($logoFallbackText) ?>
                </span>
            <?php endif; ?>
        </div>

        <!-- Details -->
        <div>
            <p class="text-xs uppercase font-bold text-sky-600 tracking-wider mb-1">
                <?= htmlspecialchars($hospitalShortName) ?>
            </p>
            <h1
                id="hospitalName"
                class="text-3xl font-extrabold text-[#003d9b] leading-tight"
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
                    MAIN SECTION
========================================================== -->
<main class="max-w-7xl mx-auto px-6 py-12">

    <!-- Heading Block Matching UI -->
    <div class="text-center max-w-2xl mx-auto mb-16">
        <h2 class="text-3xl md:text-4xl font-extrabold text-[#003d9b] tracking-tight mb-3">
            Comprehensive Facilities
        </h2>
        <p class="text-gray-500 text-sm md:text-base leading-relaxed">
            Our state-of-the-art facilities and expert medical teams ensure you receive the best possible care across all departments.
        </p>
    </div>

    <!-- Facility Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php if (!empty($facilities)): ?>
            <?php foreach ($facilities as $facility): ?>
                <div class="bg-white rounded-3xl border border-sky-100 shadow-[0_4px_20px_rgba(0,104,120,0.04)] hover:shadow-lg transition-all duration-300 overflow-hidden flex flex-col justify-between p-6">
                    
                   <!-- Top Visual Image Frame -->
<div class="w-full h-48 rounded-2xl bg-gradient-to-br from-sky-50 to-teal-50 overflow-hidden flex items-center justify-center mb-6">
    <img 
        src="<?= htmlspecialchars($facility['image']) ?>" 
        alt="<?= htmlspecialchars($facility['name']) ?>" 
        class="w-full h-full object-cover block transition-transform duration-300 hover:scale-105"
        onerror="this.style.display='none'"
    >
</div>

                    <!-- Facility Information -->
                    <div class="flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="text-xl font-bold text-[#003d9b] mb-2 tracking-tight">
                                <?= $facility['id'] ?>. <?= htmlspecialchars($facility['name']) ?>
                            </h3>
                            <p class="text-gray-600 text-sm leading-relaxed mb-6">
                                <?= htmlspecialchars($facility['description']) ?>
                            </p>
                        </div>

                        <!-- Action Link -->
                        <div>
                            <a href="#" class="inline-flex items-center text-sm font-bold text-[#003d9b] hover:text-sky-600 transition-colors gap-1.5 group">
                                Learn More 
                                <span class="transition-transform duration-200 group-hover:translate-x-1">→</span>
                            </a>
                        </div>
                    </div>

                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-span-full py-16 text-center text-gray-500 font-medium bg-white rounded-3xl border border-gray-100">
                No active facilities registered for this hospital.
            </div>
        <?php endif; ?>
    </div>

</main>

<!-- JS -->
<!-- Dynamic hospital names -->
<script>
window.facilitiesData = {
    hospitalNames: <?= json_encode(
        $hospitalNames,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    ) ?>
};
</script>

<script src="../js/facilities.js?v=<?= time() ?>"></script>

</body>
</html>