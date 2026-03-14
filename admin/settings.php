<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include config which also starts the session
require_once '../config.php';
require_once '../includes/activities.php';

// Check if admin is logged in
if (!isset($_SESSION['admin']) || !isset($_SESSION['user_id'])) {
    header('Location: login');
    exit();
}

// Check if user is admin
$user_role = 'user'; // Default to non-admin
$stmt = $conn->prepare("SELECT role FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $user_role = $row['role'];
}

if ($user_role !== 'admin') {
    header('Location: dashboard');
    exit();
}

// Default settings
$default_settings = [
    'site_title' => 'Media For Life',
    'site_description' => 'Spreading the word of God through digital media',
    'header_logo' => '',
    'sidebar_logo' => '',
    'footer_name' => 'Media For Life',
    'footer_description' => 'Spreading the word of God through digital media. Join our community for inspiring podcasts, videos, and articles that uplift and transform lives.',
    'footer_logo' => '',
    'contact_address' => '123 Faith Street, Nairobi, Kenya',
    'contact_phone' => '+254 123 456 789',
    'contact_email' => 'mediaforlife695@gmail.com',
    'social_facebook' => '',
    'social_twitter' => '',
    'social_instagram' => '',
    'hero_carousel_images' => 'background1.jpg,1764916427_background1.jpg,1764943226_background1.jpg',
    'hero_video_url' => '../uploads/videos/sharon check 1.mp4',
    'hero_video_title' => 'Featured Video',
    'hero_video_description' => 'Watch our latest inspiring video content',
    'hero_video_poster' => 'background1.jpg',
    'maintenance_mode' => '0'
];

