<?php include '../config.php'; ?>
<?php include '../includes/activities.php'; ?>
<?php
if (!isset($_SESSION['admin'])) {
    redirect('login.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Podcasts - Media For Life Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <?php include 'sidebar.php'; ?>
        
        <!-- Main content wrapper with proper flex layout -->
        <div class="flex-1 lg:ml-64 relative w-full min-w-0">
            <?php include 'admin_header.php'; renderAdminHeader('Manage Podcasts'); ?>
            <?php renderAdminBodyStart('from-blue-50 to-indigo-50'); ?>
            <!-- Header Card -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-xl shadow-lg p-6 mb-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold mb-2">🎙️ Manage Podcasts</h1>
                        <p class="text-blue-100">Create and manage your podcast episodes</p>
                    </div>
                    <div class="hidden md:block">
                        <svg class="w-16 h-16 text-white opacity-20" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7zM7 9H5v2h2V9zm8 0h-2v2h2V9zM9 9h2v2H9V9z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Content Card -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b">
                    <div class="flex justify-between items-center">
                        <h2 class="text-xl font-semibold text-gray-800 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/>
                            </svg>
                            Podcast Episodes
                        </h2>
                        <button onclick="openAddModal()" class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-2 rounded-lg hover:from-blue-700 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 font-medium flex items-center shadow-lg">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            Add Podcast
                        </button>
                    </div>
                </div>

                <div class="p-6">
<?php
// Handle actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Create uploads directories if they don't exist
    $audio_dir = '../uploads/audio/';
    $image_dir = '../uploads/images/';
    if (!is_dir($audio_dir)) mkdir($audio_dir, 0755, true);
    if (!is_dir($image_dir)) mkdir($image_dir, 0755, true);

    if (isset($_POST['add'])) {
        $title = sanitize($_POST['title'] ?? $_POST['modal-title'] ?? '');
        $description = sanitize($_POST['description'] ?? $_POST['modal-description'] ?? '');
        $audio_url = sanitize($_POST['audio_url'] ?? $_POST['modal-audio_url'] ?? '');
        $thumbnail = sanitize($_POST['thumbnail'] ?? $_POST['modal-thumbnail'] ?? '');
        $category_id = intval($_POST['category_id'] ?? $_POST['modal-category_id'] ?? 0);

        // Handle audio file upload
        if (!empty($_FILES['audio_file']['name'])) {
            $audio_file = $_FILES['audio_file'];
            $allowed_audio_types = ['audio/mpeg', 'audio/wav', 'audio/ogg', 'audio/mp4', 'audio/x-m4a'];
            if (in_array($audio_file['type'], $allowed_audio_types) && $audio_file['size'] <= 52428800) { // 50MB max
                $audio_filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', basename($audio_file['name']));
                $audio_path = $audio_dir . $audio_filename;
                if (move_uploaded_file($audio_file['tmp_name'], $audio_path)) {
                    $audio_url = 'uploads/audio/' . $audio_filename;
                }
            }
        }

        // Handle thumbnail file upload
        if (!empty($_FILES['thumbnail_file']['name'])) {
            $thumbnail_file = $_FILES['thumbnail_file'];
            $allowed_image_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (in_array($thumbnail_file['type'], $allowed_image_types) && $thumbnail_file['size'] <= 5242880) { // 5MB max
                $thumbnail_filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', basename($thumbnail_file['name']));
                $thumbnail_path = $image_dir . $thumbnail_filename;
                if (move_uploaded_file($thumbnail_file['tmp_name'], $thumbnail_path)) {
                    $thumbnail = 'uploads/images/' . $thumbnail_filename;
                }
            }
        }

        if (!empty($title) && $category_id > 0) {
            $conn->query("INSERT INTO podcasts (title, description, audio_url, thumbnail, category_id) VALUES ('$title', '$description', '$audio_url', '$thumbnail', $category_id)");
            $podcast_id = $conn->insert_id;
            logContentCreated($conn, $_SESSION['user_id'], 'podcast', $title, $podcast_id);
        }
    } elseif (isset($_POST['edit'])) {
        $id = intval($_POST['id'] ?? $_POST['modal-edit-id'] ?? 0);
        $title = sanitize($_POST['title'] ?? $_POST['modal-title'] ?? '');
        $description = sanitize($_POST['description'] ?? $_POST['modal-description'] ?? '');
        $audio_url = sanitize($_POST['audio_url'] ?? $_POST['modal-audio_url'] ?? '');
        $thumbnail = sanitize($_POST['thumbnail'] ?? $_POST['modal-thumbnail'] ?? '');
        $category_id = intval($_POST['category_id'] ?? $_POST['modal-category_id'] ?? 0);

        // Handle audio file upload
        if (!empty($_FILES['audio_file']['name'])) {
            $audio_file = $_FILES['audio_file'];
            $allowed_audio_types = ['audio/mpeg', 'audio/wav', 'audio/ogg', 'audio/mp4', 'audio/x-m4a'];
            if (in_array($audio_file['type'], $allowed_audio_types) && $audio_file['size'] <= 52428800) { // 50MB max
                $audio_filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', basename($audio_file['name']));
                $audio_path = $audio_dir . $audio_filename;
                if (move_uploaded_file($audio_file['tmp_name'], $audio_path)) {
                    $audio_url = 'uploads/audio/' . $audio_filename;
                }
            }
        }

        // Handle thumbnail file upload
        if (!empty($_FILES['thumbnail_file']['name'])) {
            $thumbnail_file = $_FILES['thumbnail_file'];
            $allowed_image_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (in_array($thumbnail_file['type'], $allowed_image_types) && $thumbnail_file['size'] <= 5242880) { // 5MB max
                $thumbnail_filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', basename($thumbnail_file['name']));
                $thumbnail_path = $image_dir . $thumbnail_filename;
                if (move_uploaded_file($thumbnail_file['tmp_name'], $thumbnail_path)) {
                    $thumbnail = 'uploads/images/' . $thumbnail_filename;
                }
            }
        }

        if ($id > 0 && !empty($title) && $category_id > 0) {
            $conn->query("UPDATE podcasts SET title='$title', description='$description', audio_url='$audio_url', thumbnail='$thumbnail', category_id=$category_id WHERE id=$id");
            logContentUpdated($conn, $_SESSION['user_id'], 'podcast', $title, $id);
        }
    } elseif (isset($_POST['delete'])) {
        $id = intval($_POST['id'] ?? $_POST['delete-id'] ?? 0);
        if ($id > 0) {
            // Get podcast title before deleting
            $result = $conn->query("SELECT title FROM podcasts WHERE id=$id");
            $podcast = $result->fetch_assoc();
            $podcast_title = $podcast ? $podcast['title'] : 'Unknown Podcast';

            $conn->query("DELETE FROM podcasts WHERE id=$id");

            // Log the deletion
            logActivity($conn, $_SESSION['user_id'], 'content_deleted', 'Podcast deleted: ' . substr($podcast_title, 0, 50), 'Podcast has been removed from the system.', $id);
        }
    }
}

// Get categories
$categories = $conn->query("SELECT * FROM categories WHERE type='podcast'");

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $limit;

// Get total podcasts count
$total_podcasts_result = $conn->query("SELECT COUNT(*) as total FROM podcasts");
$total_podcasts_count = $total_podcasts_result->fetch_assoc()['total'];
$total_pages = ceil($total_podcasts_count / $limit);

// Get paginated podcasts
$podcasts = $conn->query("SELECT p.*, c.name as category FROM podcasts p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC, p.id DESC LIMIT $limit OFFSET $offset");
?>

                    <!-- Statistics Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <?php
                        $total_views = $conn->query("SELECT SUM(views) as total FROM podcasts")->fetch_assoc()['total'] ?? 0;
                        $categories_count = $conn->query("SELECT COUNT(*) as count FROM categories WHERE type='podcast'")->fetch_assoc()['count'];
                        ?>
                        <div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg p-6 border border-blue-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-semibold text-blue-600 uppercase tracking-wide">Total Podcasts</p>
                                    <p class="text-3xl font-bold text-blue-900 mt-2"><?php echo $total_podcasts_count; ?></p>
                                </div>
                                <div class="bg-blue-100 rounded-lg p-3">
                                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gradient-to-r from-green-50 to-green-100 rounded-lg p-6 border border-green-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-semibold text-green-600 uppercase tracking-wide">Total Views</p>
                                    <p class="text-3xl font-bold text-green-900 mt-2"><?php echo number_format($total_views); ?></p>
                                </div>
                                <div class="bg-green-100 rounded-lg p-3">
                                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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

                    <!-- Podcasts Table -->
                    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Podcast Episodes</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Episode</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Views</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php
                                    $podcasts->data_seek(0); // Reset pointer
                                    while ($podcast = $podcasts->fetch_assoc()):
                                    ?>
                                        <tr class="hover:bg-gray-50 transition duration-200">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="flex-shrink-0 h-12 w-12">
                                                        <div class="h-12 w-12 rounded-lg bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center">
                                                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/>
                                                            </svg>
                                                        </div>
                                                    </div>
                                                    <div class="ml-4">
                                                        <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($podcast['title']); ?></div>
                                                        <div class="text-sm text-gray-500 truncate max-w-xs"><?php echo htmlspecialchars(substr($podcast['description'], 0, 50)) . (strlen($podcast['description']) > 50 ? '...' : ''); ?></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                                    </svg>
                                                    <?php echo htmlspecialchars($podcast['category']); ?>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                <div class="flex items-center">
                                                    <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                    </svg>
                                                    <?php echo number_format($podcast['views']); ?>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <?php echo date('M j, Y', strtotime($podcast['created_at'])); ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex space-x-2">
                                                    <button onclick="openViewModal(<?php echo $podcast['id']; ?>, '<?php echo addslashes($podcast['title']); ?>', '<?php echo addslashes($podcast['description']); ?>', '<?php echo $podcast['audio_url']; ?>', '<?php echo $podcast['thumbnail']; ?>', '<?php echo addslashes($podcast['category']); ?>', '<?php echo $podcast['views']; ?>', '<?php echo date('M j, Y H:i', strtotime($podcast['created_at'])); ?>')"
                                                            class="text-green-600 hover:text-green-900 transition duration-200 flex items-center">
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                        </svg>
                                                        View
                                                    </button>
                                                    <button onclick="openEditModal(<?php echo $podcast['id']; ?>, '<?php echo addslashes($podcast['title']); ?>', '<?php echo addslashes($podcast['description']); ?>', '<?php echo $podcast['audio_url']; ?>', '<?php echo $podcast['thumbnail']; ?>', <?php echo $podcast['category_id']; ?>)"
                                                            class="text-blue-600 hover:text-blue-900 transition duration-200 flex items-center">
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                        </svg>
                                                        Edit
                                                    </button>
                                                    <button onclick="openDeleteModal(<?php echo $podcast['id']; ?>, '<?php echo addslashes($podcast['title']); ?>')"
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

                        <!-- Pagination -->
                        <?php if ($total_pages > 1): ?>
                        <div class="mt-6 flex items-center justify-between">
                            <div class="text-sm text-gray-700">
                                Showing <?php echo $offset + 1; ?> to <?php echo min($offset + $limit, $total_podcasts_count); ?> of <?php echo $total_podcasts_count; ?> podcasts
                            </div>
                            <div class="flex space-x-1">
                                <?php if ($page > 1): ?>
                                    <a href="?page=1" class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-l-md hover:bg-gray-50">First</a>
                                    <a href="?page=<?php echo $page - 1; ?>" class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 hover:bg-gray-50">Previous</a>
                                <?php endif; ?>

                                <?php
                                $start_page = max(1, $page - 2);
                                $end_page = min($total_pages, $page + 2);

                                for ($i = $start_page; $i <= $end_page; $i++):
                                ?>
                                    <a href="?page=<?php echo $i; ?>" class="px-3 py-2 text-sm font-medium <?php echo $i === $page ? 'text-blue-600 bg-blue-50 border border-blue-500' : 'text-gray-500 bg-white border border-gray-300 hover:bg-gray-50'; ?>">
                                        <?php echo $i; ?>
                                    </a>
                                <?php endfor; ?>

                                <?php if ($page < $total_pages): ?>
                                    <a href="?page=<?php echo $page + 1; ?>" class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 hover:bg-gray-50">Next</a>
                                    <a href="?page=<?php echo $total_pages; ?>" class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-r-md hover:bg-gray-50">Last</a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Modal -->
                <div id="podcastModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
                    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
                        <div class="flex items-center justify-between p-4 border-b">
                            <h3 class="text-lg font-semibold text-gray-900" id="modalTitle">Add New Podcast</h3>
                            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>

                        <div class="p-4">
                            <form id="podcastForm" action="" method="post" enctype="multipart/form-data">
                                <input type="hidden" name="id" id="modal-edit-id">

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                    <div>
                                        <label for="modal-title" class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
                                        <input type="text" id="modal-title" name="title" required
                                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    </div>
                                    <div>
                                        <label for="modal-category_id" class="block text-sm font-medium text-gray-700 mb-1">Category *</label>
                                        <select id="modal-category_id" name="category_id" required
                                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                            <option value="">Select Category</option>
                                            <?php
                                            // Reset categories pointer for modal
                                            $categories->data_seek(0);
                                            while ($cat = $categories->fetch_assoc()) { ?>
                                                <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label for="modal-description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                                    <textarea id="modal-description" name="description" rows="3"
                                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"></textarea>
                                </div>

                                <div class="mb-4">
                                    <label for="modal-audio_url" class="block text-sm font-medium text-gray-700 mb-1">Audio URL</label>
                                    <input type="text" id="modal-audio_url" name="audio_url"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                           placeholder="uploads/audio/filename.mp3 or https://example.com/audio.mp3">
                                    <p class="text-xs text-gray-500 mt-1">Enter relative path (uploads/audio/) or full URL. Or upload an audio file below</p>
                                </div>

                                <div class="mb-4">
                                    <label for="modal-audio_file" class="block text-sm font-medium text-gray-700 mb-1">Upload Audio File</label>
                                    <input type="file" id="modal-audio_file" name="audio_file" accept="audio/*"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent file:mr-4 file:py-2 file:px-4 file:rounded-l-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                    <p class="text-xs text-gray-500 mt-1">Supported formats: MP3, WAV, OGG, M4A (Max 50MB)</p>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                                    <div>
                                        <label for="modal-thumbnail" class="block text-sm font-medium text-gray-700 mb-1">Thumbnail URL</label>
                                        <input type="text" id="modal-thumbnail" name="thumbnail"
                                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                               placeholder="uploads/images/filename.jpg or https://example.com/image.jpg">
                                    </div>
                                    <div>
                                        <label for="modal-thumbnail_file" class="block text-sm font-medium text-gray-700 mb-1">Upload Thumbnail</label>
                                        <input type="file" id="modal-thumbnail_file" name="thumbnail_file" accept="image/*"
                                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent file:mr-4 file:py-2 file:px-4 file:rounded-l-md file:border-0 file:text-sm file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100">
                                        <p class="text-xs text-gray-500 mt-1">JPG, PNG, GIF (Max 5MB)</p>
                                    </div>
                                </div>

                                <div class="flex justify-end space-x-3 pt-4 border-t">
                                    <button type="button" onclick="closeModal()"
                                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 transition duration-200">
                                        Cancel
                                    </button>
                                    <button type="submit" name="add" id="modal-add-btn"
                                            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200">
                                        Add Podcast
                                    </button>
                                    <button type="submit" name="edit" id="modal-edit-btn"
                                            class="hidden px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition duration-200">
                                        Update Podcast
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- View Podcast Modal -->
                <div id="viewModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
                    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-4/5 lg:w-2/3 shadow-lg rounded-md bg-white max-h-[90vh] overflow-y-auto">
                        <div class="flex items-center justify-between p-4 border-b">
                            <h3 class="text-lg font-semibold text-gray-900">View Podcast Details</h3>
                            <button onclick="closeViewModal()" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>

                        <div class="p-6">
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                <!-- Podcast Info -->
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

                                <!-- Thumbnail and Audio -->
                                <div>
                                    <div class="mb-6">
                                        <h5 class="text-lg font-semibold text-gray-900 mb-3">Thumbnail</h5>
                                        <div class="w-full h-48 bg-gray-200 rounded-lg overflow-hidden">
                                            <img id="view-thumbnail" src="" alt="Podcast Thumbnail" class="w-full h-full object-cover" style="display: none;">
                                            <div id="view-thumbnail-placeholder" class="w-full h-full flex items-center justify-center">
                                                <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>

                                    <div>
                                        <h5 class="text-lg font-semibold text-gray-900 mb-3">Audio Player</h5>
                                        <audio id="view-audio" controls class="w-full">
                                            <p>Your browser does not support the audio element.</p>
                                        </audio>
                                        <div class="mt-2 text-sm text-gray-600">
                                            <span id="view-audio-url"></span>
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
                                    <h3 class="text-lg font-semibold text-gray-900">Delete Podcast</h3>
                                </div>
                            </div>

                            <div class="mb-6">
                                <p class="text-gray-600">Are you sure you want to delete <strong id="deletePodcastTitle"></strong>? This action cannot be undone.</p>
                            </div>

                            <div class="flex justify-end space-x-3">
                                <button onclick="closeDeleteModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 transition duration-200">
                                    Cancel
                                </button>
                                <form id="deleteForm" action="" method="post" class="inline">
                                    <input type="hidden" name="id" id="delete-id">
                                    <button type="submit" name="delete" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 transition duration-200">
                                        Delete Podcast
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('modalTitle').textContent = 'Add New Podcast';
            document.getElementById('podcastForm').reset();
            document.getElementById('modal-edit-id').value = '';
            // Clear file inputs explicitly
            document.getElementById('modal-audio_file').value = '';
            document.getElementById('modal-thumbnail_file').value = '';
            document.getElementById('modal-add-btn').classList.remove('hidden');
            document.getElementById('modal-edit-btn').classList.add('hidden');
            document.getElementById('podcastModal').classList.remove('hidden');
        }

        function openEditModal(id, title, description, audio_url, thumbnail, category_id) {
            document.getElementById('modalTitle').textContent = 'Edit Podcast';
            document.getElementById('modal-edit-id').value = id;
            document.getElementById('modal-title').value = title;
            document.getElementById('modal-description').value = description;
            document.getElementById('modal-audio_url').value = audio_url;
            document.getElementById('modal-thumbnail').value = thumbnail;
            document.getElementById('modal-category_id').value = category_id;

            // Clear file inputs (can't set values for security reasons)
            document.getElementById('modal-audio_file').value = '';
            document.getElementById('modal-thumbnail_file').value = '';

            document.getElementById('modal-add-btn').classList.add('hidden');
            document.getElementById('modal-edit-btn').classList.remove('hidden');
            document.getElementById('podcastModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('podcastModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        document.getElementById('podcastModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        function openViewModal(id, title, description, audio_url, thumbnail, category, views, date) {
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

            // Handle audio
            const audioPlayer = document.getElementById('view-audio');
            const audioUrlSpan = document.getElementById('view-audio-url');
            if (audio_url && audio_url.trim() !== '') {
                audioPlayer.src = audio_url.startsWith('http') ? audio_url : '../' + audio_url;
                audioPlayer.style.display = 'block';
                audioUrlSpan.textContent = audio_url;
            } else {
                audioPlayer.style.display = 'none';
                audioUrlSpan.textContent = 'No audio file available';
            }

            document.getElementById('viewModal').classList.remove('hidden');
        }

        function closeViewModal() {
            document.getElementById('viewModal').classList.add('hidden');
        }

        function openDeleteModal(id, title) {
            document.getElementById('deletePodcastTitle').textContent = title;
            document.getElementById('delete-id').value = id;
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }

        // Close modals on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                if (!document.getElementById('podcastModal').classList.contains('hidden')) {
                    closeModal();
                }
                if (!document.getElementById('viewModal').classList.contains('hidden')) {
                    closeViewModal();
                }
                if (!document.getElementById('deleteModal').classList.contains('hidden')) {
                    closeDeleteModal();
                }
            }
        });

        // Close modal when clicking outside
        document.getElementById('podcastModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        document.getElementById('viewModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeViewModal();
            }
        });

        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });
    </script>
    <?php renderAdminBodyEnd(); ?>
        </div>
    </div>
</body>
</html>