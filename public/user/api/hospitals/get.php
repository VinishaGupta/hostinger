<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../db.php';


/* ==========================================================
   GET REGISTRATION NUMBER
========================================================== */

$registrationNumber = trim($_GET['registration_number'] ?? '');


/* ==========================================================
   CASE 1: SPECIFIC HOSPITAL
   ?registration_number=SGD1709
========================================================== */

if ($registrationNumber !== '') {

    $sql = "
        SELECT
            registration_number,
            hospital_code,
            firm_name,
            firm_short_name,
            short_description,
            managed_by,
            establishment_day,
            establishment_month,
            establishment_year,
            firm_logo_path,
            registration_certificate_path,
            layout_map_path,
            website_link,
            google_map_link,
            std_code,
            landline_number,
            medical_firm_email,
            mobile_number,
            state,
            district,
            district_short_name,
            taluka,
            village,
            pin_code,
            plot_number,
            building_name,
            colony,
            area,
            landmark,
            behind,
            status,
            created_at,
            updated_at
        FROM medical_firm_registrations
        WHERE registration_number = ?
        LIMIT 1
    ";

    $stmt = mysqli_prepare($con, $sql);

    if (!$stmt) {

        http_response_code(500);

        echo json_encode([
            'success' => false,
            'message' => mysqli_error($con)
        ]);

        exit;
    }

    mysqli_stmt_bind_param(
        $stmt,
        's',
        $registrationNumber
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $hospital = mysqli_fetch_assoc($result);

    if (!$hospital) {

        http_response_code(404);

        echo json_encode([
            'success' => false,
            'message' => 'Hospital not found'
        ]);

        exit;
    }

    echo json_encode([
        'success' => true,
        'type' => 'single',
        'data' => $hospital
    ]);

    exit;
}


/* ==========================================================
   CASE 2: ALL HOSPITALS
   /api/hospitals/get.php
========================================================== */

$sql = "
    SELECT
        registration_number,
        hospital_code,
        firm_name,
        firm_short_name,
        short_description,
        firm_logo_path,
        website_link,
        google_map_link,
        mobile_number,
        state,
        district,
        district_short_name,
        taluka,
        village,
        pin_code,
        status,
        created_at
    FROM medical_firm_registrations
    ORDER BY created_at DESC
";

$result = mysqli_query($con, $sql);

if (!$result) {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => mysqli_error($con)
    ]);

    exit;
}

$hospitals = [];

while ($row = mysqli_fetch_assoc($result)) {

    $hospitals[] = $row;
}


echo json_encode([
    'success' => true,
    'type' => 'list',
    'count' => count($hospitals),
    'data' => $hospitals
]);

?>