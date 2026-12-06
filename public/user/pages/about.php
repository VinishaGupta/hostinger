<?php

// ======================================================
// HOSPITAL / MEDICAL FIRM DATA
// ======================================================

require_once __DIR__ . '/../db.php';

$registrationNumber = trim($_GET['reg'] ?? '');
$hospitalId = (int)($_GET['id'] ?? 0);
$hospitalAddress = [];

// Ensure contact visibility columns exist so SELECT never fails with 500
$visibilityColumns = [
    'show_std_code',
    'show_landline_number',
    'show_medical_firm_email',
    'show_mobile_number'
];

foreach ($visibilityColumns as $visCol) {
    $colCheck = @mysqli_query($con, "SHOW COLUMNS FROM `medical_firm_registrations` LIKE '{$visCol}'");
    if ($colCheck && mysqli_num_rows($colCheck) === 0) {
        @mysqli_query($con, "ALTER TABLE `medical_firm_registrations` ADD COLUMN `{$visCol}` TINYINT(1) NOT NULL DEFAULT 1");
    }
    if ($colCheck) {
        mysqli_free_result($colCheck);
    }
}

if ($hospitalId > 0 || $registrationNumber !== '') {
    if ($hospitalId > 0) {
        $sql = "SELECT
                    id,
                    registration_number,
                    firm_name,
                    firm_short_name,
                    firm_logo_path,
                    layout_map_path,
                    managed_by,
                    establishment_day,
                    establishment_month,
                    establishment_year,
                    website_link,
                    google_map_link,
                    std_code,
                    landline_number,
                    medical_firm_email,
                    mobile_number,
                    show_std_code,
                    show_landline_number,
                    show_medical_firm_email,
                    show_mobile_number,
                    plot_number,
                    building_name,
                    colony,
                    area,
                    landmark,
                    behind,
                    village,
                    taluka,
                    district,
                    state,
                    pin_code
                FROM medical_firm_registrations
                WHERE id = ?
                LIMIT 1";
        $stmt = mysqli_prepare($con, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $hospitalId);
        }
    } else {
        $sql = "SELECT
                    id,
                    registration_number,
                    firm_name,
                    firm_short_name,
                    firm_logo_path,
                    layout_map_path,
                    managed_by,
                    establishment_day,
                    establishment_month,
                    establishment_year,
                    website_link,
                    google_map_link,
                    std_code,
                    landline_number,
                    medical_firm_email,
                    mobile_number,
                    show_std_code,
                    show_landline_number,
                    show_medical_firm_email,
                    show_mobile_number,
                    plot_number,
                    building_name,
                    colony,
                    area,
                    landmark,
                    behind,
                    village,
                    taluka,
                    district,
                    state,
                    pin_code
                FROM medical_firm_registrations
                WHERE LOWER(TRIM(registration_number)) = LOWER(TRIM(?))
                LIMIT 1";
        $stmt = mysqli_prepare($con, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $registrationNumber);
        }
    }

    if (!empty($stmt)) {
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $hospitalAddress = mysqli_fetch_assoc($result) ?: [];

        if (!empty($hospitalAddress['registration_number'])) {
            $registrationNumber = trim($hospitalAddress['registration_number']);
        }
        if (!empty($hospitalAddress['id'])) {
            $hospitalId = (int)$hospitalAddress['id'];
        }

        mysqli_stmt_close($stmt);
    }
}

$medicalFirmName = trim($hospitalAddress['firm_name'] ?? '') ?: "Hospital Name";
$hindiName       = "अस्पताल का नाम";
$regionalName    = $medicalFirmName;

if ($registrationNumber !== '') {
    $sql = "SELECT english_name, hindi_name, regional_name
            FROM hospital_language
            WHERE TRIM(registration_number) = TRIM(?)
            ORDER BY id DESC
            LIMIT 1";

    $stmt = mysqli_prepare($con, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $registrationNumber);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $languageData = mysqli_fetch_assoc($result);

        if ($languageData) {
            $medicalFirmName = trim($languageData['english_name'] ?? '') ?: $medicalFirmName;
            $hindiName       = trim($languageData['hindi_name'] ?? '') ?: $hindiName;
            $regionalName    = trim($languageData['regional_name'] ?? '') ?: $regionalName;
        }

        mysqli_stmt_close($stmt);
    }
}

$shortName = trim($hospitalAddress['firm_short_name'] ?? '');
$logoFallbackText = !empty($shortName) ? substr($shortName, 0, 4) : (!empty($medicalFirmName) ? substr($medicalFirmName, 0, 4) : "Logo");

/* ==========================================================
   RESOLVE LOGO FILE PATH ACCURATELY FOR THE BROWSER
========================================================== */
$rawLogoPath = trim($hospitalAddress['firm_logo_path'] ?? '');
$resolvedLogo = null;

