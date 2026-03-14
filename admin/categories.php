<?php include '../config.php'; ?>
<?php
if (!isset($_SESSION['user_id'])) {
    redirect('login.php');
}

// Handle actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add'])) {
        $name = sanitize($_POST['name'] ?? $_POST['modal-name'] ?? '');
        $type = sanitize($_POST['type'] ?? $_POST['modal-type'] ?? '');
        if (!empty($name) && !empty($type)) {
            $conn->query("INSERT INTO categories (name, type) VALUES ('$name', '$type')");
            header("Location: categories?success=added");
            exit();
        }
    } elseif (isset($_POST['edit'])) {
        $id = intval($_POST['id'] ?? $_POST['modal-edit-id'] ?? 0);
        $name = sanitize($_POST['name'] ?? $_POST['modal-name'] ?? '');
        $type = sanitize($_POST['type'] ?? $_POST['modal-type'] ?? '');
        if ($id > 0 && !empty($name) && !empty($type)) {
            $conn->query("UPDATE categories SET name='$name', type='$type' WHERE id=$id");
            header("Location: categories?success=updated");
            exit();
        }
    } elseif (isset($_POST['delete'])) {
        $id = intval($_POST['id'] ?? $_POST['delete-id'] ?? 0);
        if ($id > 0) {
            $conn->query("DELETE FROM categories WHERE id=$id");
            header("Location: categories?success=deleted");
            exit();
        }
    }
}

// Get categories
$categories = $conn->query("SELECT * FROM categories ORDER BY type, name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories - Media For Life Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <?php include 'sidebar.php'; ?>
        
        <!-- Main content wrapper with proper flex layout -->
        <div class="flex-1 lg:ml-64 relative w-full min-w-0">
            <?php include 'admin_header.php'; renderAdminHeader('Manage Categories'); ?>
            <?php renderAdminBodyStart('from-indigo-50 to-blue-50'); ?>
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
                                    case 'added': echo 'Category added successfully!'; break;
                                    case 'updated': echo 'Category updated successfully!'; break;
                                    case 'deleted': echo 'Category deleted successfully!'; break;
                                    default: echo 'Operation completed successfully!';
                                }
                                ?>
                            </h3>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Header Card -->
            <div class="bg-gradient-to-r from-indigo-600 to-blue-600 rounded-xl shadow-lg p-6 mb-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold mb-2">🏷️ Manage Categories</h1>
                        <p class="text-indigo-100">Organize your content with categories</p>
                    </div>
                    <div class="hidden md:block">
                        <svg class="w-16 h-16 text-white opacity-20" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M17.707 9.293a1 1 0 010 1.414l-7 7a1 1 0 01-1.414 0l-7-7A.997.997 0 012 10V5a3 3 0 013-3h5c.256 0 .512.098.707.293l7 7zM5 6a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Content Card -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b">
                    <div class="flex justify-between items-center">
                        <h2 class="text-xl font-semibold text-gray-800 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                            Content Categories
                        </h2>
                        <button onclick="openAddModal()" class="bg-gradient-to-r from-indigo-600 to-blue-600 text-white px-6 py-2 rounded-lg hover:from-indigo-700 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition duration-200 font-medium flex items-center shadow-lg">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            Add Category
                        </button>
                    </div>
                </div>

                <div class="p-6">
