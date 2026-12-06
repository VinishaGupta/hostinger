
<?php

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

$allowedOrigin = 'https://superadmin.livtara.in';

if (
    isset($_SERVER['HTTP_ORIGIN']) &&
    $_SERVER['HTTP_ORIGIN'] === $allowedOrigin
) {
    header("Access-Control-Allow-Origin: $allowedOrigin");
    header('Access-Control-Allow-Credentials: true');
}

header('Vary: Origin');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {

    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        throw new Exception('Invalid request method.');
    }

    session_start();

    if (empty($_SESSION['healthHubApprovedUser']['personal_email'])) {
        http_response_code(401);
        throw new Exception('Login session not available.');
    }

    $personalEmail = $_SESSION['healthHubApprovedUser']['personal_email'];

    $dbFile = __DIR__ . '/../../db.php';

    if (!file_exists($dbFile)) {
        $dbFile = __DIR__ . '/../db.php';
    }

    if (!file_exists($dbFile)) {
        throw new Exception('Database configuration file not found.');
    }

    require_once $dbFile;

    if (!isset($con) || !($con instanceof mysqli)) {
        throw new Exception('Database connection unavailable.');
    }

    /* ==========================================
       STEP 1: GET HOSPITAL DETAILS
    ========================================== */

    $stmt = $con->prepare("
        SELECT id, registration_number
        FROM medical_firm_registrations
        WHERE email = ?
        LIMIT 1
    ");

    $stmt->bind_param("s", $personalEmail);
    $stmt->execute();

    $registration = $stmt->get_result()->fetch_assoc();

    $stmt->close();

    if (
        !$registration ||
        empty($registration['registration_number'])
    ) {
        http_response_code(404);
        throw new Exception('Hospital registration not found.');
    }

    $firmId = (int)$registration['id'];

    $registrationNumber = $registration['registration_number'];

    /* ==========================================
       STEP 2: GET SAVED PHOTOS
    ========================================== */

    $stmt = $con->prepare("
        SELECT photos
        FROM hospital_photos_new
        WHERE registration_number = ?
        LIMIT 1
    ");

    $stmt->bind_param("s", $registrationNumber);
    $stmt->execute();

    $photoRow = $stmt->get_result()->fetch_assoc();

    $stmt->close();

    $photos = [];

    if ($photoRow && !empty($photoRow['photos'])) {

        $decodedPhotos = json_decode(
            $photoRow['photos'],
            true
        );

        if (
            json_last_error() !== JSON_ERROR_NONE ||
            !is_array($decodedPhotos)
        ) {
            throw new Exception('Invalid photo data format.');
        }

        $photos = array_values(array_filter(
            $decodedPhotos,
            function ($photo) {
                return !($photo['is_deleted'] ?? false);
            }
        ));
    }

    $totalPhotos = count($photos);

    /* ==========================================
       STEP 3: GET SUCCESSFUL PHOTO BANK PURCHASES
    ========================================== */

    $stmt = $con->prepare("
        SELECT COALESCE(SUM(photo_count), 0) AS purchased_photos
        FROM hospital_wallet_transactions
        WHERE firm_id = ?
          AND type = 'Photo Bank'
          AND status = 'Success'
    ");

    $stmt->bind_param("i", $firmId);
    $stmt->execute();

    $purchaseResult = $stmt->get_result()->fetch_assoc();

    $stmt->close();

    $purchasedPhotos = (int)$purchaseResult['purchased_photos'];

    /* ==========================================
       STEP 4: CALCULATE PHOTO ALLOWANCE
    ========================================== */

    $freePhotos = 3;

    $totalAllowedPhotos = $freePhotos + $purchasedPhotos;

    $remainingPhotos = max(
        0,
        $totalAllowedPhotos - $totalPhotos
    );

    /* ==========================================
       STEP 5: RESPONSE
    ========================================== */

    echo json_encode([

        'status' => 'success',

        'message' => 'Hospital photos fetched successfully.',

        'registration_number' => $registrationNumber,

        'total' => $totalPhotos,

        'data' => $photos,

        'quota' => [

            'free_photos' => $freePhotos,

            'purchased_photos' => $purchasedPhotos,

            'total_allowed' => $totalAllowedPhotos,

            'uploaded_photos' => $totalPhotos,

            'remaining_photos' => $remainingPhotos

        ]

    ]);

} catch (Throwable $e) {

    if (http_response_code() < 400) {
        http_response_code(500);
    }

    echo json_encode([

        'status' => 'error',

        'message' => $e->getMessage()

    ]);
}
