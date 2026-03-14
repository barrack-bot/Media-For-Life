<?php include '../config.php'; ?>
<?php
if (!isset($_SESSION['admin'])) {
    redirect('login.php');
}

// Get current user role and check if super admin
$current_user = $conn->query("SELECT role FROM users WHERE id = " . intval($_SESSION['user_id']))->fetch_assoc();
$user_role = $current_user['role'];
$is_super_admin = ($user_role === 'admin' && $_SESSION['user_id'] == 1); // User ID 1 is super admin

// Handle actions with PRG pattern
$message = '';
if (isset($_GET['message'])) {
    $message = htmlspecialchars($_GET['message']);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $user_role === 'admin') {
    if (isset($_POST['add_user'])) {
        $username = sanitize($_POST['username']);
        $password = $_POST['password'];
        $role = sanitize($_POST['role']);

        // Check if username already exists
        $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $check->bind_param("s", $username);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            redirect('manage_users.php?message=' . urlencode("Username already exists!"));
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $hashed_password, $role);
            if ($stmt->execute()) {
                redirect('manage_users.php?message=' . urlencode("User added successfully!"));
            } else {
                redirect('manage_users.php?message=' . urlencode("Error adding user!"));
            }
        }
    } elseif (isset($_POST['update_user'])) {
        $id = intval($_POST['user_id']);
        $username = sanitize($_POST['username']);
        $role = sanitize($_POST['role']);

        // Don't allow editing super admin (ID 1) unless you are super admin
        if ($id == 1 && $_SESSION['user_id'] != 1) {
            redirect('manage_users.php?message=' . urlencode("You cannot edit super admin account!"));
        } else {
            $stmt = $conn->prepare("UPDATE users SET username = ?, role = ? WHERE id = ?");
            $stmt->bind_param("ssi", $username, $role, $id);
            if ($stmt->execute()) {
                redirect('manage_users.php?message=' . urlencode("User updated successfully!"));
            } else {
                redirect('manage_users.php?message=' . urlencode("Error updating user!"));
            }
        }
    } elseif (isset($_POST['change_password'])) {
        $id = intval($_POST['user_id']);
        $new_password = $_POST['new_password'];
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        // Don't allow changing super admin password (ID 1) unless you are super admin
        if ($id == 1 && $_SESSION['user_id'] != 1) {
            redirect('manage_users.php?message=' . urlencode("You cannot change super admin password!"));
        } else {
            $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->bind_param("si", $hashed_password, $id);
            if ($stmt->execute()) {
                redirect('manage_users.php?message=' . urlencode("Password changed successfully!"));
            } else {
                redirect('manage_users.php?message=' . urlencode("Error changing password!"));
            }
        }
    } elseif (isset($_POST['delete_user'])) {
        $id = intval($_POST['user_id']);

        // Don't allow deleting the current user
        if ($id == $_SESSION['user_id']) {
            redirect('manage_users.php?message=' . urlencode("You cannot delete your own account!"));
        }
        // Don't allow deleting super admin (ID 1) unless you are the super admin
        elseif ($id == 1 && $_SESSION['user_id'] != 1) {
            redirect('manage_users.php?message=' . urlencode("You cannot delete the super admin account!"));
        } else {
            $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                redirect('manage_users.php?message=' . urlencode("User deleted successfully!"));
            } else {
                redirect('manage_users.php?message=' . urlencode("Error deleting user!"));
            }
        }
    }
}

// Get admin users
$admin_users = $conn->query("SELECT * FROM users WHERE role IN ('admin', 'editor') ORDER BY created_at DESC");

// Get editors
$editors = $conn->query("SELECT * FROM users WHERE role = 'editor' ORDER BY created_at DESC");

// Get public users
$public_users = $conn->query("SELECT * FROM users WHERE role = 'public_user' ORDER BY created_at DESC");

