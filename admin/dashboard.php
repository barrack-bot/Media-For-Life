<?php 
ob_start();
include '../config.php'; 
include '../includes/activities.php';

if (!isset($_SESSION['user_id'])) {
    ob_end_clean();
    redirect('login.php');
    exit;
}

// Get stats
$podcast_count = $conn->query("SELECT COUNT(*) as count FROM podcasts")->fetch_assoc()['count'];
$video_count = $conn->query("SELECT COUNT(*) as count FROM videos")->fetch_assoc()['count'];
$post_count = $conn->query("SELECT COUNT(*) as count FROM posts")->fetch_assoc()['count'];
$total_views = $conn->query("SELECT (SELECT SUM(views) FROM podcasts) + (SELECT SUM(views) FROM videos) + (SELECT SUM(views) FROM posts) as total")->fetch_assoc()['total'];

// Get recent activities (all system activities for admins)
$recent_activities = getAllActivities($conn, 10);

// Get total activities count
$total_activities = $conn->query("SELECT COUNT(*) as count FROM activities")->fetch_assoc()['count'];

// CRITICAL: Include admin_header.php BEFORE any output
include 'admin_header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Media For Life Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    
    <!-- CRITICAL: Flex container for the entire layout -->
    <div class="flex min-h-screen">
        
        <!-- Sidebar -->
        <?php include 'sidebar.php'; ?>
        
        <!-- 
          CRITICAL FIX: Content wrapper with left margin on large screens
          - flex-1: takes remaining width
          - lg:ml-64: adds 256px left margin on large screens
          - relative: creates positioning context
          - w-full min-w-0: prevents flex item overflow
        -->
        <div class="flex-1 lg:ml-64 relative w-full min-w-0">
            
            <!-- Header -->
            <?php renderAdminHeader('Dashboard'); ?>
            
            <!-- Main content -->
            <?php renderAdminBodyStart('from-indigo-50 to-blue-50'); ?>
            
                <!-- Welcome Header -->
                <div class="bg-gradient-to-r from-indigo-600 to-blue-600 rounded-xl shadow-lg p-4 md:p-6 mb-6 text-white">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                        <div class="mb-4 sm:mb-0">
                            <h1 class="text-xl sm:text-2xl md:text-3xl font-bold mb-1 sm:mb-2">🏠 Welcome to Dashboard</h1>
                            <p class="text-indigo-100 text-sm">Overview of your Media For Life content and analytics</p>
                        </div>
                        <div class="hidden md:block">
                            <svg class="w-12 h-12 md:w-16 md:h-16 text-white opacity-20" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Statistics Overview -->
                <div class="mb-6 md:mb-8">
                    <h2 class="text-lg sm:text-xl md:text-2xl font-bold text-gray-800 mb-4 md:mb-6 flex items-center">
                        <svg class="w-5 h-5 md:w-6 md:h-6 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        Content Overview
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
                        <!-- Podcasts Card -->
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition duration-300 transform hover:-translate-y-1">
                            <div class="bg-gradient-to-r from-blue-50 to-blue-100 p-4 md:p-6">
                                <div class="flex items-center justify-between">
                                    <div class="min-w-0 flex-1">
                                        <p class="text-xs md:text-sm font-semibold text-blue-600 uppercase tracking-wide">Podcasts</p>
                                        <p class="text-2xl md:text-3xl font-bold text-blue-900 mt-1 md:mt-2"><?php echo $podcast_count; ?></p>
                                    </div>
                                    <div class="bg-blue-100 rounded-lg p-2 md:p-3 flex-shrink-0">
                                        <svg class="w-6 h-6 md:w-8 md:h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                            <div class="px-4 md:px-6 py-3 md:py-4 bg-gradient-to-r from-blue-500 to-blue-600">
                                <div class="flex items-center text-white">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                                    </svg>
                                    <span class="text-sm font-medium">Audio Content</span>
                                </div>
                            </div>
                        </div>

                        <!-- Videos Card -->
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition duration-300 transform hover:-translate-y-1">
                            <div class="bg-gradient-to-r from-green-50 to-green-100 p-4 md:p-6">
                                <div class="flex items-center justify-between">
                                    <div class="min-w-0 flex-1">
                                        <p class="text-xs md:text-sm font-semibold text-green-600 uppercase tracking-wide">Videos</p>
                                        <p class="text-2xl md:text-3xl font-bold text-green-900 mt-1 md:mt-2"><?php echo $video_count; ?></p>
                                    </div>
                                    <div class="bg-green-100 rounded-lg p-2 md:p-3 flex-shrink-0">
                                        <svg class="w-6 h-6 md:w-8 md:h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                            <div class="px-4 md:px-6 py-3 md:py-4 bg-gradient-to-r from-green-500 to-green-600">
                                <div class="flex items-center text-white">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                                    </svg>
                                    <span class="text-sm font-medium">Video Content</span>
                                </div>
                            </div>
                        </div>

                        <!-- Blog Posts Card -->
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition duration-300 transform hover:-translate-y-1">
                            <div class="bg-gradient-to-r from-purple-50 to-purple-100 p-4 md:p-6">
                                <div class="flex items-center justify-between">
                                    <div class="min-w-0 flex-1">
                                        <p class="text-xs md:text-sm font-semibold text-purple-600 uppercase tracking-wide">Blog Posts</p>
                                        <p class="text-2xl md:text-3xl font-bold text-purple-900 mt-1 md:mt-2"><?php echo $post_count; ?></p>
                                    </div>
                                    <div class="bg-purple-100 rounded-lg p-2 md:p-3 flex-shrink-0">
                                        <svg class="w-6 h-6 md:w-8 md:h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                            <div class="px-4 md:px-6 py-3 md:py-4 bg-gradient-to-r from-purple-500 to-purple-600">
                                <div class="flex items-center text-white">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                                    </svg>
                                    <span class="text-sm font-medium">Written Content</span>
                                </div>
                            </div>
                        </div>

                        <!-- Total Views Card -->
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition duration-300 transform hover:-translate-y-1">
                            <div class="bg-gradient-to-r from-red-50 to-red-100 p-4 md:p-6">
                                <div class="flex items-center justify-between">
                                    <div class="min-w-0 flex-1">
                                        <p class="text-xs md:text-sm font-semibold text-red-600 uppercase tracking-wide">Total Views</p>
                                        <p class="text-2xl md:text-3xl font-bold text-red-900 mt-1 md:mt-2"><?php echo number_format($total_views); ?></p>
                                    </div>
                                    <div class="bg-red-100 rounded-lg p-2 md:p-3 flex-shrink-0">
                                        <svg class="w-6 h-6 md:w-8 md:h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                            <div class="px-4 md:px-6 py-3 md:py-4 bg-gradient-to-r from-red-500 to-red-600">
                                <div class="flex items-center text-white">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                                    </svg>
                                    <span class="text-sm font-medium">Engagement</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="mb-6 md:mb-8">
                    <h2 class="text-lg sm:text-xl md:text-2xl font-bold text-gray-800 mb-4 md:mb-6 flex items-center">
                        <svg class="w-5 h-5 md:w-6 md:h-6 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        Quick Actions
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
                        <a href="manage_podcasts.php" class="group bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition duration-300 transform hover:-translate-y-2 border border-gray-100">
                            <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-4 md:p-6 text-white">
                                <div class="flex items-center justify-between">
                                    <svg class="w-10 h-10 md:w-12 md:h-12 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/>
                                    </svg>
                                    <svg class="w-5 h-5 md:w-6 md:h-6 group-hover:translate-x-1 transition duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="p-4 md:p-6">
                                <h3 class="text-base md:text-lg font-bold text-gray-900 mb-1 md:mb-2">Manage Podcasts</h3>
                                <p class="text-gray-600 text-sm leading-relaxed">Add, edit, and organize your podcast episodes</p>
                                <div class="mt-3 md:mt-4 flex items-center text-blue-600 font-medium">
                                    <span class="text-sm">Get Started</span>
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </div>
                            </div>
                        </a>

                        <a href="manage_videos.php" class="group bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition duration-300 transform hover:-translate-y-2 border border-gray-100">
                            <div class="bg-gradient-to-r from-green-500 to-green-600 p-4 md:p-6 text-white">
                                <div class="flex items-center justify-between">
                                    <svg class="w-10 h-10 md:w-12 md:h-12 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                    </svg>
                                    <svg class="w-5 h-5 md:w-6 md:h-6 group-hover:translate-x-1 transition duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="p-4 md:p-6">
                                <h3 class="text-base md:text-lg font-bold text-gray-900 mb-1 md:mb-2">Manage Videos</h3>
                                <p class="text-gray-600 text-sm leading-relaxed">Upload and manage your video content</p>
                                <div class="mt-3 md:mt-4 flex items-center text-green-600 font-medium">
                                    <span class="text-sm">Get Started</span>
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </div>
                            </div>
                        </a>

                        <a href="manage_posts.php" class="group bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition duration-300 transform hover:-translate-y-2 border border-gray-100">
                            <div class="bg-gradient-to-r from-purple-500 to-purple-600 p-4 md:p-6 text-white">
                                <div class="flex items-center justify-between">
                                    <svg class="w-10 h-10 md:w-12 md:h-12 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <svg class="w-5 h-5 md:w-6 md:h-6 group-hover:translate-x-1 transition duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="p-4 md:p-6">
                                <h3 class="text-base md:text-lg font-bold text-gray-900 mb-1 md:mb-2">Manage Posts</h3>
                                <p class="text-gray-600 text-sm leading-relaxed">Create and edit your blog articles</p>
                                <div class="mt-3 md:mt-4 flex items-center text-purple-600 font-medium">
                                    <span class="text-sm">Get Started</span>
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </div>
                            </div>
                        </a>

                        <a href="categories.php" class="group bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition duration-300 transform hover:-translate-y-2 border border-gray-100">
                            <div class="bg-gradient-to-r from-yellow-500 to-orange-500 p-4 md:p-6 text-white">
                                <div class="flex items-center justify-between">
                                    <svg class="w-10 h-10 md:w-12 md:h-12 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                    </svg>
                                    <svg class="w-5 h-5 md:w-6 md:h-6 group-hover:translate-x-1 transition duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="p-4 md:p-6">
                                <h3 class="text-base md:text-lg font-bold text-gray-900 mb-1 md:mb-2">Categories</h3>
                                <p class="text-gray-600 text-sm leading-relaxed">Organize your content with categories</p>
                                <div class="mt-3 md:mt-4 flex items-center text-yellow-600 font-medium">
                                    <span class="text-sm">Get Started</span>
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Recent Activities -->
                <div>
                    <h2 class="text-lg sm:text-xl md:text-2xl font-bold text-gray-800 mb-4 md:mb-6 flex items-center">
                        <svg class="w-5 h-5 md:w-6 md:h-6 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Recent Activities
                    </h2>
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                        <div class="p-4 md:p-6">
                            <?php if (count($recent_activities) > 0): ?>
                                <div class="space-y-3 md:space-y-4">
                                    <?php foreach ($recent_activities as $activity): ?>
                                        <div class="flex items-start space-x-4 p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition duration-200">
                                            <div class="flex-shrink-0">
                                                <?php
                                                $icon_class = 'text-gray-400';
                                                $bg_class = 'bg-gray-100';
                                                switch ($activity['type']) {
                                                    case 'comment':
                                                        $icon_class = 'text-blue-500';
                                                        $bg_class = 'bg-blue-100';
                                                        $icon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>';
                                                        break;
                                                    case 'subscriber':
                                                        $icon_class = 'text-green-500';
                                                        $bg_class = 'bg-green-100';
                                                        $icon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>';
                                                        break;
                                                    case 'contact':
                                                        $icon_class = 'text-purple-500';
                                                        $bg_class = 'bg-purple-100';
                                                        $icon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>';
                                                        break;
                                                    case 'post_like':
                                                        $icon_class = 'text-red-500';
                                                        $bg_class = 'bg-red-100';
                                                        $icon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>';
                                                        break;
                                                    default:
                                                        $icon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>';
                                                }
                                                ?>
                                                <div class="w-10 h-10 <?php echo $bg_class; ?> rounded-full flex items-center justify-center">
                                                    <svg class="w-5 h-5 <?php echo $icon_class; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <?php echo $icon; ?>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($activity['title']); ?></p>
                                                <?php if ($activity['description']): ?>
                                                    <p class="text-sm text-gray-600 mt-1"><?php echo htmlspecialchars($activity['description']); ?></p>
                                                <?php endif; ?>
                                                <p class="text-xs text-gray-500 mt-1">
                                                    <?php echo htmlspecialchars($activity['user_name']); ?> • <?php echo date('M j, Y g:i A', strtotime($activity['created_at'])); ?>
                                                </p>
                                            </div>
                                            <?php if (!$activity['is_read']): ?>
                                                <div class="flex-shrink-0 sm:ml-2 mt-2 sm:mt-0">
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                        New
                                                    </span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-8 md:py-12">
                                    <svg class="w-12 h-12 md:w-16 md:h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <h3 class="text-base md:text-lg font-medium text-gray-900 mb-2">No recent activities</h3>
                                    <p class="text-gray-500 text-sm">Activities from user interactions will appear here.</p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php if ($total_activities > 10): ?>
                            <div class="mt-6 text-center pb-6">
                                <a href="activities.php" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition duration-200">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    View All Activities (<?php echo $total_activities; ?>)
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
            <?php renderAdminBodyEnd(); ?>
        </div>
    </div>
</body>
</html>
<?php 
// CRITICAL: Flush output buffer at the end
ob_end_flush();
?>