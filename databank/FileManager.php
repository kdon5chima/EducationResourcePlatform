<?php
require_once 'config.php';

/**
 * Manages CRUD and retrieval of file records and metadata.
 */
class FileManager {
    private $db;
    private $upload_dir = 'uploads/'; 
    private $upload_base_path; // Absolute path for secure file operations

    public function __construct() {
        // Initializes DB connection
        $this->db = getDbConnection();
        
        // CRITICAL: Define the secure, absolute path for uploads/
        // Assumes FileManager.php is in the root directory and 'uploads/' is also in the root.
        $this->upload_base_path = realpath(__DIR__) . DIRECTORY_SEPARATOR . $this->upload_dir;

        // Ensure the directory exists
        if (!is_dir($this->upload_base_path)) {
            // Attempt to create the directory with adequate permissions
            if (!@mkdir($this->upload_base_path, 0755, true)) {
                 error_log("Failed to create upload directory: " . $this->upload_base_path);
            }
        }
    }

    // --- METADATA FUNCTIONS ---

    /**
     * Retrieves all metadata values for a given type.
     */
    public function getAllMetadata($type) {
        $valid_types = ['categories', 'subjects', 'classes', 'terms', 'academic_years'];
        if (!in_array($type, $valid_types)) {
            return [];
        }

        $sql = "SELECT id, name FROM $type ORDER BY name ASC";
        try {
            $stmt = $this->db->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Metadata fetch error for {$type}: " . $e->getMessage());
            return [];
        }
    }
    
    // --- FILE UPLOAD/RECORDING ---

    /**
     * Records a new file in the database and returns the new file ID.
     */
    public function uploadFileRecord($file_data, $user_id) {
        $sql = "INSERT INTO files (
                    file_name, storage_path, mime_type, file_size_bytes, 
                    category, subject, class, term, academic_year, uploaded_by_user_id
                ) VALUES (
                    :file_name, :storage_path, :mime_type, :file_size_bytes,
                    :category, :subject, :class, :term, :academic_year, :uploaded_by_user_id
                )";
        
        $params = [
            'file_name'             => $file_data['title'], // Use provided title
            'storage_path'          => $file_data['stored_filename'], // Unique name
            'mime_type'             => $file_data['mime_type'],
            'file_size_bytes'       => $file_data['file_size'], 
            'category'              => $file_data['category_id'],
            'subject'               => $file_data['subject_id'],
            'class'                 => $file_data['class_id'],
            'term'                  => $file_data['term_id'],
            'academic_year'         => $file_data['academic_year_id'],
            'uploaded_by_user_id'   => $user_id
        ];

