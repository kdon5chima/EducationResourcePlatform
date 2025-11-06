<?php
require_once '../Auth.php';
require_once '../TeacherManager.php';

// Initialize Auth and check if the user is an Admin
$auth = new Auth();
$auth->checkAuth(['Admin']); 

// Setup response headers
header('Content-Type: application/json');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE'); // Ensure PUT is allowed
$manager = new TeacherManager();
$response = ['success' => false, 'message' => ''];

try {
    // Read raw JSON data once
    $input = json_decode(file_get_contents('php://input'), true);
    
    switch ($_SERVER['REQUEST_METHOD']) {
        case 'GET':
            // R - Read operation (Fetch all teachers)
            $teachers = $manager->getAllTeachers();
            $response = ['success' => true, 'data' => $teachers];
            break;

        case 'POST':
            // C - Create operation (Add new teacher)
            
            // 🐛 FIX: Check for the required 'password' field from the frontend
            $required = ['username', 'full_name', 'email', 'password'];
            $missing = array_filter($required, function($field) use ($input) {
                return empty($input[$field]);
            });

            if (empty($missing)) {
                // Pass all collected data, including the password, to the manager
                if ($manager->createTeacher($input)) {
                    // Message changed to reflect that the password was user-defined/passed
                    $response = ['success' => true, 'message' => 'Teacher account registered successfully.'];
                } else {
                    // Use a more specific HTTP status code for conflicts (e.g., duplicate entry)
                    http_response_code(409);
                    $response['message'] = 'Failed to create teacher. Username or email may already exist.';
                }
            } else {
                http_response_code(400);
                $response['message'] = 'Missing required fields: ' . implode(', ', $missing);
            }
            break;

        case 'PUT':
            // U - Update operation (Modify existing teacher)
            $id = $input['id'] ?? null;
            
            // 🐛 FIX: Check for required fields and the new 'is_active' status
            if ($id && !empty($input['full_name']) && !empty($input['email']) && isset($input['is_active'])) {
                
                // Pass the full data array, which includes is_active, full_name, email, etc.
                if ($manager->updateTeacher($id, $input)) {
                    $response = ['success' => true, 'message' => 'Teacher updated successfully.'];
                } else {
                    // Check if the update failed because the teacher wasn't found
                    // (Assuming updateTeacher returns false if no row was affected)
                    http_response_code(404); 
                    $response['message'] = 'Teacher not found or no changes made.';
                }
            } else {
                http_response_code(400);
                $response['message'] = 'Missing required update fields (ID, Full Name, Email, or Status).';
            }
            break;

        case 'DELETE':
            // D - Delete operation (Remove teacher)
            $id = $input['id'] ?? null;
            if ($id) {
                if ($manager->deleteTeacher($id)) {
                    $response = ['success' => true, 'message' => 'Teacher account deleted or deactivated successfully.'];
                } else {
                    // 409 Conflict is a good code when deletion is blocked by a dependency (files)
                    http_response_code(409); 
                    $response['message'] = 'Cannot delete teacher. They have active uploaded files. Account deactivated instead.';
                }
            } else {
                http_response_code(400);
                $response['message'] = 'Missing teacher ID for deletion.';
            }
            break;
            
        default:
            http_response_code(405); // Method Not Allowed
            $response['message'] = 'Method not supported.';
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    $response['message'] = 'Server Error: ' . $e->getMessage();
    error_log($e->getMessage());
}

echo json_encode($response);
?>