if (!empty($rawLogoPath)) {
    if (preg_match('#^https?://#i', $rawLogoPath)) {
        $resolvedLogo = $rawLogoPath;
    } else {
        $cleanedPath = ltrim($rawLogoPath, '/');

        if (file_exists(__DIR__ . '/../../superadmin/master/health-hub-admin/' . $cleanedPath)) {
            $resolvedLogo = '../../superadmin/master/health-hub-admin/' . $cleanedPath;
        } elseif (file_exists(__DIR__ . '/../../' . $cleanedPath)) {
            $resolvedLogo = '../../' . $cleanedPath;
        } elseif (file_exists(__DIR__ . '/../' . $cleanedPath)) {
            $resolvedLogo = '../' . $cleanedPath;
        } else {
            $resolvedLogo = '../../superadmin/master/health-hub-admin/' . $cleanedPath;
        }
    }
}

/* ==========================================================
   RESOLVE LAYOUT MAP FILE PATH
========================================================== */
$rawLayoutMapPath = trim($hospitalAddress['layout_map_path'] ?? '');
$resolvedLayoutMap = null;

if (!empty($rawLayoutMapPath)) {
    if (preg_match('#^https?://#i', $rawLayoutMapPath)) {
        $resolvedLayoutMap = $rawLayoutMapPath;
    } else {
        $cleanedLayoutMapPath = ltrim($rawLayoutMapPath, '/');

        if (file_exists(__DIR__ . '/../../superadmin/master/health-hub-admin/' . $cleanedLayoutMapPath)) {
            $resolvedLayoutMap = '../../superadmin/master/health-hub-admin/' . $cleanedLayoutMapPath;
        } elseif (file_exists(__DIR__ . '/../../' . $cleanedLayoutMapPath)) {
            $resolvedLayoutMap = '../../' . $cleanedLayoutMapPath;
        } elseif (file_exists(__DIR__ . '/../' . $cleanedLayoutMapPath)) {
            $resolvedLayoutMap = '../' . $cleanedLayoutMapPath;
        } else {
            $resolvedLayoutMap = '../../superadmin/master/health-hub-admin/' . $cleanedLayoutMapPath;
        }
    }
}

$managedByLabel = "Managed by / Promoted by / Conducted by";
$managedBy = trim($hospitalAddress['managed_by'] ?? '');

$day   = (int)($hospitalAddress['establishment_day'] ?? 0);
$month = (int)($hospitalAddress['establishment_month'] ?? 0);
$year  = (int)($hospitalAddress['establishment_year'] ?? 0);

$establishedDate = '';
if ($month > 0 && $day > 0 && $year > 0 && checkdate($month, $day, $year)) {
    $establishedDate = date('d F Y', strtotime("$year-$month-$day"));
}

$locationParts = array_filter([
    $hospitalAddress['village'] ?? '',
    $hospitalAddress['taluka'] ?? '',
    $hospitalAddress['district'] ?? '',
    $hospitalAddress['state'] ?? '',
    $hospitalAddress['pin_code'] ?? ''
], function ($value) {
    return trim((string)$value) !== '';
});

$locationName = implode(', ', $locationParts);

$rawWebsite     = trim($hospitalAddress['website_link'] ?? '');
$website        = ($rawWebsite !== '' && $rawWebsite !== '#')
    ? (preg_match('#^https?://#i', $rawWebsite) ? $rawWebsite : 'https://' . $rawWebsite)
    : '';
$websiteDisplay = "Website Link";
$googleLocation     = trim($hospitalAddress['google_map_link'] ?? '');
$googleLocationText = "Google Link";

// ======================================================
// MEDICAL FIRM CONTACT DETAILS (ONLY SELECTED & FILLED)
// ======================================================
$stdCode          = trim((string)($hospitalAddress['std_code'] ?? ''));
$landlineNumber   = trim((string)($hospitalAddress['landline_number'] ?? ''));
$medicalFirmEmail = trim((string)($hospitalAddress['medical_firm_email'] ?? ''));
$mobileNumber     = trim((string)($hospitalAddress['mobile_number'] ?? ''));

$showStdCode          = (int)($hospitalAddress['show_std_code'] ?? 1) === 1;
$showLandlineNumber   = (int)($hospitalAddress['show_landline_number'] ?? 1) === 1;
$showMedicalFirmEmail = (int)($hospitalAddress['show_medical_firm_email'] ?? 1) === 1;
$showMobileNumber     = (int)($hospitalAddress['show_mobile_number'] ?? 1) === 1;

$contactDetails = array_filter([
    'Medical Firm STD Code'        => $showStdCode ? $stdCode : '',
    'Medical Firm Landline Number' => $showLandlineNumber ? $landlineNumber : '',
    'Medical Firm Email'           => $showMedicalFirmEmail ? $medicalFirmEmail : '',
    'Medical Firm Mobile Number'   => $showMobileNumber ? $mobileNumber : '',
], fn($value) => $value !== '');

// ======================================================
// HOSPITAL NAME LANGUAGES
// ======================================================
$hospitalNames = array_values(array_unique(array_filter([
    $medicalFirmName,
    $hindiName,
    $regionalName
], fn($n) => trim((string)$n) !== '')));

if (empty($hospitalNames)) {
    $hospitalNames = [$medicalFirmName];
}

// ======================================================
// MULTI-LINE FORMATTED ADDRESS
// ======================================================
$formatLine = function (array $parts): string {
    $filtered = array_filter(array_map(fn($v) => trim((string)$v), $parts), fn($v) => $v !== '');
    return implode(', ', $filtered);
};