// Get current settings from database
$settings = $default_settings;
$settings_result = $conn->query("SELECT setting_key, setting_value FROM settings");
if ($settings_result) {
    while ($row = $settings_result->fetch_assoc()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
}

// Initialize message variable
$message = '';

// Handle maintenance actions
$message = '';
$message_type = '';

// Handle backup request
if (isset($_GET['action']) && $_GET['action'] == 'backup') {
    $db_name = $db; // From config.php

    $backup_content = backup_database($conn, $db_name);
    $filename = "media_for_life_backup_" . date('Y-m-d_H-i-s') . ".sql";
    $file_size = strlen($backup_content);

    // Record backup in database
    $stmt = $conn->prepare("INSERT INTO backups (filename, file_size, created_by) VALUES (?, ?, ?)");
    $stmt->bind_param("sii", $filename, $file_size, $_SESSION['user_id']);
    $stmt->execute();
    $stmt->close();

    // Log backup activity
    if (function_exists('logBackupCreated')) {
        logBackupCreated($conn, $_SESSION['user_id'], $filename, $file_size, $_SESSION['username'] ?? 'system');
    }

    // Set headers for download
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Content-Length: ' . $file_size);
    header('Cache-Control: no-cache, no-store, must-revalidate');
    header('Pragma: no-cache');
    header('Expires: 0');

    echo $backup_content;
    exit;
}

// Handle optimize tables request
if (isset($_GET['action']) && $_GET['action'] == 'optimize') {
    $tables = array();
    $result = $conn->query("SHOW TABLES");

    while ($row = $result->fetch_row()) {
        $tables[] = $row[0];
    }

    $optimized = 0;
    foreach ($tables as $table) {
        if ($conn->query("OPTIMIZE TABLE $table")) {
            $optimized++;
        }
    }

    $message = "Optimized $optimized tables successfully!";
    $message_type = "success";
}

// Handle clear cache request
if (isset($_GET['action']) && $_GET['action'] == 'clear_cache') {
    // Clear thumbnails and temp images
    $thumbnail_dir = '../uploads/thumbnails/';
    $image_dir = '../uploads/images/';

    $cleared_files = 0;

    // Clear thumbnails
    if (is_dir($thumbnail_dir)) {
        $files = glob($thumbnail_dir . '*');
        foreach ($files as $file) {
            if (is_file($file) && basename($file) !== 'index.php') {
                unlink($file);
                $cleared_files++;
            }
        }
    }

    // Clear temp images (files starting with temp_ or similar)
    if (is_dir($image_dir)) {
        $files = glob($image_dir . 'temp_*');
        foreach ($files as $file) {
            if (is_file($file)) {
                unlink($file);
                $cleared_files++;
            }
        }
    }

    $message = "Cache cleared successfully! Removed $cleared_files cached files.";
    $message_type = "success";
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_settings'])) {
    // Sanitize and validate inputs
    $site_title = filter_input(INPUT_POST, 'site_title', FILTER_DEFAULT) ?? '';
    $site_description = filter_input(INPUT_POST, 'site_description', FILTER_DEFAULT) ?? '';
    $contact_email = filter_input(INPUT_POST, 'contact_email', FILTER_SANITIZE_EMAIL) ?? '';
    $footer_name = filter_input(INPUT_POST, 'footer_name', FILTER_DEFAULT) ?? '';
    $footer_description = filter_input(INPUT_POST, 'footer_description', FILTER_DEFAULT) ?? '';
    $contact_address = filter_input(INPUT_POST, 'contact_address', FILTER_DEFAULT) ?? '';
    $contact_phone = filter_input(INPUT_POST, 'contact_phone', FILTER_DEFAULT) ?? '';
    $social_facebook = filter_input(INPUT_POST, 'social_facebook', FILTER_SANITIZE_URL) ?? '';
    $social_twitter = filter_input(INPUT_POST, 'social_twitter', FILTER_SANITIZE_URL) ?? '';
    $social_instagram = filter_input(INPUT_POST, 'social_instagram', FILTER_SANITIZE_URL) ?? '';
    $hero_carousel_images = filter_input(INPUT_POST, 'hero_carousel_images', FILTER_DEFAULT) ?? '';
    $hero_video_url = filter_input(INPUT_POST, 'hero_video_url', FILTER_SANITIZE_URL) ?? '';
    $hero_video_title = filter_input(INPUT_POST, 'hero_video_title', FILTER_DEFAULT) ?? '';
    $hero_video_description = filter_input(INPUT_POST, 'hero_video_description', FILTER_DEFAULT) ?? '';
    $maintenance_mode = isset($_POST['maintenance_mode']) ? '1' : '0';

    // Handle file uploads - preserve existing values
    $upload_errors = [];
    $header_logo = $settings['header_logo'] ?? '';
    $sidebar_logo = $settings['sidebar_logo'] ?? '';
    $footer_logo = $settings['footer_logo'] ?? '';
    $hero_carousel_images = filter_input(INPUT_POST, 'hero_carousel_images', FILTER_DEFAULT) ?? $settings['hero_carousel_images'] ?? '';
    $hero_video_url = filter_input(INPUT_POST, 'hero_video_url', FILTER_SANITIZE_URL) ?? $settings['hero_video_url'] ?? '';

    // Process header logo upload
    if (isset($_FILES['header_logo']) && $_FILES['header_logo']['error'] === UPLOAD_ERR_OK) {
        $upload = handleFileUpload('header_logo', '../uploads/images/', 'header_');
        if ($upload['success']) {
            $header_logo = 'uploads/images/' . $upload['filename'];
        } else {
            $upload_errors[] = $upload['error'];
        }
    }

    // Process sidebar logo upload
    if (isset($_FILES['sidebar_logo']) && $_FILES['sidebar_logo']['error'] === UPLOAD_ERR_OK) {
        $upload = handleFileUpload('sidebar_logo', '../uploads/images/', 'sidebar_');
        if ($upload['success']) {
            $sidebar_logo = 'uploads/images/' . $upload['filename'];
        } else {
            $upload_errors[] = 'Sidebar logo upload failed: ' . $upload['error'];
        }
    }

    // Process footer logo upload
    if (isset($_FILES['footer_logo']) && $_FILES['footer_logo']['error'] === UPLOAD_ERR_OK) {
        $upload = handleFileUpload('footer_logo', '../uploads/images/', 'footer_');
        if ($upload['success']) {
            $footer_logo = 'uploads/images/' . $upload['filename'];
        } else {
            $upload_errors[] = $upload['error'];
        }
    }

    // Process hero video poster upload
    $hero_video_poster = $settings['hero_video_poster'] ?? '';
    if (isset($_FILES['hero_video_poster']) && $_FILES['hero_video_poster']['error'] === UPLOAD_ERR_OK) {
        $upload = handleFileUpload('hero_video_poster', '../uploads/images/', 'poster_');
        if ($upload['success']) {
            $hero_video_poster = $upload['filename'];
        } else {
            $upload_errors[] = 'Hero video poster upload failed: ' . $upload['error'];
        }
    }

    // Process hero carousel images (multiple files)
    $uploaded_carousel_images = [];
    if (isset($_FILES['hero_carousel_images'])) {
        $files = $_FILES['hero_carousel_images'];
        $file_count = count($files['name']);

        for ($i = 0; $i < $file_count; $i++) {
            if ($files['error'][$i] === UPLOAD_ERR_OK) {
                // Create a temporary file array for single file processing
                $temp_file = [
                    'name' => $files['name'][$i],
                    'type' => $files['type'][$i],
                    'tmp_name' => $files['tmp_name'][$i],
                    'error' => $files['error'][$i],
                    'size' => $files['size'][$i]
                ];

                $upload = handleFileUploadFromArray($temp_file, '../uploads/images/', 'hero_carousel_');
                if ($upload['success']) {
                    $uploaded_carousel_images[] = $upload['filename'];
                } else {
                    $upload_errors[] = 'Carousel image ' . ($i + 1) . ': ' . $upload['error'];
                }
            }
        }

        // If new images were uploaded, update the carousel images list
        if (!empty($uploaded_carousel_images)) {
            // Combine existing images with new ones, or replace if user chose to replace
            if (isset($_POST['replace_carousel_images']) && $_POST['replace_carousel_images'] === '1') {
                $hero_carousel_images = implode(',', $uploaded_carousel_images);
            } else {
                $existing_images = explode(',', $hero_carousel_images);
                $all_images = array_merge($existing_images, $uploaded_carousel_images);
                $hero_carousel_images = implode(',', array_unique(array_filter($all_images)));
            }
        }
    }

    // Process hero video upload
    if (isset($_FILES['hero_video']) && $_FILES['hero_video']['error'] === UPLOAD_ERR_OK) {
        $upload = handleVideoUpload('hero_video', '../uploads/videos/', 'hero_video_');
        if ($upload['success']) {
            $hero_video_url = '../uploads/videos/' . $upload['filename'];
        } else {
            $upload_errors[] = $upload['error'];
        }
    }

    // Prepare settings array
    $updates = [
        'site_title' => $site_title,
        'site_description' => $site_description,
        'header_logo' => $header_logo,
        'sidebar_logo' => $sidebar_logo,
        'footer_name' => $footer_name,
        'footer_description' => $footer_description,
        'footer_logo' => $footer_logo,
        'contact_address' => $contact_address,
        'contact_phone' => $contact_phone,
        'contact_email' => $contact_email,
        'social_facebook' => $social_facebook,
        'social_twitter' => $social_twitter,
        'social_instagram' => $social_instagram,
        'hero_carousel_images' => $hero_carousel_images,
        'hero_video_url' => $hero_video_url,
        'hero_video_title' => $hero_video_title,
        'hero_video_description' => $hero_video_description,
        'hero_video_poster' => $hero_video_poster,
        'maintenance_mode' => $maintenance_mode
    ];

    // Update settings in database
    $success = true;
    $conn->begin_transaction();

    try {
        foreach ($updates as $key => $value) {
            $stmt = $conn->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) 
                                   ON DUPLICATE KEY UPDATE setting_value = ?");
            $stmt->bind_param("sss", $key, $value, $value);
            if (!$stmt->execute()) {
                throw new Exception("Failed to update setting: $key");
            }
        }
        
        // Log the settings change
        if (function_exists('logSettingsChanged')) {
            logSettingsChanged($conn, $_SESSION['user_id'], $_SESSION['username'] ?? 'system');
        }
        
        $conn->commit();
        $message = "Settings updated successfully!";
        if (!empty($upload_errors)) {
            $message .= " But there were some upload errors: " . implode(', ', $upload_errors);
        }
    } catch (Exception $e) {
        $conn->rollback();
        $message = "Error updating settings: " . $e->getMessage();
    }

    // Update current settings
    $settings = array_merge($settings, $updates);
}

