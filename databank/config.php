<?php
/**
 * Configuration file for Database Connection (PDO)
 * Note: In a real application, database credentials should be stored 
 * more securely (e.g., environment variables).
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root'); // CHANGE THIS TO A NON-ROOT USER
define('DB_PASS', '');    // CHANGE THIS TO A STRONG PASSWORD
define('DB_NAME', 'databank');

/**
 * Establishes a PDO database connection.
 * @return PDO The PDO database connection object.
 */
function getDbConnection() {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Throw exceptions on errors
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Fetch results as associative arrays
        PDO::ATTR_EMULATE_PREPARES   => false,                  // Disable emulation for better security
    ];

    try {
        return new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (\PDOException $e) {
        // Log the error and stop execution
        error_log("Database Connection Error: " . $e->getMessage());
        die("Connection failed: Please check the server logs.");
    }
}
?>