<?php
// Get statistics
$total_categories = $categories->num_rows;
$podcast_categories = $conn->query("SELECT COUNT(*) as count FROM categories WHERE type='podcast'")->fetch_assoc()['count'];
$video_categories = $conn->query("SELECT COUNT(*) as count FROM categories WHERE type='video'")->fetch_assoc()['count'];
$post_categories = $conn->query("SELECT COUNT(*) as count FROM categories WHERE type='post'")->fetch_assoc()['count'];
?>
                    <!-- Statistics Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                        <div class="bg-gradient-to-r from-indigo-50 to-indigo-100 rounded-lg p-6 border border-indigo-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-semibold text-indigo-600 uppercase tracking-wide">Total Categories</p>
                                    <p class="text-3xl font-bold text-indigo-900 mt-2"><?php echo $total_categories; ?></p>
                                </div>
                                <div class="bg-indigo-100 rounded-lg p-3">
                                    <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg p-6 border border-blue-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-semibold text-blue-600 uppercase tracking-wide">Podcast Cats</p>
                                    <p class="text-3xl font-bold text-blue-900 mt-2"><?php echo $podcast_categories; ?></p>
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
                                    <p class="text-sm font-semibold text-green-600 uppercase tracking-wide">Video Cats</p>
                                    <p class="text-3xl font-bold text-green-900 mt-2"><?php echo $video_categories; ?></p>
                                </div>
                                <div class="bg-green-100 rounded-lg p-3">
                                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gradient-to-r from-purple-50 to-purple-100 rounded-lg p-6 border border-purple-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-semibold text-purple-600 uppercase tracking-wide">Post Cats</p>
                                    <p class="text-3xl font-bold text-purple-900 mt-2"><?php echo $post_categories; ?></p>
                                </div>
                                <div class="bg-purple-100 rounded-lg p-3">
                                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Categories Table -->
                    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">All Categories</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Usage Count</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php
                                    $categories->data_seek(0); // Reset pointer
                                    while ($cat = $categories->fetch_assoc()):
                                        // Get usage count
                                        $usage_count = 0;
                                        switch($cat['type']) {
                                            case 'podcast':
                                                $usage_count = $conn->query("SELECT COUNT(*) as count FROM podcasts WHERE category_id = {$cat['id']}")->fetch_assoc()['count'];
                                                break;
                                            case 'video':
                                                $usage_count = $conn->query("SELECT COUNT(*) as count FROM videos WHERE category_id = {$cat['id']}")->fetch_assoc()['count'];
                                                break;
                                            case 'post':
                                                $usage_count = $conn->query("SELECT COUNT(*) as count FROM posts WHERE category_id = {$cat['id']}")->fetch_assoc()['count'];
                                                break;
                                        }
                                    ?>
                                        <tr class="hover:bg-gray-50 transition duration-200">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="flex-shrink-0 h-10 w-10">
                                                        <div class="h-10 w-10 rounded-lg bg-gradient-to-br
                                                            <?php
                                                            switch($cat['type']) {
                                                                case 'podcast': echo 'from-blue-400 to-purple-500'; break;
                                                                case 'video': echo 'from-green-400 to-emerald-500'; break;
                                                                case 'post': echo 'from-purple-400 to-pink-500'; break;
                                                                default: echo 'from-gray-400 to-gray-500';
                                                            }
                                                            ?> flex items-center justify-center">
                                                            <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <?php
                                                                switch($cat['type']) {
                                                                    case 'podcast':
                                                                        echo '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/>';
                                                                        break;
                                                                    case 'video':
                                                                        echo '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>';
                                                                        break;
                                                                    case 'post':
                                                                        echo '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>';
                                                                        break;
                                                                    default:
                                                                        echo '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>';
                                                                }
                                                                ?>
                                                            </svg>
                                                        </div>
                                                    </div>
                                                    <div class="ml-4">
                                                        <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($cat['name']); ?></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                    <?php
                                                    switch($cat['type']) {
                                                        case 'podcast': echo 'bg-blue-100 text-blue-800'; break;
                                                        case 'video': echo 'bg-green-100 text-green-800'; break;
                                                        case 'post': echo 'bg-purple-100 text-purple-800'; break;
                                                        default: echo 'bg-gray-100 text-gray-800';
                                                    }
                                                    ?>">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <?php
                                                        switch($cat['type']) {
                                                            case 'podcast':
                                                                echo '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/>';
                                                                break;
                                                            case 'video':
                                                                echo '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>';
                                                                break;
                                                            case 'post':
                                                                echo '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>';
                                                                break;
                                                            default:
                                                                echo '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>';
                                                        }
                                                        ?>
                                                    </svg>
                                                    <?php echo htmlspecialchars(ucfirst($cat['type'])); ?>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                    <?php echo $usage_count; ?> items
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex space-x-2">
                                                    <button onclick="openEditModal(<?php echo $cat['id']; ?>, '<?php echo addslashes($cat['name']); ?>', '<?php echo $cat['type']; ?>')"
                                                            class="text-blue-600 hover:text-blue-900 transition duration-200 flex items-center">
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                        </svg>
                                                        Edit
                                                    </button>
                                                    <button onclick="openDeleteModal(<?php echo $cat['id']; ?>, '<?php echo addslashes($cat['name']); ?>')"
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

            <!-- Category Modal -->
            <div id="categoryModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
                <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-96 shadow-lg rounded-md bg-white">
                    <div class="flex items-center justify-between p-4 border-b">
                        <h3 class="text-lg font-semibold text-gray-900" id="modalTitle">Add New Category</h3>
                        <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="p-4">
                        <form id="categoryForm" action="" method="post">
                            <input type="hidden" name="id" id="modal-edit-id">

                            <div class="mb-4">
                                <label for="modal-name" class="block text-sm font-medium text-gray-700 mb-1">Name *</label>
                                <input type="text" id="modal-name" name="name" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            </div>

                            <div class="mb-6">
                                <label for="modal-type" class="block text-sm font-medium text-gray-700 mb-1">Type *</label>
                                <select id="modal-type" name="type" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                    <option value="">Select Type</option>
                                    <option value="podcast">Podcast</option>
                                    <option value="video">Video</option>
                                    <option value="post">Post</option>
                                </select>
                            </div>

                            <div class="flex justify-end space-x-3 pt-4 border-t">
                                <button type="button" onclick="closeModal()"
                                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 transition duration-200">
                                    Cancel
                                </button>
                                <button type="submit" name="add" id="modal-add-btn"
                                        class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition duration-200">
                                    Add Category
                                </button>
                                <button type="submit" name="edit" id="modal-edit-btn"
                                        class="hidden px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200">
                                    Update Category
                                </button>
                            </div>
                        </form>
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
                                <h3 class="text-lg font-semibold text-gray-900">Delete Category</h3>
                            </div>
                        </div>

                        <div class="mb-6">
                            <p class="text-gray-600">Are you sure you want to delete <strong id="deleteCategoryTitle"></strong>? This action cannot be undone.</p>
                        </div>

                        <div class="flex justify-end space-x-3">
                            <button onclick="closeDeleteModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 transition duration-200">
                                Cancel
                            </button>
                            <form id="deleteForm" action="" method="post" class="inline">
                                <input type="hidden" name="id" id="delete-id">
                                <button type="submit" name="delete" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 transition duration-200">
                                    Delete Category
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('modalTitle').textContent = 'Add New Category';
            document.getElementById('categoryForm').reset();
            document.getElementById('modal-edit-id').value = '';
            document.getElementById('modal-add-btn').classList.remove('hidden');
            document.getElementById('modal-edit-btn').classList.add('hidden');
            document.getElementById('categoryModal').classList.remove('hidden');
        }

        function openEditModal(id, name, type) {
            document.getElementById('modalTitle').textContent = 'Edit Category';
            document.getElementById('modal-edit-id').value = id;
            document.getElementById('modal-name').value = name;
            document.getElementById('modal-type').value = type;
            document.getElementById('modal-add-btn').classList.add('hidden');
            document.getElementById('modal-edit-btn').classList.remove('hidden');
            document.getElementById('categoryModal').classList.remove('hidden');
        }

        function openDeleteModal(id, name) {
            document.getElementById('deleteCategoryTitle').textContent = name;
            document.getElementById('delete-id').value = id;
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('categoryModal').classList.add('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }

        // Close modals on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                if (!document.getElementById('categoryModal').classList.contains('hidden')) {
                    closeModal();
                }
                if (!document.getElementById('deleteModal').classList.contains('hidden')) {
                    closeDeleteModal();
                }
            }
        });

        // Close modals when clicking outside
        document.getElementById('categoryModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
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
</body>
</html>