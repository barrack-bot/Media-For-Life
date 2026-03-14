<?php include '../config.php'; ?>
<?php include '../includes/activities.php'; ?>
<?php
if (!isset($_SESSION['admin'])) {
    redirect('login.php');
}

// Handle actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add'])) {
        $title = sanitize($_POST['title'] ?? $_POST['modal-title'] ?? '');
        $content = $_POST['content'] ?? $_POST['modal-content'] ?? ''; // Allow HTML
        $thumbnail = sanitize($_POST['thumbnail'] ?? $_POST['modal-thumbnail'] ?? '');
        $category_id = intval($_POST['category_id'] ?? $_POST['modal-category_id'] ?? 0);

        // Handle file upload
        if (isset($_FILES['thumbnail_file']) && $_FILES['thumbnail_file']['error'] == 0) {
            $upload_dir = '../uploads/images/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            $file_extension = strtolower(pathinfo($_FILES['thumbnail_file']['name'], PATHINFO_EXTENSION));
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

            if (in_array($file_extension, $allowed_extensions)) {
                $file_name = uniqid('thumb_') . '.' . $file_extension;
                $file_path = $upload_dir . $file_name;

                if (move_uploaded_file($_FILES['thumbnail_file']['tmp_name'], $file_path)) {
                    $thumbnail = 'uploads/images/' . $file_name;
                }
            }
        }

        if (!empty($title) && $category_id > 0) {
            $conn->query("INSERT INTO posts (title, content, thumbnail, category_id) VALUES ('$title', '$content', '$thumbnail', $category_id)");
            $post_id = $conn->insert_id;
            logContentCreated($conn, $_SESSION['user_id'], 'post', $title, $post_id);
            header("Location: manage_posts?success=added");
            exit();
        }
    } elseif (isset($_POST['edit'])) {
        $id = intval($_POST['id'] ?? $_POST['modal-edit-id'] ?? 0);
        $title = sanitize($_POST['title'] ?? $_POST['modal-title'] ?? '');
        $content = $_POST['content'] ?? $_POST['modal-content'] ?? '';
        $thumbnail = sanitize($_POST['thumbnail'] ?? $_POST['modal-thumbnail'] ?? '');
        $category_id = intval($_POST['category_id'] ?? $_POST['modal-category_id'] ?? 0);

        // Handle file upload for edit
        if (isset($_FILES['modal-thumbnail_file']) && $_FILES['modal-thumbnail_file']['error'] == 0) {
            $upload_dir = '../uploads/images/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            $file_extension = strtolower(pathinfo($_FILES['modal-thumbnail_file']['name'], PATHINFO_EXTENSION));
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

            if (in_array($file_extension, $allowed_extensions)) {
                $file_name = uniqid('thumb_') . '.' . $file_extension;
                $file_path = $upload_dir . $file_name;

                if (move_uploaded_file($_FILES['modal-thumbnail_file']['tmp_name'], $file_path)) {
                    $thumbnail = 'uploads/images/' . $file_name;
                }
            }
        }

        if ($id > 0 && !empty($title) && $category_id > 0) {
            $conn->query("UPDATE posts SET title='$title', content='$content', thumbnail='$thumbnail', category_id=$category_id WHERE id=$id");
            logContentUpdated($conn, $_SESSION['user_id'], 'post', $title, $id);
            header("Location: manage_posts?success=updated");
            exit();
        }
    } elseif (isset($_POST['delete'])) {
        $id = intval($_POST['id'] ?? $_POST['delete-id'] ?? 0);
        if ($id > 0) {
            // Get post title before deleting
            $result = $conn->query("SELECT title FROM posts WHERE id=$id");
            $post = $result->fetch_assoc();
            $post_title = $post ? $post['title'] : 'Unknown Post';

            $conn->query("DELETE FROM posts WHERE id=$id");

            // Log the deletion
            logActivity($conn, $_SESSION['user_id'], 'content_deleted', 'Post deleted: ' . substr($post_title, 0, 50), 'Post has been removed from the system.', $id);
            header("Location: manage_posts?success=deleted");
            exit();
        }
    }
}

