<?php
// api/files.php

// === CRITICAL FIX 2: Verify paths are correct for your structure ===
// NOTE: Assuming this file is in /api/ and Auth/FileManager are in the project root.
require_once '../Auth.php'; 
require_once '../FileManager.php';

// Initialize Auth and FileManager
// NOTE: If getDbConnection() fails, FileManager() instantiation will throw a PDOException.
$auth = new Auth();
$fm = new FileManager();

// Setup response headers
header('Content-Type: application/json');
$response = ['success' => false, 'message' => ''];

// Retrieve session variables
$user_id = $_SESSION['user_id'] ?? null;
$user_role = $_SESSION['role'] ?? null;

// Ensure basic authentication setup
if (!$user_id || !$user_role) {
    http_response_code(401);
    $response['message'] = 'Authentication required. Please log in.';
    echo json_encode($response);
    exit;
}

// === FILE UPLOAD VALIDATION FUNCTION ===
function uploadFileCheck(array $file): void {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $message = match ($file['error']) {
            UPLOAD_ERR_INI_SIZE => 'The uploaded file exceeds the maximum size defined in php.ini.',
            UPLOAD_ERR_FORM_SIZE => 'The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form.',
            UPLOAD_ERR_PARTIAL => 'The uploaded file was only partially uploaded.',
            UPLOAD_ERR_NO_FILE => 'No file was uploaded. Please select a file.',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing a temporary folder (server side configuration error).',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk (server side permission error).',
            UPLOAD_ERR_EXTENSION => 'A PHP extension stopped the file upload.',
            default => 'Unknown file upload error.',
        };
        throw new Exception($message);
    }
    if ($file['size'] === 0) {
        throw new Exception('The uploaded file is empty.');
    }
}


try {
    switch ($_SERVER['REQUEST_METHOD']) {
        case 'GET':
            // R - Read/Search operation (Fetch files and metadata)
            if (isset($_GET['metadata'])) {
                // Fetch Metadata
                $metadata_type = $_GET['metadata'];
                $data = $fm->getAllMetadata($metadata_type);
                $response = ['success' => true, 'data' => $data];
            } else {
                // Fetch Filtered Files
                $filters = $_GET;
                $page = (int)($filters['page'] ?? 1);
                $per_page = 10; 
                
                // Fetch files based on filters
                $data = $fm->getFilteredFiles($filters, $page, $per_page, $user_role, $user_id);
                $response = ['success' => true, 'data' => $data];
            }
            break;
            
        case 'POST':
            // C - Create operation (File Upload)
            $auth->checkAuth(['Admin', 'Teacher']); // Both roles can upload

            if (!isset($_FILES['file_upload'])) {
                throw new Exception('No file was received in the request.', 400);
            }
            
            $file = $_FILES['file_upload'];
            
            // 1. Initial robust error and size check
            uploadFileCheck($file);
            
            $title = trim($_POST['title'] ?? '');
            
            // 2. Define allowed types and perform secure validation
            $allowed_types = [
                'pdf' => ['application/pdf'],
                'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
                'doc' => ['application/msword'],
                'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
                'xls' => ['application/vnd.ms-excel'],
                'pptx' => ['application/vnd.openxmlformats-officedocument.presentationml.presentation'],
                'ppt' => ['application/vnd.ms-powerpoint'],
            ];

            $file_extension = strtolower(pathinfo(basename($file['name']), PATHINFO_EXTENSION));
            $mime_type = $file['type'];

            // Check if extension is generally allowed
            if (!array_key_exists($file_extension, $allowed_types)) {
                throw new Exception('Invalid file type. Allowed formats are: DOC, DOCX, PDF, XLS, XLSX, PPT, and PPTX.', 400);
            }
            
            // Check if the reported MIME type matches the allowed types for that extension
            if (!in_array($mime_type, $allowed_types[$file_extension])) {
                // For production, you might want to use fileinfo extension instead of relying on reported MIME type
                throw new Exception("Security Warning: File type mismatch. Received MIME type '{$mime_type}' for extension '{$file_extension}'.", 400);
            }

            // 3. Prepare destination and ensure the directory exists
            // Path: /project_root/uploads/
            $upload_dir = realpath(__DIR__ . '/..') . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR;

            if (!is_dir($upload_dir)) {
                if (!mkdir($upload_dir, 0755, true)) {
                    throw new Exception('Upload directory could not be created. Check server permissions.', 500);
                }
            }

            // Generate a unique name for storage
            $stored_filename = uniqid('file_', true) . '.' . $file_extension;
            $destination = $upload_dir . $stored_filename;

            // 4. Move the uploaded file to the designated directory
            if (move_uploaded_file($file['tmp_name'], $destination)) {
                
                // Collect all data for database recording
                $file_data = [
                    'title' => $title,
                    'original_filename' => basename($file['name']),
                    'stored_filename' => $stored_filename,
                    'file_extension' => $file_extension,
                    'mime_type' => $mime_type,
                    'file_size' => $file['size'],
                    'category_id' => (int)($_POST['category_id'] ?? 0),
                    'subject_id' => (int)($_POST['subject_id'] ?? 0),
                    'class_id' => (int)($_POST['class_id'] ?? 0),
                    'term_id' => (int)($_POST['term_id'] ?? 0),
                    'academic_year_id' => (int)($_POST['academic_year_id'] ?? 0)
                ];
                
                // 5. Record in database
                $new_file_id = $fm->uploadFileRecord($file_data, $user_id);

                if ($new_file_id !== false) {
                    
                    // === CRITICAL FIX: Return file data for immediate display in upload.php ===
                    $display_data = [
                        'id' => $new_file_id,
                        'title' => $file_data['title'],
                        'original_name' => $file_data['original_filename'],
                        // Convert size from bytes to KB for display, rounded up
                        'size_kb' => ceil($file_data['file_size'] / 1024), 
                    ];

                    $response = [
                        'success' => true, 
                        'message' => 'File uploaded and recorded successfully!',
                        'data' => $display_data // Data for frontend display
                    ];
                } else {
                    // Database error, attempt to delete the physical file
                    unlink($destination); 
                    http_response_code(500);
                    $response['message'] = 'File uploaded but failed to record in database. Check your FileManager::uploadFileRecord method.'; 
                }
            } else {
                http_response_code(500);
                $response['message'] = 'Failed to securely move the uploaded file. Check directory permissions on the server.';
            }

            break;

        case 'DELETE':
            // D - Delete operation (Admin only)
            $auth->checkAuth(['Admin']); // Only Admin can delete files

            $data = json_decode(file_get_contents('php://input'), true);
            $file_id = (int)($data['file_id'] ?? 0);

            if ($file_id) {
                // NOTE: This assumes deleteFileRecord handles both DB update AND physical file removal
                if ($fm->deleteFileRecord($file_id, $upload_dir)) { 
                    $response = ['success' => true, 'message' => 'File deleted successfully.'];
                } else {
                    http_response_code(500);
                    $response['message'] = 'Failed to delete file record.';
                }
            } else {
                http_response_code(400);
                $response['message'] = 'Missing file ID for deletion.';
            }
            break;
            
        default:
            http_response_code(405); // Method Not Allowed
            $response['message'] = 'Method not supported.';
            break;
    }
} catch (Exception $e) {
    // Catch all exceptions and format them as an error response
    $code = $e->getCode() >= 400 && $e->getCode() < 600 ? $e->getCode() : 500; 
    http_response_code($code);
    $response['message'] = 'Server Error: ' . $e->getMessage();
    error_log("API Endpoint Exception: " . $e->getMessage());
}

echo json_encode($response);
?>