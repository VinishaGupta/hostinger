
<?php

header("Content-Type: application/json; charset=utf-8");

$origin = $_SERVER["HTTP_ORIGIN"] ?? "";

if ($origin === "https://superadmin.livtara.in") {
    header("Access-Control-Allow-Origin: $origin");
    header("Access-Control-Allow-Credentials: true");
}
$nextPhotoId = 1;
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Accept, X-Requested-With");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(204);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "status" => "error",
        "message" => "Invalid request method."
    ]);
    exit;
}

/* DATABASE CONNECTION */

if (file_exists("../db.php")) {
    require_once "../db.php";
} elseif (file_exists("../../db.php")) {
    require_once "../../db.php";
} else {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "db.php file not found."
    ]);
    exit;
}

if (!isset($con) || !($con instanceof mysqli)) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Database connection failed."
    ]);
    exit;
}

/* SESSION */

session_start();

if (empty($_SESSION["healthHubApprovedUser"])) {
    http_response_code(401);
    echo json_encode([
        "status" => "error",
        "message" => "User is not logged in."
    ]);
    exit;
}

$user = $_SESSION["healthHubApprovedUser"];

$personalEmail = trim(
    (string)($user["personal_email"] ?? "")
);

if ($personalEmail === "") {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Personal email not found in session."
    ]);
    exit;
}

/* GET REGISTRATION NUMBER */

$stmt = $con->prepare(
    "SELECT id, registration_number
     FROM medical_firm_registrations
     WHERE email = ?
     LIMIT 1"
);

$stmt->bind_param("s", $personalEmail);
$stmt->execute();
$stmt->bind_result($firmId, $registrationNumber);

if (!$stmt->fetch()) {
    $stmt->close();

    http_response_code(404);
    echo json_encode([
        "status" => "error",
        "message" => "No registration number found."
    ]);
    exit;
}

$stmt->close();

$registrationNumber = trim((string)$registrationNumber);

if ($registrationNumber === "") {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Registration number is empty."
    ]);
    exit;
}
/* UPDATE PHOTO SELECTION */

if (($_POST["action"] ?? "") === "update_selection") {

    $selectedIds = json_decode(
        (string)($_POST["selected_ids"] ?? "[]"),
        true
    );

    if (!is_array($selectedIds)) {
        http_response_code(400);
        echo json_encode([
            "status" => "error",
            "message" => "Invalid selected photo IDs."
        ]);
        exit;
    }

    $selectedIds = array_map("intval", $selectedIds);

    try {

        $con->begin_transaction();

        $stmt = $con->prepare(
            "SELECT photos
             FROM hospital_photos_new
             WHERE registration_number = ?
             LIMIT 1
             FOR UPDATE"
        );

        $stmt->bind_param("s", $registrationNumber);
        $stmt->execute();

        $result = $stmt->get_result();
        $photoRow = $result->fetch_assoc();
        $stmt->close();

        if (!$photoRow) {
            throw new RuntimeException("Hospital photos not found.");
        }

        $photos = json_decode($photoRow["photos"], true);

        if (!is_array($photos)) {
            throw new RuntimeException("Invalid photo data format.");
        }

        foreach ($photos as &$photo) {

            if (!empty($photo["is_deleted"])) {
                continue;
            }

            $photoId = (int)($photo["id"] ?? 0);

            $photo["is_selected"] = in_array(
                $photoId,
                $selectedIds,
                true
            );
           $photo["is_published"] = $photo["is_selected"];
        }
        

        unset($photo);

        $updatedJson = json_encode(
            $photos,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );

        if ($updatedJson === false) {
            throw new RuntimeException("Unable to encode photo data.");
        }

        $stmt = $con->prepare(
            "UPDATE hospital_photos_new
             SET photos = ?, updated_at = CURRENT_TIMESTAMP
             WHERE registration_number = ?"
        );

        $stmt->bind_param("ss", $updatedJson, $registrationNumber);
        $stmt->execute();
        $stmt->close();

        $con->commit();

        echo json_encode([
            "status" => "success",
            "message" => "Photo selection saved successfully."
        ]);

        exit;

    } catch (Throwable $error) {

        $con->rollback();

        http_response_code(500);

        echo json_encode([
            "status" => "error",
            "message" => $error->getMessage()
        ]);

        exit;
    }
}
/* UPDATE EXISTING PHOTO LABEL */

