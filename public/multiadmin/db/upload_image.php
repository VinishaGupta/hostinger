<?php
// Image Upload Script

if ($_FILES['file']['name']) {
    // Define the upload directory relative to the web root
    $uploadDir = 'uploads/'; // Relative to web root
    $uploadDir1 = '../../uploads/'; // Filesystem path (server-side)

    // Ensure the uploads directory exists
    if (!is_dir($uploadDir1)) {
        mkdir($uploadDir1, 0777, true);
    }

    // Generate a unique filename for the uploaded image
    $fileName = uniqid() . '_' . basename($_FILES['file']['name']);
    $filePath = $uploadDir . $fileName;  // Path used in the HTML content (relative to web root)
    $filePath1 = $uploadDir1 . $fileName; // Actual filesystem path where the image will be stored

    // Move the uploaded file to the uploads directory
    if (move_uploaded_file($_FILES['file']['tmp_name'], $filePath1)) {
        // Return the relative URL of the uploaded file
        echo '../uploads/' . $fileName; // Output a relative URL that starts from the web root (absolute path is also possible)
    } else {
        // Handle upload error
        http_response_code(500);
        echo "Error uploading file.";
    }
}
?>