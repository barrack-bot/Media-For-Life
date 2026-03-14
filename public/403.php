<?php include '../config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Denied - <?php echo htmlspecialchars(get_setting('site_title', 'Media For Life')); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-red-900 via-orange-900 to-yellow-900 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full text-center">
        <div class="mb-8">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-white bg-opacity-10 rounded-full mb-6">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path>
                </svg>
            </div>
            <h1 class="text-6xl font-bold text-white mb-4">403</h1>
            <h2 class="text-2xl font-semibold text-white mb-4">Access Denied</h2>
            <p class="text-orange-200 mb-8">You don't have permission to access this page.</p>
        </div>

        <div class="space-y-4">
            <a href="<?php echo BASE_URL; ?>" class="block w-full bg-gradient-to-r from-red-600 to-orange-600 text-white py-3 px-6 rounded-lg font-semibold hover:from-red-700 hover:to-orange-700 transition duration-200 transform hover:scale-105">
                Go Home
            </a>
            <a href="javascript:history.back()" class="block w-full bg-white bg-opacity-10 backdrop-blur-sm text-white py-3 px-6 rounded-lg font-semibold hover:bg-opacity-20 transition duration-200">
                Go Back
            </a>
        </div>

        <div class="mt-12">
            <p class="text-orange-300 text-sm">
                &copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars(get_setting('site_title', 'Media For Life')); ?>. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>