if (($_POST["action"] ?? "") === "update_label") {

    $photoId = (int)($_POST["photo_id"] ?? 0);
    $newLabel = trim((string)($_POST["image_label"] ?? ""));

    if ($photoId <= 0) {
        http_response_code(400);
        echo json_encode([
            "status" => "error",
            "message" => "Invalid photo ID."
        ]);
        exit;
    }

    try {

        $con->begin_transaction();

        $stmt = $con->prepare(
            "SELECT photos
             FROM hospital_photos_new
             WHERE registration_number = ?
             LIMIT 1
             FOR UPDATE"
        );

        $stmt->bind_param("s", $registrationNumber);
        $stmt->execute();

        $result = $stmt->get_result();
        $photoRow = $result->fetch_assoc();
        $stmt->close();

        if (!$photoRow) {
            throw new RuntimeException("Hospital photos not found.");
        }

        $photos = json_decode($photoRow["photos"], true);

        if (!is_array($photos) || json_last_error() !== JSON_ERROR_NONE) {
            throw new RuntimeException("Invalid photo data format.");
        }

        $photoFound = false;

        foreach ($photos as &$photo) {
            if ((int)($photo["id"] ?? 0) === $photoId) {
                $photo["image_label"] = $newLabel;
                $photoFound = true;
                break;
            }
        }

        unset($photo);

        if (!$photoFound) {
            throw new RuntimeException("Photo not found.");
        }

        $updatedJson = json_encode(
            $photos,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );

        if ($updatedJson === false) {
            throw new RuntimeException("Unable to encode photo data.");
        }

        $stmt = $con->prepare(
            "UPDATE hospital_photos_new
             SET photos = ?, updated_at = CURRENT_TIMESTAMP
             WHERE registration_number = ?"
        );

        $stmt->bind_param("ss", $updatedJson, $registrationNumber);
        $stmt->execute();
        $stmt->close();

        $con->commit();

        echo json_encode([
            "status" => "success",
            "message" => "Photo label updated successfully.",
            "photo_id" => $photoId,
            "image_label" => $newLabel
        ], JSON_UNESCAPED_UNICODE);

        exit;

    } catch (Throwable $error) {

        $con->rollback();

        http_response_code(
            $error->getMessage() === "Photo not found." ? 404 : 500
        );

        echo json_encode([
            "status" => "error",
            "message" => $error->getMessage()
        ]);

        exit;
    }
}

/* SOFT DELETE EXISTING PHOTO */

if (($_POST["action"] ?? "") === "delete_photo") {

    $photoId = (int)($_POST["photo_id"] ?? 0);

    if ($photoId <= 0) {
        http_response_code(400);
        echo json_encode([
            "status" => "error",
            "message" => "Invalid photo ID."
        ]);
        exit;
    }

    try {

        $con->begin_transaction();

        $stmt = $con->prepare(
            "SELECT photos
             FROM hospital_photos_new
             WHERE registration_number = ?
             LIMIT 1
             FOR UPDATE"
        );

        $stmt->bind_param("s", $registrationNumber);
        $stmt->execute();

        $result = $stmt->get_result();
        $photoRow = $result->fetch_assoc();
        $stmt->close();

        if (!$photoRow) {
            throw new RuntimeException("Hospital photos not found.");
        }

        $photos = json_decode($photoRow["photos"], true);

        if (!is_array($photos)) {
            throw new RuntimeException("Invalid photo data format.");
        }

        $photoFound = false;

        foreach ($photos as &$photo) {
            if ((int)($photo["id"] ?? 0) === $photoId) {
                $photo["is_deleted"] = true;
                $photoFound = true;
                break;
            }
        }

        unset($photo);

        if (!$photoFound) {
            throw new RuntimeException("Photo not found.");
        }

        $updatedJson = json_encode(
            $photos,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );

        if ($updatedJson === false) {
            throw new RuntimeException("Unable to encode photo data.");
        }

        $stmt = $con->prepare(
            "UPDATE hospital_photos_new
             SET photos = ?, updated_at = CURRENT_TIMESTAMP
             WHERE registration_number = ?"
        );

        $stmt->bind_param("ss", $updatedJson, $registrationNumber);
        $stmt->execute();
        $stmt->close();

        $con->commit();

        echo json_encode([
            "status" => "success",
            "message" => "Photo deleted successfully.",
            "photo_id" => $photoId
        ]);

        exit;

    } catch (Throwable $error) {

        $con->rollback();

        http_response_code(500);

        echo json_encode([
            "status" => "error",
            "message" => $error->getMessage()
        ]);

        exit;
    }
}