// Get categories
$categories = $conn->query("SELECT * FROM categories WHERE type='post'");

// Get posts
$posts = $conn->query("SELECT p.*, c.name as category FROM posts p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Posts - Media For Life Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <?php include 'sidebar.php'; ?>
        
        <!-- Main content wrapper with proper flex layout -->
        <div class="flex-1 lg:ml-64 relative w-full min-w-0">
            <?php include 'admin_header.php'; renderAdminHeader('Manage Posts'); ?>
            <?php renderAdminBodyStart('from-purple-50 to-pink-50'); ?>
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
                                    case 'added': echo 'Post added successfully!'; break;
                                    case 'updated': echo 'Post updated successfully!'; break;
                                    case 'deleted': echo 'Post deleted successfully!'; break;
                                    default: echo 'Operation completed successfully!';
                                }
                                ?>
                            </h3>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Header Card -->
            <div class="bg-gradient-to-r from-purple-600 to-pink-600 rounded-xl shadow-lg p-6 mb-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold mb-2">📝 Manage Blog Posts</h1>
                        <p class="text-purple-100">Create and manage your blog articles</p>
                    </div>
                    <div class="hidden md:block">
                        <svg class="w-16 h-16 text-white opacity-20" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Content Card -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b">
                    <div class="flex justify-between items-center">
                        <h2 class="text-xl font-semibold text-gray-800 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Blog Articles
                        </h2>
                        <button onclick="openAddModal()" class="bg-gradient-to-r from-purple-600 to-pink-600 text-white px-6 py-2 rounded-lg hover:from-purple-700 hover:to-pink-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition duration-200 font-medium flex items-center shadow-lg">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            Add Post
                        </button>
                    </div>
                </div>

                <div class="p-6">
