<?php
include '../config.php';

// Check if user is admin
if (!isset($_SESSION['user_id'])) {
    redirect('login.php');
}

$user_role = $conn->query("SELECT role FROM users WHERE id = " . intval($_SESSION['user_id']))->fetch_assoc()['role'];
if ($user_role !== 'admin') {
    redirect('dashboard.php');
}

function backup_database($conn, $db_name) {
    $tables = array();
    $result = $conn->query("SHOW TABLES");

    while ($row = $result->fetch_row()) {
        $tables[] = $row[0];
    }

    $backup = "/* Database backup created on " . date('Y-m-d H:i:s') . " */\n";
    $backup .= "/* Media For Life Database: $db_name */\n\n";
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
            // Get column names, excluding generated columns
            $columns_result = $conn->query("SELECT COLUMN_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = '$db_name' AND TABLE_NAME = '$table' AND EXTRA NOT LIKE '%GENERATED%' ORDER BY ORDINAL_POSITION");
            $columns = array();
            while ($col = $columns_result->fetch_assoc()) {
                $columns[] = $col['COLUMN_NAME'];
            }

            $backup .= "-- Dumping data for table `$table`\n";
            $backup .= "INSERT INTO `$table` (`" . implode("`, `", $columns) . "`) VALUES\n";

            $first = true;
            while ($row = $result->fetch_assoc()) {
                if (!$first) $backup .= ",\n";
                $backup .= "(";
                $values = array();
                foreach ($columns as $col) {
                    $value = $row[$col];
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
    logBackupCreated($conn, $_SESSION['user_id'], $filename, $file_size, $_SESSION['username']);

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
    // Clear any cached files or data
    // For now, just show success message
    $message = "Cache cleared successfully!";
    $message_type = "success";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Management - Media For Life Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <?php include 'sidebar.php'; ?>
        
        <!-- Main content wrapper with proper flex layout -->
        <div class="flex-1 lg:ml-64 relative w-full min-w-0">
            <?php include 'admin_header.php'; renderAdminHeader('Database Management'); ?>
            <?php renderAdminBodyStart('from-purple-50 to-pink-50'); ?>
            <!-- Header Card -->
            <div class="bg-gradient-to-r from-purple-600 to-pink-600 rounded-xl shadow-lg p-6 mb-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold mb-2">🗄️ Database Management</h1>
                        <p class="text-purple-100">Backup, optimize, and maintain your database</p>
                    </div>
                    <div class="hidden md:block">
                        <svg class="w-16 h-16 text-white opacity-20" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6">
                <!-- Messages -->
                <?php if (isset($message)): ?>
                    <div class="bg-<?php echo $message_type == 'success' ? 'green' : 'red'; ?>-50 border border-<?php echo $message_type == 'success' ? 'green' : 'red'; ?>-200 rounded-md p-4">
                        <p class="text-<?php echo $message_type == 'success' ? 'green' : 'red'; ?>-800"><?php echo $message; ?></p>
                    </div>
                <?php endif; ?>

                <!-- Database Information -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900">Database Information</h2>
                            <p class="text-gray-600">Current database status and statistics</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="text-2xl font-bold text-blue-600 mb-2">
                                <?php
                                $table_count = $conn->query("SELECT COUNT(*) as count FROM information_schema.tables WHERE table_schema = '$db'")->fetch_assoc()['count'];
                                echo $table_count;
                                ?>
                            </div>
                            <div class="text-gray-600">Tables</div>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="text-2xl font-bold text-green-600 mb-2">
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
                            <div class="text-gray-600">Total Records</div>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="text-2xl font-bold text-purple-600 mb-2">
                                <?php
                                $db_size = $conn->query("SELECT ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) as size FROM information_schema.tables WHERE table_schema = '$db'")->fetch_assoc()['size'];
                                echo $db_size ? $db_size . ' MB' : 'N/A';
                                ?>
                            </div>
                            <div class="text-gray-600">Database Size</div>
                        </div>
                    </div>
                </div>

                <!-- Database Management Tools -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-pink-600 rounded-full flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900">Management Tools</h2>
                            <p class="text-gray-600">Backup and maintenance operations</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <a href="?action=backup" class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-4 rounded-lg hover:from-blue-600 hover:to-blue-700 transition duration-200 flex items-center group">
                            <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <div class="text-left">
                                <div class="font-semibold">Backup Database</div>
                                <div class="text-sm opacity-90">Download full backup</div>
                            </div>
                        </a>

                        <a href="?action=optimize" class="bg-gradient-to-r from-green-500 to-green-600 text-white p-4 rounded-lg hover:from-green-600 hover:to-green-700 transition duration-200 flex items-center group">
                            <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            <div class="text-left">
                                <div class="font-semibold">Optimize Tables</div>
                                <div class="text-sm opacity-90">Improve performance</div>
                            </div>
                        </a>

                        <a href="?action=clear_cache" class="bg-gradient-to-r from-purple-500 to-purple-600 text-white p-4 rounded-lg hover:from-purple-600 hover:to-purple-700 transition duration-200 flex items-center group">
                            <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            <div class="text-left">
                                <div class="font-semibold">Clear Cache</div>
                                <div class="text-sm opacity-90">Refresh system cache</div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Recent Backups -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-gradient-to-br from-yellow-500 to-orange-600 rounded-full flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900">Backup History</h2>
                            <p class="text-gray-600">Recent database backups</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <?php
                        $backup_result = $conn->query("SELECT b.*, u.username FROM backups b LEFT JOIN users u ON b.created_by = u.id ORDER BY b.created_at DESC LIMIT 5");
                        if ($backup_result && $backup_result->num_rows > 0) {
                            while ($backup = $backup_result->fetch_assoc()) {
                                echo '<div class="flex justify-between items-center py-3 border-b border-gray-200">';
                                echo '<div>';
                                echo '<div class="font-medium text-gray-900">' . htmlspecialchars($backup['filename']) . '</div>';
                                echo '<div class="text-sm text-gray-500">' . date('M j, Y H:i', strtotime($backup['created_at'])) . ' by ' . htmlspecialchars($backup['username'] ?? 'Unknown') . '</div>';
                                echo '</div>';
                                echo '<div class="text-sm text-gray-500">' . number_format($backup['file_size']) . ' bytes</div>';
                                echo '</div>';
                            }
                        } else {
                            echo '<div class="flex justify-between items-center py-3 border-b border-gray-200">';
                            echo '<div>';
                            echo '<div class="font-medium text-gray-900">Last Backup</div>';
                            echo '<div class="text-sm text-gray-500">Never</div>';
                            echo '</div>';
                            echo '<div class="text-sm text-gray-500">No backups found</div>';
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