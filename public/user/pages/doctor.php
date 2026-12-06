<?php
/**
 * Doctor Profile Page - Health Hub
 * Fetches doctor profile, hospital info, profession photo, OPD schedule,
 * multi-language specialization details, descriptions, and selected life experiences.
 */

date_default_timezone_set('Asia/Kolkata');
mysqli_report(MYSQLI_REPORT_OFF);

/* 1. Existing connection for the doctors table (healthhubadmin) */
$dbPaths = [
    __DIR__ . '/../db.php',
    __DIR__ . '/../../db.php',
    __DIR__ . '/../../../db.php'
];

foreach ($dbPaths as $path) {
    if (file_exists($path)) {
        require_once $path;
        break;
    }
}

if (!isset($con) && isset($conn)) {
    $con = $conn;
}

if (!isset($con) || !($con instanceof mysqli)) {
    http_response_code(500);
    exit('Doctor profile database connection is unavailable. Check the existing db.php connection.');
}

/* 2. URL parameters: id is doctors.id; reg is the hospital registration parameter */
$doctorId          = trim((string)($_GET['id'] ?? ''));
$requestedDocUser  = trim((string)($_GET['doctor_id'] ?? ''));
$regNumber         = trim((string)($_GET['reg'] ?? ''));

$doctor          = null;
$hospital        = null;
$errorMessage    = null;
$weeklySchedules = [];
$userAccount     = null;

/* 3. Fetch doctor from the main doctors table */
if ($doctorId !== '') {
    $stmt = mysqli_prepare($con, "SELECT * FROM doctors WHERE id = ? LIMIT 1");
    if ($stmt) {
        $idValue = (int)$doctorId;
        mysqli_stmt_bind_param($stmt, 'i', $idValue);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $doctor = $result ? mysqli_fetch_assoc($result) : null;
        mysqli_stmt_close($stmt);
    }
}

if (!$doctor && $requestedDocUser !== '') {
    $stmt = mysqli_prepare($con, "SELECT * FROM doctors WHERE id = ? OR choice_id = ? LIMIT 1");
    if ($stmt) {
        $idValue = (int)$requestedDocUser;
        mysqli_stmt_bind_param($stmt, 'is', $idValue, $requestedDocUser);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $doctor = $result ? mysqli_fetch_assoc($result) : null;
        mysqli_stmt_close($stmt);
    }
}

if (!$doctor && $regNumber !== '') {
    $stmt = mysqli_prepare(
        $con,
        "SELECT * FROM doctors
         WHERE medical_registration_number = ?
            OR medical_firm_registration_number = ?
         LIMIT 1"
    );
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'ss', $regNumber, $regNumber);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $doctor = $result ? mysqli_fetch_assoc($result) : null;
        mysqli_stmt_close($stmt);
    }
}

if (!$doctor) {
    $errorMessage = ($doctorId === '' && $regNumber === '')
        ? 'Doctor ID or registration number is missing.'
        : 'Doctor not found in the records.';
}

/* 4. Fetch hospital using the registration-number lookup */
if ($doctor) {
    $doctorFirmRegistration = trim((string)($doctor['medical_firm_registration_number'] ?? ''));

    if ($regNumber === '' && $doctorFirmRegistration !== '') {
        $regNumber = $doctorFirmRegistration;
    }

    if ($regNumber !== '') {
        $hStmt = mysqli_prepare(
            $con,
            "SELECT * FROM medical_firm_registrations
             WHERE LOWER(TRIM(registration_number)) = LOWER(TRIM(?))
                OR id = ?
             LIMIT 1"
        );
        if ($hStmt) {
            mysqli_stmt_bind_param($hStmt, 'ss', $regNumber, $regNumber);
            mysqli_stmt_execute($hStmt);
            $hResult = mysqli_stmt_get_result($hStmt);
            $hospital = $hResult ? mysqli_fetch_assoc($hResult) : null;
            mysqli_stmt_close($hStmt);
        }
    }
}

