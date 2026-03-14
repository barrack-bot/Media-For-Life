<?php include '../config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found - <?php echo htmlspecialchars(get_setting('site_title', 'Media For Life')); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-900 via-purple-900 to-indigo-900 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full text-center">
        <div class="mb-8">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-white bg-opacity-10 rounded-full mb-6">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h1 class="text-6xl font-bold text-white mb-4">404</h1>
            <h2 class="text-2xl font-semibold text-white mb-4">Page Not Found</h2>
            <p class="text-blue-200 mb-8">The page you're looking for doesn't exist or has been moved.</p>
        </div>

        <div class="space-y-4">
            <a href="<?php echo BASE_URL; ?>" class="block w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 px-6 rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition duration-200 transform hover:scale-105">
                Go Home
            </a>
            <a href="javascript:history.back()" class="block w-full bg-white bg-opacity-10 backdrop-blur-sm text-white py-3 px-6 rounded-lg font-semibold hover:bg-opacity-20 transition duration-200">
                Go Back
            </a>
        </div>

        <div class="mt-12">
            <p class="text-blue-300 text-sm">
                &copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars(get_setting('site_title', 'Media For Life')); ?>. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>
