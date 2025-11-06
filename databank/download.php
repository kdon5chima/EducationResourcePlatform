<?php
// download.php - Handles the secure retrieval and delivery of a file to the user.

// Set appropriate headers to prevent caching and force download
header('Cache-Control: public');
header('Content-Description: File Transfer');

// === CRITICAL FIX 1: Verify paths are correct for your structure ===
require_once 'Auth.php'; 
require_once 'FileManager.php';

// Initialize Auth and FileManager
$auth = new Auth();

// 1. Authentication Check
// Both Admin and Teacher roles are allowed to download
$auth->checkAuth(['Admin', 'Teacher']);

// 2. Input Validation
if (!isset($_POST['file_id']) || !is_numeric($_POST['file_id'])) {
    http_response_code(400); // Bad Request
    die("Error: Invalid file ID provided.");
}

$file_id = (int)$_POST['file_id'];

try {
    $fm = new FileManager();

    // 3. Retrieve File Metadata from Database
    $file_record = $fm->getFileForDownload($file_id); // NOTE: This function must exist in FileManager.php

    if (!$file_record) {
        http_response_code(404); // Not Found
        die("Error: The requested file could not be found in the database.");
    }
    
    $stored_filename = $file_record['stored_filename'];
    $original_filename = $file_record['original_filename'];

    // Define the full path to the stored file
    // Path: /project_root/uploads/
    $upload_dir = realpath(__DIR__) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR;
    $file_path = $upload_dir . $stored_filename;

    // 4. Server-side File Existence Check
    if (!file_exists($file_path)) {
        http_response_code(500); // Server Error
        die("Error: The file record exists, but the physical file is missing from the server.");
    }
    
    // 5. Final Download Headers (MIME type is safe because it was validated during upload)
    header('Content-Type: ' . $file_record['mime_type']);
    header('Content-Transfer-Encoding: Binary');
    header('Content-Length: ' . filesize($file_path));
    // Use the ORIGINAL name for the download prompt
    header('Content-Disposition: attachment; filename="' . basename($original_filename) . '"');

    // 6. Deliver the file and terminate script
    readfile($file_path);
    exit;

} catch (Exception $e) {
    // Log error internally and send a generic user message
    error_log("Download Error for ID $file_id: " . $e->getMessage());
    http_response_code(500);
    die("A server error occurred during the download process.");
}
?>