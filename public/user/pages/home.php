<?php

/*
|--------------------------------------------------------------------------
| HEALTH HUB - HOSPITAL HOME
|--------------------------------------------------------------------------
| Dynamic Database Data Fetch based on Selected Hospital
|--------------------------------------------------------------------------
*/

require_once __DIR__ . '/../db.php';

// Retrieve hospital by ID, registration_number, or hospital_code from GET query parameter
$hospital_id   = $_GET['id'] ?? null;
$hospital_code = $_GET['code'] ?? null;
$reg_number    = $_GET['reg'] ?? null;

$hospitalData = null;

if ($hospital_id || $hospital_code || $reg_number) {
    if ($hospital_id) {
        $stmt = mysqli_prepare($con, "SELECT * FROM `medical_firm_registrations` WHERE `id` = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "i", $hospital_id);
    } elseif ($reg_number) {
        $stmt = mysqli_prepare($con, "SELECT * FROM `medical_firm_registrations` WHERE LOWER(TRIM(`registration_number`)) = LOWER(TRIM(?)) LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $reg_number);
    } else {
        $stmt = mysqli_prepare($con, "SELECT * FROM `medical_firm_registrations` WHERE `hospital_code` = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $hospital_code);
    }

    mysqli_stmt_execute($stmt);
    $queryResult = mysqli_stmt_get_result($stmt);
    if ($queryResult && mysqli_num_rows($queryResult) > 0) {
        $hospitalData = mysqli_fetch_assoc($queryResult);
    }
    mysqli_stmt_close($stmt);
}

// Fallback to the first available hospital if no record found
if (!$hospitalData) {
    $fallbackResult = mysqli_query($con, "SELECT * FROM `medical_firm_registrations` ORDER BY `id` ASC LIMIT 1");
    if ($fallbackResult && mysqli_num_rows($fallbackResult) > 0) {
        $hospitalData = mysqli_fetch_assoc($fallbackResult);
    }
}

$hospitalCode       = trim($hospitalData['hospital_code'] ?? '');
$registrationNumber = trim($hospitalData['registration_number'] ?? '');

$selectedHospitalImages = [];

if ($registrationNumber !== '') {
    $photoQuery = "
        SELECT photos
        FROM hospital_photos_new
        WHERE LOWER(TRIM(registration_number)) = LOWER(TRIM(?))
        LIMIT 1
    ";

    $photoStmt = mysqli_prepare($con, $photoQuery);

    if ($photoStmt) {
        mysqli_stmt_bind_param($photoStmt, "s", $registrationNumber);

        if (mysqli_stmt_execute($photoStmt)) {
            $photoResult = mysqli_stmt_get_result($photoStmt);

            if ($photoResult && $photoRow = mysqli_fetch_assoc($photoResult)) {
                $allPhotos = json_decode($photoRow['photos'], true);

                if (is_array($allPhotos)) {
                    foreach ($allPhotos as $photo) {
                        if (
                            !empty($photo['is_selected']) &&
                            !empty($photo['is_published']) &&
                            empty($photo['is_deleted']) &&
                            !empty($photo['image_path'])
                        ) {
                            $selectedHospitalImages[] =
                                'https://livtara.in/superadmin/master/health-hub-admin/uploads/hospital/' .
                                basename($photo['image_path']);
                        }
                    }
                }
            }
        }

        mysqli_stmt_close($photoStmt);
    }
}

// Primary Full Name from medical_firm_registrations
$fullFirmName = trim($hospitalData['firm_name'] ?? '');
$shortName    = trim($hospitalData['firm_short_name'] ?? '');
$managedBy    = trim($hospitalData['managed_by'] ?? '');

// Fetch dynamic language names from hospital_language table (strictly full names only)
$languageNames = [];
$primaryDisplayName = null;

if (!empty($registrationNumber)) {
    $langQuery = "SELECT `english_name`, `hindi_name`, `regional_name`
                  FROM `hospital_language`
                  WHERE TRIM(`registration_number`) = TRIM(?)
                  ORDER BY `id` DESC
                  LIMIT 1";

    $langStmt = mysqli_prepare($con, $langQuery);

    if ($langStmt) {
        mysqli_stmt_bind_param($langStmt, "s", $registrationNumber);

        if (mysqli_stmt_execute($langStmt)) {
            $langRes = mysqli_stmt_get_result($langStmt);

            if ($langRes && $langRow = mysqli_fetch_assoc($langRes)) {
                $candidates = [
                    trim($langRow['english_name'] ?? ''),
                    trim($langRow['hindi_name'] ?? ''),
                    trim($langRow['regional_name'] ?? '')
                ];

                foreach ($candidates as $name) {
                    if ($name !== '' && strcasecmp($name, $shortName) !== 0) {
                        $languageNames[] = $name;
                    }
                }

                if (!empty($languageNames)) {
                    $primaryDisplayName = $languageNames[0];
                }
            }
        }

        mysqli_stmt_close($langStmt);
    }
}

// Fallback: If no multilingual full names exist, use the full firm name strictly (never short name)
if (empty($languageNames)) {
    if (!empty($fullFirmName)) {
        $languageNames = [$fullFirmName];
    }
}

if (empty($primaryDisplayName)) {
    $primaryDisplayName = $fullFirmName;
}

// Build human-readable address line
$addressParts = array_filter([
    $hospitalData['building_name'] ?? '',
    $hospitalData['area'] ?? '',
    $hospitalData['village'] ?? '',
    $hospitalData['taluka'] ?? '',
    $hospitalData['district'] ?? '',
    $hospitalData['state'] ?? '',
    $hospitalData['pin_code'] ?? ''
]);
$fullLocation = !empty($addressParts) ? implode(', ', $addressParts) : "";

// Clean website link: normalize protocol, null if absent
$rawWebsite = trim($hospitalData['website_link'] ?? '');
$websiteUrl = null;
if (!empty($rawWebsite) && $rawWebsite !== '#') {
    $websiteUrl = preg_match('#^https?://#i', $rawWebsite) ? $rawWebsite : 'https://' . $rawWebsite;
}

// Active hospital query parameter string for links
$urlParams = '?id=' . urlencode($hospitalData['id'] ?? '') . '&reg=' . urlencode($registrationNumber);

/* ==========================================================
   RESOLVE LOGO FILE PATH ACCURATELY FOR THE BROWSER
========================================================== */
$rawLogoPath = trim($hospitalData['firm_logo_path'] ?? '');
$resolvedLogo = null;

if (!empty($rawLogoPath)) {
    if (preg_match('#^https?://#i', $rawLogoPath)) {
        $resolvedLogo = $rawLogoPath;
    } else {
        $cleanedPath = ltrim($rawLogoPath, '/');
        
        // 1. Check relative path to superadmin health-hub-admin uploads
        if (file_exists(__DIR__ . '/../../superadmin/master/health-hub-admin/' . $cleanedPath)) {
            $resolvedLogo = '../../superadmin/master/health-hub-admin/' . $cleanedPath;
        } 
        // 2. Check root uploads folder
        elseif (file_exists(__DIR__ . '/../../' . $cleanedPath)) {
            $resolvedLogo = '../../' . $cleanedPath;
        } 
        // 3. Check user level uploads folder
        elseif (file_exists(__DIR__ . '/../' . $cleanedPath)) {
            $resolvedLogo = '../' . $cleanedPath;
        } 
        // 4. Default web-accessible fallback
        else {
            $resolvedLogo = '../../superadmin/master/health-hub-admin/' . $cleanedPath;
        }
    }
}

// Map database fields to UI
$hospital = [
    "id"               => $hospitalData["id"] ?? '',
    "logo"             => $resolvedLogo,
    "short_name"       => $shortName,
    "name"             => $primaryDisplayName, // Full name only
    "managed_by"       => $managedBy,
    "reg_number"       => $registrationNumber,
    "location"         => $fullLocation,
    "website"          => $websiteUrl,
    "google_link"      => !empty($hospitalData["google_map_link"]) ? $hospitalData["google_map_link"] : "#",
    "is_open_24_hours" => isset($hospitalData["is_open_24_hours"]) && (int)$hospitalData["is_open_24_hours"] === 1,
    "images"           => !empty($selectedHospitalImages)
        ? array_slice($selectedHospitalImages, 0, 3)
        : [
            !empty($hospitalData["layout_map_path"]) ? $hospitalData["layout_map_path"] : "../best-hospital-in-bangalore.jpg",
            "../hospital2.jpg",
            "../hospital3.jpg",
            "../hospital4.jpg"
        ],
    "hospital_names"   => array_values($languageNames)
];

?>

<!doctype html>
<html class="scroll-smooth" lang="en">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <title><?= htmlspecialchars($hospital["name"]) ?> — Health Hub</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&amp;display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
  <script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "primary-container": "#0052cc",
            "on-primary": "#ffffff",
            "on-tertiary-fixed-variant": "#930014",
            "tertiary-fixed": "#ffdad7",
            "surface-tint": "#0c56d0",
            "surface-dim": "#cbdbf5",
            surface: "#f8f9ff",
            error: "#ba1a1a",
            "surface-bright": "#f8f9ff",
            "surface-variant": "#d3e4fe",
            "primary-fixed-dim": "#b2c5ff",
            "on-secondary-fixed": "#001f26",
            "secondary-fixed-dim": "#5dd6f3",
            "inverse-primary": "#b2c5ff",
            "secondary-fixed": "#adecff",
            "secondary-container": "#6ae1ff",
            "tertiary-fixed-dim": "#ffb3ae",
            tertiary: "#8c0013",
            "on-primary-container": "#c4d2ff",
            "on-error": "#ffffff",
            "tertiary-container": "#b51220",
            "on-tertiary-container": "#ffc5c0",
            "on-error-container": "#93000a",
            "surface-container-lowest": "#ffffff",
            "on-tertiary-fixed": "#410004",
            "on-secondary-container": "#006374",
            "surface-container-high": "#dce9ff",
            "surface-container": "#e5eeff",
            "on-secondary": "#ffffff",
            "on-surface-variant": "#434654",
            secondary: "#00687a",
            "on-background": "#0b1c30",
            "on-primary-fixed": "#001848",
            "error-container": "#ffdad6",
            "outline-variant": "#c3c6d6",
            "surface-container-low": "#eff4ff",
            "on-primary-fixed-variant": "#0040a2",
            "primary-fixed": "#dae2ff",
            background: "#f8f9ff",
            outline: "#737685",
            "on-tertiary": "#ffffff",
            "inverse-on-surface": "#eaf1ff",
            "on-secondary-fixed-variant": "#004e5d",
            primary: "#003d9b",
            "on-surface": "#0b1c30",
            "inverse-surface": "#213145",
            "surface-container-highest": "#d3e4fe",
          },
          borderRadius: {
            DEFAULT: "0.25rem",
            lg: "0.5rem",
            xl: "0.75rem",
            full: "9999px",
          },
          spacing: {
            "margin-mobile": "16px",
            "container-max": "1280px",
            "margin-desktop": "40px",
            base: "8px",
            gutter: "24px",
          },
          fontFamily: {
            "headline-lg-mobile": ["Inter"],
            "headline-md": ["Inter"],
            "display-lg": ["Inter"],
            "label-md": ["Inter"],
            "body-lg": ["Inter"],
            "label-sm": ["Inter"],
            "headline-lg": ["Inter"],
            "body-md": ["Inter"],
          },
          fontSize: {
            "headline-lg-mobile": ["24px", { lineHeight: "32px", fontWeight: "600" }],
            "headline-md": ["24px", { lineHeight: "32px", fontWeight: "600" }],
            "display-lg": ["48px", { lineHeight: "56px", letterSpacing: "-0.02em", fontWeight: "700" }],
            "label-md": ["14px", { lineHeight: "20px", letterSpacing: "0.01em", fontWeight: "500" }],
            "body-lg": ["18px", { lineHeight: "28px", fontWeight: "400" }],
            "label-sm": ["12px", { lineHeight: "16px", fontWeight: "600" }],
            "headline-lg": ["32px", { lineHeight: "40px", letterSpacing: "-0.01em", fontWeight: "600" }],
            "body-md": ["16px", { lineHeight: "24px", fontWeight: "400" }],
          },
        },
      },
    };
  </script>
  
  <style>
      
