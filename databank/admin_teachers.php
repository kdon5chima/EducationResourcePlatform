<?php
// NOTE: This is a PHP file structure provided by the user.
// The code below contains the HTML/JavaScript necessary for the client-side Admin UI.
require_once 'Auth.php';

$auth = new Auth();
$auth->checkAuth(['Admin']); // Only Admin can access this page

$admin_name = $_SESSION['full_name'] ?? 'Admin';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Teacher Management</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; background-color: #f4f7fa; }
        .sidebar { transition: width 0.3s ease; }
        .main-content { transition: margin-left 0.3s ease; }
        .btn-primary { background-color: #4f46e5; border: none; }
        .btn-primary:hover { background-color: #4338ca; }
        .table-container { max-height: 60vh; overflow-y: auto; }
        /* Style for the custom modal backdrop */
        .modal-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 50;
        }
    </style>
</head>
<body class="flex h-screen">

    <!-- Sidebar -->
    <div id="sidebar" class="sidebar w-64 bg-indigo-800 text-white flex flex-col fixed h-full z-30">
        <div class="p-6 text-2xl font-bold border-b border-indigo-700">
            <span class="text-indigo-300">Data</span>Bank
        </div>
        <nav class="flex-grow p-4 space-y-2">
            <div class="flex items-center p-3 rounded-lg bg-indigo-700 cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                </svg>
                Teacher Management
            </div>
            <a href="admin_upload.php" class="flex items-center p-3 rounded-lg hover:bg-indigo-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M5.5 13a.5.5 0 01.5-.5h2a.5.5 0 010 1H6a.5.5 0 01-.5-.5zM7.5 7a.5.5 0 000 1h2a.5.5 0 000-1h-2z" />
                    <path fill-rule="evenodd" d="M15 10a5 5 0 00-10 0v1h10v-1zm-4 4h2a1 1 0 001-1v-1a1 1 0 00-1-1h-2a1 1 0 00-1 1v1a1 1 0 001 1z" clip-rule="evenodd" />
                    <path d="M4 14a1 1 0 01-1-1v-4a1 1 0 012 0v4a1 1 0 01-1 1zM17 14a1 1 0 01-1-1v-4a1 1 0 012 0v4a1 1 0 01-1 1z" />
                </svg>
                Upload File
            </a>
            <a href="admin_files.php" class="flex items-center p-3 rounded-lg hover:bg-indigo-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z" />
                    <path fill-rule="evenodd" d="M4 5a2 2 0 012-2h8a2 2 0 012 2v10a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 3a1 1 0 000 2h6a1 1 0 100-2H7z" clip-rule="evenodd" />
                </svg>
                Search & Download
            </a>
        </nav>
        <div class="p-4 border-t border-indigo-700">
            <a href="Auth.php?logout=true" class="flex items-center p-3 rounded-lg bg-red-600 hover:bg-red-700 transition duration-150 ease-in-out">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M3 3a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-2 0V4H5v1a1 1 0 01-2 0V3zm9 7a1 1 0 000 2h3a1 1 0 000-2h-3zm-1-4a1 1 0 000 2h1a1 1 0 100-2h-1z" clip-rule="evenodd" />
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM3 10a7 7 0 1114 0 7 7 0 01-14 0z" clip-rule="evenodd" />
                </svg>
                Logout
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content flex-1 ml-64 p-8">
        <header class="flex justify-between items-center pb-6 border-b mb-6">
            <h1 class="text-3xl font-semibold text-gray-800">Administrator Dashboard</h1>
            <span class="text-sm text-gray-600">Welcome, <?php echo htmlspecialchars($admin_name); ?> (Admin)</span>
        </header>

        <!-- Notification Bar -->
        <div id="notification-bar" class="hidden p-4 mb-6 text-sm rounded-lg" role="alert"></div>

        <!-- Teacher Management Section -->
        <section class="bg-white p-6 rounded-xl shadow-lg">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-semibold text-gray-800">Teacher Registration </h2>
                <button onclick="openModal('create')" class="flex items-center btn-primary py-2 px-4 rounded-lg text-white text-sm font-medium shadow-md transition duration-150 ease-in-out">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                    </svg>
                    Register New Teacher
                </button>
            </div>

            <!-- Teacher List Table -->
            <div class="table-container">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50 sticky top-0">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Full Name</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Username</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="teacher-list" class="bg-white divide-y divide-gray-200">
                        <!-- Teacher rows will be inserted here by JavaScript -->
                        <tr><td colspan="7" class="text-center py-4 text-gray-500">Loading teachers...</td></tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- CRUD Modal (Create/Edit) -->
    <div id="crud-modal" class="modal-backdrop hidden">
        <div class="bg-white w-full max-w-lg p-8 rounded-xl shadow-2xl transform transition-all duration-300">
            <h3 id="modal-title" class="text-xl font-bold mb-6 text-gray-900">Register New Teacher</h3>
            <form id="teacher-form" onsubmit="handleFormSubmit(event)">
                <input type="hidden" id="teacher-id" name="id">
                
                <div class="space-y-4">
                    <!-- Full Name -->
                    <div>
                        <label for="full_name" class="block text-sm font-medium text-gray-700">Full Name</label>
                        <input type="text" id="full_name" name="full_name" required class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-2.5 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <!-- Username -->
                    <div id="username-group">
                        <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
                        <input type="text" id="username" name="username" required class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-2.5 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    
                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                        <input type="email" id="email" name="email" required class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-2.5 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    
                    <!-- Phone Number -->
                    <div>
                        <label for="phone_number" class="block text-sm font-medium text-gray-700">Phone Number (Optional)</label>
                        <input type="tel" id="phone_number" name="phone_number" class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-2.5 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <!-- Status (only for Edit) -->
                    <div id="status-group" class="hidden">
                        <label for="is_active" class="block text-sm font-medium text-gray-700">Account Status</label>
                        <select id="is_active" name="is_active" class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-2.5 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="1">Active</option>
                            <option value="0">Deactivated</option>
                        </select>
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <button type="button" onclick="closeModal()" class="py-2 px-4 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" id="modal-submit-btn" class="py-2 px-4 rounded-lg text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">
                        Register Teacher
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Confirmation Modal (for Delete - Custom replacement for window.confirm()) -->
    <div id="confirm-modal" class="modal-backdrop hidden">
        <div class="bg-white w-full max-w-sm p-6 rounded-xl shadow-2xl">
            <h3 class="text-xl font-bold mb-4 text-red-700">Confirm Deletion</h3>
            <p id="confirm-message" class="mb-6 text-gray-700">Are you sure you want to delete this teacher? If they have active files, the account will only be deactivated.</p>
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="closeConfirmModal(false)" class="py-2 px-4 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Cancel
                </button>
                <button type="button" id="confirm-delete-btn" class="py-2 px-4 rounded-lg text-sm font-medium text-white bg-red-600 hover:bg-red-700">
                    Confirm Delete
                </button>
            </div>
        </div>
    </div>
    
    <script>
        const API_URL = 'api/teachers.php';
        const listBody = document.getElementById('teacher-list');
        const crudModal = document.getElementById('crud-modal');
        const confirmModal = document.getElementById('confirm-modal');
        const form = document.getElementById('teacher-form');
        const notificationBar = document.getElementById('notification-bar');
        const confirmDeleteBtn = document.getElementById('confirm-delete-btn');
        
        let pendingDeleteId = null; // Stores the ID of the teacher pending deletion

        // --- Helper Functions ---

        /**
         * Displays a notification message.
         * @param {string} message The message to display.
         * @param {boolean} isSuccess True for success, false for error.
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

        // --- CRUD Implementation (AJAX) ---
        
        /**
         * Fetches and renders the list of teachers. (R - Read)
         */
        async function fetchTeachers() {
            listBody.innerHTML = '<tr><td colspan="7" class="text-center py-4 text-gray-500">Loading teachers...</td></tr>';
            try {
                const response = await fetch(API_URL);
                if (!response.ok) throw new Error('Failed to fetch teachers.');
                
                const result = await response.json();
                
                if (result.success && result.data.length > 0) {
                    renderTeachers(result.data);
                } else if (result.success && result.data.length === 0) {
                    listBody.innerHTML = '<tr><td colspan="7" class="text-center py-6 text-gray-500 font-semibold">No teachers registered yet.</td></tr>';
                } else {
                    throw new Error(result.message || 'Error fetching data.');
                }
            } catch (error) {
                console.error('Fetch Error:', error);
                listBody.innerHTML = '<tr><td colspan="7" class="text-center py-6 text-red-500">Failed to load data. See console for details.</td></tr>';
            }
        }

        /**
         * Renders the teacher data into the table body.
         * @param {Array} teachers 
         */
        function renderTeachers(teachers) {
            listBody.innerHTML = teachers.map(teacher => {
                const statusBadge = teacher.is_active == 1 
                    ? '<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Active</span>'
                    : '<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Deactivated</span>';

                return `
                    <tr data-teacher='${JSON.stringify(teacher)}'>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${teacher.id}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${teacher.full_name}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${teacher.username}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${teacher.email}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${teacher.phone_number || 'N/A'}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">${statusBadge}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium space-x-2">
                            <button onclick="openModal('edit', ${teacher.id})" class="text-indigo-600 hover:text-indigo-900 font-medium">Edit</button>
                            <button onclick="deleteTeacher(${teacher.id})" class="text-red-600 hover:text-red-900 font-medium ml-2">Delete</button>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        /**
         * Handles the form submission for creating or updating a teacher. (C - Create / U - Update)
         */
        async function handleFormSubmit(event) {
            event.preventDefault();
            
            const isEdit = !!document.getElementById('teacher-id').value;
            const method = isEdit ? 'PUT' : 'POST';
            
            const formData = new FormData(form);
            const data = Object.fromEntries(formData.entries());

            // PUT requires the ID and correct boolean value for is_active
            if (isEdit) {
                data.id = parseInt(data.id);
                // Convert string '1'/'0' to boolean-like integer (1 or 0)
                data.is_active = data.is_active === '1' ? 1 : 0; 
            } else {
                // POST should not include the is_active status field
                delete data.is_active;
            }

            // Disable button and show loading state
            const submitBtn = document.getElementById('modal-submit-btn');
            submitBtn.disabled = true;
            submitBtn.textContent = isEdit ? 'Updating...' : 'Registering...';

            try {
                const response = await fetch(API_URL, {
                    method: method,
                    headers: { 'Content-Type': 'application/json' },
                    // For PUT, convert data to a format PHP can read via PUT request (e.g., JSON body)
                    body: JSON.stringify(data) 
                });

                const result = await response.json();

                if (result.success) {
                    showNotification(result.message, true);
                    closeModal();
                    fetchTeachers();
                } else {
                    showNotification(result.message || 'Operation failed.', false);
                }
            } catch (error) {
                showNotification('An unexpected error occurred during API call.', false);
                console.error('API Error:', error);
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = isEdit ? 'Save Changes' : 'Register Teacher';
            }
        }
        
        /**
         * Actual API call to perform teacher deletion.
         * @param {number} id The ID of the teacher to delete.
         */
        async function proceedDeletion(id) {
            try {
                const response = await fetch(API_URL, {
                    method: 'DELETE',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: id })
                });

                const result = await response.json();

                if (result.success) {
                    showNotification(result.message, true);
                    fetchTeachers();
                } else {
                    showNotification(result.message || 'Deletion failed.', false);
                }
            } catch (error) {
                showNotification('An unexpected error occurred during deletion.', false);
                console.error('API Error:', error);
            }
        }

        /**
         * Opens the custom deletion confirmation modal.
         * @param {number} id The ID of the teacher to delete.
         */
        function deleteTeacher(id) {
            openConfirmModal(id);
        }
        
        // --- Custom Confirmation Modal Control ---

        function openConfirmModal(id) {
            pendingDeleteId = id;
            confirmModal.classList.remove('hidden');
        }

        function closeConfirmModal(shouldProceed) {
            confirmModal.classList.add('hidden');
            if (shouldProceed && pendingDeleteId !== null) {
                // Execute deletion if confirmed
                proceedDeletion(pendingDeleteId);
            }
            pendingDeleteId = null; // Reset the ID regardless
        }

        // Attach listener for the confirmation button
        confirmDeleteBtn.addEventListener('click', () => {
            closeConfirmModal(true);
        });

        // --- CRUD Modal (Create/Edit) Control ---

        function openModal(mode, id = null) {
            form.reset();
            document.getElementById('teacher-id').value = '';
            
            const title = document.getElementById('modal-title');
            const submitBtn = document.getElementById('modal-submit-btn');
            const usernameGroup = document.getElementById('username-group');
            const statusGroup = document.getElementById('status-group');

            if (mode === 'create') {
                title.textContent = 'Register New Teacher';
                submitBtn.textContent = 'Register Teacher';
                usernameGroup.classList.remove('hidden'); // Show username field
                document.getElementById('username').required = true;
                statusGroup.classList.add('hidden'); // Hide status field
                document.getElementById('username').disabled = false; // Enable username input
            } else if (mode === 'edit') {
                title.textContent = 'Edit Teacher Details';
                submitBtn.textContent = 'Save Changes';
                usernameGroup.classList.remove('hidden'); // Keep username visible for data display
                document.getElementById('username').required = false;
                document.getElementById('username').disabled = true; // Disable username for editing (as per typical flow)
                statusGroup.classList.remove('hidden'); // Show status field
                
                // Populate form with existing data
                const teacherRow = document.querySelector(`tr[data-teacher*='"id":${id}']`);
                if (teacherRow) {
                    const teacherData = JSON.parse(teacherRow.dataset.teacher);
                    document.getElementById('teacher-id').value = teacherData.id;
                    document.getElementById('full_name').value = teacherData.full_name;
                    document.getElementById('username').value = teacherData.username;
                    document.getElementById('email').value = teacherData.email;
                    document.getElementById('phone_number').value = teacherData.phone_number;
                    document.getElementById('is_active').value = teacherData.is_active;
                }
            }

            crudModal.classList.remove('hidden');
        }

        function closeModal() {
            crudModal.classList.add('hidden');
            form.reset();
        }

        // Close CRUD modal when clicking outside
        crudModal.addEventListener('click', (e) => {
            if (e.target === crudModal) {
                closeModal();
            }
        });
        
        // Close CONFIRMATION modal when clicking outside
        confirmModal.addEventListener('click', (e) => {
            if (e.target === confirmModal) {
                closeConfirmModal(false);
            }
        });

        // Initial fetch call when the page loads
        document.addEventListener('DOMContentLoaded', fetchTeachers);
    </script>
</body>
</html>