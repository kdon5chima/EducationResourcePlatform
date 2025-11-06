<?php
require_once 'Auth.php';

$auth = new Auth();
$auth->checkAuth(['Admin', 'Teacher']); // Both roles can upload

$user_role = $_SESSION['role'];
$user_name = $_SESSION['full_name'];

// Determine dashboard link based on role
$dashboard_link = ($user_role === 'Admin') ? 'admin_dashboard.php' : 'teacher_dashboard.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Resource - Education Resource Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; background-color: #f4f7fa; }
        .sidebar { transition: width 0.3s ease; }
        .main-content { transition: margin-left 0.3s ease; }
        .nav-active { background-color: #4338ca; }
    </style>
</head>
<body class="flex h-screen">

    <div id="sidebar" class="sidebar w-64 bg-indigo-800 text-white flex flex-col fixed h-full z-30">
        <div class="p-6 text-2xl font-bold border-b border-indigo-700">
            <span class="text-indigo-300">Education Resource</span> Platform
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
            <div class="flex items-center p-3 rounded-lg nav-active cursor-default">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM6.293 6.707a1 1 0 010-1.414l5-5a1 1 0 011.414 0l5 5a1 1 0 01-1.414 1.414L11 3.414V14a1 1 0 11-2 0V3.414L6.707 6.707a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                </svg>
                Upload File
            </div>
            <a href="files_list.php" class="flex items-center p-3 rounded-lg hover:bg-indigo-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm5 3a1 1 0 00-1 1v4a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
                Search & Download
            </a>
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

    <div class="main-content flex-1 ml-64 p-8">
        <header class="flex justify-between items-center pb-6 border-b mb-6">
            <h1 class="text-3xl font-semibold text-gray-800">Upload New Resources</h1>
            <span class="text-sm text-gray-600">Logged in as, <?php echo htmlspecialchars($user_name); ?> (<?php echo $user_role; ?>)</span>
        </header>

        <div id="notification-bar" class="hidden p-4 mb-6 text-sm rounded-lg" role="alert"></div>

        <section class="bg-white p-8 rounded-xl shadow-lg max-w-3xl mx-auto">
            <h2 class="text-xl font-bold mb-6 text-gray-900">Resources Details and Resources Selection</h2>
            
            <form id="upload-form" enctype="multipart/form-data">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700">File Title (Descriptive)</label>
                        <input type="text" id="title" name="title" required class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-2.5 focus:ring-indigo-500 focus:border-indigo-500" placeholder="e.g., Q3 Maths Exam Paper">
                    </div>

                    <div>
                        <label for="file_upload" class="block text-sm font-medium text-gray-700">Select File</label>
                        <input type="file" id="file_upload" name="file_upload" required accept=".docx,.pdf,.xlsx,.pptx" class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <p class="mt-1 text-xs text-gray-500">Allowed formats: DOCX, PDF, XLSX, PPTX.</p>
                    </div>

                    <div id="category-group">
                        <label for="category_id" class="block text-sm font-medium text-gray-700">Category</label>
                        <select id="category_id" name="category_id" required class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-2.5 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">-- Select Category --</option>
                        </select>
                    </div>
                    
                    <div id="subject-group">
                        <label for="subject_id" class="block text-sm font-medium text-gray-700">Subject</label>
                        <select id="subject_id" name="subject_id" required class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-2.5 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">-- Select Subject --</option>
                        </select>
                    </div>

                    <div id="class-group">
                        <label for="class_id" class="block text-sm font-medium text-gray-700">Class</label>
                        <select id="class_id" name="class_id" required class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-2.5 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">-- Select Class --</option>
                        </select>
                    </div>
                    
                    <div id="term-group">
                        <label for="term_id" class="block text-sm font-medium text-gray-700">Term</label>
                        <select id="term_id" name="term_id" required class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-2.5 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">-- Select Term --</option>
                        </select>
                    </div>

                    <div id="academic_year-group">
                        <label for="academic_year_id" class="block text-sm font-medium text-gray-700">Academic Year</label>
                        <select id="academic_year_id" name="academic_year_id" required class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-2.5 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">-- Select Academic Year --</option>
                        </select>
                    </div>
                    
                </div>
                
                <div class="mt-8">
                    <button type="submit" id="submit-btn" class="w-full py-3 px-4 rounded-lg text-lg font-bold text-white bg-indigo-600 hover:bg-indigo-700 transition duration-150 shadow-lg disabled:opacity-50" disabled>
                        <span id="submit-text">Click to Upload Resources to ERP</span>
                        <svg id="loading-spinner" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </button>
                </div>
            </form>
        </section>
        
        <section class="mt-10 max-w-3xl mx-auto">
            <h2 class="text-xl font-bold mb-4 text-gray-800 border-b pb-2">Recently Uploaded Resources</h2>
            <div id="recent-upload-display" class="bg-white p-6 rounded-xl shadow-lg border border-indigo-200">
                <p class="text-gray-500 italic">No Resource uploaded yet in this session.</p>
            </div>
        </section>

    </div>

    <script>
        const API_URL = 'api/files.php';
        const notificationBar = document.getElementById('notification-bar');
        const uploadForm = document.getElementById('upload-form');
        const submitBtn = document.getElementById('submit-btn');
        const submitText = document.getElementById('submit-text');
        const loadingSpinner = document.getElementById('loading-spinner');
        const recentUploadDisplay = document.getElementById('recent-upload-display'); // New Element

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
            }, 7000);
        }

        /**
         * Fetches metadata (categories, subjects, etc.) and populates dropdowns.
         * (This function remains mostly the same as your previous version)
         */
        async function fetchMetadata() {
            let allLoaded = true;
            for (const selectId in metadataMap) {
                const endpoint = metadataMap[selectId];
                const selectElement = document.getElementById(selectId);
                
                try {
                    const response = await fetch(`${API_URL}?metadata=${endpoint}`);
                    if (!response.ok) throw new Error(`Failed to fetch ${endpoint}.`);
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        // Clear existing options except the default
                        selectElement.innerHTML = `<option value="">-- Select ${endpoint.replace('_', ' ')} --</option>`;

                        result.data.forEach(item => {
                            const option = document.createElement('option');
                            option.value = item.id;
                            option.textContent = item.name;
                            selectElement.appendChild(option);
                        });
                    } else {
                        throw new Error(result.message || `Error fetching ${endpoint}.`);
                    }
                } catch (error) {
                    allLoaded = false;
                    console.error('Metadata Error:', error);
                    selectElement.innerHTML = `<option value="">-- Failed to load ${endpoint} --</option>`;
                }
            }
            
            if (allLoaded) {
                 submitBtn.disabled = false;
            } else {
                showNotification("Warning: Failed to load all metadata (categories, subjects, etc.). Upload functionality is disabled.", false);
            }
        }
        
        /**
         * Renders the uploaded file details in the display area. (NEW FUNCTION)
         */
        function displayUploadedFile(fileData) {
            recentUploadDisplay.innerHTML = `
                <div class="flex items-center space-x-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-indigo-500" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 3a1 1 0 011-1h1.586a1 1 0 01.707.293l3 3A1 1 0 0112 11.586V13a1 1 0 11-2 0v-2.586l-2.293-2.293A1 1 0 017 8.586V10a1 1 0 11-2 0V7a1 1 0 011-1z" clip-rule="evenodd" />
                    </svg>
                    <div>
                        <p class="text-lg font-semibold text-gray-900">${fileData.title}</p>
                        <p class="text-sm text-gray-600">Original Name: ${fileData.original_name}</p>
                        <p class="text-sm text-gray-600">Size: ${fileData.size_kb} KB | ID: ${fileData.id}</p>
                    </div>
                    <a href="files_list.php?search=${encodeURIComponent(fileData.title)}" class="ml-auto flex items-center text-indigo-600 hover:text-indigo-800 font-medium">
                        View/Download
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                </div>
            `;
        }


        /**
         * Handles the file upload form submission. (UPDATED LOGIC)
         */
        async function handleUpload(event) {
            event.preventDefault();

            // Disable button and show loading state
            submitBtn.disabled = true;
            submitText.classList.add('hidden');
            loadingSpinner.classList.remove('hidden');

            const formData = new FormData(uploadForm);

            try {
                const response = await fetch(API_URL, {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    showNotification(result.message, true);
                    uploadForm.reset(); // Clear the form on success
                    
                    // --- Display the uploaded file data using the new function ---
                    if (result.data && result.data.id) {
                        displayUploadedFile(result.data);
                    } else {
                        recentUploadDisplay.innerHTML = `<p class="text-gray-500 italic">Upload successful, but file data was not returned by API. Check API response.</p>`;
                    }

                } else {
                    showNotification(result.message || 'Upload failed.', false);
                    recentUploadDisplay.innerHTML = `<p class="text-red-500 italic">Upload failed. ${result.message || ''}</p>`;
                }
            } catch (error) {
                showNotification('An unexpected network error occurred during upload.', false);
                console.error('Upload Error:', error);
                recentUploadDisplay.innerHTML = `<p class="text-red-500 italic">Network error.</p>`;
            } finally {
                // Re-enable button
                submitBtn.disabled = false;
                submitText.classList.remove('hidden');
                loadingSpinner.classList.add('hidden');
            }
        }

        // --- Initialization ---
        document.addEventListener('DOMContentLoaded', fetchMetadata);
        uploadForm.addEventListener('submit', handleUpload);
    </script>
</body>
</html>