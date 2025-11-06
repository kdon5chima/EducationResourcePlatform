<?php
require_once '../config.php';
require_once '../classes/Auth.php';
require_once '../classes/FileManager.php'; // We will assume this class exists later

// 1. SECURITY CHECK: Only Admin users are allowed to access this endpoint for DELETE operations.
$auth = new Auth();
$auth->checkAuth(['Admin']); 

// Setup response headers
header('Content-Type: application/json');
header('Access-Control-Allow-Methods: DELETE'); // Only allow DELETE for this specific file operation

$db = getDbConnection();
// NOTE: We assume FileManager exists and requires the DB connection
// If you implement file manipulation later, ensure the class handles path safety.
$manager = new FileManager($db); 
$response = ['success' => false, 'message' => ''];

try {
    // Read raw JSON data for DELETE request
    $input = json_decode(file_get_contents('php://input'), true) ?? [];
    
    switch ($_SERVER['REQUEST_METHOD']) {
        
        // --- D: Delete operation (Remove file) ---
        case 'DELETE':
            $file_id = $input['id'] ?? null;
            
            if ($file_id) {
                // The FileManager::deleteFile method should handle both the DB record 
                // and the physical file removal.
                if ($manager->deleteFile($file_id)) { 
                    $response = ['success' => true, 'message' => 'File permanently deleted successfully.'];
                } else {
                    http_response_code(404); // Not found or deletion failed
                    $response['message'] = 'File not found or failed to delete.';
                }
            } else {
                http_response_code(400); // Bad Request
                $response['message'] = 'Missing file ID for deletion.';
            }
            break;
            
        default:
            http_response_code(405); // Method Not Allowed
            $response['message'] = 'Method not supported.';
            break;
    }
} catch (Exception $e) {
    // Catch any exception, including those from Auth::checkAuth if authorization fails
    http_response_code(500);
    $response['message'] = 'Server Error: ' . $e->getMessage();
    error_log("File Manager API Critical Error: " . $e->getMessage());
}

echo json_encode($response);
?>