/* ==========================================================
   DASHBOARD BUTTON - DESKTOP & MOBILE
========================================================== */

.dashboard-wrapper {
    width: 100%;
    max-width: 1280px;
    margin: 0;
    padding: 16px 0 0 24px;
    display: flex;
    justify-content: flex-start;
    align-items: flex-start;
}

.dashboard-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;

    background: #003d9b;
    color: #ffffff;

    padding: 10px 20px;
    border-radius: 12px;

    font-size: 16px;
    font-weight: 700;

    text-decoration: none;

    box-shadow: 0 4px 10px rgba(0, 61, 155, 0.15);
    transition: all 0.3s ease;

    margin-bottom: 18px;
}

.dashboard-btn:hover {
    background: #0052cc;
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(0, 61, 155, 0.25);
}

.dashboard-arrow {
    font-size: 22px;
    line-height: 1;
}

/* ==========================================================
   MOBILE DASHBOARD BUTTON
========================================================== */

@media screen and (max-width: 768px) {

    .dashboard-wrapper {
        width: 100% !important;
        padding: 12px 0 0 16px !important;
        margin: 0 !important;

        display: flex !important;
        justify-content: flex-start !important;
        align-items: flex-start !important;
    }

    .dashboard-btn {
        font-size: 10px !important;
        padding: 6px 10px !important;

        margin: 0 0 18px 0 !important;

        width: auto !important;
        min-width: 0 !important;
        border-radius: 10px !important;
    }

    .dashboard-arrow {
        font-size: 17px !important;
    }
}

