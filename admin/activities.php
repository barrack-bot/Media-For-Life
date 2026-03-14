<?php 
// Start output buffering FIRST to prevent headers already sent errors
ob_start();

include '../config.php'; 
include '../includes/activities.php';

// Check authentication BEFORE any output
if (!isset($_SESSION['user_id'])) {
    // Clear buffer before redirect
    ob_end_clean();
    redirect('login.php');
    exit;
}

// Get activities data
$all_activities = getAllActivities($conn, 1000);

// Include the header component file that defines functions
// This MUST happen before any HTML output
include 'admin_header.php'; // Contains function definitions only
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Activities - Media For Life Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <!-- Sidebar must be inside body, typically in a flex container -->
    <div class="flex min-h-screen">
        <?php include 'sidebar.php'; ?>
        
        <!-- Main content wrapper with proper flex layout -->
        <div class="flex-1 lg:ml-64 relative w-full min-w-0">
            <?php 
            // Now render the header and content using the functions defined above
            renderAdminHeader('All Activities'); 
            renderAdminBodyStart(); 
            ?>
            
            <!-- Header Card -->
            <div class="bg-gradient-to-r from-indigo-600 to-blue-600 rounded-xl shadow-lg p-6 mb-8 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold mb-2">📋 All Activities</h1>
                        <p class="text-indigo-100">Complete log of all system activities and notifications</p>
                    </div>
                    <div class="hidden md:block">
                        <svg class="w-16 h-16 text-white opacity-20" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Activities Section -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b">
                    <div class="flex justify-between items-center">
                        <h2 class="text-xl font-semibold text-gray-800 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Activity Log
                        </h2>
                        <div class="text-sm text-gray-600">
                            Total: <?php echo count($all_activities); ?> activities
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <?php if (count($all_activities) > 0): ?>
                        <div class="space-y-4">
                            <?php foreach ($all_activities as $activity): ?>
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
                        <div class="text-center py-12">
                            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No activities found</h3>
                            <p class="text-gray-500">Activities will appear here as they occur in the system.</p>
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
// Flush output buffer at the end
ob_end_flush();
?>