<?php

/*
|--------------------------------------------------------------------------
| HOSPITAL SCHEDULE - USER MODULE
|--------------------------------------------------------------------------
*/

mysqli_report(MYSQLI_REPORT_OFF);

$hospitalName     = 'Hospital Schedule';
$hospitalShort    = '';
$hospitalLocation = '';
$hospitalLogo     = null;
$doctorSchedule   = [];

$registrationNumber = trim((string)($_GET['reg'] ?? ''));
$hospitalId         = trim((string)($_GET['id'] ?? ''));

try {
    // 1. Safe Database Connection Loading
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

    // 2. Resolve Active Firm & Registration Number (Supports ?reg= and ?id=)
    if (isset($con) && ($con instanceof mysqli) && !$con->connect_error && ($registrationNumber !== '' || $hospitalId !== '')) {
        $hStmt = null;

        if ($registrationNumber !== '' && $hospitalId !== '') {
            $hStmt = mysqli_prepare(
                $con,
                "SELECT * FROM medical_firm_registrations WHERE registration_number = ? OR id = ? LIMIT 1"
            );
            if ($hStmt) {
                mysqli_stmt_bind_param($hStmt, "ss", $registrationNumber, $hospitalId);
            }
        } elseif ($registrationNumber !== '') {
            $hStmt = mysqli_prepare(
                $con,
                "SELECT * FROM medical_firm_registrations WHERE registration_number = ? LIMIT 1"
            );
            if ($hStmt) {
                mysqli_stmt_bind_param($hStmt, "s", $registrationNumber);
            }
        } else {
            $hStmt = mysqli_prepare(
                $con,
                "SELECT * FROM medical_firm_registrations WHERE id = ? OR registration_number = ? LIMIT 1"
            );
            if ($hStmt) {
                mysqli_stmt_bind_param($hStmt, "ss", $hospitalId, $hospitalId);
            }
        }

        if ($hStmt) {
            if (mysqli_stmt_execute($hStmt)) {
                $hRes = mysqli_stmt_get_result($hStmt);
                if ($hRes && ($firmRow = mysqli_fetch_assoc($hRes))) {
                    if ($hospitalId === '' && isset($firmRow['id'])) {
                        $hospitalId = trim((string)$firmRow['id']);
                    }
                    if ($registrationNumber === '' && isset($firmRow['registration_number'])) {
                        $registrationNumber = trim((string)$firmRow['registration_number']);
                    }

                    $resolvedName = trim((string)($firmRow['firm_name'] ?? $firmRow['hospital_name'] ?? $firmRow['name'] ?? ''));
                    if ($resolvedName !== '') {
                        $hospitalName = $resolvedName;
                    }

                    $hospitalShort = trim((string)($firmRow['firm_short_name'] ?? $firmRow['short_name'] ?? $firmRow['hospital_short_name'] ?? ''));

                    $locParts = array_filter([
                        trim((string)($firmRow['building_name'] ?? '')),
                        trim((string)($firmRow['area'] ?? '')),
                        trim((string)($firmRow['village'] ?? '')),
                        trim((string)($firmRow['taluka'] ?? '')),
                        trim((string)($firmRow['district'] ?? '')),
                        trim((string)($firmRow['state'] ?? '')),
                        trim((string)($firmRow['pin_code'] ?? '')),
                        trim((string)($firmRow['address'] ?? $firmRow['location'] ?? '')),
                        trim((string)($firmRow['city'] ?? ''))
                    ]);
                    $hospitalLocation = implode(', ', array_unique($locParts));

                    // Resolve Logo Path accurately (matching home.php)
                    $rawLogo = trim((string)($firmRow['firm_logo_path'] ?? $firmRow['logo'] ?? $firmRow['firm_logo'] ?? ''));
                    if ($rawLogo !== '') {
                        if (preg_match('#^https?://#i', $rawLogo)) {
                            $hospitalLogo = $rawLogo;
                        } else {
                            $cleanedPath = ltrim($rawLogo, '/');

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
                }
            }
            mysqli_stmt_close($hStmt);
        }
    }

    // 3. Connect to multidigibooks to fetch short_name prefixes (e.g. "Dr.")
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
        $profStmt = mysqli_prepare(
            $multiCon,
            "SELECT up.professions
             FROM user_register ur
             INNER JOIN user_professions up ON up.user_id = ur.user_id2
             WHERE ur.choice_id = ?
             ORDER BY up.id DESC"
        );
    }

    // 4. Fetch Doctors of This Firm Only (Same API as specialists.php)
    $invalidShortValues = ['', '-', '–', '—', 'none', 'null', 'n/a'];

    if ($registrationNumber !== '' && function_exists('curl_init')) {
        $apiUrl = 'https://superadmin.livtara.in/master/health-hub-admin/api/doctors/list.php?registration_number=' . urlencode($registrationNumber);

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

        if ($response !== false && $httpStatus === 200) {
            $result = json_decode($response, true);
            if (is_array($result) && ($result['success'] ?? false) === true && is_array($result['data'] ?? null)) {
                foreach ($result['data'] as $doc) {
                    $resolvedDocId = trim((string)($doc['doctor_id'] ?? $doc['id'] ?? ''));
                    $docChoiceId   = trim((string)($doc['choice_id'] ?? $doc['doctor_choice_id'] ?? ''));
                    $rawDocName    = trim((string)($doc['doctor_name'] ?? $doc['name'] ?? 'Doctor'));

                    // Fallback: look up choice_id from local doctors table if API didn't include it
                    if ($docChoiceId === '' && $resolvedDocId !== '' && isset($con) && ($con instanceof mysqli) && !$con->connect_error) {
                        $cStmt = mysqli_prepare($con, "SELECT choice_id FROM doctors WHERE id = ? LIMIT 1");
                        if ($cStmt) {
                            mysqli_stmt_bind_param($cStmt, "s", $resolvedDocId);
                            if (mysqli_stmt_execute($cStmt)) {
                                mysqli_stmt_bind_result($cStmt, $dbChoiceId);
                                if (mysqli_stmt_fetch($cStmt)) {
                                    $docChoiceId = trim((string)$dbChoiceId);
                                }
                            }
                            mysqli_stmt_close($cStmt);
                        }
                    }

                    // Fetch unique short_name prefixes (e.g. "Dr.") from user_professions
                    $shortNamesSet = [];
                    if ($profStmt && $docChoiceId !== '') {
                        mysqli_stmt_bind_param($profStmt, 's', $docChoiceId);
                        if (mysqli_stmt_execute($profStmt)) {
                            $profResult = mysqli_stmt_get_result($profStmt);
                            while ($profResult && ($profRow = mysqli_fetch_assoc($profResult))) {
                                if (!empty($profRow['professions'])) {
                                    $profList = json_decode((string)$profRow['professions'], true);
                                    if (is_array($profList)) {
                                        foreach ($profList as $item) {
                                            $rawShort = trim((string)($item['short_name'] ?? ''));
                                            if ($rawShort !== '') {
                                                foreach (explode(',', $rawShort) as $part) {
                                                    $cleanShort = trim($part);
                                                    $lowerKey   = function_exists('mb_strtolower')
                                                        ? mb_strtolower($cleanShort, 'UTF-8')
                                                        : strtolower($cleanShort);
                                                    if (
                                                        !in_array($lowerKey, $invalidShortValues, true) &&
                                                        !isset($shortNamesSet[$lowerKey])
                                                    ) {
                                                        $shortNamesSet[$lowerKey] = $cleanShort;
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }

                    $shortNamePrefix   = !empty($shortNamesSet) ? implode(' ', array_values($shortNamesSet)) : '';
                    $displayDoctorName = $shortNamePrefix !== ''
                        ? $shortNamePrefix . ' ' . $rawDocName
                        : $rawDocName;

                    $doctorSchedule[] = [
                        'id'        => $resolvedDocId,
                        'doctor'    => $displayDoctorName,
                        // 'start_time' => trim((string)($doc['start_time'] ?? '')),
                        // 'end_time'   => trim((string)($doc['end_time'] ?? '')),
                        'available' => true
                    ];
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
} catch (Throwable $e) {
    error_log('schedule.php error: ' . $e->getMessage());
}

/* ==========================================================
                    HOSPITAL STATUS
========================================================== */

$hospitalStatus = [
    'label' => 'Hospital Status',
    'value' => 'Open 24 Hours',
    'open'  => true
];

// Preserve query params for Back link
$backQuery = [];
if ($hospitalId !== '') {
    $backQuery['id'] = $hospitalId;
}
if ($registrationNumber !== '') {
    $backQuery['reg'] = $registrationNumber;
}
$backUrl = 'home.php' . (!empty($backQuery) ? '?' . http_build_query($backQuery) : '');

$logoFallbackText = $hospitalShort !== ''
    ? substr($hospitalShort, 0, 4)
    : ($hospitalName !== '' ? substr($hospitalName, 0, 4) : 'Logo');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($hospitalName) ?> - Schedule</title>

    <!-- INTER FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- PAGE CSS -->
    <link rel="stylesheet" href="../css/schedule.css">

    <style>
        /* Hospital Logo styling matching home.php */
       /* Hospital Logo styling without border */
.hospital-logo {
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
    color: #003d9b;
    font-size: 24px;
    font-weight: 800;
    background: #ffffff;
    box-shadow: 0 8px 20px rgba(0, 61, 155, 0.1);
    flex-shrink: 0;
}

        .hospital-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        @media (max-width: 768px) {
            .hospital-logo {
                width: 90px;
                height: 90px;
                min-width: 90px;
                font-size: 18px;
            }
        }
    </style>
</head>
<body>

<!-- HOSPITAL HEADER -->
<header class="hospital-header">
    <div class="header-container">
        <!-- Hospital Logo (Matching Home Page) -->
        <div class="hospital-logo">
            <?php if (!empty($hospitalLogo)): ?>
                <img
                    src="<?= htmlspecialchars($hospitalLogo) ?>"
                    alt="<?= htmlspecialchars($hospitalName) ?> Logo"
                    onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='inline';"
                >
                <span style="display: none;">
                    <?= htmlspecialchars($logoFallbackText) ?>
                </span>
            <?php else: ?>
                <span><?= htmlspecialchars($logoFallbackText) ?></span>
            <?php endif; ?>
        </div>

        <!-- Hospital Details -->
        <div class="hospital-details">
            <?php if ($hospitalShort !== ''): ?>
                <div class="short-name">
                    <?= htmlspecialchars($hospitalShort) ?>
                </div>
            <?php endif; ?>

            <h1 class="hospital-name">
                <?= htmlspecialchars($hospitalName) ?>
            </h1>

            <div class="hospital-location">
                <i class="fa-solid fa-location-dot"></i>
                <?= htmlspecialchars($hospitalLocation !== '' ? $hospitalLocation : 'Hospital Location') ?>
            </div>
        </div>
    </div>
</header>

<!-- MAIN -->
<main class="main-container">

    <!-- BACK -->
    <div class="back-container">
        <a href="<?= htmlspecialchars($backUrl) ?>" class="back-btn">
            <i class="fa-solid fa-arrow-left"></i>
            Back
        </a>
    </div>

    <!-- HOSPITAL STATUS -->
    <div class="status-grid">
        <div class="status-card">
            <div class="status-label">
                <?= htmlspecialchars($hospitalStatus['label']) ?>
            </div>
            <div class="status-value <?= $hospitalStatus['open'] ? 'open' : '' ?>">
                <?= htmlspecialchars($hospitalStatus['value']) ?>
            </div>
        </div>
    </div>

    <!-- OPD TIMINGS -->
    <section class="section">
        <div class="section-header">
            <div class="section-icon">
                <i class="fa-solid fa-user-doctor"></i>
            </div>
            <h2>OPD Timings</h2>
        </div>

        <div class="section-content">
            <!-- DOCTOR SCHEDULE -->
            <div class="timing-grid">
                <div class="timing-card">
                    <div class="timing-card-title">
                        Doctor Schedule
                    </div>

                    <?php if (!empty($doctorSchedule)): ?>
                        <?php foreach ($doctorSchedule as $schedule): ?>
                            <div
                                class="timing-row"
                                data-doctor-id="<?= htmlspecialchars((string)$schedule['id']) ?>"
                            >
                                <!-- Doctor -->
                                <span class="timing-name">
                                    <?= htmlspecialchars($schedule['doctor']) ?>
                                </span>

                                <!-- Timing (Commented out for now) -->
                                <!--
                                <span class="time-badge">
                                    <?= htmlspecialchars($schedule['start_time'] ?? '') ?>
                                    –
                                    <?= htmlspecialchars($schedule['end_time'] ?? '') ?>
                                </span>
                                -->
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="timing-row">
                            <span class="timing-name" style="color:#64748b;">
                                No doctors found for this hospital.
                            </span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- NOTICE -->
            <div class="notice">
                <strong>Important:</strong>
                Please note that your scheduled OPD appointment
                time may be subject to change to facilitate the
                monitoring of critically ill patients.
            </div>
        </div>
    </section>

</main>

<!-- JAVASCRIPT -->
<script src="../js/schedule.js?v=2"></script>

</body>
</html>