$line1 = $formatLine([
    $hospitalAddress['plot_number'] ?? '',
    $hospitalAddress['building_name'] ?? ''
]);

$line2 = $formatLine([
    $hospitalAddress['colony'] ?? '',
    $hospitalAddress['area'] ?? ''
]);

$line3 = $formatLine([
    $hospitalAddress['landmark'] ?? '',
    $hospitalAddress['behind'] ?? ''
]);

$line4 = $formatLine([
    $hospitalAddress['village'] ?? '',
    $hospitalAddress['taluka'] ?? ''
]);

$districtState = $formatLine([
    $hospitalAddress['district'] ?? '',
    $hospitalAddress['state'] ?? ''
]);
$pinCode = trim((string)($hospitalAddress['pin_code'] ?? ''));
$line5 = ($districtState !== '' && $pinCode !== '')
    ? "$districtState - $pinCode"
    : ($districtState ?: $pinCode);

$formattedAddressLines = array_values(array_filter(
    [$line1, $line2, $line3, $line4, $line5],
    fn($line) => $line !== ''
));

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($medicalFirmName) ?></title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0"
    >

    <style>
        /* ======================================================
           GLOBAL
        ====================================================== */
        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            width: 100%;
            overflow-x: hidden;
        }

        body {
            font-family: "Inter", sans-serif;
            background: #f8f9ff;
        }

        /* ======================================================
           HOSPITAL HEADER
        ====================================================== */
        .hospital-header-container {
            width: 100%;
        }

        .hospital-header-main {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 40px;
            width: 100%;
        }

        /* ======================================================
           HOSPITAL INFORMATION
        ====================================================== */
        .hospital-info {
            display: flex;
            align-items: flex-start;
            gap: 24px;
            flex: 1;
            min-width: 0;
        }

        .hospital-details {
            flex: 1;
            min-width: 0;
        }

        /* ======================================================
           LOGO (MATCHING HOME PAGE)
        ====================================================== */
        .hospital-logo {
            width: 120px;
            height: 120px;
            padding: 0;
            overflow: hidden;
            border: none;
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 800;
            color: #003d9b;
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

        /* ======================================================
           HOSPITAL NAME
        ====================================================== */
        #hospitalName {
            transition: opacity .35s ease;
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        /* ======================================================
           MANAGED BY
        ====================================================== */
        .managed-by {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            flex-wrap: wrap;
        }

        .managed-by-label {
            line-height: 1.5;
        }

        .managed-by-name {
            line-height: 1.5;
            max-width: 100%;
            overflow-wrap: anywhere;
        }

        /* ======================================================
           ESTABLISHMENT
        ====================================================== */
        .established-row {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        /* ======================================================
           LOCATION
        ====================================================== */
        .location-row {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .location-name {
            overflow-wrap: anywhere;
        }

        /* ======================================================
           RIGHT SIDE BUTTONS
        ====================================================== */
        .hospital-buttons {
            display: flex;
            flex-direction: column;
            gap: 16px;
            width: 280px;
            flex-shrink: 0;
            margin-left: auto;
        }

        .hospital-buttons a {
            width: 100%;
            text-align: center;
            overflow-wrap: anywhere;
        }

        /* ======================================================
           MAIN CONTENT
        ====================================================== */
        .main-container {
            width: 100%;
        }

        /* ======================================================
           MEDICAL CARDS
        ====================================================== */
        .medical-grid {
            width: 100%;
        }

        .medical-card {
            min-width: 0;
        }

        .medical-card h3 {
            overflow-wrap: anywhere;
        }

        .medical-card-content p {
            overflow-wrap: anywhere;
        }

        /* ======================================================
           HOSPITAL INFORMATION + ADDRESS UI
        ====================================================== */
        .hospital-details-section {
            width: 100%;
            padding: 28px;
            background: #fff;
            border: 1px solid #dbe5f2;
            border-radius: 18px;
            box-shadow: 0 5px 18px rgba(15, 23, 42, 0.05);
        }

        .details-section-heading {
            display: flex;
            align-items: center;
            gap: 14px;
            padding-bottom: 16px;
            margin-bottom: 16px;
            border-bottom: 2px solid #e2e8f0;
        }

        .details-section-heading > .material-symbols-outlined {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            border-radius: 12px;
            background: #eaf4ff;
            color: #0b4da2;
            font-size: 24px;
        }

        .details-section-heading h2 {
            margin: 0;
            color: #0b4da2;
            font-size: 21px;
            font-weight: 700;
        }

        .details-section-heading p {
            margin: 4px 0 0;
            color: #64748b;
            font-size: 13px;
        }

        /* ======================================================
           TABLET
        ====================================================== */
        @media (max-width: 1024px) {
            .hospital-header-main {
                gap: 25px;
            }

            .hospital-info {
                gap: 18px;
            }

            .hospital-buttons {
                width: 230px;
            }

            #hospitalName {
                font-size: 32px !important;
            }
        }

        /* ======================================================
           MOBILE
        ====================================================== */
        @media (max-width: 768px) {
            .hospital-header-container {
                padding: 20px 16px !important;
            }

            .hospital-header-main {
                display: flex;
                flex-direction: column;
                gap: 22px;
            }

            .hospital-info {
                width: 100%;
                gap: 14px;
                align-items: flex-start;
            }

            .hospital-details {
                width: calc(100% - 86px);
            }

            .hospital-logo {
                width: 72px;
                height: 72px;
                min-width: 72px;
                font-size: 17px;
            }

            .short-name {
                font-size: 12px !important;
                line-height: 1.2;
            }

            #hospitalName {
                font-size: 27px !important;
                line-height: 1.15 !important;
                margin-top: 5px !important;
            }

            .managed-by {
                display: block;
                margin-top: 10px !important;
            }

            .managed-by-label {
                display: block;
                font-size: 13px !important;
                line-height: 1.5;
                margin-bottom: 7px;
            }

            .managed-by-name {
                display: block;
                width: 100%;
                padding: 9px 13px !important;
                font-size: 13px !important;
                border-radius: 17px !important;
            }

            .established-row {
                margin-top: 12px !important;
                gap: 6px;
            }

            .established-row .material-symbols-outlined {
                font-size: 19px !important;
            }

            .established-label {
                font-size: 13px !important;
            }

            .established-date {
                font-size: 13px !important;
                padding: 6px 10px !important;
            }

            .location-row {
                margin-top: 12px !important;
                gap: 6px;
            }

            .location-row .material-symbols-outlined {
                font-size: 21px !important;
            }

            .location-name {
                font-size: 18px !important;
            }

            .hospital-buttons {
                width: 100%;
                margin: 0 !important;
                gap: 10px;
            }

            .hospital-buttons a {
                width: 100%;
                padding: 13px 15px !important;
                font-size: 15px !important;
                border-radius: 14px !important;
            }

            .main-container {
                padding: 32px 16px !important;
            }

            .page-heading {
                margin-bottom: 30px !important;
            }

            .page-heading h1 {
                font-size: 34px !important;
                line-height: 1.15 !important;
            }

            .page-heading p {
                font-size: 16px !important;
                line-height: 1.6 !important;
                margin-top: 12px !important;
            }

            .management-section {
                margin-top: -5px !important;
                margin-bottom: 30px !important;
            }

            .management-section a {
                width: 100%;
                justify-content: center;
                font-size: 16px !important;
                padding: 13px 18px !important;
            }

            .medical-grid {
                grid-template-columns: 1fr !important;
                gap: 16px !important;
            }

            .medical-card {
                grid-column: auto !important;
                padding: 20px !important;
                border-radius: 16px !important;
            }

            .medical-card h3 {
                font-size: 18px !important;
                line-height: 1.35;
            }

            .medical-card-content {
                font-size: 16px !important;
                line-height: 1.6;
            }

            .hospital-details-section {
                padding: 18px;
                border-radius: 14px;
            }

            .details-section-heading h2 {
                font-size: 18px;
            }
        }

        /* ======================================================
           SMALL PHONES
        ====================================================== */
        @media (max-width: 400px) {
            .hospital-header-container {
                padding: 18px 12px !important;
            }

            .hospital-info {
                gap: 11px;
            }

            .hospital-logo {
                width: 62px;
                height: 62px;
                min-width: 62px;
                font-size: 15px;
            }

            .hospital-details {
                width: calc(100% - 73px);
            }

            .short-name {
                font-size: 11px !important;
            }

            #hospitalName {
                font-size: 23px !important;
            }

            .managed-by-label {
                font-size: 12px !important;
            }

            .managed-by-name {
                font-size: 12px !important;
                padding: 8px 11px !important;
            }

            .established-label {
                font-size: 12px !important;
            }

            .established-date {
                font-size: 12px !important;
            }

            .location-name {
                font-size: 17px !important;
            }

            .main-container {
                padding-left: 12px !important;
                padding-right: 12px !important;
            }

            .page-heading h1 {
                font-size: 30px !important;
            }

            .page-heading p {
                font-size: 15px !important;
            }

            .medical-card {
                padding: 17px !important;
            }

            .medical-card h3 {
                font-size: 17px !important;
            }

            .medical-card-content {
                font-size: 15px !important;
            }
        }

        /* ======================================================
           HOSPITAL LAYOUT MAP
        ====================================================== */
        .layout-map-section {
            width: 100%;
            margin-top: 24px;
            padding: 28px;
            background: #ffffff;
            border: 1px solid #dbe5f2;
            border-radius: 18px;
            box-shadow: 0 5px 18px rgba(15, 23, 42, 0.05);
        }

        .layout-map-preview {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
        }

        .layout-map-preview p {
            color: #64748b;
            font-size: 15px;
            margin-top: 5px;
        }

        .view-layout-map-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px 22px;
            background: #0b4da2;
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .view-layout-map-btn:hover {
            background: #083b80;
            transform: translateY(-2px);
        }

        /* ======================================================
           LAYOUT MAP POPUP
        ====================================================== */
        .layout-map-modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 99999;
            background: rgba(15, 23, 42, 0.88);
            align-items: center;
            justify-content: center;
            padding: 30px;
        }

        .layout-map-modal.active {
            display: flex;
        }

        .layout-map-modal-content {
            position: relative;
            width: 100%;
            max-width: 1100px;
            max-height: 90vh;
            background: #ffffff;
            border-radius: 16px;
            padding: 18px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .layout-map-modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 48px 15px 4px;
            flex-shrink: 0;
        }

        .layout-map-modal-header h2 {
            color: #0b4da2;
            font-size: 20px;
            font-weight: 700;
            margin: 0;
        }

        .layout-map-close {
            position: absolute;
            top: 12px;
            right: 12px;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fee2e2;
            color: #dc2626;
            border: none;
            border-radius: 50%;
            font-size: 28px;
            line-height: 1;
            cursor: pointer;
            z-index: 2;
            transition: 0.2s ease;
        }

        .layout-map-close:hover {
            background: #dc2626;
            color: #ffffff;
        }

        .layout-map-image-container {
            width: 100%;
            flex: 1;
            min-height: 0;
            overflow: auto;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f1f5f9;
            border-radius: 10px;
        }

        .layout-map-image-container img {
            display: block;
            max-width: 100%;
            max-height: 75vh;
            width: auto;
            height: auto;
            object-fit: contain;
        }

        @media (max-width: 768px) {
            .layout-map-section {
                padding: 18px;
                border-radius: 14px;
            }

            .layout-map-preview {
                align-items: stretch;
                flex-direction: column;
            }

            .view-layout-map-btn {
                width: 100%;
            }

            .layout-map-modal {
                padding: 10px;
            }

            .layout-map-modal-content {
                padding: 12px;
                max-height: 90vh;
                border-radius: 12px;
            }

            .layout-map-modal-header h2 {
                font-size: 17px;
            }

            .layout-map-close {
                width: 36px;
                height: 36px;
                top: 9px;
                right: 9px;
            }

            .layout-map-image-container img {
                max-height: 75vh;
            }
        }
    </style>