/* 5. Open dedicated connections to multidigibooks & hos_management */
$usersCon = @mysqli_connect(
    'localhost',
    'u117643329_multidigibooks',
    'Multi#@123!',
    'u117643329_multidigibooks'
);
if ($usersCon) {
    mysqli_set_charset($usersCon, 'utf8mb4');
}

$scheduleCon = @mysqli_connect(
    'localhost',
    'u117643329_hos_management',
    'HospitalManagement@2026',
    'u117643329_hos_management'
);
if ($scheduleCon) {
    mysqli_set_charset($scheduleCon, 'utf8mb4');
}

/* 6. Resolve Doctor Name, Photo, User IDs, Schedules, Specializations, Descriptions & Visible Experiences */
$doctorName                   = 'Doctor';
$doctorPhoto                  = '';
$qualification                = '';
$hospitalName                 = 'Hospital';
$doctorChoiceId               = '';
$doctorUserId                 = 0;
$doctorUserId2                = '';
$specializationRows           = [];
$doctorDescriptions           = [];
$visibleExperiencesByCategory = [
    'internship'     => [],
    'apprenticeship' => [],
    'fellowship'     => [],
    'experience'     => []
];

if ($doctor) {
    $doctorName     = trim((string)($doctor['doctor_name'] ?? $doctor['name'] ?? $doctor['full_name'] ?? 'Doctor'));
    $qualification  = trim((string)($doctor['qualification'] ?? ''));
    $doctorChoiceId = trim((string)($doctor['choice_id'] ?? ''));

    $apiPhoto = trim((string)($doctor['profile_photo'] ?? $doctor['photo'] ?? ''));
    if ($apiPhoto !== '') {
        $doctorPhoto = preg_match('~^https?://~i', $apiPhoto)
            ? $apiPhoto
            : 'https://superadmin.livtara.in/master/health-hub-admin/' . ltrim($apiPhoto, '/');
    }

    if ($hospital && !empty($hospital['firm_name'])) {
        $hospitalName = trim((string)$hospital['firm_name']);
    }

    // Look up user_register in multidigibooks to resolve user_id and user_id2
    if ($usersCon) {
        if ($doctorChoiceId !== '') {
            $uStmt = mysqli_prepare(
                $usersCon,
                "SELECT id, user_id, user_id2, choice_id, user_fname, user_mname, user_lname
                 FROM user_register
                 WHERE choice_id = ?
                 LIMIT 1"
            );
            if ($uStmt) {
                mysqli_stmt_bind_param($uStmt, 's', $doctorChoiceId);
                if (mysqli_stmt_execute($uStmt)) {
                    $uRes = mysqli_stmt_get_result($uStmt);
                    $userAccount = $uRes ? mysqli_fetch_assoc($uRes) : null;
                }
                mysqli_stmt_close($uStmt);
            }
        }

        if (!$userAccount && $doctorName !== '' && $doctorName !== 'Doctor') {
            $uStmt = mysqli_prepare(
                $usersCon,
                "SELECT id, user_id, user_id2, choice_id, user_fname, user_mname, user_lname
                 FROM user_register
                 WHERE TRIM(CONCAT_WS(' ', NULLIF(user_fname,''), NULLIF(user_mname,''), NULLIF(user_lname,''))) = ?
                 LIMIT 1"
            );
            if ($uStmt) {
                mysqli_stmt_bind_param($uStmt, 's', $doctorName);
                if (mysqli_stmt_execute($uStmt)) {
                    $uRes = mysqli_stmt_get_result($uStmt);
                    $userAccount = $uRes ? mysqli_fetch_assoc($uRes) : null;
                }
                mysqli_stmt_close($uStmt);
            }
        }

        if ($userAccount) {
            $doctorUserId  = (int)($userAccount['user_id'] ?? $userAccount['id'] ?? 0);
            $doctorUserId2 = trim((string)($userAccount['user_id2'] ?? ''));
            if ($doctorChoiceId === '' && !empty($userAccount['choice_id'])) {
                $doctorChoiceId = trim((string)$userAccount['choice_id']);
            }
        }

        // Prefer uploaded profession_photo from user_professions
        if ($doctorChoiceId !== '' || $doctorUserId2 !== '') {
            $pStmt = mysqli_prepare(
                $usersCon,
                "SELECT up.profession_photo
                 FROM user_professions up
                 LEFT JOIN user_register ur ON ur.user_id2 = up.user_id
                 WHERE (ur.choice_id = ? AND ? != '')
                    OR (up.user_id = ? AND ? != '')
                 ORDER BY up.id DESC
                 LIMIT 1"
            );
            if ($pStmt) {
                mysqli_stmt_bind_param($pStmt, 'ssss', $doctorChoiceId, $doctorChoiceId, $doctorUserId2, $doctorUserId2);
                if (mysqli_stmt_execute($pStmt)) {
                    $pRes = mysqli_stmt_get_result($pStmt);
                    $pRow = $pRes ? mysqli_fetch_assoc($pRes) : null;
                    if (!empty($pRow['profession_photo'])) {
                        $doctorPhoto = '../../' . ltrim($pRow['profession_photo'], '/');
                    }
                }
                mysqli_stmt_close($pStmt);
            }
        }

        // Fetch Life Experiences where show_in_doctor is toggled ON, grouped by category
        $lookupUserIds = array_values(array_unique(array_filter([
            $doctorUserId2,
            (string)$doctorUserId,
            $doctorChoiceId
        ])));

        if (!empty($userAccount['id']) || $doctorChoiceId !== '' || $doctorUserId2 !== '') {
            $accountRowId = (int)($userAccount['id'] ?? 0);
            $piStmt = mysqli_prepare(
                $usersCon,
                "SELECT upi.user_id
                 FROM user_profileinfo upi
                 LEFT JOIN user_register ur ON ur.id = upi.login_user_id OR ur.user_id2 = upi.user_id
                 WHERE (upi.login_user_id = ? AND ? > 0)
                    OR (ur.choice_id = ? AND ? != '')
                    OR (upi.user_id = ? AND ? != '')
                 LIMIT 1"
            );
            if ($piStmt) {
                mysqli_stmt_bind_param(
                    $piStmt,
                    'iissss',
                    $accountRowId,
                    $accountRowId,
                    $doctorChoiceId,
                    $doctorChoiceId,
                    $doctorUserId2,
                    $doctorUserId2
                );
                if (mysqli_stmt_execute($piStmt)) {
                    $piRes = mysqli_stmt_get_result($piStmt);
                    if ($piRes && ($piRow = mysqli_fetch_assoc($piRes)) && !empty($piRow['user_id'])) {
                        $lookupUserIds[] = trim((string)$piRow['user_id']);
                    }
                }
                mysqli_stmt_close($piStmt);
            }
        }

        $lookupUserIds = array_values(array_unique(array_filter($lookupUserIds)));

        if (!empty($lookupUserIds)) {
            $placeholders = implode(',', array_fill(0, count($lookupUserIds), '?'));
            $types        = str_repeat('s', count($lookupUserIds));
            $expStmt      = mysqli_prepare(
                $usersCon,
                "SELECT experience_data
                 FROM user_life_experiences_json
                 WHERE user_id IN ($placeholders)
                 ORDER BY id DESC
                 LIMIT 1"
            );

            if ($expStmt) {
                mysqli_stmt_bind_param($expStmt, $types, ...$lookupUserIds);
                if (mysqli_stmt_execute($expStmt)) {
                    $expRes = mysqli_stmt_get_result($expStmt);
                    $expRow = $expRes ? mysqli_fetch_assoc($expRes) : null;
                    if (!empty($expRow['experience_data'])) {
                        $decodedExp = json_decode((string)$expRow['experience_data'], true);
                        if (is_array($decodedExp)) {
                            $categoryLabels = [
                                'internship'     => 'Internship',
                                'apprenticeship' => 'Apprenticeship',
                                'fellowship'     => 'Fellowship',
                                'experience'     => 'Profession Experience'
                            ];

                            foreach ($categoryLabels as $catKey => $catLabel) {
                                if (!empty($decodedExp[$catKey]) && is_array($decodedExp[$catKey])) {
                                    foreach ($decodedExp[$catKey] as $entry) {
                                        if (!empty($entry['show_in_doctor'])) {
                                            $visibleExperiencesByCategory[$catKey][] = [
                                                'category'  => $catLabel,
                                                'company'   => trim((string)($entry['company'] ?? '')),
                                                'town'      => trim((string)($entry['town'] ?? '')),
                                                'from_date' => trim((string)($entry['from_date'] ?? '')),
                                                'to_date'   => trim((string)($entry['to_date'] ?? ''))
                                            ];
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
                mysqli_stmt_close($expStmt);
            }
        }
    }

    // Fetch weekly schedule & multi-language specialization details + descriptions from hos_management
    if ($scheduleCon) {
        $firmId = !empty($hospital['id']) ? (int)$hospital['id'] : 0;

        $schedSql = "
            SELECT id, doctor_user_id, medical_firm_id, hospital_name, schedule_json
            FROM doctor_weekly_timings
            WHERE (? <= 0 OR medical_firm_id = ?)
              AND (
                  (doctor_user_id = ? AND ? > 0)
                  OR (doctor_choice_id = ? AND ? != '')
                  OR (doctor_user_id2 = ? AND ? != '')
              )
            ORDER BY id ASC
        ";
        $sStmt = mysqli_prepare($scheduleCon, $schedSql);
        if ($sStmt) {
            mysqli_stmt_bind_param(
                $sStmt,
                'iiiissss',
                $firmId,
                $firmId,
                $doctorUserId,
                $doctorUserId,
                $doctorChoiceId,
                $doctorChoiceId,
                $doctorUserId2,
                $doctorUserId2
            );
            if (mysqli_stmt_execute($sStmt)) {
                $sRes = mysqli_stmt_get_result($sStmt);
                while ($sRes && ($sRow = mysqli_fetch_assoc($sRes))) {
                    $weeklySchedules[] = $sRow;
                    if ($doctorUserId <= 0 && !empty($sRow['doctor_user_id'])) {
                        $doctorUserId = (int)$sRow['doctor_user_id'];
                    }
                }
            }
            mysqli_stmt_close($sStmt);
        }

        // Fetch multi-language specialization details (1..10) & descriptions (1..5)
        $specLookupIds = array_values(array_unique(array_filter([
            $doctorUserId,
            (int)$requestedDocUser,
            (int)($doctor['id'] ?? 0)
        ])));

        if (!empty($specLookupIds)) {
            $placeholders = implode(',', array_fill(0, count($specLookupIds), '?'));
            $types        = str_repeat('i', count($specLookupIds));
            $specStmt     = mysqli_prepare(
                $scheduleCon,
                "SELECT * FROM doctor_specialization_details WHERE doctor_id IN ($placeholders) ORDER BY id DESC LIMIT 1"
            );

            if ($specStmt) {
                mysqli_stmt_bind_param($specStmt, $types, ...$specLookupIds);
                if (mysqli_stmt_execute($specStmt)) {
                    $specRes = mysqli_stmt_get_result($specStmt);
                    if ($specRes && ($specRow = mysqli_fetch_assoc($specRes))) {
                        $invalidValues = ['', '-', '–', '—', 'none', 'null', 'n/a'];

                        for ($i = 1; $i <= 10; $i++) {
                            $en  = trim((string)($specRow["specialization_{$i}_english"] ?? ''));
                            $hi  = trim((string)($specRow["specialization_{$i}_hindi"] ?? ''));
                            $reg = trim((string)($specRow["specialization_{$i}_regional"] ?? ''));

                            $enValid  = !in_array(strtolower($en), $invalidValues, true);
                            $hiValid  = !in_array(strtolower($hi), $invalidValues, true);
                            $regValid = !in_array(strtolower($reg), $invalidValues, true);

                            if ($enValid || $hiValid || $regValid) {
                                $specializationRows[] = [
                                    'english'  => $enValid ? $en : '',
                                    'hindi'    => $hiValid ? $hi : '',
                                    'regional' => $regValid ? $reg : ''
                                ];
                            }
                        }

                        for ($d = 1; $d <= 5; $d++) {
                            $descVal = trim((string)($specRow["description_{$d}"] ?? ''));
                            if (!in_array(strtolower($descVal), $invalidValues, true)) {
                                $doctorDescriptions[] = $descVal;
                            }
                        }
                    }
                }
                mysqli_stmt_close($specStmt);
            }
        }
    }
}

/* 7. Build OPD Booking URL */
$bookingDoctorId = 0;
if (!empty($weeklySchedules[0]['doctor_user_id'])) {
    $bookingDoctorId = (int)$weeklySchedules[0]['doctor_user_id'];
} elseif ($doctorUserId > 0) {
    $bookingDoctorId = $doctorUserId;
} elseif (!empty($doctor['id'])) {
    $bookingDoctorId = (int)$doctor['id'];
}

$hospitalFirmId = !empty($hospital['id'])
    ? (int)$hospital['id']
    : (!empty($weeklySchedules[0]['medical_firm_id']) ? (int)$weeklySchedules[0]['medical_firm_id'] : 0);

$hospitalReg = !empty($hospital['registration_number'])
    ? (string)$hospital['registration_number']
    : $regNumber;

$bookingUrlParams = ($hospitalFirmId > 0 && $bookingDoctorId > 0)
    ? '?' . http_build_query([
        'doctor_id' => $bookingDoctorId,
        'id'        => $hospitalFirmId,
        'reg'       => $hospitalReg
    ])
    : '#';

if ($usersCon) {
    mysqli_close($usersCon);
}
if ($scheduleCon) {
    mysqli_close($scheduleCon);
}
?>
<!doctype html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($doctorName) ?> - Health Hub</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ["Inter", "sans-serif"]
                    }
                }
            }
        };
    </script>
</head>
<body class="bg-[#f8f9ff] text-[#0b1c30] min-h-screen flex flex-col font-sans">

    <!-- Navbar -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-50 shadow-sm">
        <div class="relative max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <a href="home.php<?= !empty($regNumber) ? '?reg=' . urlencode($regNumber) : '' ?>" class="flex items-center gap-2 text-2xl font-extrabold text-[#0B4DA2]">
                <span class="material-symbols-outlined text-3xl">medical_services</span>
                <span>Health Hub</span>
            </a>

            <nav class="hidden md:flex items-center gap-8 absolute left-1/2 -translate-x-1/2">
                <a href="home.php<?= !empty($regNumber) ? '?reg=' . urlencode($regNumber) : '' ?>" class="text-gray-600 hover:text-[#0B4DA2] font-semibold">Home</a>
                <a href="specialists.php<?= !empty($regNumber) ? '?reg=' . urlencode($regNumber) : '' ?>" class="text-[#0B4DA2] font-bold border-b-2 border-[#0B4DA2] pb-1">Doctors</a>
                <a href="services.php<?= !empty($regNumber) ? '?reg=' . urlencode($regNumber) : '' ?>" class="text-gray-600 hover:text-[#0B4DA2] font-semibold">Services</a>
            </nav>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex-1 w-full">

        <!-- Error Notification Banner -->
        <?php if (!empty($errorMessage)): ?>
            <div class="mb-8 p-5 bg-rose-50 border border-rose-200 rounded-2xl flex items-center justify-between gap-4 shadow-sm text-rose-800">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-2xl text-rose-600">error</span>
                    <div>
                        <strong class="font-bold">Unable to load doctor profile.</strong>
                        <span><?= htmlspecialchars($errorMessage) ?></span>
                    </div>
                </div>
                <a href="specialists.php<?= !empty($regNumber) ? '?reg=' . urlencode($regNumber) : '' ?>" class="px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-sm rounded-xl transition-all whitespace-nowrap shadow-sm">
                    Back to specialists
                </a>
            </div>
        <?php endif; ?>

        <?php if ($doctor): ?>
            <!-- Full-Width Doctor Profile Card -->
            <div class="w-full">
                <div class="w-full bg-white rounded-3xl p-6 sm:p-8 lg:p-10 border border-blue-100 shadow-sm flex flex-col md:flex-row gap-8 lg:gap-10 items-start">

                    <!-- Doctor Avatar -->
                    <div class="w-44 h-44 sm:w-52 sm:h-52 rounded-2xl bg-sky-50 border border-sky-100 flex items-center justify-center overflow-hidden flex-shrink-0 shadow-inner">
                        <?php if (!empty($doctorPhoto)): ?>
                            <img src="<?= htmlspecialchars($doctorPhoto) ?>" alt="<?= htmlspecialchars($doctorName) ?>" class="w-full h-full object-cover" onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.classList.remove('hidden');">
                            <span class="material-symbols-outlined text-7xl text-sky-400 hidden">person</span>
                        <?php else: ?>
                            <span class="material-symbols-outlined text-7xl text-sky-400">person</span>
                        <?php endif; ?>
                    </div>

                    <!-- Doctor Details & Multi-Language Specializations -->
                    <div class="flex-1 min-w-0 w-full space-y-4">
                        <h1 class="text-3xl sm:text-4xl font-extrabold text-[#0B4DA2] leading-tight">
                            <?= htmlspecialchars($doctorName) ?>
                        </h1>

                        <p class="text-gray-600 font-medium flex items-center gap-2 text-base">
                            <span class="material-symbols-outlined text-xl text-[#0052cc]">local_hospital</span>
                            <span><?= htmlspecialchars($hospitalName) ?></span>
                        </p>

                        <!-- Multi-Language Specialization Rows (Uniform Blue & White, 1 Specialty Per Line) -->
                        <?php if (!empty($specializationRows)): ?>
                            <div class="pt-1 flex flex-col gap-2.5 w-full">
                                <h2 class="text-sm font-extrabold uppercase tracking-wider text-[#0B4DA2] flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-lg text-[#0052cc]">medical_information</span>
                                    Specialization
                                </h2>
                                <?php foreach ($specializationRows as $row): ?>
                                    <div class="w-full rounded-2xl bg-[#0052cc] border border-[#0052cc] px-5 py-3.5 text-white shadow-xs">
                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-2 md:gap-6 items-center text-sm sm:text-[15px] font-bold leading-snug">
                                            <div class="text-left">
                                                <?= htmlspecialchars($row['english']) ?>
                                            </div>
                                            <div class="text-left">
                                                <?= htmlspecialchars($row['hindi']) ?>
                                            </div>
                                            <div class="text-left">
                                                <?= htmlspecialchars($row['regional']) ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

<!-- Doctor Descriptions (description_1 to description_5) -->
<?php if (!empty($doctorDescriptions)): ?>
    <div class="pt-2 space-y-1.5">
        <h2 class="text-sm font-extrabold uppercase tracking-wider text-[#0B4DA2] flex items-center gap-1.5">
            <span class="material-symbols-outlined text-lg text-[#0052cc]">description</span>
            Description
        </h2>
        <div class="space-y-1.5 pl-6 text-sm text-slate-700">
            <?php foreach ($doctorDescriptions as $desc): ?>
                <p class="leading-relaxed flex items-start gap-2">
                    <span class="text-slate-400 text-xs leading-[1.625] select-none">●</span>
                    <span><?= htmlspecialchars($desc) ?></span>
                </p>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

                        <?php if (!empty($qualification) && $qualification !== '-'): ?>
                            <div>
                                <span class="inline-block px-3.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-[#0B4DA2] border border-blue-200">
                                    <?= htmlspecialchars($qualification) ?>
                                </span>
                            </div>
                        <?php endif; ?>

                        <!-- Four Separate Experience Sections (Plain Text, One Entry Per Line) Above Book OPD Appointment -->
                        <?php
                        $experienceSectionsConfig = [
                            'internship'     => ['label' => 'Internship', 'icon' => 'school'],
                            'apprenticeship' => ['label' => 'Apprenticeship', 'icon' => 'handyman'],
                            'fellowship'     => ['label' => 'Fellowship', 'icon' => 'workspace_premium'],
                            'experience'     => ['label' => 'Profession Experience', 'icon' => 'work_history']
                        ];

                        $hasAnyVisibleExperience = false;
                        foreach ($visibleExperiencesByCategory as $items) {
                            if (!empty($items)) {
                                $hasAnyVisibleExperience = true;
                                break;
                            }
                        }

                        $formatExpDate = static function (string $rawDate): string {
                            $rawDate = trim($rawDate);
                            if ($rawDate === '') {
                                return '';
                            }
                            $dt = DateTime::createFromFormat('Y-m-d', $rawDate);
                            return $dt instanceof DateTime ? $dt->format('d M Y') : $rawDate;
                        };
                        ?>

                        <?php if ($hasAnyVisibleExperience): ?>
                            <div class="pt-3 space-y-4 border-t border-slate-100">
                                <?php foreach ($experienceSectionsConfig as $secKey => $secMeta): ?>
                                    <?php $secItems = $visibleExperiencesByCategory[$secKey] ?? []; ?>
                                    <?php if (!empty($secItems)): ?>
                                        <div class="space-y-1.5">
                                            <h2 class="text-xs font-extrabold uppercase tracking-wider text-[#0B4DA2] flex items-center gap-1.5">
                                                <span class="material-symbols-outlined text-base text-[#0052cc]"><?= htmlspecialchars($secMeta['icon']) ?></span>
                                                <?= htmlspecialchars($secMeta['label']) ?>
                                            </h2>
                                            <div class="space-y-1.5 pl-6 text-sm text-slate-700">
                                                <?php foreach ($secItems as $exp): ?>
                                                    <?php
                                                    $fromFormatted = $formatExpDate($exp['from_date'] ?? '');
                                                    $toFormatted   = $formatExpDate($exp['to_date'] ?? '');
                                                    $dateRangeText = '';
                                                    if ($fromFormatted !== '' && $toFormatted !== '') {
                                                        $dateRangeText = $fromFormatted . ' – ' . $toFormatted;
                                                    } elseif ($fromFormatted !== '') {
                                                        $dateRangeText = 'From ' . $fromFormatted;
                                                    } elseif ($toFormatted !== '') {
                                                        $dateRangeText = 'Until ' . $toFormatted;
                                                    }
                                                    ?>
                                                    <p class="leading-relaxed">
                                                        <span class="font-bold text-slate-900"><?= htmlspecialchars($exp['company']) ?></span>
                                                        <?php if ($exp['town'] !== ''): ?>
                                                            <span class="mx-1.5 text-slate-400">•</span>
                                                            <span><?= htmlspecialchars($exp['town']) ?></span>
                                                        <?php endif; ?>
                                                        <?php if ($dateRangeText !== ''): ?>
                                                            <span class="mx-1.5 text-slate-400">•</span>
                                                            <span class="text-slate-500 text-xs sm:text-sm"><?= htmlspecialchars($dateRangeText) ?></span>
                                                        <?php endif; ?>
                                                    </p>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <!-- Action Button -->
                        <div class="pt-3 flex flex-wrap gap-4">
                            <a href="opd-booking.php<?= $bookingUrlParams ?>" class="inline-flex items-center gap-2 px-7 py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-2xl shadow hover:shadow-lg transition-all transform hover:-translate-y-0.5">
                                <span class="material-symbols-outlined">calendar_month</span>
                                Book OPD Appointment
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        <?php endif; ?>

    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 py-6 text-center text-sm text-gray-500 mt-auto">
        © <?= date('Y') ?> Health Hub. All rights reserved.
    </footer>

</body>
</html>