<?php
/*
|--------------------------------------------------------------------------
| HEALTH HUB - DEPARTMENTS PAGE
|--------------------------------------------------------------------------
| Dynamic hospital information from medical_firm_registrations
| Hospital names from hospital_language
| Department selections from hospital_departments
|--------------------------------------------------------------------------
*/

ini_set('display_errors', '0');
error_reporting(E_ALL);

require_once __DIR__ . '/../db.php';

/* ==========================================================
1. IDENTIFY ACTIVE HOSPITAL
========================================================== */

$hospital_id = $_GET['id'] ?? null;
$reg_number  = $_GET['reg'] ?? null;
$hospitalData = null;

if (!empty($hospital_id) && isset($con)) {
    $stmt = mysqli_prepare(
        $con,
        "SELECT * FROM `medical_firm_registrations`
         WHERE `id` = ? LIMIT 1"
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
        "SELECT * FROM `medical_firm_registrations`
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

/* Fallback to first hospital if no matching hospital was found. */
if (!$hospitalData && isset($con)) {
    $fallbackRes = mysqli_query(
        $con,
        "SELECT * FROM `medical_firm_registrations`
         ORDER BY `id` ASC LIMIT 1"
    );

    if ($fallbackRes && mysqli_num_rows($fallbackRes) > 0) {
        $hospitalData = mysqli_fetch_assoc($fallbackRes);
    }
}

/* ==========================================================
2. HOSPITAL DETAILS & LOGO PATH RESOLUTION
========================================================== */

$fullFirmName = trim($hospitalData['firm_name'] ?? 'Hospital');

$hospitalShortName = trim(
    $hospitalData['firm_short_name'] ?? 'Healthcare Hub'
);

$hospitalLocation = trim(
    ($hospitalData['district'] ?? '') . ', ' .
    ($hospitalData['state'] ?? 'Maharashtra'),
    ', '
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

$registrationNumber = trim(
    $hospitalData['registration_number'] ?? ''
);

$activeHospitalId = $hospitalData['id'] ?? '';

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

                    // Ignore empty language fields.
                    if ($name === '') {
                        continue;
                    }

                    // Avoid rotating through identical names twice.
                    $isDuplicate = false;

                    foreach ($hospitalNames as $existingName) {
                        if ($existingName === $name) {
                            $isDuplicate = true;
                            break;
                        }
                    }

                    if (!$isDuplicate) {
                        $hospitalNames[] = $name;
                    }
                }
            }
        }

        mysqli_stmt_close($langStmt);
    }
}

/* Fallback when no usable language names are available. */
if (empty($hospitalNames)) {
    $hospitalNames[] = $fullFirmName;
}

/* Show the first available name immediately. */
$hospitalName = $hospitalNames[0];

/* ==========================================================
4. FETCH SAVED DEPARTMENT SELECTIONS
========================================================== */

$savedDeptRaw = [];

if ($registrationNumber !== '' && isset($con)) {

    $deptStmt = mysqli_prepare(
        $con,
        "SELECT `selected_departments`
         FROM `hospital_departments`
         WHERE TRIM(`registration_number`) = TRIM(?)
         LIMIT 1"
    );

    if ($deptStmt) {

        mysqli_stmt_bind_param(
            $deptStmt,
            "s",
            $registrationNumber
        );

        mysqli_stmt_execute($deptStmt);

        mysqli_stmt_bind_result($deptStmt, $jsonRaw);

        if (mysqli_stmt_fetch($deptStmt) && !empty($jsonRaw)) {

            $decoded = json_decode($jsonRaw, true);

            if (is_array($decoded)) {
                $savedDeptRaw = $decoded;
            }
        }

        mysqli_stmt_close($deptStmt);
    }
}


/* ==========================================================
5. FETCH DEPARTMENT DETAILS FROM MASTER API
========================================================== */

$nameLookup = [];

$masterApiUrl =
    "https://livtara.in/multiadmin/Hospital-Admin_Backend/api/department/get.php";

$masterResponse = false;

/* Fetch master department data using cURL. */

if (function_exists('curl_init')) {

    $ch = curl_init($masterApiUrl);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2
    ]);

    $masterResponse = curl_exec($ch);
    $masterStatus = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    curl_close($ch);

    if ($masterStatus < 200 || $masterStatus >= 300) {
        $masterResponse = false;
    }
}

/* Decode the API response. */

$masterDepartments = [];

if ($masterResponse !== false) {

    $decodedMaster = json_decode($masterResponse, true);

    if (is_array($decodedMaster)) {
        $masterDepartments = $decodedMaster;
    }
}

/* Normalize names for reliable matching. */

$normalizeDepartmentName = function ($name) {

    $name = trim((string)$name);
    $name = preg_replace('/\s+/u', ' ', $name);

    return function_exists('mb_strtolower')
        ? mb_strtolower($name, 'UTF-8')
        : strtolower($name);
};

/* Create lookup using department ID and department name. */

foreach ($masterDepartments as $masterDept) {

    if (!is_array($masterDept)) {
        continue;
    }

    $masterId = trim((string)($masterDept['id'] ?? ''));
    $masterName = trim((string)($masterDept['name'] ?? ''));

    if ($masterId !== '') {
        $nameLookup['id:' . $masterId] = $masterDept;
    }

    if ($masterName !== '') {
        $normalizedName =
            $normalizeDepartmentName($masterName);

        $nameLookup['name:' . $normalizedName] = $masterDept;
    }
}