</head>

<body>

<!-- ==================================================
     HOSPITAL HEADER
=================================================== -->
<section class="border-b shadow-sm bg-white">
    <div class="max-w-7xl mx-auto px-8 py-6 hospital-header-container">
        <div class="hospital-header-main">

            <!-- LEFT SIDE / HOSPITAL INFORMATION -->
            <div class="hospital-info">

                <!-- LOGO -->
                <div class="hospital-logo">
                    <?php if (!empty($resolvedLogo)): ?>
                        <img
                            src="<?= htmlspecialchars($resolvedLogo) ?>"
                            alt="<?= htmlspecialchars($medicalFirmName) ?> Logo"
                            onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.classList.remove('hidden');"
                        >
                        <span class="hidden text-2xl font-bold text-[#003d9b]">
                            <?= htmlspecialchars($logoFallbackText) ?>
                        </span>
                    <?php else: ?>
                        <span><?= htmlspecialchars($logoFallbackText) ?></span>
                    <?php endif; ?>
                </div>

                <!-- HOSPITAL DETAILS -->
                <div class="hospital-details">

                    <?php if (!empty($registrationNumber)): ?>
                        <p class="text-sm font-semibold text-gray-500 mb-1">
                            REG: <?= htmlspecialchars($registrationNumber) ?>
                        </p>
                    <?php endif; ?>

                    <!-- SHORT NAME -->
                    <?php if (!empty($shortName)): ?>
                        <p class="short-name text-sm font-semibold text-indigo-600 tracking-wide uppercase">
                            <?= htmlspecialchars($shortName) ?>
                        </p>
                    <?php endif; ?>

                    <!-- HOSPITAL NAME -->
                    <h1
                        id="hospitalName"
                        class="text-4xl font-bold text-[#0B4DA2] leading-tight mt-1"
                    >
                        <?= htmlspecialchars($hospitalNames[0]) ?>
                    </h1>

                    <!-- MANAGED BY -->
                    <?php if (!empty($managedBy)): ?>
                        <div class="managed-by mt-2">
                            <span class="managed-by-label text-sm font-semibold text-gray-700">
                                <?= htmlspecialchars($managedByLabel) ?>
                            </span>
                            <span class="managed-by-name px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-sm font-medium">
                                <?= htmlspecialchars($managedBy) ?>
                            </span>
                        </div>
                    <?php endif; ?>

                    <!-- ESTABLISHMENT DATE -->
                    <?php if (!empty($establishedDate)): ?>
                        <div class="established-row mt-3">
                            <span class="material-symbols-outlined text-[#0B4DA2] text-[20px]">
                                calendar_month
                            </span>
                            <span class="established-label text-sm font-semibold text-gray-700">
                                Established
                            </span>
                            <span class="established-date px-3 py-1 rounded-full bg-blue-50 text-[#0B4DA2] text-sm font-semibold">
                                <?= htmlspecialchars($establishedDate) ?>
                            </span>
                        </div>
                    <?php endif; ?>

                    <!-- LOCATION -->
                    <?php if (!empty($locationName)): ?>
                        <div class="location-row mt-3">
                            <span class="material-symbols-outlined text-[#006878] text-[20px]">
                                location_on
                            </span>
                            <p class="location-name text-xl font-semibold text-[#006878]">
                                <?= htmlspecialchars($locationName) ?>
                            </p>
                        </div>
                    <?php endif; ?>

                </div>
            </div>

            <!-- RIGHT SIDE BUTTONS -->
            <div class="hospital-buttons">

                <!-- WEBSITE -->
                <?php if (!empty($website)): ?>
                    <a
                        href="<?= htmlspecialchars($website) ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="px-8 py-4 border-4 border-sky-500 rounded-2xl text-lg font-semibold bg-white shadow whitespace-nowrap hover:bg-sky-50 transition"
                    >
                        <?= htmlspecialchars($websiteDisplay) ?>
                    </a>
                <?php endif; ?>

                <!-- GOOGLE LOCATION -->
                <?php if (!empty($googleLocation)): ?>
                    <a
                        href="<?= htmlspecialchars($googleLocation) ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="px-14 py-4 bg-blue-600 text-white rounded-2xl text-lg font-bold shadow"
                    >
                        <?= htmlspecialchars($googleLocationText) ?>
                    </a>
                <?php endif; ?>

            </div>

        </div>
    </div>
