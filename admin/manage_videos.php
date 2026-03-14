<?php 
ob_start();
include '../config.php'; 
include '../includes/activities.php';

if (!isset($_SESSION['admin'])) {
    redirect('login.php');
}

// CRITICAL: Check PHP upload limits and display warnings
$max_upload = ini_get('upload_max_filesize');
$max_post = ini_get('post_max_size');
$error_message = '';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Create uploads directories if they don't exist
    $video_dir = '../uploads/videos/';
    $image_dir = '../uploads/images/';
    
    if (!is_dir($video_dir)) {
        mkdir($video_dir, 0755, true);
    }
    if (!is_dir($image_dir)) {
        mkdir($image_dir, 0755, true);
    }

    // Check if directories are writable
    if (!is_writable($video_dir)) {
        $error_message = "Error: Video directory is not writable. Please check permissions.";
        error_log("Video directory not writable: " . $video_dir);
    }

    if (isset($_POST['add']) || isset($_POST['edit'])) {
        $is_edit = isset($_POST['edit']);
        $id = $is_edit ? intval($_POST['id'] ?? 0) : 0;
        $title = sanitize($_POST['title'] ?? '');
        $description = sanitize($_POST['description'] ?? '');
        $video_url = sanitize($_POST['video_url'] ?? '');
        $thumbnail = sanitize($_POST['thumbnail'] ?? '');
        $category_id = intval($_POST['category_id'] ?? 0);

        // Debug: Log received data
        error_log("Video " . ($is_edit ? "edit" : "add") . " attempt - Title: $title, Category: $category_id");
        error_log("FILES array: " . print_r($_FILES, true));

        // CRITICAL FIX: Check if file upload actually occurred
        if (empty($_FILES)) {
            error_log("ERROR: \$_FILES is empty. Check form enctype and PHP upload limits.");
            $error_message = "File upload failed. Please check that the form has enctype='multipart/form-data' and that file size is under server limits ($max_upload).";
        }

        // Handle video file upload
        if (!empty($_FILES['video_file']['name'])) {
            $video_file = $_FILES['video_file'];
            
            // CRITICAL FIX: Check for upload errors
            if ($video_file['error'] !== UPLOAD_ERR_OK) {
                $upload_errors = [
                    UPLOAD_ERR_INI_SIZE => 'The uploaded file exceeds the upload_max_filesize directive in php.ini.',
                    UPLOAD_ERR_FORM_SIZE => 'The uploaded file exceeds the MAX_FILE_SIZE directive in the HTML form.',
                    UPLOAD_ERR_PARTIAL => 'The uploaded file was only partially uploaded.',
                    UPLOAD_ERR_NO_FILE => 'No file was uploaded.',
                    UPLOAD_ERR_NO_TMP_DIR => 'Missing a temporary folder.',
                    UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk.',
                    UPLOAD_ERR_EXTENSION => 'A PHP extension stopped the file upload.'
                ];
                $error_msg = $upload_errors[$video_file['error']] ?? 'Unknown upload error';
                error_log("Video upload error: " . $error_msg);
                $error_message = "Video upload failed: " . $error_msg;
            } else {
                $allowed_video_types = ['video/mp4', 'video/avi', 'video/mov', 'video/quicktime', 'video/wmv', 'video/flv', 'video/webm', 'video/x-msvideo', 'video/x-ms-wmv'];
                $max_size = 2147483648; // 2GB

                error_log("Video file info - Name: " . $video_file['name'] . ", Size: " . $video_file['size'] . ", Type: " . $video_file['type']);

                // Validate file type and size
                if (!in_array($video_file['type'], $allowed_video_types)) {
                    $error_message = "Invalid video format. Allowed: MP4, AVI, MOV, WMV, FLV, WebM";
                    error_log("Invalid video type: " . $video_file['type']);
                } elseif ($video_file['size'] > $max_size) {
                    $error_message = "Video file too large. Maximum size: 2GB";
                    error_log("Video file too large: " . $video_file['size']);
                } else {
                    $video_filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', basename($video_file['name']));
                    $video_path = $video_dir . $video_filename;

                    error_log("Attempting to move file to: $video_path");

                    if (move_uploaded_file($video_file['tmp_name'], $video_path)) {
                        $video_url = 'uploads/videos/' . $video_filename;
                        error_log("File moved successfully to: $video_url");
                    } else {
                        $error_message = "Failed to move uploaded file. Check directory permissions.";
                        error_log("Failed to move file. Error: " . print_r(error_get_last(), true));
                    }
                }
            }
        }

        // Handle thumbnail file upload
        if (empty($error_message) && !empty($_FILES['thumbnail_file']['name'])) {
            $thumbnail_file = $_FILES['thumbnail_file'];
            
            if ($thumbnail_file['error'] === UPLOAD_ERR_OK) {
                $allowed_image_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                if (in_array($thumbnail_file['type'], $allowed_image_types) && $thumbnail_file['size'] <= 5242880) {
                    $thumbnail_filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', basename($thumbnail_file['name']));
                    $thumbnail_path = $image_dir . $thumbnail_filename;
                    if (move_uploaded_file($thumbnail_file['tmp_name'], $thumbnail_path)) {
                        $thumbnail = 'uploads/images/' . $thumbnail_filename;
                    }
                }
            }
        }

        // Database operations
        if (empty($error_message) && !empty($title) && $category_id > 0) {
            // Debug: Log before database operation
            error_log("Attempting database operation - Title: $title, Category: $category_id, Video URL: $video_url, Thumbnail: $thumbnail");

            if ($is_edit && $id > 0) {
                $sql = "UPDATE videos SET title='$title', description='$description', video_url='$video_url', thumbnail='$thumbnail', category_id=$category_id WHERE id=$id";
                error_log("Executing UPDATE query: $sql");

                $result = $conn->query($sql);
                if ($result === false) {
                    $error_message = "Database update failed: " . $conn->error;
                    error_log("UPDATE query failed: " . $conn->error);
                } else {
                    logContentUpdated($conn, $_SESSION['user_id'], 'video', $title, $id);
                    header("Location: manage_videos.php?success=updated");
                    exit();
                }
            } else {
                $sql = "INSERT INTO videos (title, description, video_url, thumbnail, category_id) VALUES ('$title', '$description', '$video_url', '$thumbnail', $category_id)";
                error_log("Executing INSERT query: $sql");

                $result = $conn->query($sql);
                if ($result === false) {
                    $error_message = "Database insertion failed: " . $conn->error;
                    error_log("INSERT query failed: " . $conn->error);
                } else {
                    $video_id = $conn->insert_id;
                    error_log("Video inserted successfully with ID: $video_id");
                    logContentCreated($conn, $_SESSION['user_id'], 'video', $title, $video_id);
                    header("Location: manage_videos.php?success=added");
                    exit();
                }
            }
        } else {
            if (empty($title)) {
                error_log("Validation failed: Title is empty");
            }
            if ($category_id <= 0) {
                error_log("Validation failed: Invalid category_id: $category_id");
            }
            if (!empty($error_message)) {
                error_log("Upload error occurred: $error_message");
            }
        }
    } elseif (isset($_POST['delete'])) {
        $id = intval($_POST['id'] ?? 0);
        if ($id > 0) {
            $result = $conn->query("SELECT title FROM videos WHERE id=$id");
            $video = $result->fetch_assoc();
            $video_title = $video ? $video['title'] : 'Unknown Video';

            $conn->query("DELETE FROM videos WHERE id=$id");
            logActivity($conn, $_SESSION['user_id'], 'content_deleted', 'Video deleted: ' . substr($video_title, 0, 50), 'Video has been removed from the system.', $id);
            header("Location: manage_videos.php?success=deleted");
            exit();
        }
    }
}

