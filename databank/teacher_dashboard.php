<?php
require_once 'Auth.php';

$auth = new Auth();
$auth->checkAuth(['Teacher']); // Only Teacher can access this page

$user_name = $_SESSION['full_name'] ?? 'Teacher';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard</title>
    <!-- Tailwind CSS CDN -->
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

    <!-- Sidebar -->
    <div id="sidebar" class="sidebar w-64 bg-indigo-800 text-white flex flex-col fixed h-full z-30">
        <div class="p-6 text-2xl font-bold border-b border-indigo-700">
            <span class="text-indigo-300">Education Resource</span> Platform
        </div>
        <nav class="flex-grow p-4 space-y-2">
            <div class="flex items-center p-3 rounded-lg bg-indigo-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M10 2a2 2 0 00-2 2v1a2 2 0 002 2h4a2 2 0 002-2V4a2 2 0 00-2-2h-4zM6 9a2 2 0 00-2 2v6a2 2 0 002 2h8a2 2 0 002-2v-6a2 2 0 00-2-2H6z" />
                </svg>
                Dashboard Home
            </div>
            <a href="upload_file.php" class="flex items-center p-3 rounded-lg hover:bg-indigo-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM6.293 6.707a1 1 0 010-1.414l5-5a1 1 0 011.414 0l5 5a1 1 0 01-1.414 1.414L11 3.414V14a1 1 0 11-2 0V3.414L6.707 6.707a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                </svg>
                Upload File
            </a>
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

    <!-- Main Content -->
    <div class="main-content flex-1 ml-64 p-8">
        <header class="flex justify-between items-center pb-6 border-b mb-6">
            <h1 class="text-3xl font-semibold text-gray-800">Teacher Dashboard</h1>
            <span class="text-sm text-gray-600">Welcome, <?php echo htmlspecialchars($user_name); ?> (Teacher)</span>
        </header>

        <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-xl shadow-lg border-t-4 border-indigo-500">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Upload New Resource</h2>
                <p class="text-gray-600 mb-4">Easily upload DOCX, PDF, XLSX, and PPTX files with required metadata.</p>
                <a href="upload_file.php" class="inline-block py-2 px-4 rounded-lg text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 transition duration-150">
                    Go to Upload Page
                </a>
            </div>
            
            <div class="bg-white p-6 rounded-xl shadow-lg border-t-4 border-indigo-500">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Search & Download Bank</h2>
                <p class="text-gray-600 mb-4">Search and download all files uploaded by yourself and others using filters.</p>
                <a href="files_list.php" class="inline-block py-2 px-4 rounded-lg text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 transition duration-150">
                    Browse Files
                </a>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-lg border-t-4 border-indigo-500">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Your Uploads</h2>
                <p class="text-gray-600 mb-4">Quickly view the files you have personally contributed to the databank.</p>
                <a href="files_list.php?scope=my_files" class="inline-block py-2 px-4 rounded-lg text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 transition duration-150">
                    View My Files
                </a>
            </div>
        </section>
    </div>
</body>
</html>