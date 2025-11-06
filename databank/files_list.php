<?php
require_once 'Auth.php';

$auth = new Auth();
$auth->checkAuth(['Admin', 'Teacher']); 

$user_role = $_SESSION['role'];
$user_name = $_SESSION['full_name'];

// Determine dashboard link based on role
$dashboard_link = ($user_role === 'Admin') ? 'admin_dashboard.php' : 'teacher_dashboard.php';
$is_admin = $user_role === 'Admin';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search & Download Education Resource Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; background-color: #f4f7fa; }
        .sidebar { transition: width 0.3s ease; }
        .main-content { transition: margin-left 0.3s ease; }
        .nav-active { background-color: #4338ca; }
        .table-container { min-height: 50vh; }
        .filter-select { border-radius: 8px; border: 1px solid #ccc; padding: 10px; }
        .download-btn { transition: background-color 0.15s ease, transform 0.1s ease; }
        .download-btn:hover { transform: scale(1.05); }
    </style>
</head>
<body class="flex h-screen">

    <!-- Sidebar (Shared Component Logic) -->
    <div id="sidebar" class="sidebar w-64 bg-indigo-800 text-white flex flex-col fixed h-full z-30">
        <div class="p-6 text-2xl font-bold border-b border-indigo-700">
            <span class="text-indigo-300">Education Resource </span> Platform
        </div>
        <nav class="flex-grow p-4 space-y-2">
            <a href="<?php echo $dashboard_link; ?>" class="flex items-center p-3 rounded-lg hover:bg-indigo-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                </svg>
                Dashboard Home
            </a>
            <?php if ($user_role === 'Admin'): ?>
                <a href="admin_dashboard.php" class="flex items-center p-3 rounded-lg hover:bg-indigo-700">
                     <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                    </svg>
                    Teacher Management
                </a>
            <?php endif; ?>
            <a href="upload_file.php" class="flex items-center p-3 rounded-lg hover:bg-indigo-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM6.293 6.707a1 1 0 010-1.414l5-5a1 1 0 011.414 0l5 5a1 1 0 01-1.414 1.414L11 3.414V14a1 1 0 11-2 0V3.414L6.707 6.707a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                </svg>
                Upload Resources
            </a>
            <div class="flex items-center p-3 rounded-lg nav-active cursor-default">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm5 3a1 1 0 00-1 1v4a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
                Search & Download
            </div>
        </nav>
        <div class="p-4 border-t border-indigo-700">
            <a href="Auth.php?logout=true" class="flex items-center p-3 rounded-lg bg-red-600 hover:bg-red-700 transition duration-150 ease-in-out">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M17 16a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h2a1 1 0 000-2H5a4 4 0 00-4 4v8a4 4 0 004 4h10a4 4 0 004-4v-8a4 4 0 00-4-4H7a1 1 0 100 2h2a2 2 0 012 2v8z" />
                    <path fill-rule="evenodd" d="M10 4a1 1 0 000 2h3a1 1 0 100-2h-3z" clip-rule="evenodd" />
                </svg>
                Logout
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content flex-1 ml-64 p-8">
        <header class="flex justify-between items-center pb-6 border-b mb-6">
            <h1 class="text-3xl font-semibold text-gray-800">Search & Download Education Resources</h1>
            <span class="text-sm text-gray-600">Logged in as, <?php echo htmlspecialchars($user_name); ?> (<?php echo $user_role; ?>)</span>
        </header>
        
        <!-- Notification Bar -->
        <div id="notification-bar" class="hidden p-4 mb-6 text-sm rounded-lg" role="alert"></div>

        <!-- Filter and Search Section -->
        <section class="bg-white p-6 rounded-xl shadow-lg mb-8">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">File Filter</h2>
            <form id="filter-form" class="grid grid-cols-1 md:grid-cols-6 gap-4 items-end">
                
                <!-- Keyword Search -->
                <div class="md:col-span-2">
                    <label for="keyword" class="block text-sm font-medium text-gray-700">Title/Keyword Search</label>
                    <input type="text" id="keyword" name="keyword" class="mt-1 block w-full filter-select" placeholder="Search file title or name...">
                </div>

                <!-- Category -->
                <div>
                    <label for="category_id" class="block text-sm font-medium text-gray-700">Category</label>
                    <select id="category_id" name="category_id" class="mt-1 block w-full filter-select">
                        <option value="">All Categories</option>
                    </select>
                </div>
                
                <!-- Subject -->
                <div>
                    <label for="subject_id" class="block text-sm font-medium text-gray-700">Subject</label>
                    <select id="subject_id" name="subject_id" class="mt-1 block w-full filter-select">
                        <option value="">All Subjects</option>
                    </select>
                </div>

                <!-- Class -->
                <div>
                    <label for="class_id" class="block text-sm font-medium text-gray-700">Class</label>
                    <select id="class_id" name="class_id" class="mt-1 block w-full filter-select">
                        <option value="">All Classes</option>
                    </select>
                </div>
                
                <!-- Term -->
                <div>
                    <label for="term_id" class="block text-sm font-medium text-gray-700">Term</label>
                    <select id="term_id" name="term_id" class="mt-1 block w-full filter-select">
                        <option value="">All Terms</option>
                    </select>
                </div>

                <!-- Academic Year -->
                <div>
                    <label for="academic_year_id" class="block text-sm font-medium text-gray-700">Year</label>
                    <select id="academic_year_id" name="academic_year_id" class="mt-1 block w-full filter-select">
                        <option value="">All Years</option>
                    </select>
                </div>

                <?php if (!$is_admin): // Teacher specific scope filter ?>
                <div class="md:col-span-2">
                    <label for="scope" class="block text-sm font-medium text-gray-700">View Scope</label>
                    <select id="scope" name="scope" class="mt-1 block w-full filter-select">
                        <option value="all">All Files</option>
                        <option value="my_files" <?php echo (isset($_GET['scope']) && $_GET['scope'] === 'my_files') ? 'selected' : ''; ?>>My Uploads Only</option>
                    </select>
                </div>
                <?php endif; ?>
                
                <!-- Buttons -->
                <div class="flex space-x-2 mt-2 md:col-span-2 md:col-start-5">
                    <button type="submit" class="w-full py-2 px-4 rounded-lg text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 transition duration-150 shadow-md">
                        Apply Filters
                    </button>
                    <button type="button" onclick="resetFilters()" class="py-2 px-4 rounded-lg text-sm font-medium text-gray-700 bg-gray-200 hover:bg-gray-300 transition duration-150">
                        Reset
                    </button>
                </div>
            </form>
        </section>

        <!-- File List Table -->
        <section class="bg-white p-6 rounded-xl shadow-lg">
            <h2 class="text-2xl font-semibold text-gray-800 mb-6">Education Resources List</h2>

            <div class="table-container">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50 sticky top-0">
                        <tr>
                            <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title / Name</th>
                            <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                            <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden md:table-cell">Subject/Class</th>
                            <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden lg:table-cell">Term/Year</th>
                            <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Uploader</th>
                            <th scope="col" class="px-3 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="file-list" class="bg-white divide-y divide-gray-200">
                        <!-- File rows will be inserted here by JavaScript -->
                        <tr><td colspan="6" class="text-center py-8 text-gray-500">Apply filters or load all Resources to begin.</td></tr>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination Controls -->
            <div id="pagination-controls" class="flex justify-between items-center mt-6">
                <p id="pagination-info" class="text-sm text-gray-600"></p>
                <div class="flex space-x-2">
                    <button id="prev-btn" onclick="goToPage('prev')" disabled class="py-2 px-4 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50">
                        Previous
                    </button>
                    <button id="next-btn" onclick="goToPage('next')" disabled class="py-2 px-4 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50">
                        Next
                    </button>
                </div>
            </div>
        </section>

    </div>
    
    <!-- File Download Utility Form (Hidden) -->
    <form id="download-form" method="POST" action="download.php" target="_blank" class="hidden">
        <input type="hidden" name="file_id" id="download-file-id">
    </form>


    <script>
        const API_URL = 'api/files.php';
        const fileListBody = document.getElementById('file-list');
        const notificationBar = document.getElementById('notification-bar');
        const filterForm = document.getElementById('filter-form');
        const paginationInfo = document.getElementById('pagination-info');
        const prevBtn = document.getElementById('prev-btn');
        const nextBtn = document.getElementById('next-btn');

        let currentPage = 1;
        const isAdmin = <?php echo json_encode($is_admin); ?>;

        const metadataMap = {
            'category_id': 'categories',
            'subject_id': 'subjects',
            'class_id': 'classes',
            'term_id': 'terms',
            'academic_year_id': 'academic_years'
        };
        
        // --- Helper Functions ---

        /**
         * Displays a notification message.
         */
        function showNotification(message, isSuccess) {
            notificationBar.textContent = message;
            notificationBar.classList.remove('hidden', 'bg-red-100', 'text-red-700', 'bg-green-100', 'text-green-700');
            
            if (isSuccess) {
                notificationBar.classList.add('bg-green-100', 'text-green-700');
            } else {
                notificationBar.classList.add('bg-red-100', 'text-red-700');
            }
            
            setTimeout(() => {
                notificationBar.classList.add('hidden');
            }, 5000);
        }

        /**
         * Fetches metadata (categories, subjects, etc.) and populates dropdowns.
         */
        async function fetchMetadata() {
            for (const selectId in metadataMap) {
                const endpoint = metadataMap[selectId];
                const selectElement = document.getElementById(selectId);
                
                try {
                    const response = await fetch(`${API_URL}?metadata=${endpoint}`);
                    const result = await response.json();
                    
                    if (result.success) {
                        // Preserve the "All" option, start appending from index 1
                        selectElement.innerHTML = `<option value="">All ${endpoint.replace(/_/g, ' ').toUpperCase()}</option>`;
                        result.data.forEach(item => {
                            const option = document.createElement('option');
                            option.value = item.id;
                            option.textContent = item.name;
                            selectElement.appendChild(option);
                        });
                    }
                } catch (error) {
                    console.error('Metadata Load Error:', error);
                }
            }
        }
        
        /**
         * Renders file data into the table body.
         * @param {Array} files 
         */
        function renderFiles(files) {
            if (files.length === 0) {
                fileListBody.innerHTML = '<tr><td colspan="6" class="text-center py-8 text-gray-500 font-semibold">No files match your search criteria.</td></tr>';
                return;
            }

            fileListBody.innerHTML = files.map(file => {
                const uploaderInfo = file.uploader_role === 'Admin' 
                    ? `<span class="text-indigo-600 font-medium">${file.uploader_name} (Admin)</span>` 
                    : `${file.uploader_name}`;

                const deleteButton = isAdmin 
                    ? `<button onclick="deleteFile(${file.id})" class="text-red-600 hover:text-red-900 font-medium ml-3">Delete</button>`
                    : '';

                // File icon logic based on extension (simple)
                let icon = '';
                switch (file.file_extension.toLowerCase()) {
                    case 'pdf': icon = '📄'; break;
                    case 'docx':
                    case 'doc': icon = '📝'; break;
                    case 'xlsx':
                    case 'xls': icon = '📊'; break;
                    case 'pptx':
                    case 'ppt': icon = '🖼️'; break;
                    default: icon = '📁';
                }

                return `
                    <tr>
                        <td class="px-3 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            ${icon} ${file.title}<br>
                            <span class="text-xs text-gray-500">${file.original_filename}</span>
                        </td>
                        <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-500">${file.category_name}</td>
                        <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-500 hidden md:table-cell">${file.subject_name} / ${file.class_name}</td>
                        <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-500 hidden lg:table-cell">${file.term_name} / ${file.academic_year_name}</td>
                        <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-500">${uploaderInfo}</td>
                        <td class="px-3 py-4 whitespace-nowrap text-center text-sm font-medium">
                            <button onclick="downloadFile(${file.id})" class="download-btn py-1 px-3 rounded-full text-white bg-green-600 hover:bg-green-700 text-xs shadow-md">
                                Download
                            </button>
                            ${deleteButton}
                        </td>
                    </tr>
                `;
            }).join('');
        }
        
        // --- Core File Management Logic ---
        
        /**
         * Fetches files based on current filters and page. (R - Read/Search)
         */
        async function fetchFiles(page = 1) {
            currentPage = page;
            fileListBody.innerHTML = '<tr><td colspan="6" class="text-center py-8 text-indigo-500 font-semibold">Searching the DataBank...</td></tr>';
            
            const formData = new FormData(filterForm);
            const filters = {};
            // Collect filters and trim keyword
            for (const [key, value] of formData.entries()) {
                if (value.trim()) {
                    filters[key] = value.trim();
                }
            }
            filters.page = currentPage;

            const queryString = new URLSearchParams(filters).toString();

            try {
                const response = await fetch(`${API_URL}?${queryString}`);
                if (!response.ok) throw new Error('Failed to fetch files list.');
                
                const result = await response.json();
                
                if (result.success) {
                    const data = result.data;
                    renderFiles(data.files);
                    updatePagination(data.total_count, data.total_pages, data.current_page);
                } else {
                    throw new Error(result.message || 'Error fetching data.');
                }
            } catch (error) {
                console.error('Fetch Error:', error);
                fileListBody.innerHTML = '<tr><td colspan="6" class="text-center py-8 text-red-500 font-semibold">Failed to load files. Check API connectivity.</td></tr>';
                updatePagination(0, 0, 1);
            }
        }

        /**
         * Downloads a file by submitting a hidden form to a separate download endpoint.
         * We use this indirect method to ensure the file can be downloaded securely.
         */
        function downloadFile(fileId) {
            // NOTE: The actual PHP download handler needs to be created in the next step (download.php)
            document.getElementById('download-file-id').value = fileId;
            document.getElementById('download-form').submit();
        }

        /**
         * Soft-deletes a file record (Admin only).
         */
        async function deleteFile(fileId) {
            if (!isAdmin) return; // Guard clause
            
            if (!confirm('Are you absolutely sure you want to delete this file record? This action is permanent (soft delete).')) {
                return;
            }

            try {
                const response = await fetch(API_URL, {
                    method: 'DELETE',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ file_id: fileId })
                });

                const result = await response.json();

                if (result.success) {
                    showNotification(result.message, true);
                    // Reload current page to reflect deletion
                    fetchFiles(currentPage); 
                } else {
                    showNotification(result.message || 'Deletion failed.', false);
                }
            } catch (error) {
                showNotification('An unexpected error occurred during deletion.', false);
                console.error('API Error:', error);
            }
        }
        
        // --- Pagination Logic ---

        function updatePagination(totalCount, totalPages, page) {
            const perPage = 10;
            const start = (page - 1) * perPage + 1;
            const end = Math.min(page * perPage, totalCount);

            paginationInfo.textContent = `Showing ${totalCount > 0 ? start : 0} to ${end} of ${totalCount} files.`;

            prevBtn.disabled = page <= 1;
            nextBtn.disabled = page >= totalPages;
        }

        function goToPage(direction) {
            if (direction === 'next') {
                fetchFiles(currentPage + 1);
            } else if (direction === 'prev' && currentPage > 1) {
                fetchFiles(currentPage - 1);
            }
            // Scroll to top of the file list
            document.querySelector('.table-container').scrollTop = 0;
        }

        function resetFilters() {
            filterForm.reset();
            // Restore scope if it was set via URL query (e.g., my_files)
            const urlParams = new URLSearchParams(window.location.search);
            const initialScope = urlParams.get('scope');
            if (initialScope) {
                 const scopeElement = document.getElementById('scope');
                 if (scopeElement) scopeElement.value = initialScope;
            }
            fetchFiles(1);
        }

        // --- Initialization ---
        filterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            fetchFiles(1); // Always go to page 1 when new filters are applied
        });

        document.addEventListener('DOMContentLoaded', async () => {
            await fetchMetadata();
            
            // Check if scope filter is present in URL (e.g., from Teacher Dashboard link)
            const urlParams = new URLSearchParams(window.location.search);
            const initialScope = urlParams.get('scope');
            if (initialScope) {
                 const scopeElement = document.getElementById('scope');
                 if (scopeElement) scopeElement.value = initialScope;
            }

            fetchFiles(1); // Initial load
        });
    </script>
</body>
</html>