// Note: This page manages users from the 'users' table
// Public user registration functionality would be separate
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Media For Life Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <?php include 'sidebar.php'; ?>
        
        <!-- Main content wrapper with proper flex layout -->
        <div class="flex-1 lg:ml-64 relative w-full min-w-0">
            <?php include 'admin_header.php'; renderAdminHeader('User Management'); ?>
            <?php renderAdminBodyStart('from-blue-50 to-indigo-50'); ?>
            <!-- Header Card -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-xl shadow-lg p-6 mb-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold mb-2">👥 User Management</h1>
                        <p class="text-blue-100">Manage system users and their access levels</p>
                    </div>
                    <div class="hidden md:block">
                        <svg class="w-16 h-16 text-white opacity-20" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <?php
                // Get counts for statistics
                $admin_users_count = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
                $admin_count = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'admin'")->fetch_assoc()['count'];
                $editor_count = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'editor'")->fetch_assoc()['count'];
                $public_count = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'public_user'")->fetch_assoc()['count'];
                ?>
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center">
                        <div class="bg-blue-100 rounded-lg p-3">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Admin Users</p>
                            <p class="text-2xl font-bold text-gray-900"><?php echo $admin_users_count; ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center">
                        <div class="bg-red-100 rounded-lg p-3">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Administrators</p>
                            <p class="text-2xl font-bold text-gray-900"><?php echo $admin_count; ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center">
                        <div class="bg-green-100 rounded-lg p-3">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Editors</p>
                            <p class="text-2xl font-bold text-gray-900"><?php echo $editor_count; ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center">
                        <div class="bg-purple-100 rounded-lg p-3">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Public Users</p>
                            <p class="text-2xl font-bold text-gray-900"><?php echo $public_count; ?></p>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Users Management -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <!-- Tab Navigation -->
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-semibold text-gray-800 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                            </svg>
                            User Management
                        </h2>
                        <?php if ($user_role === 'admin'): ?>
                        <button onclick="showAddUserModal()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-200">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Add Admin User
                        </button>
                        <?php endif; ?>
                    </div>

                    <!-- Tab Navigation -->
                    <div class="mt-4">
                        <nav class="flex space-x-1" aria-label="Tabs">
                            <button onclick="showTab('admin')" id="adminTab" class="bg-white text-blue-600 border-blue-600 px-4 py-2 rounded-md text-sm font-medium border">
                                Admin Users
                            </button>
                            <button onclick="showTab('editors')" id="editorsTab" class="bg-gray-100 text-gray-600 border-gray-300 px-4 py-2 rounded-md text-sm font-medium border">
                                Editors
                            </button>
                            <button onclick="showTab('public')" id="publicTab" class="bg-gray-100 text-gray-600 border-gray-300 px-4 py-2 rounded-md text-sm font-medium border">
                                Public Users
                            </button>
                        </nav>
                    </div>
                </div>

                <div class="p-6">
                    <?php if ($message): ?>
                        <div class="mb-6 bg-blue-50 border border-blue-200 rounded-md p-4">
                            <p class="text-blue-800"><?php echo $message; ?></p>
                        </div>
                    <?php endif; ?>

                    <!-- Admin Users Tab Content -->
                    <div id="adminTabContent" class="tab-content">
                        <div class="mb-4">
                            <p class="text-gray-600"><?php echo $user_role === 'admin' ? 'Manage administrator and editor accounts with system access' : 'View administrator and editor accounts'; ?></p>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                   <tr>
                                       <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Avatar</th>
                                       <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Username</th>
                                       <?php if ($user_role === 'admin'): ?>
                                       <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                       <?php endif; ?>
                                       <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                                       <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                                       <?php if ($user_role === 'admin'): ?>
                                       <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                       <?php endif; ?>
                                   </tr>
                               </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php
                                    $admin_users->data_seek(0); // Reset pointer
                                    while ($user = $admin_users->fetch_assoc()):
                                    ?>
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="w-10 h-10 rounded-full overflow-hidden bg-gray-200 flex items-center justify-center">
                                                    <?php if (!empty($user['profile_image'])): ?>
                                                        <img src="../<?php echo htmlspecialchars($user['profile_image']); ?>" alt="Avatar" class="w-full h-full object-cover">
                                                    <?php else: ?>
                                                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                                        </svg>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($user['username']); ?></div>
                                            </td>
                                            <?php if ($user_role === 'admin'): ?>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900"><?php echo htmlspecialchars($user['email'] ?? ''); ?></div>
                                            </td>
                                            <?php endif; ?>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center space-x-2">
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo $user['role'] == 'admin' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800'; ?>">
                                                        <?php echo ucfirst($user['role']); ?>
                                                    </span>
                                                    <?php if ($user['id'] == 1): ?>
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                            </svg>
                                                            Super Admin
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <?php echo date('M j, Y', strtotime($user['created_at'])); ?>
                                            </td>
                                            <?php if ($user_role === 'admin'): ?>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex space-x-2">
                                                    <?php if ($user['id'] != 1): ?>
                                                        <button onclick="editUser(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['username']); ?>', '<?php echo $user['role']; ?>')" class="text-blue-600 hover:text-blue-900">Edit</button>
                                                    <?php else: ?>
                                                        <button disabled class="text-gray-400 cursor-not-allowed" title="Super admin cannot be edited">Edit</button>
                                                    <?php endif; ?>
                                                    <?php if ($user['id'] != 1): ?>
                                                        <button onclick="changePassword(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['username']); ?>')" class="text-green-600 hover:text-green-900">Password</button>
                                                    <?php else: ?>
                                                        <button disabled class="text-gray-400 cursor-not-allowed" title="Super admin password cannot be changed">Password</button>
                                                    <?php endif; ?>
                                                    <?php if ($user['id'] != 1): ?>
                                                        <button onclick="deleteUser(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['username']); ?>')" class="text-red-600 hover:text-red-900">Delete</button>
                                                    <?php else: ?>
                                                        <button disabled class="text-gray-400 cursor-not-allowed" title="Super admin cannot be deleted">Delete</button>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <?php endif; ?>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Editors Tab Content -->
                    <div id="editorsTabContent" class="tab-content hidden">
                        <div class="mb-4">
                            <p class="text-gray-600"><?php echo $user_role === 'admin' ? 'Manage editor accounts with content editing access' : 'View editor accounts'; ?></p>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                   <tr>
                                       <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Avatar</th>
                                       <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Username</th>
                                       <?php if ($user_role === 'admin'): ?>
                                       <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                       <?php endif; ?>
                                       <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                                       <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                                       <?php if ($user_role === 'admin'): ?>
                                       <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                       <?php endif; ?>
                                   </tr>
                               </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php
                                    $editors->data_seek(0); // Reset pointer
                                    while ($user = $editors->fetch_assoc()):
                                    ?>
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="w-10 h-10 rounded-full overflow-hidden bg-gray-200 flex items-center justify-center">
                                                    <?php if (!empty($user['profile_image'])): ?>
                                                        <img src="../<?php echo htmlspecialchars($user['profile_image']); ?>" alt="Avatar" class="w-full h-full object-cover">
                                                    <?php else: ?>
                                                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                                        </svg>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($user['username']); ?></div>
                                            </td>
                                            <?php if ($user_role === 'admin'): ?>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900"><?php echo htmlspecialchars($user['email'] ?? ''); ?></div>
                                            </td>
                                            <?php endif; ?>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                    Editor
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <?php echo date('M j, Y', strtotime($user['created_at'])); ?>
                                            </td>
                                            <?php if ($user_role === 'admin'): ?>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex space-x-2">
                                                    <button onclick="editUser(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['username']); ?>', '<?php echo $user['role']; ?>')" class="text-blue-600 hover:text-blue-900">Edit</button>
                                                    <button onclick="changePassword(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['username']); ?>')" class="text-green-600 hover:text-green-900">Password</button>
                                                    <button onclick="deleteUser(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['username']); ?>')" class="text-red-600 hover:text-red-900">Delete</button>
                                                </div>
                                            </td>
                                            <?php endif; ?>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Public Users Tab Content -->
                    <div id="publicTabContent" class="tab-content hidden">
                        <div class="mb-4">
                            <p class="text-gray-600">View public user accounts</p>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                   <tr>
                                       <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Avatar</th>
                                       <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Username</th>
                                       <?php if ($user_role === 'admin'): ?>
                                       <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                       <?php endif; ?>
                                       <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                                       <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                                       <?php if ($user_role === 'admin'): ?>
                                       <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                       <?php endif; ?>
                                   </tr>
                               </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php
                                    $public_users->data_seek(0); // Reset pointer
                                    while ($user = $public_users->fetch_assoc()):
                                    ?>
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="w-10 h-10 rounded-full overflow-hidden bg-gray-200 flex items-center justify-center">
                                                    <?php if (!empty($user['profile_image'])): ?>
                                                        <img src="../<?php echo htmlspecialchars($user['profile_image']); ?>" alt="Avatar" class="w-full h-full object-cover">
                                                    <?php else: ?>
                                                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                                        </svg>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($user['username']); ?></div>
                                            </td>
                                            <?php if ($user_role === 'admin'): ?>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900"><?php echo htmlspecialchars($user['email'] ?? ''); ?></div>
                                            </td>
                                            <?php endif; ?>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                                    Public User
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <?php echo date('M j, Y', strtotime($user['created_at'])); ?>
                                            </td>
                                            <?php if ($user_role === 'admin'): ?>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex space-x-2">
                                                    <button onclick="editUser(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['username']); ?>', '<?php echo $user['role']; ?>')" class="text-blue-600 hover:text-blue-900">Edit</button>
                                                    <button onclick="changePassword(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['username']); ?>')" class="text-green-600 hover:text-green-900">Password</button>
                                                    <button onclick="deleteUser(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['username']); ?>')" class="text-red-600 hover:text-red-900">Delete</button>
                                                </div>
                                            </td>
                                            <?php endif; ?>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </main>
    </div>

    <!-- Add User Modal -->
    <div id="addUserModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-4 sm:p-5 border w-[90%] sm:w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Add New User</h3>
                <form action="" method="post">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                        <input type="text" name="username" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                        <input type="password" name="password" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                        <select name="role" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="admin">Admin</option>
                            <option value="editor">Editor</option>
                            <option value="public_user">Public User</option>
                        </select>
                    </div>
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400">Cancel</button>
                        <button type="submit" name="add_user" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Add User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div id="editUserModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-4 sm:p-5 border w-[90%] sm:w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Edit User</h3>
                <form action="" method="post">
                    <input type="hidden" name="user_id" id="edit_user_id">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                        <input type="text" name="username" id="edit_username" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                        <select name="role" id="edit_role" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="admin">Admin</option>
                            <option value="editor">Editor</option>
                            <option value="public_user">Public User</option>
                        </select>
                    </div>
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400">Cancel</button>
                        <button type="submit" name="update_user" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Update User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Change Password Modal -->
    <div id="changePasswordModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-4 sm:p-5 border w-[90%] sm:w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Change Password</h3>
                <p class="text-sm text-gray-600 mb-4">Changing password for: <span id="password_username" class="font-medium"></span></p>
                <form action="" method="post">
                    <input type="hidden" name="user_id" id="password_user_id">
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                        <input type="password" name="new_password" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="flex flex-col sm:flex-row justify-end gap-2 sm:gap-3">
                        <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400">Cancel</button>
                        <button type="submit" name="change_password" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">Change Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete User Confirmation Modal -->
    <div id="deleteUserModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-4 sm:p-5 border w-[90%] sm:w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3 text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                    <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                    </svg>
                </div>
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-2">Delete User</h3>
                <p class="text-sm text-gray-500 mb-4">Are you sure you want to delete user <span id="delete_username" class="font-medium text-gray-900"></span>? This action cannot be undone.</p>
                <form id="deleteUserForm" action="" method="post" class="flex flex-col sm:flex-row justify-center gap-2 sm:gap-3">
                    <input type="hidden" name="user_id" id="delete_user_id">
                    <input type="hidden" name="delete_user" value="1">
                    <button type="button" onclick="closeDeleteUserModal()" class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400 w-full sm:w-auto">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 w-full sm:w-auto">Delete User</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function showTab(tab) {
            // Hide all tab contents
            document.getElementById('adminTabContent').classList.add('hidden');
            document.getElementById('editorsTabContent').classList.add('hidden');
            document.getElementById('publicTabContent').classList.add('hidden');

            // Show selected tab content
            document.getElementById(tab + 'TabContent').classList.remove('hidden');

            // Reset all tab buttons
            document.getElementById('adminTab').className = 'bg-gray-100 text-gray-600 border-gray-300 px-4 py-2 rounded-md text-sm font-medium border';
            document.getElementById('editorsTab').className = 'bg-gray-100 text-gray-600 border-gray-300 px-4 py-2 rounded-md text-sm font-medium border';
            document.getElementById('publicTab').className = 'bg-gray-100 text-gray-600 border-gray-300 px-4 py-2 rounded-md text-sm font-medium border';

            // Set active tab button
            document.getElementById(tab + 'Tab').className = 'bg-white text-blue-600 border-blue-600 px-4 py-2 rounded-md text-sm font-medium border';
        }

        function showAddUserModal() {
            document.getElementById('addUserModal').classList.remove('hidden');
        }

        function editUser(id, username, role) {
            document.getElementById('edit_user_id').value = id;
            document.getElementById('edit_username').value = username;
            const select = document.getElementById('edit_role');
            select.value = role;
            // Ensure the correct option is selected
            for (let option of select.options) {
                option.selected = option.value === role;
            }
            document.getElementById('editUserModal').classList.remove('hidden');
        }

        function changePassword(id, username) {
            document.getElementById('password_user_id').value = id;
            document.getElementById('password_username').textContent = username;
            document.getElementById('changePasswordModal').classList.remove('hidden');
        }

        function deleteUser(id, username) {
            document.getElementById('delete_user_id').value = id;
            document.getElementById('delete_username').textContent = username;
            document.getElementById('deleteUserModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('addUserModal').classList.add('hidden');
            document.getElementById('editUserModal').classList.add('hidden');
            document.getElementById('changePasswordModal').classList.add('hidden');
            document.getElementById('deleteUserModal').classList.add('hidden');
        }

        function closeDeleteUserModal() {
            document.getElementById('deleteUserModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modals = ['addUserModal', 'editUserModal', 'changePasswordModal', 'deleteUserModal'];
            modals.forEach(modalId => {
                const modal = document.getElementById(modalId);
                if (event.target == modal) {
                    modal.classList.add('hidden');
                }
            });
        }
    </script>
    <?php renderAdminBodyEnd(); ?>
        </div>
    </div>
</body>
</html>