        try {
            $stmt = $this->db->prepare($sql);
            if ($stmt->execute($params)) {
                // Return the ID of the newly inserted row for immediate display
                return $this->db->lastInsertId();
            }
            return false;
        } catch (PDOException $e) {
            error_log("File Record Error: " . $e->getMessage());
            return false;
        }
    }
    
    // --- FILE RETRIEVAL / SEARCH ---

    /**
     * Builds the WHERE clause based on filters.
     * @param array $filters The filters array.
     * @param string $user_role The user's role.
     * @param int $user_id The user's ID.
     * @param array $params Parameter array passed by reference.
     * @return string The completed WHERE clause string.
     */
    private function buildFilterQuery(array $filters, string $user_role, int $user_id, array &$params): string {
        $where_clauses = ["f.is_deleted = FALSE"];
        $params = [];
        
        // 1. Keyword search
        if (!empty($filters['keyword'])) {
            $where_clauses[] = "(f.file_name LIKE :keyword)"; 
            $params['keyword'] = '%' . $filters['keyword'] . '%';
        }

        // 2. Metadata filters (Only accept non-zero/non-empty values)
        foreach (['category', 'subject', 'class', 'term', 'academic_year'] as $db_col) {
            $filter_key = $db_col . '_id'; 
            if (!empty($filters[$filter_key]) && (int)$filters[$filter_key] > 0) {
                $where_clauses[] = "f.$db_col = :$filter_key";
                // IMPORTANT: Ensure metadata IDs are treated as integers
                $params[$filter_key] = (int)$filters[$filter_key]; 
            }
        }
        
        // 3. Teacher View Scope
        if ($user_role === 'Teacher' && isset($filters['scope']) && $filters['scope'] === 'my_files') {
             $where_clauses[] = "f.uploaded_by_user_id = :user_id";
             $params['user_id'] = $user_id;
        }

        return "WHERE " . implode(" AND ", $where_clauses);
    }

    /**
     * Retrieves files based on filters and pagination.
     */
    public function getFilteredFiles(array $filters, int $page, int $per_page, string $user_role, int $user_id): array {
        $params = [];
        $where_clause = $this->buildFilterQuery($filters, $user_role, $user_id, $params);
        $offset = max(0, ($page - 1) * $per_page);
        
        // 1. Count Total Files
        $count_sql = "SELECT COUNT(*) FROM files f " . $where_clause;
        $count_stmt = $this->db->prepare($count_sql);
        $count_stmt->execute($params); 
        $total_count = $count_stmt->fetchColumn();
        $total_pages = ceil($total_count / $per_page);
        
        // 2. Fetch Files (with joins for metadata and uploader name)
        $file_sql = "
            SELECT 
                f.id, f.file_name AS title, f.uploaded_at, f.file_size_bytes, f.storage_path AS original_filename, f.file_name AS original_filename, f.mime_type, f.uploaded_by_user_id,
                c.name AS category_name,
                s.name AS subject_name,
                cl.name AS class_name,
                t.name AS term_name,
                a.name AS academic_year_name,
                u.full_name AS uploader_name,
                u.role AS uploader_role,
                SUBSTR(f.storage_path, INSTR(f.storage_path, '.') + 1) AS file_extension 
            FROM files f
            
            JOIN categories c ON f.category = c.id
            JOIN subjects s ON f.subject = s.id
            JOIN classes cl ON f.class = cl.id
            JOIN terms t ON f.term = t.id
            JOIN academic_years a ON f.academic_year = a.id
            
            JOIN users u ON f.uploaded_by_user_id = u.id
            $where_clause
            ORDER BY f.uploaded_at DESC
            LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($file_sql);
        
        // CRITICAL FIX: Bind LIMIT and OFFSET separately as integers for security and PDO correctness
        $stmt->bindValue(':limit', (int)$per_page, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        
        // Bind the WHERE clause parameters
        foreach ($params as $key => $val) {
             // Determine parameter type (INT for IDs, STR for others like keyword)
             $param_type = is_int($val) ? PDO::PARAM_INT : PDO::PARAM_STR;
             $stmt->bindValue(":$key", $val, $param_type); 
        }
        
        try {
            $stmt->execute(); 
            $files = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return [
                'files' => $files,
                'total_count' => $total_count,
                'total_pages' => $total_pages,
                'current_page' => $page
            ];
        } catch (PDOException $e) {
            error_log("File Retrieval Error: " . $e->getMessage());
            return [
                'files' => [],
                'total_count' => 0,
                'total_pages' => 0,
                'current_page' => $page
            ];
        }
    }
    
    // --- FILE DELETION (Admin Only) ---

    /**
     * Soft-deletes a file record (Admin only privilege).
     */
    public function deleteFileRecord(int $file_id): bool {
        // NOTE: This implementation performs only a soft delete (sets is_deleted = TRUE).
        // To complete a hard deletion (remove the physical file), we would need to fetch the storage_path first, 
        // then update the record, and finally attempt to unlink the file.
        $sql = "UPDATE files SET is_deleted = TRUE, deleted_at = NOW() WHERE id = :file_id AND is_deleted = FALSE";
        
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute(['file_id' => $file_id]);
        } catch (PDOException $e) {
            error_log("File Deletion Error: " . $e->getMessage());
            return false;
        }
    }
    
    // --- FILE DOWNLOAD ---

    /**
     * Gets file information required for secure download.
     * @param int $file_id The ID of the file to download.
     * @return array|false The file metadata including the full, secure path, or false on failure.
     */
    public function getFileForDownload(int $file_id): array|false {
        // Select storage_path (unique name) and file_name (original name/title)
        $sql = "SELECT file_name, storage_path, mime_type FROM files WHERE id = :id AND is_deleted = FALSE";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $file_id]);
        $file = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($file) {
            // Rename keys to be clearer for the download handler
            $file['original_filename'] = $file['file_name']; 
            $file['stored_filename'] = $file['storage_path'];
            
            // Generate the secure, absolute path
            $file['full_path'] = $this->upload_base_path . $file['storage_path'];
            
            // CRITICAL CHECK: Verify file existence on disk before returning metadata
            if (!file_exists($file['full_path'])) {
                 error_log("File not found on disk: " . $file['full_path']);
                 return false;
            }
        }
        return $file;
    }
}
?>