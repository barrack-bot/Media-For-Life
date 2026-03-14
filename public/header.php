<!DOCTYPE html>
<html lang="en"<?php echo isset($page_prefix) ? ' prefix="' . $page_prefix . '"' : ''; ?>>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' . get_setting('site_title', 'Media For Life') : get_setting('site_title', 'Media For Life'); ?></title>

    <!-- Dynamic Meta Tags -->
    <?php if (isset($page_meta_tags)): ?>
        <?php echo $page_meta_tags; ?>
    <?php endif; ?>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0 flex items-center">
                        <div class="flex items-center space-x-2">
                            <?php if (get_setting('header_logo')): ?>
                                <img src="../<?php echo htmlspecialchars(get_setting('header_logo')); ?>" alt="Logo" class="w-12 h-12 object-contain">
                            <?php else: ?>
                                <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-purple-600 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M18 3a1 1 0 00-1.196-.98l-10 2A1 1 0 006 5v9.114A4.369 4.369 0 005 14c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2V7.82l8-1.6v5.894A4.37 4.37 0 0015 14c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2V3z"></path>
                                    </svg>
                                </div>
                            <?php endif; ?>
                            <span class="text-xl font-bold text-gray-900"><?php echo htmlspecialchars(get_setting('site_title', 'Media For Life')); ?></span>
                        </div>
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-8">
                    <?php
                    $current_page = basename($_SERVER['PHP_SELF']);
                    // Handle home page detection - index.php is the home page
                    $is_home = ($current_page === 'index.php');

                    $nav_items = [
                        'index.php' => 'Home',
                        'podcasts' => 'Podcasts',
                        'videos' => 'Videos',
                        'blog' => 'Blog',
                        'contact' => 'Contact'
                    ];
                    foreach ($nav_items as $page => $label) {
                        $is_active = false;
                        if ($page === 'index.php') {
                            $is_active = $is_home;
                        } else {
                            $is_active = ($current_page === $page . '.php');
                        }

                        $active_class = $is_active ? 'bg-blue-100 text-blue-700' : 'text-gray-700 hover:text-blue-600';
                        $href = ($page === 'index.php') ? '/' : $page;
                        echo '<a href="' . $href . '" class="' . $active_class . ' px-3 py-2 rounded-md text-sm font-medium transition duration-200">' . $label . '</a>';
                    }
                    ?>

                    <!-- User Authentication -->
                    <div class="flex items-center space-x-4">
                        <?php if (isset($_SESSION['public_user_id'])): ?>
                            <!-- User Menu -->
                            <div class="relative group">
                                <button class="flex items-center space-x-2 px-3 py-1.5 rounded-lg bg-gray-50 hover:bg-gray-100 transition-all duration-200">
                                    <div class="w-6 h-6 bg-blue-500 rounded-full flex items-center justify-center text-white text-xs font-medium">
                                        <?php echo strtoupper(substr($_SESSION['public_full_name'], 0, 1)); ?>
                                    </div>
                                    <span class="text-sm text-gray-700"><?php echo htmlspecialchars($_SESSION['public_full_name']); ?></span>
                                    <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </button>
                                <!-- Dropdown Menu -->
                                <div class="absolute right-0 mt-1 w-40 bg-white rounded-lg shadow-md border border-gray-200 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                                    <div class="py-1">
                                        <a href="profile" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Profile</a>
                                        <a href="../admin/logout" class="block px-3 py-2 text-sm text-red-600 hover:bg-red-50">Logout</a>
                                    </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <!-- Login/Register Buttons -->
                            <div class="flex items-center space-x-3">
                                <a href="../admin/login?redirect=<?php echo urlencode($_SERVER['REQUEST_URI']); ?>" class="text-sm text-gray-600 hover:text-gray-900 transition-colors duration-200">Login</a>
                                <span class="text-gray-300">|</span>
                                <a href="../admin/login?mode=register&redirect=<?php echo urlencode($_SERVER['REQUEST_URI']); ?>" class="text-sm text-blue-600 hover:text-blue-700 font-medium transition-colors duration-200">Register</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button type="button" class="bg-white inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-blue-500" aria-expanded="false" onclick="toggleMobileMenu()">
                        <span class="sr-only">Open main menu</span>
                        <svg class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <!-- Mobile menu -->
        <div class="md:hidden hidden" id="mobile-menu">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3 bg-white border-t">
                <?php
                foreach ($nav_items as $page => $label) {
                    $is_active = false;
                    if ($page === 'index.php') {
                        $is_active = $is_home;
                    } else {
                        $is_active = ($current_page === $page . '.php');
                    }

                    $active_class = $is_active ? 'bg-blue-100 text-blue-700' : 'text-gray-700 hover:text-blue-600';
                    $href = ($page === 'index.php') ? '/' : $page;
                    echo '<a href="' . $href . '" class="' . $active_class . ' block px-3 py-2 rounded-md text-base font-medium">' . $label . '</a>';
                }
                ?>
                <!-- Mobile User Authentication -->
                <div class="border-t border-gray-200 pt-4 mt-4">
                    <?php if (isset($_SESSION['public_user_id'])): ?>
                        <div class="px-3 py-2 text-sm text-gray-700">Welcome, <?php echo htmlspecialchars($_SESSION['public_full_name']); ?>!</div>
                        <a href="profile" class="text-gray-700 hover:text-blue-600 block px-3 py-2 rounded-md text-base font-medium">Profile</a>
                        <a href="../admin/logout" class="bg-red-600 hover:bg-red-700 text-white block px-3 py-2 rounded-md text-base font-medium">Logout</a>
                    <?php else: ?>
                        <a href="../admin/login?redirect=<?php echo urlencode($_SERVER['REQUEST_URI']); ?>" class="text-gray-700 hover:text-blue-600 block px-3 py-2 rounded-md text-base font-medium">Login</a>
                        <a href="../admin/login?mode=register&redirect=<?php echo urlencode($_SERVER['REQUEST_URI']); ?>" class="bg-blue-600 hover:bg-blue-700 text-white block px-3 py-2 rounded-md text-base font-medium">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Message Display -->
    <?php if (isset($_GET['message'])): ?>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <?php if ($_GET['message'] == 'subscribed'): ?>
                <div class="bg-green-50 border border-green-200 rounded-md p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-green-800">Successfully subscribed!</h3>
                            <p class="mt-2 text-sm text-green-700">Thank you for subscribing to our newsletter. Stay tuned for inspiring content!</p>
                        </div>
                    </div>
                </div>
            <?php elseif ($_GET['message'] == 'already_subscribed'): ?>
                <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-yellow-800">Already subscribed</h3>
                            <p class="mt-2 text-sm text-yellow-700">This email is already subscribed to our newsletter.</p>
                        </div>
                    </div>
                </div>
            <?php elseif ($_GET['message'] == 'error'): ?>
                <div class="bg-red-50 border border-red-200 rounded-md p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800">Subscription failed</h3>
                            <p class="mt-2 text-sm text-red-700">There was an error processing your subscription. Please try again.</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        }
    </script>