/* VALIDATE UPLOAD */

if (
    !isset($_FILES["photos"]) ||
    !isset($_FILES["photos"]["name"]) ||
    !is_array($_FILES["photos"]["name"])
) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "No photos received."
    ]);
    exit;
}

$labels = $_POST["labels"] ?? [];

if (!is_array($labels)) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Invalid photo details."
    ]);
    exit;
}

/* UPLOAD DIRECTORY */

$projectRoot = dirname(__DIR__, 2);

$uploadDirectory = $projectRoot . "/uploads/hospital/";

if (
    !is_dir($uploadDirectory) &&
    !mkdir($uploadDirectory, 0755, true)
) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Upload directory could not be created."
    ]);
    exit;
}

$relativeDirectory = "uploads/hospital/";

$allowedTypes = [
    "image/jpeg" => "jpg",
    "image/png" => "png",
    "image/webp" => "webp",
    "image/gif" => "gif"
];

$savedFiles = [];
$savedIds = [];

try {

    $con->begin_transaction();

    $stmt = $con->prepare(
        "SELECT photos
         FROM hospital_photos_new
         WHERE registration_number = ?
         LIMIT 1
         FOR UPDATE"
    );

    if (!$stmt) {
        throw new RuntimeException($con->error);
    }

    $stmt->bind_param("s", $registrationNumber);
    $stmt->execute();

    $result = $stmt->get_result();
    $photoRow = $result->fetch_assoc();
    $stmt->close();

    $photos = [];

    if ($photoRow && !empty($photoRow["photos"])) {
        $photos = json_decode($photoRow["photos"], true);

        if (!is_array($photos)) {
            throw new RuntimeException("Invalid photo data format.");
        }
    }
    
    
/* ==========================================
   PHOTO BANK CREDIT VALIDATION
========================================== */

// Count currently active photos
$uploadedPhotoCount = 0;

foreach ($photos as $existingPhoto) {

    if (empty($existingPhoto["is_deleted"])) {
        $uploadedPhotoCount++;
    }

}

// Get total successfully purchased photo credits
$purchaseStmt = $con->prepare("
    SELECT COALESCE(SUM(photo_count), 0)
    FROM hospital_wallet_transactions
    WHERE firm_id = ?
      AND type = 'Photo Bank'
      AND status = 'Success'
");

if (!$purchaseStmt) {
    throw new RuntimeException($con->error);
}

$purchaseStmt->bind_param("i", $firmId);
$purchaseStmt->execute();
$purchaseStmt->bind_result($purchasedPhotoCount);
$purchaseStmt->fetch();
$purchaseStmt->close();

$purchasedPhotoCount = (int)$purchasedPhotoCount;

// Three free photos + purchased credits
$freePhotoLimit = 3;

$totalAllowedPhotos =
    $freePhotoLimit + $purchasedPhotoCount;

// Number of new files being uploaded
$requestPhotoCount = count($_FILES["photos"]["name"]);

// Remaining upload allowance
$remainingPhotoCount = max(
    0,
    $totalAllowedPhotos - $uploadedPhotoCount
);

// Reject uploads exceeding allowance
if ($requestPhotoCount > $remainingPhotoCount) {

    throw new RuntimeException(
        "PHOTO_LIMIT_REACHED: You can upload only " .
        $remainingPhotoCount .
        " more photo(s). Please purchase additional Photo Bank credits."
    );

}

    
    $nextPhotoId = 1;

    foreach ($photos as $existingPhoto) {
        $existingId = (int)($existingPhoto["id"] ?? 0);
        $nextPhotoId = max($nextPhotoId, $existingId + 1);
    }

    $totalPhotos = count($_FILES["photos"]["name"]);

    for ($i = 0; $i < $totalPhotos; $i++) {

        if ($_FILES["photos"]["error"][$i] !== UPLOAD_ERR_OK) {
            throw new RuntimeException(
                "Photo upload failed at position " . ($i + 1)
            );
        }

        $temporaryPath = $_FILES["photos"]["tmp_name"][$i];

        if (!is_uploaded_file($temporaryPath)) {
            throw new RuntimeException("Invalid uploaded file.");
        }

        if ($_FILES["photos"]["size"][$i] > 8 * 1024 * 1024) {
            throw new RuntimeException(
                "Each photo must be below 8 MB."
            );
        }

        $imageInfo = getimagesize($temporaryPath);

        if ($imageInfo === false) {
            throw new RuntimeException("Invalid image file.");
        }

        $mimeType = $imageInfo["mime"] ?? "";

        if (!isset($allowedTypes[$mimeType])) {
            throw new RuntimeException(
                "Only JPG, PNG, WEBP and GIF images are allowed."
            );
        }

        $extension = $allowedTypes[$mimeType];

        $fileName = bin2hex(random_bytes(16)) . "." . $extension;

        $destination = $uploadDirectory . $fileName;

        $imagePath = $relativeDirectory . $fileName;

        if (!move_uploaded_file($temporaryPath, $destination)) {
            throw new RuntimeException("Unable to save uploaded image.");
        }

        $savedFiles[] = $destination;

     $label = trim((string)($labels[$i] ?? ""));

$photoId = $nextPhotoId++;

$selected = $_POST["selected"] ?? [];

$isSelected = isset($selected[$i]) && (string)$selected[$i] === "1";

$photos[] = [
    "id" => $photoId,
    "image_path" => $imagePath,
    "image_label" => $label,
    "is_selected" => $isSelected,
    "is_published" => $isSelected
];

$savedIds[] = $photoId;
    }

  $updatedJson = json_encode(
    $photos,
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
);

if ($updatedJson === false) {
    throw new RuntimeException("Unable to encode photo data.");
}


if ($photoRow) {

    // Existing hospital: update its photos JSON
    $stmt = $con->prepare(
        "UPDATE hospital_photos_new
         SET photos = ?, updated_at = CURRENT_TIMESTAMP
         WHERE registration_number = ?"
    );

    if (!$stmt) {
        throw new RuntimeException($con->error);
    }

    // First parameter = JSON
    // Second parameter = Registration Number
    $stmt->bind_param(
        "ss",
        $updatedJson,
        $registrationNumber
    );

} else {

    // New hospital: insert one row
    $stmt = $con->prepare(
        "INSERT INTO hospital_photos_new
         (registration_number, photos)
         VALUES (?, ?)"
    );

    if (!$stmt) {
        throw new RuntimeException($con->error);
    }

    // First parameter = Registration Number
    // Second parameter = JSON
    $stmt->bind_param(
        "ss",
        $registrationNumber,
        $updatedJson
    );
}


if (!$stmt->execute()) {
    throw new RuntimeException($stmt->error);
}

$stmt->close();

$con->commit();
    echo json_encode([
        "status" => "success",
        "message" => "Hospital photos saved successfully.",
        "registration_number" => $registrationNumber,
        "saved_count" => count($savedIds),
        "photo_ids" => $savedIds
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $error) {

    $con->rollback();

    foreach ($savedFiles as $file) {
        if (file_exists($file)) {
            unlink($file);
        }
    }

    error_log(
        "Hospital photos save failed: " . $error->getMessage()
    );

$isPhotoLimitReached = (
    strpos($error->getMessage(), "PHOTO_LIMIT_REACHED:") === 0
);

http_response_code($isPhotoLimitReached ? 403 : 500);

echo json_encode([
    "status" => "error",
    "message" => $isPhotoLimitReached
        ? substr($error->getMessage(), strlen("PHOTO_LIMIT_REACHED: "))
        : "Hospital photos could not be saved."
]);
}

?>
