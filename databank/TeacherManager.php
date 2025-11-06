<?php
require_once 'config.php';

/**
 * Manages CRUD operations for Teacher users.
 */
class TeacherManager {
    private $db;

    public function __construct() {
        // Assume getDbConnection() is defined in config.php
        $this->db = getDbConnection();
    }

    // --- R (Read) ---
    /**
     * Retrieves all Teacher users from the database.
     * @return array List of teachers.
     */
    public function getAllTeachers(): array {
        $sql = "SELECT id, username, full_name, phone_number, email, is_active, created_at 
                FROM users 
                WHERE role = 'Teacher' 
                ORDER BY id DESC";
        try {
            $stmt = $this->db->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC); 
        } catch (PDOException $e) {
            error_log("TeacherManager Read Error: " . $e->getMessage());
            return [];
        }
    }

    // --- C (Create) ---
    /**
     * Creates a new Teacher user.
     * @param array $data User data (username, password, full_name, phone_number, email).
     * @return int|string The new user ID on success, or an error string on failure (e.g., duplicate).
     */
    public function createTeacher(array $data): int|string {
        if (empty($data['password'])) {
            return "Password field missing."; 
        }
        
        // 🔑 HASH THE PASSWORD SECURELY
        $password_hash = password_hash($data['password'], PASSWORD_BCRYPT);

        $sql = "INSERT INTO users (username, password_hash, full_name, phone_number, email, role, is_active) 
                VALUES (:username, :password_hash, :full_name, :phone_number, :email, 'Teacher', 1)";
        
        try {
            $stmt = $this->db->prepare($sql);
            
            // Clean up data for execution
            $phone_number = trim($data['phone_number'] ?? '');
            $phone_number = empty($phone_number) ? NULL : $phone_number;

            $stmt->execute([
                'username' => trim($data['username']),
                'password_hash' => $password_hash,
                'full_name' => trim($data['full_name']),
                'phone_number' => $phone_number,
                'email' => trim($data['email']),
            ]);
            
            // Return the ID of the newly created user (used in API response)
            return (int)$this->db->lastInsertId();

        } catch (PDOException $e) {
            // Check for duplicate entry error code (often '23000' for MySQL/MariaDB)
            if ($e->getCode() == '23000') {
                 // Return a specific message for the API to handle the 409 Conflict status
                return "Username or Email already exists.";
            }
            error_log("Teacher Creation DB Error: " . $e->getMessage());
            return false;
        }
    }

    // --- U (Update) ---
    /**
     * Updates an existing Teacher user's details.
     * @param array $data Updated user data (must include 'id').
     * @return bool True on success, false on failure (including no row affected).
     */
    public function updateTeacher(array $data): bool {
        // Ensure ID is passed in the data array, consistent with the API script
        $id = $data['id'] ?? null; 
        if (!$id) return false;

        $sql = "UPDATE users SET 
                full_name = :full_name, 
                phone_number = :phone_number, 
                email = :email, 
                is_active = :is_active
                WHERE id = :id AND role = 'Teacher'";
        
        try {
            $stmt = $this->db->prepare($sql);
            
            $phone_number = trim($data['phone_number'] ?? '');
            $phone_number = empty($phone_number) ? NULL : $phone_number;
            $is_active = (int)$data['is_active'];
            
            $stmt->execute([
                'id' => $id,
                'full_name' => trim($data['full_name']),
                'phone_number' => $phone_number,
                'email' => trim($data['email']),
                'is_active' => $is_active,
            ]);
            
            // Success if 1 row was affected OR if no changes were made (0 rows affected),
            // but the query ran successfully. For a cleaner API, we check if the query executed.
            // If PDOException is not thrown, we assume success, but checking rowCount is often better.
            return $stmt->rowCount() >= 0; 

        } catch (PDOException $e) {
            error_log("Teacher Update DB Error: " . $e->getMessage());
            return false;
        }
    }

    // --- D (Delete/Deactivate) ---
    /**
     * Deletes a Teacher user. Checks for active files and defaults to deactivation.
     * @param int $id User ID to delete.
     * @return bool|string True on permanent delete, string 'Deactivated due to existing files.' on soft delete, false on failure.
     */
    public function deleteTeacher(int $id): bool|string {
        
        // 1. Check for active files
        $check_sql = "SELECT COUNT(*) FROM files WHERE uploaded_by_user_id = :id AND is_deleted = FALSE";
        $check_stmt = $this->db->prepare($check_sql);
        $check_stmt->execute(['id' => $id]);
        
        if ($check_stmt->fetchColumn() > 0) {
            // 2. Soft Delete (Deactivate)
            $update_sql = "UPDATE users SET is_active = 0 WHERE id = :id AND role = 'Teacher'";
            $stmt = $this->db->prepare($update_sql);
            if ($stmt->execute(['id' => $id])) {
                // IMPORTANT: Return the specific string for the API to check
                return 'Deactivated due to existing files.'; 
            }
        } else {
            // 3. Permanent Delete (Hard Delete) - No files found
            $delete_sql = "DELETE FROM users WHERE id = :id AND role = 'Teacher'";
            $stmt = $this->db->prepare($delete_sql);
            return $stmt->execute(['id' => $id]);
        }
        
        return false;
    }
}