<?php
// Get statistics
$total_posts = $posts->num_rows;
$total_views = $conn->query("SELECT SUM(views) as total FROM posts")->fetch_assoc()['total'] ?? 0;
$categories_count = $conn->query("SELECT COUNT(*) as count FROM categories WHERE type='post'")->fetch_assoc()['count'];
?>
                    <!-- Statistics Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <div class="bg-gradient-to-r from-purple-50 to-purple-100 rounded-lg p-6 border border-purple-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-semibold text-purple-600 uppercase tracking-wide">Total Posts</p>
                                    <p class="text-3xl font-bold text-purple-900 mt-2"><?php echo $total_posts; ?></p>
                                </div>
                                <div class="bg-purple-100 rounded-lg p-3">
                                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gradient-to-r from-pink-50 to-pink-100 rounded-lg p-6 border border-pink-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-semibold text-pink-600 uppercase tracking-wide">Total Views</p>
                                    <p class="text-3xl font-bold text-pink-900 mt-2"><?php echo number_format($total_views); ?></p>
                                </div>
                                <div class="bg-pink-100 rounded-lg p-3">
                                    <svg class="w-8 h-8 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gradient-to-r from-indigo-50 to-indigo-100 rounded-lg p-6 border border-indigo-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-semibold text-indigo-600 uppercase tracking-wide">Categories</p>
                                    <p class="text-3xl font-bold text-indigo-900 mt-2"><?php echo $categories_count; ?></p>
                                </div>
                                <div class="bg-indigo-100 rounded-lg p-3">
                                    <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Posts Table -->
                    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Blog Posts</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Article</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Views</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php
                                    $posts->data_seek(0); // Reset pointer
                                    while ($post = $posts->fetch_assoc()):
                                    ?>
                                        <tr class="hover:bg-gray-50 transition duration-200">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="flex-shrink-0 h-12 w-12">
                                                        <div class="h-12 w-12 rounded-lg bg-gradient-to-br from-purple-400 to-pink-500 flex items-center justify-center">
                                                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                            </svg>
                                                        </div>
                                                    </div>
                                                    <div class="ml-4">
                                                        <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($post['title']); ?></div>
                                                        <div class="text-sm text-gray-500 truncate max-w-xs"><?php echo htmlspecialchars(substr(strip_tags($post['content']), 0, 50)) . (strlen(strip_tags($post['content'])) > 50 ? '...' : ''); ?></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                                    </svg>
                                                    <?php echo htmlspecialchars($post['category']); ?>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                <div class="flex items-center">
                                                    <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                    </svg>
                                                    <?php echo number_format($post['views']); ?>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <?php echo date('M j, Y', strtotime($post['created_at'])); ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex space-x-2">
                                                    <?php $view_js = "openViewModal(" . $post['id'] . ", " . json_encode($post['title']) . ", " . json_encode($post['content']) . ", " . json_encode($post['thumbnail']) . ", " . json_encode($post['category']) . ", " . json_encode($post['views']) . ", " . json_encode(date('M j, Y H:i', strtotime($post['created_at']))) . ")"; ?>
                                                    <button onclick="<?php echo htmlspecialchars($view_js, ENT_QUOTES); ?>"
                                                            class="text-green-600 hover:text-green-900 transition duration-200 flex items-center">
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                        </svg>
                                                        View
                                                    </button>
                                                    <?php $edit_js = "openEditModal(" . $post['id'] . ", " . json_encode($post['title']) . ", " . json_encode($post['content']) . ", " . json_encode($post['thumbnail']) . ", " . $post['category_id'] . ")"; ?>
                                                    <button onclick="<?php echo htmlspecialchars($edit_js, ENT_QUOTES); ?>"
                                                            class="text-blue-600 hover:text-blue-900 transition duration-200 flex items-center">
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                        </svg>
                                                        Edit
                                                    </button>
                                                    <?php $delete_js = "openDeleteModal(" . $post['id'] . ", " . json_encode($post['title']) . ")"; ?>
                                                    <button onclick="<?php echo htmlspecialchars($delete_js, ENT_QUOTES); ?>"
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

            <!-- Post Modal -->
            <div id="postModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
                <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-4/5 lg:w-2/3 shadow-lg rounded-md bg-white max-h-[90vh] overflow-y-auto">
                    <div class="flex items-center justify-between p-4 border-b">
                        <h3 class="text-lg font-semibold text-gray-900" id="modalTitle">Add New Post</h3>
                        <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="p-4">
                        <form id="postForm" action="" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="id" id="modal-edit-id">

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label for="modal-title" class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
                                    <input type="text" id="modal-title" name="title" required
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                </div>
                                <div>
                                    <label for="modal-category_id" class="block text-sm font-medium text-gray-700 mb-1">Category *</label>
                                    <select id="modal-category_id" name="category_id" required
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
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
                                <label for="modal-content" class="block text-sm font-medium text-gray-700 mb-1">Content *</label>
                                <textarea id="modal-content" name="content" required rows="8"
                                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent resize-none"></textarea>
                            </div>

                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-3">Thumbnail Image</label>

                                <!-- URL Input -->
                                <div class="mb-3">
                                    <label for="modal-thumbnail" class="block text-xs text-gray-600 mb-1">Image URL (optional)</label>
                                    <input type="url" id="modal-thumbnail" name="thumbnail"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent text-sm"
                                           placeholder="https://example.com/image.jpg">
                                </div>

                                <!-- File Upload -->
                                <div>
                                    <label for="modal-thumbnail_file" class="block text-xs text-gray-600 mb-1">Or Upload Image File</label>
                                    <input type="file" id="modal-thumbnail_file" name="thumbnail_file" accept="image/*"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent text-sm file:mr-4 file:py-2 file:px-4 file:rounded-l-md file:border-0 file:text-sm file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100">
                                    <p class="text-xs text-gray-500 mt-1">Supported formats: JPG, PNG, GIF, WebP. Max size: 5MB</p>
                                </div>
                            </div>

                            <div class="flex justify-end space-x-3 pt-4 border-t">
                                <button type="button" onclick="closeModal()"
                                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 transition duration-200">
                                    Cancel
                                </button>
                                <button type="submit" name="add" id="modal-add-btn"
                                        class="px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500 transition duration-200">
                                    Add Post
                                </button>
                                <button type="submit" name="edit" id="modal-edit-btn"
                                        class="hidden px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition duration-200">
                                    Update Post
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- View Post Modal -->
            <div id="viewModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
                <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-4/5 lg:w-2/3 shadow-lg rounded-md bg-white max-h-[90vh] overflow-y-auto">
                    <div class="flex items-center justify-between p-4 border-b">
                        <h3 class="text-lg font-semibold text-gray-900">View Post Details</h3>
                        <button onclick="closeViewModal()" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="p-6">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <!-- Post Info -->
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
                                    <h5 class="text-lg font-semibold text-gray-900 mb-3">Content</h5>
                                    <div class="text-gray-700 leading-relaxed max-h-96 overflow-y-auto border rounded-lg p-4 bg-gray-50" id="view-content"></div>
                                </div>
                            </div>

                            <!-- Thumbnail -->
                            <div>
                                <div class="mb-6">
                                    <h5 class="text-lg font-semibold text-gray-900 mb-3">Thumbnail</h5>
                                    <div class="w-full h-48 bg-gray-200 rounded-lg overflow-hidden">
                                        <img id="view-thumbnail" src="" alt="Post Thumbnail" class="w-full h-full object-cover" style="display: none;">
                                        <div id="view-thumbnail-placeholder" class="w-full h-full flex items-center justify-center">
                                            <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                        </div>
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
                                <h3 class="text-lg font-semibold text-gray-900">Delete Post</h3>
                            </div>
                        </div>

                        <div class="mb-6">
                            <p class="text-gray-600">Are you sure you want to delete <strong id="deletePostTitle"></strong>? This action cannot be undone.</p>
                        </div>

                        <div class="flex justify-end space-x-3">
                            <button onclick="closeDeleteModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 transition duration-200">
                                Cancel
                            </button>
                            <form id="deleteForm" action="" method="post" class="inline">
                                <input type="hidden" name="id" id="delete-id">
                                <button type="submit" name="delete" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 transition duration-200">
                                    Delete Post
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        function openViewModal(id, title, content, thumbnail, category, views, date) {
            document.getElementById('view-title').textContent = title;
            document.getElementById('view-content').innerHTML = content;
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

            document.getElementById('viewModal').classList.remove('hidden');
        }

        function closeViewModal() {
            document.getElementById('viewModal').classList.add('hidden');
        }

        function openAddModal() {
            document.getElementById('modalTitle').textContent = 'Add New Post';
            document.getElementById('postForm').reset();
            // Clear file input
            document.getElementById('modal-thumbnail_file').value = '';
            document.getElementById('modal-edit-id').value = '';
            document.getElementById('modal-add-btn').classList.remove('hidden');
            document.getElementById('modal-edit-btn').classList.add('hidden');
            document.getElementById('postModal').classList.remove('hidden');
        }

        function openEditModal(id, title, content, thumbnail, category_id) {
            document.getElementById('modalTitle').textContent = 'Edit Post';
            document.getElementById('modal-edit-id').value = id;
            document.getElementById('modal-title').value = title;
            document.getElementById('modal-content').value = content;
            document.getElementById('modal-thumbnail').value = thumbnail;
            document.getElementById('modal-category_id').value = category_id;
            // Clear file input for edit
            document.getElementById('modal-thumbnail_file').value = '';
            document.getElementById('modal-add-btn').classList.add('hidden');
            document.getElementById('modal-edit-btn').classList.remove('hidden');
            document.getElementById('postModal').classList.remove('hidden');
        }

        function openDeleteModal(id, title) {
            document.getElementById('deletePostTitle').textContent = title;
            document.getElementById('delete-id').value = id;
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('postModal').classList.add('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }

        // Close modals on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                if (!document.getElementById('postModal').classList.contains('hidden')) {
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

        // Close modals when clicking outside
        document.getElementById('postModal').addEventListener('click', function(e) {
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