/* square*/
.hospital-logo-mark {
  width: 120px;
  height: 120px;
  padding: 0;
  overflow: hidden;
  border: 4px solid #08a8cf;
  border-radius: 1rem;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #003d9b;
  font-weight: 800;
  background: #ffffff;
  box-shadow: 0 8px 20px rgba(0, 61, 155, 0.1);
}

.hospital-logo-mark img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}

@media (max-width: 768px) {
  #hospitalName {
    font-size: 27px !important;
    line-height: 1.2 !important;
    height: 66px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    text-align: center !important;
    overflow: hidden !important;
    margin-top: 5px !important;
  }
}

.hospital-info {
    display: flex;
    align-items: flex-start;
    justify-content: flex-start;
    gap: 35px;
}

.hospital-details {
    flex: 1;
    text-align: left;
}

.hospital-name {
    text-align: left !important;
    margin-left: 0 !important;
    margin-right: 0 !important;
    justify-content: flex-start;
}
  </style>

  <link rel="stylesheet" href="../css/home.css">
</head>

<body class="bg-surface text-on-surface font-body-md selection:bg-primary-fixed-dim selection:text-on-primary-fixed leaf-pattern">
  <!-- Top Navigation Bar -->
  <header class="bg-white/70 dark:bg-on-background/70 backdrop-blur-md shadow-sm docked full-width top-0 sticky z-50">

    <nav class="relative flex items-center justify-between max-md:flex-col max-md:items-center px-4 md:px-margin-desktop h-20 w-full max-w-container-max mx-0">

      <!-- Logo -->
      <a href="index.php" class="font-bold text-primary flex items-center gap-2 text-xl md:text-headline-md">
        <span class="material-symbols-outlined" style="font-variation-settings:'FILL' 1">
          medical_services
        </span>
        <span>Health Hub</span>
      </a>

      <!-- Desktop Menu -->
      <div class="hidden md:flex items-center gap-8 absolute left-1/2 -translate-x-1/2">
        <a
          href="/dashboard.php"
          class="text-on-surface-variant hover:text-primary transition-colors"
        >
          Dashboard
        </a>
        <a class="text-primary font-bold border-b-2 border-primary py-1" href="index.php">
          Home
        </a>

        <a class="text-on-surface-variant hover:text-primary transition-colors" href="specialists.php">
          Find A Doctor
        </a>
      </div>

      <!-- Health Insights Button -->
      <a href="#" class="border-2 border-[#159F00] text-[#159F00] px-3 py-2 md:px-8 md:py-3 rounded-xl font-bold text-sm md:text-base whitespace-nowrap hover:bg-[#107800] hover:text-white transition-all duration-300">
        Health Insights
      </a>

    </nav>
  </header>

  <section class="hospital-identity">

    <!-- HOSPITAL INFORMATION -->
    <div class="max-w-container-max mx-0 px-4 pb-6 flex flex-col lg:flex-row items-center gap-6">
      
      <!-- Left Side -->
      <div class="grid grid-cols-1 md:grid-cols-[120px_minmax(0,1fr)_160px] items-start gap-6 flex-1 min-w-0 text-left">
        
        <!-- Hospital Logo (Clean Image Loading + Fallback) -->
        <div class="hospital-logo-mark w-[120px] h-[120px] rounded-2xl overflow-hidden flex items-center justify-center bg-white shadow border border-outline-variant/30 flex-shrink-0 mx-auto md:mx-0">
          <?php if (!empty($hospital["logo"])): ?>
            <img 
              src="<?= htmlspecialchars($hospital["logo"]) ?>" 
              alt="<?= htmlspecialchars($hospital["name"]) ?> Logo" 
              class="w-full h-full object-cover block"
              onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.classList.remove('hidden');"
            >
            <span class="hidden text-2xl font-bold text-primary">
              <?= htmlspecialchars(!empty($hospital["short_name"]) ? substr($hospital["short_name"], 0, 4) : substr($hospital["name"], 0, 4)) ?>
            </span>
          <?php elseif (!empty($hospital["short_name"])): ?>
            <span class="text-2xl font-bold text-primary"><?= htmlspecialchars(substr($hospital["short_name"], 0, 4)) ?></span>
          <?php elseif (!empty($hospital["name"])): ?>
            <span class="text-2xl font-bold text-primary"><?= htmlspecialchars(substr($hospital["name"], 0, 4)) ?></span>
          <?php else: ?>
            <span class="material-symbols-outlined text-4xl text-primary">local_hospital</span>
          <?php endif; ?>
        </div>

        <!-- Hospital Details -->
        <div class="min-w-0 max-md:w-full max-md:text-center">

          <?php if (!empty($hospital["short_name"]) || !empty($hospital["reg_number"])): ?>
            <p class="text-sm font-semibold text-indigo-600 tracking-wide mb-[8px] uppercase">
              <?= htmlspecialchars($hospital["short_name"]) ?>
              <?php if (!empty($hospital["reg_number"])): ?>
                <span class="text-xs text-gray-400 font-normal"> (Reg: <?= htmlspecialchars($hospital["reg_number"]) ?>)</span>
              <?php endif; ?>
            </p>
          <?php endif; ?>

          <h1
            id="hospitalName"
            class="text-2xl sm:text-3xl md:text-[38px] font-extrabold text-primary leading-[1.2] min-w-0 overflow-hidden h-[64px] sm:h-[78px] md:h-[96px] flex items-center justify-center md:justify-start text-center md:text-left"
          >
            <?= htmlspecialchars($hospital["name"]) ?>
          </h1>

          <?php if (!empty($hospital["location"])): ?>
            <p class="text-base sm:text-lg font-medium text-secondary mt-1 flex items-center gap-1 max-md:justify-center">
              <span class="material-symbols-outlined text-[18px]">location_on</span>
              <?= htmlspecialchars($hospital["location"]) ?>
            </p>
          <?php endif; ?>

          <?php if (!empty($hospital["managed_by"])): ?>
            <p class="text-sm font-semibold text-on-surface-variant mt-2">
              Managed By: <span class="text-primary font-bold"><?= htmlspecialchars($hospital["managed_by"]) ?></span>
            </p>
          <?php endif; ?>

        </div>

        <!-- 24 Hour Status Circle -->
        <a href="schedule.php<?= $urlParams ?>">
          <div class="status-circle bg-white/70 backdrop-blur-md border border-white/40 rounded-full w-36 h-36 flex flex-col items-center justify-center text-center flex-shrink-0 mx-auto md:mx-0">
            <?php if ($hospital["is_open_24_hours"]): ?>
              <div class="w-3 h-3 bg-emerald-500 rounded-full pulse-dot mt-2"></div>
              <h2 class="text-sm font-semibold text-emerald-800 m-2">
                Open 24 Hours
              </h2>
            <?php else: ?>
              <div class="w-3 h-3 bg-rose-500 rounded-full mt-2"></div>
              <h2 class="text-sm font-semibold text-rose-800 m-2 leading-tight">
                Not Open 24 Hours
              </h2>
            <?php endif; ?>
            <h6 class="text-[13px] text-[#f90680] blink-click">Click</h6>
          </div>
        </a>

      </div>

      <!-- Right Side Action Buttons -->
      <div class="flex flex-col sm:flex-row items-center gap-4 w-full sm:w-auto max-md:w-full max-md:items-center">

        <!-- Website Button (Hidden if null / empty) -->
        <?php if (!empty($hospital["website"])): ?>
          <a href="<?= htmlspecialchars($hospital["website"]) ?>" target="_blank" rel="noopener noreferrer" class="px-6 py-3 border-[3px] border-sky-500 rounded-[20px] text-sky-700 font-semibold text-base bg-white shadow-md hover:shadow-lg hover:scale-105 transition-all max-md:w-full max-md:max-w-[330px] max-md:text-center whitespace-nowrap">
            Visit Website
          </a>
        <?php endif; ?>

        <!-- Google Maps Link Button -->
        <a href="<?= htmlspecialchars($hospital["google_link"]) ?>" target="_blank" rel="noopener noreferrer" class="px-8 py-3.5 bg-blue-600 text-white font-bold rounded-2xl shadow-md hover:bg-blue-700 hover:scale-105 transition-all max-md:w-full max-md:max-w-[330px] max-md:text-center flex items-center justify-center gap-2">
          <span class="material-symbols-outlined text-[20px]">map</span>
          <span>Google Map</span>
        </a>

      </div>

    </div>

  </section>
  
