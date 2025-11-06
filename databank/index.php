<?php
require_once 'Auth.php';

// Check if user is already logged in and redirect them
$auth = new Auth();
if ($auth->isLoggedIn()) {
    $auth->redirectUser();
}

// Retrieve and clear any login error message
$error_message = $_SESSION['login_error'] ?? null;
unset($_SESSION['login_error']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Education Resources Platform Login - Secure Access</title>
    <!-- Tailwind CSS CDN for professional, modern, and responsive UI/UX -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom styles for a professional feel */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f0f4f8; /* Light background */
        }
        .card {
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4">

    <div class="card w-full max-w-md p-8 bg-white rounded-xl space-y-6">
        <div class="text-center">
            <h1 class="text-3xl font-bold text-gray-900">
                <span class="text-indigo-600">Education Resource Platform</span> Login
            </h1>
            <p class="mt-2 text-sm text-gray-500">
                Access your Admin or Teacher Dashboard
            </p>
        </div>

        <!-- Login Form -->
        <form action="Auth.php" method="POST" class="space-y-6">
            
            <?php if ($error_message): ?>
                <!-- Error Message Box -->
                <div id="error-box" class="p-3 text-sm text-red-700 bg-red-100 rounded-lg" role="alert">
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>

            <div>
                <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
                <div class="mt-1">
                    <input id="username" name="username" type="text" required 
                           class="appearance-none block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                           placeholder="Enter your username">
                </div>
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <div class="mt-1">
                    <input id="password" name="password" type="password" required 
                           class="appearance-none block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                           placeholder="••••••••">
                </div>
            </div>

            <div>
                <button type="submit" name="login"
                        class="w-full flex justify-center py-2 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out">
                    Sign in
                </button>
            </div>
            <a href="../index.php"> <<< Main Page</a>
        </form>
    </div>
    
</body>
</html>