</section>

<!-- ==================================================
     MAIN CONTENT
=================================================== -->
<div class="max-w-6xl mx-auto px-8 py-12 main-container">

    <!-- PAGE HEADER -->
    <header class="mb-12 page-heading">
        <h1 class="text-5xl md:text-5xl font-extrabold text-blue-700 leading-tight">
            Health Headquarters
        </h1>
        <p class="mt-4 text-xl text-slate-600 max-w-4xl leading-relaxed">
            Explore medical systems, therapies, healthcare facilities,
            insurance providers and complete hospital information.
        </p>
    </header>

    <!-- MANAGEMENT BUTTON -->
    <!--./management.php?id=<?= urlencode((string)$hospitalId) ?>&reg=<?= urlencode($registrationNumber) ?>-->
    <div class="mb-12 -mt-6 management-section">
        <a
            href="#"
            class="inline-flex items-center gap-3
                   bg-blue-600 hover:bg-blue-700
                   text-white font-bold text-lg
                   px-7 py-3.5
                   rounded-xl
                   shadow-md hover:shadow-lg
                   transition-all duration-200
                   hover:-translate-y-0.5"
        >
            <span class="material-symbols-outlined text-[24px]">
                business
            </span>
            Management
        </a>
    </div>

    <!-- MEDICAL INFORMATION -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 medical-grid">

        <!-- DISTINCT MEDICAL SYSTEMS -->
        <div class="border border-gray-300 rounded-2xl p-6 bg-white shadow-sm medical-card">
            <h3 class="text-sky-500 text-xl font-bold border-b-4 border-sky-500 pb-2 inline-block">
                Distinct Medical Systems
            </h3>
            <div id="medicalSystemsList" class="mt-5 space-y-3 text-lg text-slate-700 medical-card-content">
                <p>Loading medical systems...</p>
            </div>
        </div>

        <!-- CONTROLLED BY -->
        <div class="border border-gray-300 rounded-2xl p-6 bg-white shadow-sm medical-card">
            <h3 class="text-sky-500 text-xl font-bold border-b-4 border-sky-500 pb-2 inline-block">
                Controlled by
            </h3>
            <div id="controlledByList" class="mt-5 space-y-3 text-lg text-slate-700 medical-card-content">
                <p>Loading controlled by information...</p>
            </div>
        </div>

        <!-- TYPES OF MEDICAL FIRM -->
        <div class="border border-gray-300 rounded-2xl p-6 bg-white shadow-sm medical-card">
            <h3 class="text-sky-500 text-xl font-bold border-b-4 border-sky-500 pb-2 inline-block">
                Types of medical firm
            </h3>
            <div id="cureCentersList" class="mt-5 space-y-3 text-lg text-slate-700 medical-card-content">
                <p>Loading medical firm types...</p>
            </div>
        </div>

        <!-- THERAPY HUB -->
        <div class="border border-gray-300 rounded-2xl p-6 bg-white shadow-sm medical-card">
            <h3 class="text-sky-500 text-xl font-bold border-b-4 border-sky-500 pb-2 inline-block">
                Therapy Hub
            </h3>
            <div id="therapiesList" class="mt-5 space-y-3 text-lg text-slate-700 medical-card-content">
                <p>Loading therapies...</p>
            </div>
        </div>

        <!-- HEALTH INSURANCE COMPANY -->
        <div class="border border-gray-300 rounded-2xl p-6 bg-white shadow-sm lg:col-span-2 medical-card">
            <h3 class="text-sky-500 text-xl font-bold border-b-4 border-sky-500 pb-2 inline-block">
                Health Insurance Company
            </h3>
            <div id="healthInsuranceCompaniesList" class="mt-5 space-y-3 text-lg text-slate-700 medical-card-content">
                <p>Loading health insurance companies...</p>
            </div>
        </div>

    </div>

    <!-- ADDRESS DETAILS -->
    <?php if (!empty($formattedAddressLines)): ?>
    <section class="hospital-details-section mt-6">
        <div class="details-section-heading">
            <span class="material-symbols-outlined" aria-hidden="true">location_on</span>
            <div>
                <h2>Address Details</h2>
                <p>Complete address and location information</p>
            </div>
        </div>

        <div class="pt-2 space-y-2 text-[17px] sm:text-lg text-slate-800 leading-relaxed">
            <?php foreach ($formattedAddressLines as $index => $line): ?>
                <p>
                    <?= htmlspecialchars($line, ENT_QUOTES, 'UTF-8') ?><?= ($index < count($formattedAddressLines) - 1) ? ',' : '' ?>
                </p>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- MEDICAL FIRM CONTACT DETAILS (ONLY SHOWN FOR SELECTED & FILLED FIELDS) -->
    <?php if (!empty($contactDetails)): ?>
    <section class="hospital-details-section mt-6">
        <div class="details-section-heading">
            <span class="material-symbols-outlined" aria-hidden="true">call</span>
            <div>
                <h2>Medical Firm Contact Details</h2>
                <p>Phone and email contact information</p>
            </div>
        </div>

        <div class="pt-2 space-y-2 text-[17px] sm:text-lg text-slate-800 leading-relaxed">
            <?php foreach ($contactDetails as $label => $value): ?>
                <p>
                    <span class="font-semibold text-slate-900"><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>:</span>
                    <?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- ==================================================
         HOSPITAL LAYOUT MAP
    ================================================== -->
    <?php if (!empty($resolvedLayoutMap)): ?>

    <section class="layout-map-section">

        <div class="details-section-heading">

            <span class="material-symbols-outlined" aria-hidden="true">
                map
            </span>

            <div>
                <h2>Hospital Layout Map</h2>
                <p>View the complete hospital layout and floor plan</p>
            </div>

        </div>

        <div class="layout-map-preview">

            <div>
                <h3 class="text-lg font-semibold text-slate-800">
                    Hospital Layout
                </h3>

                <p>
                    Click below to view the uploaded hospital layout map.
                </p>
            </div>

            <button
                type="button"
                class="view-layout-map-btn"
                onclick="openLayoutMap()"
            >
                <span class="material-symbols-outlined">
                    visibility
                </span>

                View Layout Map
            </button>

        </div>

    </section>

    <!-- LAYOUT MAP MODAL -->
    <div
        id="layoutMapModal"
        class="layout-map-modal"
        onclick="handleLayoutMapOutsideClick(event)"
        aria-hidden="true"
    >

        <div class="layout-map-modal-content">

            <!-- MODAL HEADER -->
            <div class="layout-map-modal-header">
                <h2>Hospital Layout Map</h2>
            </div>

            <!-- CLOSE BUTTON -->
            <button
                type="button"
                class="layout-map-close"
                onclick="closeLayoutMap()"
                aria-label="Close layout map"
            >
                &times;
            </button>

            <!-- LAYOUT IMAGE -->
            <div class="layout-map-image-container">
                <img
                    src="<?= htmlspecialchars($resolvedLayoutMap, ENT_QUOTES, 'UTF-8') ?>"
                    alt="Hospital Layout Map"
                >
            </div>

        </div>

    </div>

    <?php endif; ?>

