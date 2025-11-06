<?php
require_once 'config.php';

/**
 * Handles user authentication and session management.
 */
class Auth {
    private $db;

    public function __construct() {
        // Start session if not already started
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        $this->db = getDbConnection();
    }

    /**
     * Authenticates a user by username and password.
     * @param string $username User's unique identifier.
     * @param string $password User's plain-text password.
     * @return bool True if authentication is successful, false otherwise.
     */
    public function login($username, $password) {
        $sql = "SELECT id, password_hash, role, full_name FROM users WHERE username = :username AND is_active = TRUE";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            // Authentication success
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $user['role'];
            $_SESSION['full_name'] = $user['full_name'];
            return true;
        }
        return false;
    }

    /**
     * Checks if a user is currently logged in.
     * @return bool
     */
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    /**
     * Gets the role of the logged-in user.
     * @return string|null 'Admin', 'Teacher', or null if not logged in.
     */
    public function getRole() {
        return $_SESSION['role'] ?? null;
    }
    
    /**
     * Redirects the user based on their role after successful login.
     */
    public function redirectUser() {
        if ($this->isLoggedIn()) {
            if ($this->getRole() === 'Admin') {
                header('Location: admin_dashboard.php');
                exit;
            } elseif ($this->getRole() === 'Teacher') {
                header('Location: teacher_dashboard.php');
                exit;
            }
        }
    }

    /**
     * Terminates the user session.
     */
    public function logout() {
        session_start();
        session_unset();
        session_destroy();
        // Redirect to login page
        header('Location: index.php');
        exit;
    }

    /**
     * Ensures only authorized roles can access a page.
     * @param array $allowed_roles Roles permitted to view the page.
     */
    public function checkAuth(array $allowed_roles) {
        if (!$this->isLoggedIn() || !in_array($this->getRole(), $allowed_roles)) {
            $this->logout(); // Log out and redirect to index
            exit;
        }
    }
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $auth = new Auth();
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($auth->login($username, $password)) {
        $auth->redirectUser();
    } else {
        // Use session to pass error message back to index.php
        $_SESSION['login_error'] = 'Invalid username or password.';
        header('Location: index.php');
        exit;
    }
}

// Handle logout request
if (isset($_GET['logout'])) {
    $auth = new Auth();
    $auth->logout();
}

// The Auth class instance is needed in subsequent pages for authorization checks
// For now, we only handle the POST logic here.
?>