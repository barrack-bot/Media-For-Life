<?php
include_once '../config.php';

// Get sidebar logo setting
$sidebar_logo = get_setting('sidebar_logo', '');

$current_page = basename($_SERVER['PHP_SELF']);
$menu_items = [
    'dashboard' => ['label' => 'Dashboard', 'icon' => 'M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2 2z'],
    'activities' => ['label' => 'Activities', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
    'manage_podcasts' => ['label' => 'Podcasts', 'icon' => 'M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z'],
    'manage_videos' => ['label' => 'Videos', 'icon' => 'M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z'],
    'manage_posts' => ['label' => 'Blog Posts', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
    'manage_subscribers' => ['label' => 'Subscribers', 'icon' => 'M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
    'send_newsletter' => ['label' => 'Send Newsletter', 'icon' => 'M12 19l9 2-9-18-9 18 9-2zm0 0v-8'],
    'manage_users' => ['label' => 'Users', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z'],
    'manage_comments' => ['label' => 'Comments', 'icon' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z'],
    'manage_contact' => ['label' => 'Contact', 'icon' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z'],
    'categories' => ['label' => 'Categories', 'icon' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z']
];
?>

<!-- Sidebar -->
<div class="fixed inset-y-0 left-0 z-30 w-64 bg-gray-900 transform -translate-x-full transition-transform duration-300 ease-in-out lg:translate-x-0 flex flex-col" id="sidebar">
    <!-- Professional Logo Section -->
    <div class="flex items-center justify-center h-20 bg-gradient-to-r from-gray-800 via-gray-800 to-gray-900 border-b border-gray-700/50 shadow-lg">
        <div class="flex items-center space-x-3 px-4">
            <!-- Logo Container -->
            <div class="relative">
                <?php if (!empty($sidebar_logo)): ?>
                    <!-- Uploaded Logo -->
                    <div class="w-12 h-12 bg-white/10 backdrop-blur-sm rounded-xl flex items-center justify-center ring-2 ring-white/20 shadow-xl">
                        <img src="../<?php echo htmlspecialchars($sidebar_logo); ?>" alt="Media For Life Logo" class="w-10 h-10 object-contain rounded-lg">
                    </div>
                <?php else: ?>
                    <!-- Default Professional Logo -->
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 via-purple-600 to-indigo-700 rounded-xl flex items-center justify-center ring-2 ring-white/20 shadow-xl relative overflow-hidden">
                        <!-- Background Pattern -->
                        <div class="absolute inset-0 bg-gradient-to-br from-white/20 to-transparent rounded-xl"></div>
                        <!-- Icon -->
                        <svg class="w-7 h-7 text-white relative z-10" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.94-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/>
                        </svg>
                        <!-- Shine Effect -->
                        <div class="absolute top-0 left-0 w-6 h-6 bg-white/30 rounded-full -translate-x-2 -translate-y-2 blur-sm"></div>
                    </div>
                <?php endif; ?>

                <!-- Status Indicator -->
                <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-400 border-2 border-gray-800 rounded-full shadow-lg">
                    <div class="w-full h-full bg-green-400 rounded-full animate-pulse"></div>
                </div>
            </div>

            <!-- Brand Text -->
            <div class="flex flex-col">
                <span class="text-white font-bold text-xl tracking-tight leading-none">Media For Life</span>
                <span class="text-gray-400 text-xs font-medium tracking-wide uppercase">Admin Panel</span>
            </div>
        </div>

        <!-- Decorative Element -->
        <div class="absolute bottom-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-blue-500/50 to-transparent"></div>
    </div>

    <!-- Professional Navigation -->
    <nav class="mt-8 flex-1 overflow-y-auto px-4" id="sidebar-nav">
        <div class="space-y-1">
            <?php foreach ($menu_items as $page => $item): ?>
                <a href="<?php echo $page; ?>" class="sidebar-menu-link group flex items-center px-4 py-3.5 text-sm font-medium rounded-xl transition-all duration-300 ease-in-out <?php echo $current_page === $page ? 'bg-gradient-to-r from-blue-600 to-purple-600 text-white shadow-lg shadow-blue-500/25 border border-blue-500/30' : 'text-gray-300 hover:bg-gray-700/50 hover:text-white hover:shadow-md hover:shadow-gray-900/20 border border-transparent hover:border-gray-600/30'; ?>">
                    <!-- Icon Container -->
                    <div class="flex items-center justify-center w-8 h-8 rounded-lg mr-3 transition-all duration-300 <?php echo $current_page === $page ? 'bg-white/20' : 'bg-gray-700/50 group-hover:bg-gray-600/70'; ?>">
                        <svg class="w-4 h-4 flex-shrink-0 transition-transform duration-300 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?php echo $item['icon']; ?>"></path>
                        </svg>
                    </div>

                    <!-- Label -->
                    <span class="font-medium tracking-wide"><?php echo $item['label']; ?></span>

                    <!-- Active Indicator -->
                    <?php if ($current_page === $page): ?>
                        <div class="ml-auto w-2 h-2 bg-white rounded-full animate-pulse"></div>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Navigation Divider -->
        <div class="mt-8 mb-4 px-4">
            <div class="h-px bg-gradient-to-r from-transparent via-gray-600 to-transparent"></div>
        </div>
    </nav>

    <!-- Professional Footer Section -->
    <div class="flex-shrink-0 p-2 border-t border-gray-700/50 bg-gray-800/50">
        <a href="logout" class="group flex items-center px-3 py-2 text-sm font-medium text-gray-300 rounded-xl hover:bg-gradient-to-r hover:from-red-600 hover:to-red-700 hover:text-white transition-all duration-300 ease-in-out border border-transparent hover:border-red-500/30 hover:shadow-lg hover:shadow-red-500/25">
            <!-- Icon Container -->
            <div class="flex items-center justify-center w-8 h-8 rounded-lg mr-3 transition-all duration-300 bg-gray-700/50 group-hover:bg-red-500/20">
                <svg class="w-4 h-4 flex-shrink-0 transition-transform duration-300 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                </svg>
            </div>

            <!-- Label -->
            <span class="font-medium tracking-wide">Logout</span>

            <!-- Arrow Indicator -->
            <svg class="w-4 h-4 ml-auto transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
        </a>

    </div>
</div>

<!-- Mobile sidebar overlay -->
<div class="fixed inset-0 z-20 bg-black bg-opacity-50 lg:hidden hidden" id="sidebar-overlay" onclick="toggleSidebar()"></div>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');

    if (sidebar.classList.contains('-translate-x-full')) {
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.remove('hidden');
    } else {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
    }
}

// Sidebar scroll position management
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const sidebarNav = document.getElementById('sidebar-nav');

    // Initialize sidebar state for mobile
    if (window.innerWidth < 1024) { // lg breakpoint
        sidebar.classList.add('-translate-x-full');
    }

    // Restore scroll position
    const savedScrollPosition = localStorage.getItem('sidebarScrollPosition');
    if (savedScrollPosition && sidebarNav) {
        sidebarNav.scrollTop = parseInt(savedScrollPosition, 10);
    }

    // Save scroll position when clicking menu links
    const menuLinks = document.querySelectorAll('.sidebar-menu-link');
    menuLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (sidebarNav) {
                localStorage.setItem('sidebarScrollPosition', sidebarNav.scrollTop);
            }
        });
    });
});
</script>