/**
 * Backup database function
 */
function backup_database($conn, $db_name) {
    $tables = array();
    $result = $conn->query("SHOW TABLES");

    while ($row = $result->fetch_row()) {
        $tables[] = $row[0];
    }

    $backup = "-- Database backup created on " . date('Y-m-d H:i:s') . "\n";
    $backup .= "-- Media For Life Database: $db_name\n\n";
    $backup .= "SET FOREIGN_KEY_CHECKS = 0;\n\n";

    foreach ($tables as $table) {
        // Get table structure
        $result = $conn->query("SHOW CREATE TABLE $table");
        $row = $result->fetch_row();
        $backup .= "-- Table structure for table `$table`\n";
        $backup .= "DROP TABLE IF EXISTS `$table`;\n" . $row[1] . ";\n\n";

        // Get table data
        $result = $conn->query("SELECT * FROM $table");
        if ($result->num_rows > 0) {
            $backup .= "-- Dumping data for table `$table`\n";
            $backup .= "INSERT INTO `$table` VALUES\n";

            $first = true;
            while ($row = $result->fetch_row()) {
                if (!$first) $backup .= ",\n";
                $backup .= "(";
                $values = array();
                foreach ($row as $value) {
                    $values[] = $value === null ? "NULL" : "'" . $conn->real_escape_string($value) . "'";
                }
                $backup .= implode(", ", $values);
                $backup .= ")";
                $first = false;
            }
            $backup .= ";\n\n";
        } else {
            $backup .= "-- No data for table `$table`\n\n";
        }
    }

    $backup .= "SET FOREIGN_KEY_CHECKS = 1;\n";

    return $backup;
}

/**
 * Handle file uploads
 */
function handleFileUpload($field, $targetDir, $prefix = '') {
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/svg+xml' => 'svg'
    ];

    $file = $_FILES[$field];
    $fileType = mime_content_type($file['tmp_name']);

    // Validate file type
    if (!array_key_exists($fileType, $allowedTypes)) {
        return ['success' => false, 'error' => 'Invalid file type. Only JPG, PNG, GIF, and SVG are allowed.'];
    }

    // Create directory if it doesn't exist
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    // Generate unique filename
    $extension = $allowedTypes[$fileType];
    $filename = uniqid($prefix, true) . '.' . $extension;
    $targetFile = $targetDir . $filename;

    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $targetFile)) {
        return ['success' => true, 'filename' => $filename];
    } else {
        return ['success' => false, 'error' => 'Failed to move uploaded file.'];
    }
}

/**
 * Handle file upload from array (for multiple files)
 */
function handleFileUploadFromArray($file, $targetDir, $prefix = '') {
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/svg+xml' => 'svg'
    ];

    $fileType = mime_content_type($file['tmp_name']);

    // Validate file type
    if (!array_key_exists($fileType, $allowedTypes)) {
        return ['success' => false, 'error' => 'Invalid file type. Only JPG, PNG, GIF, and SVG are allowed.'];
    }

    // Create directory if it doesn't exist
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    // Generate unique filename
    $extension = $allowedTypes[$fileType];
    $filename = uniqid($prefix, true) . '.' . $extension;
    $targetFile = $targetDir . $filename;

    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $targetFile)) {
        return ['success' => true, 'filename' => $filename];
    } else {
        return ['success' => false, 'error' => 'Failed to move uploaded file.'];
    }
}

/**
 * Handle video file uploads
 */
