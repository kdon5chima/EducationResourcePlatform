<?php
/**
 * admin_upload.php
 * * This script handles the POST request from the client-side registration form.
 * It is responsible for server-side validation, password hashing, and simulating
 * the database storage of a new teacher account.
 * * NOTE: In a real application, you would replace the echo statements with
 * actual database insertion logic (e.g., using PDO to interact with MySQL).
 */

// 1. Set response header to JSON (good practice for API endpoints)
header('Content-Type: application/json');

// Define response structure
$response = [
    'success' => false,
    'message' => 'An unknown error occurred.',
    'data' => null
];

// 2. Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // Method Not Allowed
    $response['message'] = 'Only POST requests are accepted.';
    echo json_encode($response);
    exit;
}

// 3. Collect and sanitize input data
// Use $_POST, but in a real fetch request from JS, you might use file_get_contents('php://input')
// if the data is sent as raw JSON. Assuming standard form data for simplicity.
$name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
$email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';

// 4. Server-side validation
if (empty($name) || empty($email) || empty($password) || empty($confirmPassword)) {
    http_response_code(400); // Bad Request
    $response['message'] = 'All fields are required.';
    echo json_encode($response);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    $response['message'] = 'Invalid email format.';
    echo json_encode($response);
    exit;
}

if (strlen($password) < 8) {
    http_response_code(400);
    $response['message'] = 'Password must be at least 8 characters long.';
    echo json_encode($response);
    exit;
}

if ($password !== $confirmPassword) {
    http_response_code(400);
    $response['message'] = 'Passwords do not match.';
    echo json_encode($response);
    exit;
}

// 5. Securely Hash the Password (CRITICAL SECURITY STEP)
// This is the essential part that makes the registration secure.
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// 6. Simulate Database Insertion
try {
    // In a real application, this is where you'd connect to your database
    // and execute an INSERT query:
    // $stmt = $pdo->prepare("INSERT INTO teachers (name, email, password_hash) VALUES (?, ?, ?)");
    // $stmt->execute([$name, $email, $hashedPassword]);

    // Simulating success
    $response['success'] = true;
    $response['message'] = 'Teacher account registered successfully!';
    $response['data'] = [
        'name' => $name,
        'email' => $email,
        'hash_preview' => substr($hashedPassword, 0, 10) . '...' // Never return the full hash
    ];
    http_response_code(201); // Created

} catch (Exception $e) {
    // Handle database errors (e.g., duplicate email)
    http_response_code(500); // Internal Server Error
    $response['message'] = 'Server error during registration. Please try again later.';
    // Log the actual error: error_log($e->getMessage());
}

// 7. Send the JSON response back to the client
echo json_encode($response);

?>