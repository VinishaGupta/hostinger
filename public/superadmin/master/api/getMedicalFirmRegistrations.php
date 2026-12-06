<?php

header('Content-Type: application/json; charset=UTF-8');

session_start();

require_once __DIR__ . '/../health-hub-admin/api/db.php';

try {

    /*
    ==========================================================
    GET EMAIL
    ==========================================================
    */

    $email = trim((string)($_GET['email'] ?? ''));

    if ($email === '') {
        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Email is required.'
        ]);

        exit;
    }


    /*
    ==========================================================
    GET SAVED REGISTRATION
    ==========================================================
    */

    $sql = "
        SELECT *
        FROM medical_firm_registrations
        WHERE email = ?
        ORDER BY id DESC
        LIMIT 1
    ";

    $statement = $con->prepare($sql);

    if (!$statement) {
        throw new Exception(
            'Unable to prepare registration query: ' . $con->error
        );
    }

    $statement->bind_param('s', $email);

    $statement->execute();

    $result = $statement->get_result();

    $data = $result->fetch_assoc();

    $statement->close();


    /*
    ==========================================================
    NO REGISTRATION FOUND
    ==========================================================
    */

    if (!$data) {

        echo json_encode([
            'success' => true,
            'data' => null,
            'message' => 'No registration found.'
        ]);

        exit;
    }


    /*
    ==========================================================
    SUCCESS
    ==========================================================
    */

    echo json_encode([
        'success' => true,
        'data' => $data
    ]);

} catch (Throwable $e) {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}