</div>

<!-- ==================================================
     HOSPITAL NAME LANGUAGE ROTATION
=================================================== -->
<script>
const hospitalNames = <?= json_encode(
    $hospitalNames,
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
) ?>;

let current = 0;

if (hospitalNames.length > 1) {
    setInterval(() => {
        const title = document.getElementById("hospitalName");
        if (!title) return;

        title.style.opacity = "0";

        setTimeout(() => {
            current = (current + 1) % hospitalNames.length;
            title.textContent = hospitalNames[current];
            title.style.opacity = "1";
        }, 300);
    }, 2500);
}
</script>

<script>
const activeRegNumber = <?= json_encode($registrationNumber) ?>;

async function loadMedicalSystems() {
    const container = document.getElementById("medicalSystemsList");
    if (!container) return;

    const params = new URLSearchParams(window.location.search);
    const registrationNumber = params.get("reg") || activeRegNumber;

    if (!registrationNumber) {
        container.textContent = "Hospital registration number is missing.";
        return;
    }

    try {
        const url = "/user/api/medical-systems/get.php?registration_number="
            + encodeURIComponent(registrationNumber);

        const response = await fetch(url);
        const result = await response.json();

        if (!response.ok || result.success !== true) {
            throw new Error("Unable to fetch medical systems.");
        }

        container.replaceChildren();

        if (!Array.isArray(result.data) || result.data.length === 0) {
            container.textContent = "No medical systems selected.";
            return;
        }

        result.data.forEach(function (system) {
            const paragraph = document.createElement("p");
            paragraph.textContent = system;
            container.appendChild(paragraph);
        });
    } catch (error) {
        console.error("Medical systems API error:", error);
        container.textContent = "Unable to load medical systems.";
    }
}