<main>
    <div class="relative z-10 w-full px-8 pt-6 pb-6">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 w-full">
        
        <!-- 1. Book Appointment -->
        <a href="opd-booking.php<?= $urlParams ?>" class="w-full bg-green-700 text-white py-3.5 px-4 rounded-full text-label-md font-bold hover:bg-[#0f7333] transition-all shadow-medical transform hover:-translate-y-1 border-[2px] border-white flex items-center justify-center text-center whitespace-nowrap">
          Book Appointment
        </a>

        <!-- 2. Specialist -->
        <a href="specialists.php<?= $urlParams ?>" class="w-full bg-[#006878] text-white py-3.5 px-4 rounded-full text-label-md font-bold hover:bg-[#00889b] transition-all shadow-medical transform hover:-translate-y-1 border-[2px] border-white flex items-center justify-center text-center whitespace-nowrap">
          Specialist
        </a>

        <!-- 3. Health Headquarters -->
        <a href="./about.php<?= $urlParams ?>" class="w-full bg-[#6B7280] text-white py-3.5 px-4 rounded-full text-label-md font-bold hover:bg-[#4B5563] transition-all shadow-medical transform hover:-translate-y-1 border-[2px] border-white flex items-center justify-center text-center whitespace-nowrap">
          Health Headquarters
        </a>

        <!-- 4. Emergency Care -->
        <a href="../1.html" class="w-full bg-tertiary-container text-white py-3.5 px-4 rounded-full text-label-md font-bold hover:bg-tertiary transition-all shadow-medical transform hover:-translate-y-1 border-[2px] border-white flex items-center justify-center text-center whitespace-nowrap">
          Emergency Care
        </a>

      </div>
    </div>

    <!-- Hero Section Images -->
    <section class="relative min-h-[550px] flex items-start pt-32 overflow-hidden">
      <div class="absolute inset-0 z-0 overflow-hidden rounded-[50px] mx-8">
        <div id="hospitalImages" class="flex h-full transition-transform duration-700">
          <?php foreach ($hospital["images"] as $image): ?>
            <img class="min-w-full h-full object-cover" src="<?= htmlspecialchars($image) ?>" alt="Hospital image">
          <?php endforeach; ?>
        </div>

        <!-- Slider Navigation -->
        <button onclick="prevSlide()" class="absolute left-8 top-1/2 z-20 bg-white/70 rounded-full px-4 py-3 mt-10">
          ❮
        </button>
        <button onclick="nextSlide()" class="absolute right-8 top-1/2 z-20 bg-white/70 rounded-full px-4 py-3 mt-10">
          ❯
        </button>

        <div class="absolute inset-0 bg-gradient-to-r from-surface/40 via-surface/10 to-transparent"></div>
      </div>

      <a href="photo-bank.php<?= $urlParams ?>" class="absolute top-10 right-10 z-30 bg-white/80 text-[#0B4DA2] px-8 py-3 rounded-xl font-bold border border-white/50 backdrop-blur-md hover:bg-white transition-all mr-[20px] mt-[-10px]">
        Photo Bank
      </a>
    </section>

    <!-- Services Section -->
    <section class="py-24 bg-surface-container-low">
      <div class="max-w-7xl mx-0 px-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 justify-items-center items-center gap-6">
          <a href="./departments.php<?= $urlParams ?>" class="w-56 h-14 flex items-center justify-center text-center border-2 border-sky-500 rounded-xl bg-white text-sky-500 text-lg font-bold hover:bg-sky-500 hover:text-white transition duration-300">
            Department
          </a>
          <a href="./facilities.php<?= $urlParams ?>" class="w-56 h-14 flex items-center justify-center text-center border-2 border-sky-500 rounded-xl bg-white text-sky-500 text-lg font-bold hover:bg-sky-500 hover:text-white transition duration-300">
            Available Features
          </a>
          <a href="./services.php<?= $urlParams ?>" class="w-56 h-14 flex items-center justify-center text-center border-2 border-sky-500 rounded-xl bg-white text-sky-500 text-lg font-bold hover:bg-sky-500 hover:text-white transition duration-300">
            Services
          </a>
          <a href="./instructions.php<?= $urlParams ?>" class="w-56 h-14 flex items-center justify-center text-center border-2 border-sky-500 rounded-xl bg-white text-sky-500 text-lg font-bold hover:bg-sky-500 hover:text-white transition duration-300">
            Instructions
          </a>
          <a href="./advice.php<?= $urlParams ?>" class="w-56 h-14 flex items-center justify-center text-center border-2 border-sky-500 rounded-xl bg-white text-sky-500 text-lg font-bold hover:bg-sky-500 hover:text-white transition duration-300">
            Advice
          </a>
          <a href="./responsibilities.php<?= $urlParams ?>" class="w-56 h-14 flex items-center justify-center text-center border-2 border-sky-500 rounded-xl bg-white text-sky-500 text-lg font-bold hover:bg-sky-500 hover:text-white transition duration-300">
            Responsibilities
          </a>
          <a href="./rights.php<?= $urlParams ?>" class="w-56 h-14 flex items-center justify-center text-center border-2 border-sky-500 rounded-xl bg-white text-sky-500 text-lg font-bold hover:bg-sky-500 hover:text-white transition duration-300">
            Rights
          </a>
        </div>
      </div>
    </section>

    <!-- Why Choose Health Hub Section -->
    <section class="py-24 relative overflow-hidden">
      <div class="absolute -right-20 top-0 opacity-10 pointer-events-none">
        <span class="material-symbols-outlined text-[300px] text-secondary transform rotate-45">eco</span>
      </div>
      <div class="max-w-container-max mx-0 px-margin-desktop">
        <div class="flex flex-col lg:flex-row items-center gap-16">
          <div class="lg:w-1/2">
            <div class="grid grid-cols-2 gap-4">
              <div class="space-y-4 pt-12">
                <div class="rounded-3xl overflow-hidden shadow-medical">
                  <img class="w-full h-full object-cover aspect-[3/4]" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDUiMmlifVGbZgqvF18yaLPH2dtjLLQAOPA0KcbUwZmQ2h2Caxp01zmpzB1jlEnke-7o2MF4Vt-8nY3o6XMZvtxbbk0o_5_FLapRCHPL0byy0wpvkHKr49SDbCmN0KjZkUDMEpEZi81V50kuAWxC6KY4nOKbULY_YnkRh070v8bVmYPgS53qtCQ7HqHDto7LctQwD-izBNTwtc7tZLxazusoyTy2hAq5yTM1ecIFHyV9Mg23R1mmzDaRuN1ygxb-JG8dyHoLEK7gx4" />
                </div>
                <div class="rounded-3xl overflow-hidden shadow-medical">
                  <img class="w-full h-full object-cover aspect-square" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDYjhqrmwwUcn8qVCzhnrnfZpiVYKu4UnlEbRlQGD3yF-0bNj3Sc9HRKk5sqbPelGLoIaZJPg-Nr27CdyQN5sHJc-F2a_F0Pr-KGulRYStJiymoxkwM14D5Dx59jUkK8ZnHJ9zbcVoKtxHUR5Gh3bj-jFU2BZb9PRCEjWzzWflvovszxzbbtTxYBaqoHUeU3tNa1Hch-EeTWgXLkx91_Tdg62kmvurTj05S11IPJ6OX7FKkE-PJToCNwSD5GovxqIvyUl_gurKov00" />
                </div>
              </div>
              <div class="space-y-4">
                <div class="rounded-3xl overflow-hidden shadow-medical">
                  <img class="w-full h-full object-cover aspect-[3/4]" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCvbyk0bEK7pohaQ1KM7ldnU7ADaGnQ8EPZNeMJ70zu9WT4r7kIzLPHz6rZoL0srjz2tpOIY7hRHM5cocXFeIPfX7dISxIUlPhPc1JrtUf9_xUwoqq6XfjJ6bKCeoxtKf8Vr_b12uUFsSH1LdMfkPLeDP3CP4CioRCSMyZiXTDXARqU57-Gb8whU22TW62d2xywQiVs0gi_gpP0GIbHb0iaCYaIr3xZCzkUI3NklwO2M1JqR94YDNYNWNAkd7tli4qteW_0YL0ZN98" />
                </div>
                <div class="bg-primary p-8 rounded-3xl text-on-primary flex flex-col justify-center text-center h-48">
                  <span class="text-4xl font-black mb-1">99%</span>
                  <span class="text-label-md">Patient Trust Score</span>
                </div>
              </div>
            </div>
          </div>
          <div class="lg:w-1/2 space-y-8">
            <h2 class="text-headline-lg font-headline-lg text-primary">
              Why Choose Health Hub?
            </h2>
            <div class="space-y-6">
              <div class="flex gap-6">
                <div class="flex-shrink-0 w-12 h-12 rounded-2xl bg-secondary-container flex items-center justify-center text-on-secondary-container">
                  <span class="material-symbols-outlined">favorite</span>
                </div>
                <div>
                  <h4 class="text-headline-md font-headline-md text-on-surface mb-2">Human-Centric Design</h4>
                  <p class="text-body-md text-on-surface-variant">We prioritize the emotional and physical comfort of our patients through every touchpoint of the care journey.</p>
                </div>
              </div>
              <div class="flex gap-6">
                <div class="flex-shrink-0 w-12 h-12 rounded-2xl bg-primary-fixed flex items-center justify-center text-on-primary-fixed">
                  <span class="material-symbols-outlined">family_restroom</span>
                </div>
                <div>
                  <h4 class="text-headline-md font-headline-md text-on-surface mb-2">Multi-Generational Care</h4>
                  <p class="text-body-md text-on-surface-variant">Specialized units tailored for pediatrics, adult medicine, and senior care, ensuring every age group feels at home.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- Footer -->
  <footer class="w-full rounded-t-xl bg-surface-container-highest border-t border-outline-variant">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter px-margin-desktop py-12 w-full max-w-container-max mx-0">
      <div class="space-y-6">
        <div class="text-headline-sm font-black text-on-surface">Health Hub</div>
        <p class="text-body-md text-on-surface-variant">
          A safe healthcare place for every generation. Experience world-class medical excellence with a personal touch.
        </p>
      </div>
      <div class="space-y-6">
        <h4 class="text-label-md font-bold text-primary uppercase tracking-wider">Services</h4>
        <ul class="space-y-3">
          <li><a class="text-on-surface-variant hover:text-primary transition-colors" href="#">Diagnostic Imaging</a></li>
          <li><a class="text-on-surface-variant hover:text-primary transition-colors" href="#">Cancer Care</a></li>
        </ul>
      </div>
      <div class="space-y-6">
        <h4 class="text-label-md font-bold text-primary uppercase tracking-wider">Quick Links</h4>
        <ul class="space-y-3">
          <li><a class="text-on-surface-variant hover:text-primary transition-colors" href="index.php">Home</a></li>
          <li><a class="text-on-surface-variant hover:text-primary transition-colors" href="specialists.php">Find a Doctor</a></li>
        </ul>
      </div>
      <div class="space-y-6">
        <h4 class="text-label-md font-bold text-primary uppercase tracking-wider">Contact</h4>
        <div class="text-body-md text-on-surface-variant">
          <?= htmlspecialchars($hospital["location"]) ?>
        </div>
      </div>
    </div>
  </footer>

  <script>
    window.homeData = {
      hospitalNames: <?= json_encode($hospital["hospital_names"], JSON_UNESCAPED_UNICODE) ?>
    };
  </script>

  <script src="../js/home.js?v=<?= time() ?>"></script>
</body>
</html>