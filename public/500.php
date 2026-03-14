<?php include '../config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Server Error - <?php echo htmlspecialchars(get_setting('site_title', 'Media For Life')); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full text-center">
        <div class="mb-8">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-white bg-opacity-10 rounded-full mb-6">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
            </div>
            <h1 class="text-6xl font-bold text-white mb-4">500</h1>
            <h2 class="text-2xl font-semibold text-white mb-4">Server Error</h2>
            <p class="text-gray-300 mb-8">Something went wrong on our end. Please try again later.</p>
        </div>

        <div class="space-y-4">
            <a href="<?php echo BASE_URL; ?>" class="block w-full bg-gradient-to-r from-gray-600 to-gray-700 text-white py-3 px-6 rounded-lg font-semibold hover:from-gray-700 hover:to-gray-800 transition duration-200 transform hover:scale-105">
                Go Home
            </a>
            <button onclick="location.reload()" class="block w-full bg-white bg-opacity-10 backdrop-blur-sm text-white py-3 px-6 rounded-lg font-semibold hover:bg-opacity-20 transition duration-200">
                Try Again
            </button>
        </div>

        <div class="mt-12">
            <p class="text-gray-400 text-sm">
                &copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars(get_setting('site_title', 'Media For Life')); ?>. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>