async function loadTherapies() {
    const container = document.getElementById("therapiesList");
    if (!container) return;

    const params = new URLSearchParams(window.location.search);
    const registrationNumber = params.get("reg") || activeRegNumber;

    if (!registrationNumber) {
        container.textContent = "Hospital registration number is missing.";
        return;
    }

    try {
        const url = "/user/api/therapies/get.php?registration_number="
            + encodeURIComponent(registrationNumber);

        const response = await fetch(url);
        const result = await response.json();

        if (!response.ok || result.success !== true) {
            throw new Error("Unable to fetch therapies.");
        }

        container.replaceChildren();

        if (!Array.isArray(result.data) || result.data.length === 0) {
            container.textContent = "No therapies selected.";
            return;
        }

        result.data.forEach(function (therapy) {
            const paragraph = document.createElement("p");
            paragraph.textContent = therapy;
            container.appendChild(paragraph);
        });
    } catch (error) {
        console.error("Therapies API error:", error);
        container.textContent = "Unable to load therapies.";
    }
}

async function loadHealthInsuranceCompanies() {
    const container = document.getElementById("healthInsuranceCompaniesList");
    if (!container) return;

    const params = new URLSearchParams(window.location.search);
    const registrationNumber = params.get("reg") || activeRegNumber;

    if (!registrationNumber) {
        container.textContent = "Hospital registration number is missing.";
        return;
    }

    try {
        const url = "/user/api/insurance/get.php?registration_number="
            + encodeURIComponent(registrationNumber);

        const response = await fetch(url);
        const result = await response.json();

        if (!response.ok || result.success !== true) {
            throw new Error("Unable to fetch health insurance companies.");
        }

        container.replaceChildren();

        if (!Array.isArray(result.data) || result.data.length === 0) {
            container.textContent = "No health insurance companies selected.";
            return;
        }

        result.data.forEach(function (company) {
            const paragraph = document.createElement("p");
            paragraph.textContent = company;
            container.appendChild(paragraph);
        });
    } catch (error) {
        console.error("Health insurance API error:", error);
        container.textContent = "Unable to load health insurance companies.";
    }
}