// Get categories
$categories = $conn->query("SELECT * FROM categories WHERE type='video'");

// Get videos
$videos = $conn->query("SELECT v.*, c.name as category FROM videos v LEFT JOIN categories c ON v.category_id = c.id ORDER BY v.created_at DESC");

include 'admin_header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Videos - Media For Life Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <?php include 'sidebar.php'; ?>
        
        <div class="flex-1 lg:ml-64 relative w-full min-w-0">
            <?php renderAdminHeader('Manage Videos'); ?>
            <?php renderAdminBodyStart('from-green-50 to-emerald-50'); ?>

            <!-- Error Message -->
            <?php if (!empty($error_message)): ?>
                <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800"><?php echo htmlspecialchars($error_message); ?></h3>
                            <p class="text-xs text-red-600 mt-1">Server limits: upload_max_filesize=<?php echo $max_upload; ?>, post_max_size=<?php echo $max_post; ?></p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Success Message -->
            <?php if (isset($_GET['success'])): ?>
                <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-green-800">
                                <?php
                                switch($_GET['success']) {
                                    case 'added': echo 'Video added successfully!'; break;
                                    case 'updated': echo 'Video updated successfully!'; break;
                                    case 'deleted': echo 'Video deleted successfully!'; break;
                                    default: echo 'Operation completed successfully!';
                                }
                                ?>
                            </h3>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Header Card -->
            <div class="bg-gradient-to-r from-green-600 to-emerald-600 rounded-xl shadow-lg p-6 mb-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold mb-2">🎥 Manage Videos</h1>
                        <p class="text-green-100">Upload and manage your video content</p>
                        <p class="text-xs text-green-200 mt-1">Server limits: <?php echo $max_upload; ?> upload / <?php echo $max_post; ?> post</p>
                    </div>
                    <div class="hidden md:block">
                        <svg class="w-16 h-16 text-white opacity-20" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Content Card -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b">
                    <div class="flex justify-between items-center">
                        <h2 class="text-xl font-semibold text-gray-800 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                            Video Content
                        </h2>
                        <button onclick="openAddModal()" class="bg-gradient-to-r from-green-600 to-emerald-600 text-white px-6 py-2 rounded-lg hover:from-green-700 hover:to-emerald-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition duration-200 font-medium flex items-center shadow-lg">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            Add Video
                        </button>
                    </div>
                </div>

                <div class="p-6">
                    <!-- Statistics Cards -->
                    <?php
                    $total_videos = $videos->num_rows;
                    $total_views = $conn->query("SELECT SUM(views) as total FROM videos")->fetch_assoc()['total'] ?? 0;
                    $categories_count = $conn->query("SELECT COUNT(*) as count FROM categories WHERE type='video'")->fetch_assoc()['count'];
                    ?>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <div class="bg-gradient-to-r from-green-50 to-green-100 rounded-lg p-6 border border-green-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-semibold text-green-600 uppercase tracking-wide">Total Videos</p>
                                    <p class="text-3xl font-bold text-green-900 mt-2"><?php echo $total_videos; ?></p>
                                </div>
                                <div class="bg-green-100 rounded-lg p-3">
                                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg p-6 border border-blue-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-semibold text-blue-600 uppercase tracking-wide">Total Views</p>
                                    <p class="text-3xl font-bold text-blue-900 mt-2"><?php echo number_format($total_views); ?></p>
                                </div>
                                <div class="bg-blue-100 rounded-lg p-3">
                                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gradient-to-r from-purple-50 to-purple-100 rounded-lg p-6 border border-purple-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-semibold text-purple-600 uppercase tracking-wide">Categories</p>
                                    <p class="text-3xl font-bold text-purple-900 mt-2"><?php echo $categories_count; ?></p>
                                </div>
                                <div class="bg-purple-100 rounded-lg p-3">
                                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Videos Table -->
                    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Video Episodes</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Video</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Views</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php
                                    $videos->data_seek(0);
                                    while ($video = $videos->fetch_assoc()):
                                    ?>
                                        <tr class="hover:bg-gray-50 transition duration-200">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="flex-shrink-0 h-12 w-12">
                                                        <div class="h-12 w-12 rounded-lg bg-gradient-to-br from-green-400 to-emerald-500 flex items-center justify-center">
                                                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                                            </svg>
                                                        </div>
                                                    </div>
                                                    <div class="ml-4">
                                                        <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($video['title']); ?></div>
                                                        <div class="text-sm text-gray-500 truncate max-w-xs"><?php echo htmlspecialchars(substr($video['description'], 0, 50)) . (strlen($video['description']) > 50 ? '...' : ''); ?></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                                    </svg>
                                                    <?php echo htmlspecialchars($video['category']); ?>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                <div class="flex items-center">
                                                    <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                    </svg>
                                                    <?php echo number_format($video['views']); ?>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <?php echo date('M j, Y', strtotime($video['created_at'])); ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex space-x-2">
                                                    <button onclick="openViewModal(<?php echo $video['id']; ?>, '<?php echo addslashes($video['title']); ?>', '<?php echo addslashes($video['description']); ?>', '<?php echo $video['video_url']; ?>', '<?php echo $video['thumbnail']; ?>', '<?php echo addslashes($video['category']); ?>', '<?php echo $video['views']; ?>', '<?php echo date('M j, Y H:i', strtotime($video['created_at'])); ?>')"
                                                            class="text-green-600 hover:text-green-900 transition duration-200 flex items-center">
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                        </svg>
                                                        View
                                                    </button>
                                                    <button onclick="openEditModal(<?php echo $video['id']; ?>, '<?php echo addslashes($video['title']); ?>', '<?php echo addslashes($video['description']); ?>', '<?php echo $video['video_url']; ?>', '<?php echo $video['thumbnail']; ?>', <?php echo $video['category_id']; ?>)"
                                                            class="text-blue-600 hover:text-blue-900 transition duration-200 flex items-center">
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                        </svg>
                                                        Edit
                                                    </button>
                                                    <button onclick="openDeleteModal(<?php echo $video['id']; ?>, '<?php echo addslashes($video['title']); ?>')"
                                                            class="text-red-600 hover:text-red-900 transition duration-200 flex items-center">
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                        </svg>
                                                        Delete
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Video Modal -->
            <div id="videoModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
                <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
                    <div class="flex items-center justify-between p-4 border-b">
                        <h3 class="text-lg font-semibold text-gray-900" id="modalTitle">Add New Video</h3>
                        <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="p-4">
                        <!-- CRITICAL FIX: Added enctype="multipart/form-data" -->
                        <form id="videoForm" action="" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="id" id="modal-edit-id">

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label for="modal-title" class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
                                    <!-- CRITICAL FIX: Added name attribute -->
                                    <input type="text" id="modal-title" name="title" required
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                </div>
                                <div>
                                    <label for="modal-category_id" class="block text-sm font-medium text-gray-700 mb-1">Category *</label>
                                    <!-- CRITICAL FIX: Added name attribute -->
                                    <select id="modal-category_id" name="category_id" required
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                        <option value="">Select Category</option>
                                        <?php
                                        $categories->data_seek(0);
                                        while ($cat = $categories->fetch_assoc()) { ?>
                                            <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="modal-description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                                <!-- CRITICAL FIX: Added name attribute -->
                                <textarea id="modal-description" name="description" rows="3"
                                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent resize-none"></textarea>
                            </div>

                            <div class="mb-4">
                                <label for="modal-video_url" class="block text-sm font-medium text-gray-700 mb-1">Video URL</label>
                                <!-- CRITICAL FIX: Added name attribute -->
                                <input type="text" id="modal-video_url" name="video_url"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                       placeholder="https://www.youtube.com/watch?v=VIDEO_ID or https://example.com/video.mp4">
                                <p class="text-xs text-gray-500 mt-1">Supports YouTube, Vimeo, Dailymotion, and direct video links. Or upload a video file below.</p>
                            </div>

                            <div class="mb-4">
                                <label for="modal-video_file" class="block text-sm font-medium text-gray-700 mb-1">Upload Video File</label>
                                <!-- CRITICAL FIX: Added name attribute (this was missing!) -->
                                <input type="file" id="modal-video_file" name="video_file" accept="video/*"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent file:mr-4 file:py-2 file:px-4 file:rounded-l-md file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100">
                                <p class="text-xs text-gray-500 mt-1">Supported formats: MP4, AVI, MOV, WMV, FLV, WebM (Max 2GB)</p>
                                <p class="text-xs text-red-500 mt-1">Server limit: <?php echo $max_upload; ?></p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                                <div>
                                    <label for="modal-thumbnail" class="block text-sm font-medium text-gray-700 mb-1">Thumbnail URL</label>
                                    <!-- CRITICAL FIX: Added name attribute -->
                                    <input type="text" id="modal-thumbnail" name="thumbnail"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                           placeholder="https://example.com/image.jpg">
                                </div>
                                <div>
                                    <label for="modal-thumbnail_file" class="block text-sm font-medium text-gray-700 mb-1">Upload Thumbnail</label>
                                    <!-- CRITICAL FIX: Added name attribute -->
                                    <input type="file" id="modal-thumbnail_file" name="thumbnail_file" accept="image/*"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent file:mr-4 file:py-2 file:px-4 file:rounded-l-md file:border-0 file:text-sm file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100">
                                    <p class="text-xs text-gray-500 mt-1">JPG, PNG, GIF (Max 5MB)</p>
                                </div>
                            </div>

                            <div class="flex justify-end space-x-3 pt-4 border-t">
                                <button type="button" onclick="closeModal()"
                                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 transition duration-200">
                                    Cancel
                                </button>
                                <button type="submit" name="add" id="modal-add-btn"
                                        class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition duration-200">
                                    Add Video
                                </button>
                                <button type="submit" name="edit" id="modal-edit-btn"
                                        class="hidden px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200">
                                    Update Video
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- View Video Modal -->
            <div id="viewModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
                <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-4/5 lg:w-2/3 shadow-lg rounded-md bg-white max-h-[90vh] overflow-y-auto">
                    <div class="flex items-center justify-between p-4 border-b">
                        <h3 class="text-lg font-semibold text-gray-900">View Video Details</h3>
                        <button onclick="closeViewModal()" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="p-6">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <!-- Video Info -->
                            <div>
                                <div class="mb-6">
                                    <h4 class="text-xl font-bold text-gray-900 mb-2" id="view-title"></h4>
                                    <div class="flex items-center space-x-4 text-sm text-gray-600 mb-4">
                                        <span class="flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                            </svg>
                                            <span id="view-category"></span>
                                        </span>
                                        <span class="flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            <span id="view-views"></span> views
                                        </span>
                                        <span class="flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            <span id="view-date"></span>
                                        </span>
                                    </div>
                                </div>

                                <div class="mb-6">
                                    <h5 class="text-lg font-semibold text-gray-900 mb-3">Description</h5>
                                    <p class="text-gray-700 leading-relaxed" id="view-description"></p>
                                </div>
                            </div>

                            <!-- Thumbnail and Video -->
                            <div>
                                <div class="mb-6">
                                    <h5 class="text-lg font-semibold text-gray-900 mb-3">Thumbnail</h5>
                                    <div class="w-full h-48 bg-gray-200 rounded-lg overflow-hidden">
                                        <img id="view-thumbnail" src="" alt="Video Thumbnail" class="w-full h-full object-cover" style="display: none;">
                                        <div id="view-thumbnail-placeholder" class="w-full h-full flex items-center justify-center">
                                            <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <h5 class="text-lg font-semibold text-gray-900 mb-3">Video Player</h5>
                                    <div class="w-full h-48 bg-gray-200 rounded-lg overflow-hidden">
                                        <video id="view-video" controls class="w-full h-full object-cover" style="display: none;">
                                            <p>Your browser does not support the video element.</p>
                                        </video>
                                        <div id="view-video-placeholder" class="w-full h-full flex items-center justify-center">
                                            <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="mt-2 text-sm text-gray-600">
                                        <span id="view-video-url"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Delete Confirmation Modal -->
            <div id="deleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
                <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-96 shadow-lg rounded-md bg-white">
                    <div class="p-4">
                        <div class="flex items-center mb-4">
                            <div class="flex-shrink-0">
                                <svg class="w-12 h-12 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-900">Delete Video</h3>
                            </div>
                        </div>

                        <div class="mb-6">
                            <p class="text-gray-600">Are you sure you want to delete <strong id="deleteVideoTitle"></strong>? This action cannot be undone.</p>
                        </div>

                        <div class="flex justify-end space-x-3">
                            <button onclick="closeDeleteModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 transition duration-200">
                                Cancel
                            </button>
                            <form id="deleteForm" action="" method="post" class="inline">
                                <input type="hidden" name="id" id="delete-id">
                                <button type="submit" name="delete" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 transition duration-200">
                                    Delete Video
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <?php renderAdminBodyEnd(); ?>
        </div>
    </div>

    <script>
        // JavaScript functions (same as before but with fixes)
        function openAddModal() {
            document.getElementById('modalTitle').textContent = 'Add New Video';
            document.getElementById('videoForm').reset();
            document.getElementById('modal-edit-id').value = '';
            document.getElementById('modal-add-btn').classList.remove('hidden');
            document.getElementById('modal-edit-btn').classList.add('hidden');
            document.getElementById('videoModal').classList.remove('hidden');
        }

        function openEditModal(id, title, description, video_url, thumbnail, category_id) {
            document.getElementById('modalTitle').textContent = 'Edit Video';
            document.getElementById('modal-edit-id').value = id;
            document.getElementById('modal-title').value = title;
            document.getElementById('modal-description').value = description;
            document.getElementById('modal-video_url').value = video_url;
            document.getElementById('modal-thumbnail').value = thumbnail;
            document.getElementById('modal-category_id').value = category_id;
            
            // Clear file inputs
            document.getElementById('modal-video_file').value = '';
            document.getElementById('modal-thumbnail_file').value = '';
            
            document.getElementById('modal-add-btn').classList.add('hidden');
            document.getElementById('modal-edit-btn').classList.remove('hidden');
            document.getElementById('videoModal').classList.remove('hidden');
        }

        function openViewModal(id, title, description, video_url, thumbnail, category, views, date) {
            document.getElementById('view-title').textContent = title;
            document.getElementById('view-description').textContent = description;
            document.getElementById('view-category').textContent = category;
            document.getElementById('view-views').textContent = views;
            document.getElementById('view-date').textContent = date;

            // Handle thumbnail
            const thumbnailImg = document.getElementById('view-thumbnail');
            const thumbnailPlaceholder = document.getElementById('view-thumbnail-placeholder');
            if (thumbnail && thumbnail.trim() !== '') {
                thumbnailImg.src = '../' + thumbnail;
                thumbnailImg.style.display = 'block';
                thumbnailPlaceholder.style.display = 'none';
            } else {
                thumbnailImg.style.display = 'none';
                thumbnailPlaceholder.style.display = 'flex';
            }

            // Handle video
            const videoPlayer = document.getElementById('view-video');
            const videoPlaceholder = document.getElementById('view-video-placeholder');
            const videoUrlSpan = document.getElementById('view-video-url');
            if (video_url && video_url.trim() !== '') {
                videoPlayer.src = video_url.startsWith('http') ? video_url : '../' + video_url;
                videoPlayer.style.display = 'block';
                videoPlaceholder.style.display = 'none';
                videoUrlSpan.textContent = video_url;
            } else {
                videoPlayer.style.display = 'none';
                videoPlaceholder.style.display = 'flex';
                videoUrlSpan.textContent = 'No video file available';
            }

            document.getElementById('viewModal').classList.remove('hidden');
        }

        function openDeleteModal(id, title) {
            document.getElementById('deleteVideoTitle').textContent = title;
            document.getElementById('delete-id').value = id;
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('videoModal').classList.add('hidden');
        }

        function closeViewModal() {
            document.getElementById('viewModal').classList.add('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }

        // Close modals on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
                closeViewModal();
                closeDeleteModal();
            }
        });
    </script>
</body>
</html>
<?php ob_end_flush(); ?>