/* ==========================================================
6. BUILD SELECTED DEPARTMENT CARDS
========================================================== */

$selectedDepartments = [];

foreach ($savedDeptRaw as $item) {

    $itemKey = trim((string)$item);

    if ($itemKey === '') {
        continue;
    }

    $masterDept = null;

    /* First, try matching by department ID. */

    if (isset($nameLookup['id:' . $itemKey])) {

        $masterDept = $nameLookup['id:' . $itemKey];

    } else {

        /* If not an ID, try matching by department name. */

        $normalizedName =
            $normalizeDepartmentName($itemKey);

        if (isset($nameLookup['name:' . $normalizedName])) {
            $masterDept =
                $nameLookup['name:' . $normalizedName];
        }
    }

    /* Use the master department's actual data. */

    $deptName = $masterDept['name'] ?? $itemKey;

    $deptImage = trim(
        (string)($masterDept['image'] ?? '')
    );

    $deptDesc = $masterDept['description']
        ?? $masterDept['department_description']
        ?? '';

    $selectedDepartments[] = [
        'id' => (string)($masterDept['id'] ?? $itemKey),
        'name' => $deptName,
        'image' => $deptImage,
        'description' => !empty($deptDesc)
            ? $deptDesc
            : 'Specialised clinical diagnostic and healthcare treatment services.'
    ];
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($hospitalName) ?> - Departments</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Fonts & Icons -->
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0"
    >

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../css/departments.css?v=<?= time() ?>">

    <style>
        .hospital-logo-mark {
            width: 120px;
            height: 120px;
            min-width: 120px;
            padding: 0 !important;
            overflow: hidden !important;
            border: none !important;
            border-radius: 1rem !important;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            color: #003d9b;
            font-weight: 800;
            box-shadow: 0 8px 20px rgba(0, 61, 155, 0.1);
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

<body class="bg-[#fcfdfd] text-[#1c1b1f]">

    <!-- NAVBAR -->
    <nav class="main-navbar">

        <div class="navbar-logo">
            <span class="material-symbols-outlined text-[#006878]">
                add_box
            </span>

            <span>Health Hub</span>
        </div>

        <div class="navbar-links">

            <a
                href="home.php?id=<?= urlencode((string)$activeHospitalId) ?>&reg=<?= urlencode($registrationNumber) ?>"
                class="active"
            >
                Home
            </a>

            <a href="search-a-doctor.php">
                Find A Doctor
            </a>

        </div>
    </nav>

    <!-- HOSPITAL IDENTITY HEADER -->
    <section class="hospital-identity">

        <div class="hospital-identity-inner">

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

            <div class="hospital-details">

                <p class="hospital-short-name">
                    <?= htmlspecialchars($hospitalShortName) ?>
                </p>

                <h1
                    id="hospitalName"
                    style="transition: opacity 0.4s ease;"
                >
                    <?= htmlspecialchars($hospitalName) ?>
                </h1>

                <p class="hospital-location">
                    <?= htmlspecialchars($hospitalLocation) ?>
                </p>

            </div>

        </div>

    </section>

    <!-- PAGE TITLE -->
    <header class="page-header">

        <h1>Departments</h1>

        <p>
            Explore the departments and specialised healthcare services
            available at this hospital.
        </p>

    </header>

    <!-- DEPARTMENTS CARDS -->
    <section class="departments-section">

        <div class="department-grid">

            <?php if (!empty($selectedDepartments)): ?>

                <?php foreach ($selectedDepartments as $dept): ?>

                    <div
                        class="department-card"
                        data-department-id="<?= htmlspecialchars($dept['id']) ?>"
                    >

                        <div class="department-card-header pt-4">

                            <?php if (!empty($dept['image'])): ?>

                                <div class="department-icon">

                                    <img
                                        src="https://livtara.in/multiadmin/Hospital-Admin_Backend/uploads/departments/<?= rawurlencode(basename($dept['image'])) ?>"
                                        alt="<?= htmlspecialchars($dept['name']) ?>"
                                    >

                                </div>

                            <?php endif; ?>

                            <h2>
                                <?= htmlspecialchars($dept['name']) ?>
                            </h2>

                            <div class="department-divider"></div>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="col-span-full py-16 text-center text-gray-500 font-semibold">

                    No registered departments found for
                    <?= htmlspecialchars($hospitalName) ?>.

                </div>

            <?php endif; ?>

        </div>

    </section>

    <!-- MODAL POPUP -->
    <div id="departmentModal" class="department-modal">

        <div class="department-modal-box">

            <button
                type="button"
                id="closeDepartmentModal"
                class="modal-close"
            >
                &times;
            </button>

            <h2
                id="modalDepartmentName"
                class="text-xl font-bold text-[#0284c7] mb-2"
            >
                Department
            </h2>

            <p
                id="modalDepartmentDescription"
                class="text-gray-600 mb-4"
            ></p>

        </div>

    </div>

    <!-- DYNAMIC DATA FOR JAVASCRIPT -->
    <script>
        window.departmentData = <?= json_encode(
            $selectedDepartments,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        ) ?>;

        window.departmentsData = {
            hospitalNames: <?= json_encode(
                $hospitalNames,
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
            ) ?>
        };

        console.log(
            "Hospital names loaded:",
            window.departmentsData.hospitalNames
        );
    </script>

    <!-- Load the latest JavaScript -->
    <script src="../js/departments.js?v=<?= time() ?>"></script>

</body>
</html>