async function loadControlledBy() {
    const container = document.getElementById("controlledByList");
    if (!container) return;

    const params = new URLSearchParams(window.location.search);
    const registrationNumber = params.get("reg") || activeRegNumber;

    if (!registrationNumber) {
        container.textContent = "Hospital registration number is missing.";
        return;
    }

    try {
        const url = "/user/api/controlled-by/get.php?registration_number="
            + encodeURIComponent(registrationNumber);

        const response = await fetch(url);
        const result = await response.json();

        if (!response.ok || result.success !== true) {
            throw new Error("Unable to fetch Controlled by information.");
        }

        container.replaceChildren();

        const publicHealthcare  = result.public_healthcare?.selected?.trim() || "";
        const privateHealthcare = result.private_healthcare?.selected?.trim() || "";
        const controlledBy      = result.controlled_by?.selected?.trim() || "";

        const selectedValue = publicHealthcare || privateHealthcare || controlledBy;

        if (!selectedValue) {
            container.textContent = "No option selected.";
            return;
        }

        const paragraph = document.createElement("p");
        paragraph.textContent = selectedValue;
        container.appendChild(paragraph);
    } catch (error) {
        console.error("Controlled by API error:", error);
        container.textContent = "Unable to load Controlled by information.";
    }
}

async function loadCureCenters() {
    const container = document.getElementById("cureCentersList");
    if (!container) return;

    const params = new URLSearchParams(window.location.search);
    const registrationNumber = params.get("reg") || activeRegNumber;

    if (!registrationNumber) {
        container.textContent = "Hospital registration number is missing.";
        return;
    }

    try {
        const url = "/user/api/medical-firm-types/get.php?registration_number="
            + encodeURIComponent(registrationNumber);

        const response = await fetch(url);
        const result = await response.json();

        if (!response.ok || result.success !== true) {
            throw new Error("Unable to fetch medical firm types.");
        }

        container.replaceChildren();

        const categories = result.data || {};
        const categoryNames = Object.keys(categories);

        if (categoryNames.length === 0) {
            container.textContent = "No Cure Center types selected.";
            return;
        }

        categoryNames.forEach(function (category) {
            const section = document.createElement("div");
            section.className = "mb-4";

            const heading = document.createElement("h4");
            heading.className = "font-bold text-sky-500 mb-2";
            heading.textContent = category;

            section.appendChild(heading);

            const types = Array.isArray(categories[category])
                ? categories[category]
                : [];

            types.forEach(function (type) {
                const paragraph = document.createElement("p");
                paragraph.textContent = type;
                section.appendChild(paragraph);
            });

            container.appendChild(section);
        });
    } catch (error) {
        console.error("Cure Center API error:", error);
        container.textContent = "Unable to load Cure Center details.";
    }
}

/* ======================================================
   HOSPITAL LAYOUT MAP MODAL
====================================================== */
function openLayoutMap() {
    const modal = document.getElementById("layoutMapModal");
    if (!modal) return;

    modal.classList.add("active");
    modal.setAttribute("aria-hidden", "false");
    document.body.style.overflow = "hidden";
}

function closeLayoutMap() {
    const modal = document.getElementById("layoutMapModal");
    if (!modal) return;

    modal.classList.remove("active");
    modal.setAttribute("aria-hidden", "true");
    document.body.style.overflow = "";
}

function handleLayoutMapOutsideClick(event) {
    if (event.target.id === "layoutMapModal") {
        closeLayoutMap();
    }
}

document.addEventListener("keydown", function(event) {
    if (event.key === "Escape") {
        closeLayoutMap();
    }
});

loadMedicalSystems();
loadTherapies();
loadHealthInsuranceCompanies();
loadControlledBy();
loadCureCenters();
</script>

</body>
</html>