function handleVideoUpload($field, $targetDir, $prefix = '') {
    $allowedTypes = [
        'video/mp4' => 'mp4',
        'video/avi' => 'avi',
        'video/mov' => 'mov',
        'video/wmv' => 'wmv',
        'video/flv' => 'flv',
        'video/webm' => 'webm'
    ];

    $file = $_FILES[$field];
    $fileType = mime_content_type($file['tmp_name']);

    // Validate file type
    if (!array_key_exists($fileType, $allowedTypes)) {
        return ['success' => false, 'error' => 'Invalid video file type. Only MP4, AVI, MOV, WMV, FLV, and WebM are allowed.'];
    }

    // Check file size (limit to 2GB)
    if ($file['size'] > 2 * 1024 * 1024 * 1024) {
        return ['success' => false, 'error' => 'Video file is too large. Maximum size is 2GB.'];
    }

    // Create directory if it doesn't exist
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    // Generate unique filename
    $extension = $allowedTypes[$fileType];
    $filename = uniqid($prefix, true) . '.' . $extension;
    $targetFile = $targetDir . $filename;

    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $targetFile)) {
        return ['success' => true, 'filename' => $filename];
    } else {
        return ['success' => false, 'error' => 'Failed to move uploaded video file.'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site Settings - Media For Life Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .animate-ping-slow {
            animation: ping 2s cubic-bezier(0, 0, 0.2, 1) infinite;
        }
        @keyframes ping {
            0% { transform: scale(1); opacity: 1; }
            75%, 100% { transform: scale(2); opacity: 0; }
        }
    </style>

    <script>
        function removeCarouselImage(imageName) {
            if (confirm('Are you sure you want to remove this carousel image?')) {
                const currentImagesInput = document.querySelector('input[name="hero_carousel_images"]');
                const currentImages = currentImagesInput.value.split(',').map(img => img.trim());
                const updatedImages = currentImages.filter(img => img !== imageName);

                currentImagesInput.value = updatedImages.join(',');

                // Remove the image element from DOM
                event.target.closest('.relative').remove();
            }
        }

        function removeHeroVideo() {
            if (confirm('Are you sure you want to remove the current hero video?')) {
                const videoUrlInput = document.querySelector('input[name="hero_video_url"]');
                videoUrlInput.value = '';

                // Remove the video element from DOM
                event.target.closest('.space-y-3').remove();
            }
        }
    </script>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <?php include 'sidebar.php'; ?>
        
        <!-- Main content wrapper with proper flex layout -->
        <div class="flex-1 lg:ml-64 relative w-full min-w-0">
            <?php include 'admin_header.php'; renderAdminHeader('Site Settings'); ?>
            <?php renderAdminBodyStart('from-indigo-50 to-blue-50'); ?>
            <!-- Header Card -->
            <div class="bg-gradient-to-r from-indigo-600 to-blue-600 rounded-xl shadow-lg p-6 mb-8 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold mb-2">⚙️ Site Settings</h1>
                        <p class="text-indigo-100">Manage your website's configuration and appearance</p>
                    </div>
                    <div class="hidden md:block">
                        <svg class="w-16 h-16 text-white opacity-20" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </div>
            </div>

            <?php if (!empty($message)): ?>
                <div class="mb-6 p-4 rounded-lg <?php echo ($message_type === 'success' || strpos($message, 'successfully') !== false) ? 'bg-green-100 text-green-800 border border-green-200' : 'bg-red-100 text-red-800 border border-red-200'; ?> flex items-center">
                    <?php if ($message_type === 'success' || strpos($message, 'successfully') !== false): ?>
                        <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    <?php else: ?>
                        <svg class="w-5 h-5 mr-2 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    <?php endif; ?>
                    <span><?php echo htmlspecialchars($message); ?></span>
                </div>
            <?php endif; ?>

            <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-8">
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b">
                    <div class="flex justify-between items-center">
                        <h2 class="text-xl font-semibold text-gray-800 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c.379 1.561 2.6 1.561 2.978 0a1.724 1.724 0 001.066-2.573c1.372.836 2.942-.734 2.37-2.37a1.724 1.724 0 001.065-2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            General Settings
                        </h2>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                            <?php echo count($settings); ?> settings
                        </span>
                    </div>
                </div>
                
                <form method="POST" enctype="multipart/form-data" class="p-8 space-y-8">
                    <!-- Site Information -->
                    <div class="space-y-8">
                        <div class="bg-gray-50 rounded-lg p-6">
                            <h3 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Site Information
                            </h3>

                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                                <!-- Site Title -->
                                <div class="space-y-2">
                                    <label for="site_title" class="block text-sm font-semibold text-gray-700">Site Title</label>
                                    <input type="text" name="site_title" id="site_title" value="<?php echo htmlspecialchars($settings['site_title']); ?>"
                                           class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 text-gray-900 placeholder-gray-500 bg-white">
                                    <p class="text-xs text-gray-500">The main title displayed on your website</p>
                                </div>

                                <!-- Site Description -->
                                <div class="space-y-2">
                                    <label for="site_description" class="block text-sm font-semibold text-gray-700">Site Description</label>
                                    <input type="text" name="site_description" id="site_description" value="<?php echo htmlspecialchars($settings['site_description']); ?>"
                                           class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 text-gray-900 placeholder-gray-500 bg-white">
                                    <p class="text-xs text-gray-500">Brief description of your website's purpose</p>
                                </div>

                                <!-- Header Logo -->
                                <div class="space-y-3">
                                    <label for="header_logo" class="block text-sm font-semibold text-gray-700">Header Logo</label>
                                    <?php if (!empty($settings['header_logo'])): ?>
                                        <div class="inline-block p-3 bg-white border border-gray-200 rounded-lg">
                                            <img src="../<?php echo htmlspecialchars($settings['header_logo']); ?>" alt="Current Header Logo" class="h-16 object-contain">
                                        </div>
                                    <?php endif; ?>
                                    <div class="space-y-2">
                                        <input type="file" name="header_logo" id="header_logo"
                                               class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 file:cursor-pointer">
                                        <p class="text-xs text-gray-500">Recommended size: 200x50 pixels. Supported formats: JPG, PNG, GIF, SVG</p>
                                    </div>
                                </div>

                                <!-- Sidebar Logo -->
                                <div class="space-y-3">
                                    <label for="sidebar_logo" class="block text-sm font-semibold text-gray-700">Sidebar Logo</label>
                                    <?php if (!empty($settings['sidebar_logo'])): ?>
                                        <div class="inline-block p-3 bg-white border border-gray-200 rounded-lg">
                                            <img src="../<?php echo htmlspecialchars($settings['sidebar_logo']); ?>" alt="Current Sidebar Logo" class="h-16 object-contain">
                                        </div>
                                    <?php endif; ?>
                                    <div class="space-y-2">
                                        <input type="file" name="sidebar_logo" id="sidebar_logo"
                                               class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 file:cursor-pointer">
                                        <p class="text-xs text-gray-500">Recommended size: 32x32 pixels. Supported formats: JPG, PNG, GIF, SVG</p>
                                    </div>
                                </div>

                                <!-- Footer Logo -->
                                <div class="space-y-3">
                                    <label for="footer_logo" class="block text-sm font-semibold text-gray-700">Footer Logo</label>
                                    <?php if (!empty($settings['footer_logo'])): ?>
                                        <div class="inline-block p-3 bg-white border border-gray-200 rounded-lg">
                                            <img src="../<?php echo htmlspecialchars($settings['footer_logo']); ?>" alt="Current Footer Logo" class="h-16 object-contain">
                                        </div>
                                    <?php endif; ?>
                                    <div class="space-y-2">
                                        <input type="file" name="footer_logo" id="footer_logo"
                                               class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 file:cursor-pointer">
                                        <p class="text-xs text-gray-500">Recommended size: 200x50 pixels. Supported formats: JPG, PNG, GIF, SVG</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Information -->
                        <div class="bg-gray-50 rounded-lg p-6">
                            <h3 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                Contact Information
                            </h3>

                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                                <!-- Contact Email -->
                                <div class="space-y-2">
                                    <label for="contact_email" class="block text-sm font-semibold text-gray-700">Contact Email</label>
                                    <input type="email" name="contact_email" id="contact_email" value="<?php echo htmlspecialchars($settings['contact_email']); ?>"
                                           class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 text-gray-900 placeholder-gray-500 bg-white"
                                           placeholder="your@email.com">
                                    <p class="text-xs text-gray-500">Primary contact email for inquiries</p>
                                </div>

                                <!-- Contact Phone -->
                                <div class="space-y-2">
                                    <label for="contact_phone" class="block text-sm font-semibold text-gray-700">Contact Phone</label>
                                    <input type="text" name="contact_phone" id="contact_phone" value="<?php echo htmlspecialchars($settings['contact_phone']); ?>"
                                           class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 text-gray-900 placeholder-gray-500 bg-white"
                                           placeholder="+254 123 456 789">
                                    <p class="text-xs text-gray-500">Business phone number with country code</p>
                                </div>

                                <!-- Contact Address -->
                                <div class="lg:col-span-2 space-y-2">
                                    <label for="contact_address" class="block text-sm font-semibold text-gray-700">Contact Address</label>
                                    <textarea name="contact_address" id="contact_address" rows="4"
                                              class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 text-gray-900 placeholder-gray-500 bg-white resize-vertical"
                                              placeholder="Street address, City, Country"><?php echo htmlspecialchars($settings['contact_address']); ?></textarea>
                                    <p class="text-xs text-gray-500">Complete business address for contact information</p>
                                </div>
                            </div>
                        </div>

                        <!-- Social Media -->
                        <div class="bg-gray-50 rounded-lg p-6">
                            <h3 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                                </svg>
                                Social Media Links
                            </h3>

                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                                <!-- Facebook -->
                                <div class="space-y-2">
                                    <label for="social_facebook" class="block text-sm font-semibold text-gray-700">Facebook Profile</label>
                                    <div class="flex rounded-lg shadow-sm">
                                        <span class="inline-flex items-center px-4 rounded-l-lg border border-r-0 border-gray-300 bg-gray-100 text-gray-600 text-sm font-medium">
                                            facebook.com/
                                        </span>
                                        <input type="text" name="social_facebook" id="social_facebook"
                                               value="<?php echo htmlspecialchars($settings['social_facebook']); ?>"
                                               class="flex-1 min-w-0 block w-full px-4 py-3 rounded-none rounded-r-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 text-gray-900 placeholder-gray-500 bg-white"
                                               placeholder="yourpage">
                                    </div>
                                    <p class="text-xs text-gray-500">Your Facebook page or profile username</p>
                                </div>

                                <!-- Twitter -->
                                <div class="space-y-2">
                                    <label for="social_twitter" class="block text-sm font-semibold text-gray-700">Twitter Profile</label>
                                    <div class="flex rounded-lg shadow-sm">
                                        <span class="inline-flex items-center px-4 rounded-l-lg border border-r-0 border-gray-300 bg-gray-100 text-gray-600 text-sm font-medium">
                                            twitter.com/
                                        </span>
                                        <input type="text" name="social_twitter" id="social_twitter"
                                               value="<?php echo htmlspecialchars($settings['social_twitter']); ?>"
                                               class="flex-1 min-w-0 block w-full px-4 py-3 rounded-none rounded-r-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 text-gray-900 placeholder-gray-500 bg-white"
                                               placeholder="yourhandle">
                                    </div>
                                    <p class="text-xs text-gray-500">Your Twitter/X username without @</p>
                                </div>

                                <!-- Instagram -->
                                <div class="space-y-2">
                                    <label for="social_instagram" class="block text-sm font-semibold text-gray-700">Instagram Profile</label>
                                    <div class="flex rounded-lg shadow-sm">
                                        <span class="inline-flex items-center px-4 rounded-l-lg border border-r-0 border-gray-300 bg-gray-100 text-gray-600 text-sm font-medium">
                                            instagram.com/
                                        </span>
                                        <input type="text" name="social_instagram" id="social_instagram"
                                               value="<?php echo htmlspecialchars($settings['social_instagram']); ?>"
                                               class="flex-1 min-w-0 block w-full px-4 py-3 rounded-none rounded-r-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 text-gray-900 placeholder-gray-500 bg-white"
                                               placeholder="youraccount">
                                    </div>
                                    <p class="text-xs text-gray-500">Your Instagram username</p>
                                </div>
                            </div>
                        </div>

                        <!-- Hero Section Settings -->
                        <div class="bg-gray-50 rounded-lg p-6">
                            <h3 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4V2a1 1 0 011-1h8a1 1 0 011 1v2m-9 0h10m-9 0V1m10 3V1m0 3l1 1v16a2 2 0 01-2 2H6a2 2 0 01-2-2V5l1-1z"></path>
                                </svg>
                                Hero Section Settings
                            </h3>

                            <div class="space-y-8">
                                <!-- Current Carousel Images Display -->
                                <?php if (!empty($settings['hero_carousel_images'])): ?>
                                <div class="space-y-3">
                                    <label class="block text-sm font-semibold text-gray-700">Current Carousel Images</label>
                                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                        <?php
                                        $current_images = explode(',', $settings['hero_carousel_images']);
                                        foreach ($current_images as $image): ?>
                                            <div class="relative group">
                                                <img src="../uploads/images/<?php echo htmlspecialchars(trim($image)); ?>" alt="Carousel Image"
                                                     class="w-full h-20 object-cover rounded-lg border border-gray-200">
                                                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all duration-200 rounded-lg flex items-center justify-center">
                                                    <button type="button" onclick="removeCarouselImage('<?php echo htmlspecialchars(trim($image)); ?>')"
                                                            class="text-white opacity-0 group-hover:opacity-100 transition-opacity duration-200 p-1 bg-red-600 rounded-full hover:bg-red-700">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <input type="hidden" name="hero_carousel_images" value="<?php echo htmlspecialchars($settings['hero_carousel_images']); ?>">
                                </div>
                                <?php endif; ?>

                                <!-- Upload New Carousel Images -->
                                <div class="space-y-3">
                                    <label for="hero_carousel_images" class="block text-sm font-semibold text-gray-700">Upload Carousel Background Images</label>
                                    <input type="file" name="hero_carousel_images[]" id="hero_carousel_images" multiple
                                           class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all duration-200 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100 file:cursor-pointer"
                                           accept="image/*">
                                    <p class="text-xs text-gray-500">Select multiple images for the carousel background. Supported formats: JPG, PNG, GIF, SVG</p>

                                    <div class="flex items-center space-x-3">
                                        <input type="checkbox" name="replace_carousel_images" id="replace_carousel_images" value="1"
                                               class="h-4 w-4 text-orange-600 focus:ring-orange-500 border-gray-300 rounded">
                                        <label for="replace_carousel_images" class="text-sm text-gray-700">Replace existing images instead of adding to them</label>
                                    </div>
                                </div>

                                <!-- Current Video Display -->
                                <input type="hidden" name="hero_video_url" value="<?php echo htmlspecialchars($settings['hero_video_url']); ?>">
                                <?php if (!empty($settings['hero_video_url'])): ?>
                                <div class="space-y-3">
                                    <label class="block text-sm font-semibold text-gray-700">Current Featured Video</label>
                                    <div class="relative inline-block">
                                        <video class="w-48 h-32 object-cover rounded-lg border border-gray-200" controls>
                                            <source src="<?php echo htmlspecialchars($settings['hero_video_url']); ?>" type="video/mp4">
                                            Your browser does not support the video tag.
                                        </video>
                                        <button type="button" onclick="removeHeroVideo()"
                                                class="absolute -top-2 -right-2 p-1 bg-red-600 text-white rounded-full hover:bg-red-700 transition-colors duration-200">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                                <?php endif; ?>

                                <!-- Upload New Video -->
                                <div class="space-y-3">
                                    <label for="hero_video" class="block text-sm font-semibold text-gray-700">Upload Featured Video</label>
                                    <input type="file" name="hero_video" id="hero_video"
                                           class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all duration-200 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100 file:cursor-pointer"
                                           accept="video/*">
                                    <p class="text-xs text-gray-500">Upload a video file for the hero section. Supported formats: MP4, AVI, MOV, WMV, FLV, WebM. Max size: 100MB</p>
                                </div>

                                <!-- Current Video Poster Display -->
                                <?php if (!empty($settings['hero_video_poster'])): ?>
                                <div class="space-y-3">
                                    <label class="block text-sm font-semibold text-gray-700">Current Video Poster Image</label>
                                    <div class="inline-block p-3 bg-white border border-gray-200 rounded-lg">
                                        <img src="../uploads/images/<?php echo htmlspecialchars($settings['hero_video_poster']); ?>" alt="Current Video Poster" class="h-32 object-cover rounded">
                                    </div>
                                </div>
                                <?php endif; ?>

                                <!-- Upload Video Poster Image -->
                                <div class="space-y-3">
                                    <label for="hero_video_poster" class="block text-sm font-semibold text-gray-700">Upload Video Poster Image</label>
                                    <input type="file" name="hero_video_poster" id="hero_video_poster"
                                           class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all duration-200 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100 file:cursor-pointer"
                                           accept="image/*">
                                    <p class="text-xs text-gray-500">Upload a poster image for the video. This will be shown as the background when the video loads. Supported formats: JPG, PNG, GIF, SVG</p>
                                </div>

                                <!-- Video Title -->
                                <div class="space-y-2">
                                    <label for="hero_video_title" class="block text-sm font-semibold text-gray-700">Video Title</label>
                                    <input type="text" name="hero_video_title" id="hero_video_title" value="<?php echo htmlspecialchars($settings['hero_video_title']); ?>"
                                           class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all duration-200 text-gray-900 placeholder-gray-500 bg-white"
                                           placeholder="Featured Video">
                                    <p class="text-xs text-gray-500">Title displayed on the video card</p>
                                </div>

                                <!-- Video Description -->
                                <div class="space-y-2">
                                    <label for="hero_video_description" class="block text-sm font-semibold text-gray-700">Video Description</label>
                                    <textarea name="hero_video_description" id="hero_video_description" rows="3"
                                              class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all duration-200 text-gray-900 placeholder-gray-500 bg-white resize-vertical"
                                              placeholder="Watch our latest inspiring video content"><?php echo htmlspecialchars($settings['hero_video_description']); ?></textarea>
                                    <p class="text-xs text-gray-500">Description text shown below the video title</p>
                                </div>
                            </div>
                        </div>

                        <!-- Footer Content -->
                        <div class="bg-gray-50 rounded-lg p-6">
                            <h3 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                                Footer Content
                            </h3>

                            <div class="space-y-8">
                                <!-- Footer Name -->
                                <div class="space-y-2">
                                    <label for="footer_name" class="block text-sm font-semibold text-gray-700">Footer Name</label>
                                    <input type="text" name="footer_name" id="footer_name" value="<?php echo htmlspecialchars($settings['footer_name']); ?>"
                                           class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all duration-200 text-gray-900 placeholder-gray-500 bg-white"
                                           placeholder="Your Organization Name">
                                    <p class="text-xs text-gray-500">Name displayed in the website footer</p>
                                </div>

                                <!-- Footer Description -->
                                <div class="space-y-2">
                                    <label for="footer_description" class="block text-sm font-semibold text-gray-700">Footer Description</label>
                                    <textarea name="footer_description" id="footer_description" rows="5"
                                              class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all duration-200 text-gray-900 placeholder-gray-500 bg-white resize-vertical"
                                              placeholder="Brief description about your organization and mission"><?php echo htmlspecialchars($settings['footer_description']); ?></textarea>
                                    <p class="text-xs text-gray-500">Description text shown in the footer area</p>
                                </div>
                            </div>
                        </div>

                        <!-- Maintenance Mode -->
                        <div class="bg-red-50 rounded-lg p-6 border border-red-200">
                            <h3 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                </svg>
                                Maintenance Mode
                            </h3>

                            <div class="space-y-4">
                                <div class="flex items-start">
                                    <div class="flex items-center h-5">
                                        <input type="checkbox" name="maintenance_mode" id="maintenance_mode"
                                               class="h-5 w-5 text-red-600 focus:ring-red-500 border-gray-300 rounded"
                                               <?php echo ($settings['maintenance_mode'] === '1') ? 'checked' : ''; ?>>
                                    </div>
                                    <div class="ml-3">
                                        <label for="maintenance_mode" class="text-sm font-semibold text-gray-900">
                                            Enable Maintenance Mode
                                        </label>
                                        <p class="text-sm text-gray-600 mt-1">When enabled, only administrators will be able to access the site. Visitors will see a maintenance page.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-8 border-t border-gray-200">
                        <div class="flex justify-end">
                            <button type="submit" name="update_settings" class="inline-flex items-center justify-center px-8 py-4 border border-transparent rounded-lg shadow-sm text-base font-semibold text-white bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all duration-200 transform hover:scale-105 hover:shadow-lg">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Save All Settings
                            </button>
                        </div>
                        <p class="text-sm text-gray-500 mt-3 text-right">Changes will be applied immediately after saving</p>
                    </div>
                </form>
            </div>

            <!-- System Maintenance Section -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-8">
                <div class="bg-gradient-to-r from-purple-50 to-pink-100 px-6 py-4 border-b">
                    <div class="flex justify-between items-center">
                        <h2 class="text-xl font-semibold text-gray-800 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c.379 1.561 2.6 1.561 2.978 0a1.724 1.724 0 001.066-2.573c1.372.836 2.942-.734 2.37-2.37a1.724 1.724 0 001.065-2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            System Maintenance
                        </h2>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                            Tools
                        </span>
                    </div>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <!-- Backup Database -->
                        <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-6 border border-blue-200">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center mr-4">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900">Backup Database</h3>
                                    <p class="text-sm text-gray-600">Create full database backup</p>
                                </div>
                            </div>
                            <a href="?action=backup" class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 transition duration-200 inline-flex items-center justify-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                Download Backup
                            </a>
                        </div>

                        <!-- Optimize Database -->
                        <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-6 border border-green-200">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center mr-4">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900">Optimize Database</h3>
                                    <p class="text-sm text-gray-600">Improve database performance</p>
                                </div>
                            </div>
                            <a href="?action=optimize" class="w-full bg-green-600 text-white py-2 px-4 rounded-md hover:bg-green-700 transition duration-200 inline-flex items-center justify-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                                Optimize Tables
                            </a>
                        </div>

                        <!-- Clear Cache -->
                        <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg p-6 border border-purple-200">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 bg-purple-500 rounded-full flex items-center justify-center mr-4">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900">Clear Cache</h3>
                                    <p class="text-sm text-gray-600">Remove cached files and thumbnails</p>
                                </div>
                            </div>
                            <a href="?action=clear_cache" class="w-full bg-purple-600 text-white py-2 px-4 rounded-md hover:bg-purple-700 transition duration-200 inline-flex items-center justify-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                                Clear Cache
                            </a>
                        </div>
                    </div>

                    <!-- Database Statistics -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="text-md font-semibold text-gray-900 mb-3">Database Statistics</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="text-center">
                                <div class="text-2xl font-bold text-blue-600">
                                    <?php
                                    $table_count = $conn->query("SELECT COUNT(*) as count FROM information_schema.tables WHERE table_schema = '$db'")->fetch_assoc()['count'];
                                    echo $table_count;
                                    ?>
                                </div>
                                <div class="text-sm text-gray-600">Tables</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-green-600">
                                    <?php
                                    $total_rows = 0;
                                    $tables_result = $conn->query("SHOW TABLES");
                                    while ($table_row = $tables_result->fetch_row()) {
                                        $count_result = $conn->query("SELECT COUNT(*) as count FROM {$table_row[0]}");
                                        $total_rows += $count_result->fetch_assoc()['count'];
                                    }
                                    echo number_format($total_rows);
                                    ?>
                                </div>
                                <div class="text-sm text-gray-600">Total Records</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-purple-600">
                                    <?php
                                    $db_size = $conn->query("SELECT ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) as size FROM information_schema.tables WHERE table_schema = '$db'")->fetch_assoc()['size'];
                                    echo $db_size ? $db_size . ' MB' : 'N/A';
                                    ?>
                                </div>
                                <div class="text-sm text-gray-600">Database Size</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Backups -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-8">
                <div class="bg-gradient-to-r from-yellow-50 to-orange-100 px-6 py-4 border-b">
                    <div class="flex justify-between items-center">
                        <h2 class="text-xl font-semibold text-gray-800 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Backup History
                        </h2>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                            Recent
                        </span>
                    </div>
                </div>

                <div class="p-6">
                    <div class="space-y-4">
                        <?php
                        $backup_result = $conn->query("SELECT b.*, u.username FROM backups b LEFT JOIN users u ON b.created_by = u.id ORDER BY b.created_at DESC LIMIT 5");
                        if ($backup_result && $backup_result->num_rows > 0) {
                            while ($backup = $backup_result->fetch_assoc()) {
                                echo '<div class="flex justify-between items-center py-3 border-b border-gray-200 last:border-b-0">';
                                echo '<div>';
                                echo '<div class="font-medium text-gray-900">' . htmlspecialchars($backup['filename']) . '</div>';
                                echo '<div class="text-sm text-gray-500">' . date('M j, Y H:i', strtotime($backup['created_at'])) . ' by ' . htmlspecialchars($backup['username'] ?? 'Unknown') . '</div>';
                                echo '</div>';
                                echo '<div class="text-sm text-gray-500">' . number_format($backup['file_size']) . ' bytes</div>';
                                echo '</div>';
                            }
                        } else {
                            echo '<div class="text-center py-8 text-gray-500">';
                            echo '<svg class="w-12 h-12 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">';
                            echo '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>';
                            echo '</svg>';
                            echo '<p>No backups found. Create your first backup above.</p>';
                            echo '</div>';
                        }
                        ?>
                    </div>
                </div>
            </div>
    <?php renderAdminBodyEnd(); ?>
        </div>
    </div>
</body>
</html>