<?php include '../config.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users Table Check</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold mb-6">Users Table Structure Check</h1>
        
        <?php
        // Check table structure
        echo "<div class='bg-white p-6 rounded-lg shadow mb-6'>";
        echo "<h2 class='text-xl font-semibold mb-4'>Current Table Structure:</h2>";
        
        $result = $conn->query("DESCRIBE users");
        if ($result) {
            echo "<table class='w-full border-collapse border border-gray-300'>";
            echo "<tr class='bg-gray-100'>";
            echo "<th class='border border-gray-300 px-4 py-2 text-left'>Field</th>";
            echo "<th class='border border-gray-300 px-4 py-2 text-left'>Type</th>";
            echo "<th class='border border-gray-300 px-4 py-2 text-left'>Null</th>";
            echo "<th class='border border-gray-300 px-4 py-2 text-left'>Key</th>";
            echo "</tr>";
            
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td class='border border-gray-300 px-4 py-2'>" . htmlspecialchars($row['Field']) . "</td>";
                echo "<td class='border border-gray-300 px-4 py-2'>" . htmlspecialchars($row['Type']) . "</td>";
                echo "<td class='border border-gray-300 px-4 py-2'>" . htmlspecialchars($row['Null']) . "</td>";
                echo "<td class='border border-gray-300 px-4 py-2'>" . htmlspecialchars($row['Key']) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
        echo "</div>";

        // Check existing users
        echo "<div class='bg-white p-6 rounded-lg shadow mb-6'>";
        echo "<h2 class='text-xl font-semibold mb-4'>Existing Users:</h2>";
        
        $result = $conn->query("SELECT id, username, email, role, full_name, is_active, last_login FROM users ORDER BY id");
        if ($result && $result->num_rows > 0) {
            echo "<table class='w-full border-collapse border border-gray-300'>";
            echo "<tr class='bg-gray-100'>";
            echo "<th class='border border-gray-300 px-4 py-2 text-left'>ID</th>";
            echo "<th class='border border-gray-300 px-4 py-2 text-left'>Username</th>";
            echo "<th class='border border-gray-300 px-4 py-2 text-left'>Email</th>";
            echo "<th class='border border-gray-300 px-4 py-2 text-left'>Role</th>";
            echo "<th class='border border-gray-300 px-4 py-2 text-left'>Full Name</th>";
            echo "<th class='border border-gray-300 px-4 py-2 text-left'>Active</th>";
            echo "<th class='border border-gray-300 px-4 py-2 text-left'>Last Login</th>";
            echo "</tr>";
            
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td class='border border-gray-300 px-4 py-2'>" . htmlspecialchars($row['id']) . "</td>";
                echo "<td class='border border-gray-300 px-4 py-2'>" . htmlspecialchars($row['username']) . "</td>";
                echo "<td class='border border-gray-300 px-4 py-2'>" . htmlspecialchars($row['email'] ?? 'NULL') . "</td>";
                echo "<td class='border border-gray-300 px-4 py-2'>" . htmlspecialchars($row['role']) . "</td>";
                echo "<td class='border border-gray-300 px-4 py-2'>" . htmlspecialchars($row['full_name'] ?? 'NULL') . "</td>";
                echo "<td class='border border-gray-300 px-4 py-2'>" . ($row['is_active'] ? 'Yes' : 'No') . "</td>";
                echo "<td class='border border-gray-300 px-4 py-2'>" . htmlspecialchars($row['last_login'] ?? 'Never') . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p class='text-red-600'>No users found in the database.</p>";
        }
        echo "</div>";

        // Check for missing columns
        echo "<div class='bg-white p-6 rounded-lg shadow mb-6'>";
        echo "<h2 class='text-xl font-semibold mb-4'>Required Columns Check:</h2>";
        
        $required_columns = ['id', 'username', 'email', 'password', 'full_name', 'role', 'is_active', 'last_login'];
        $result = $conn->query("SHOW COLUMNS FROM users");
        $existing_columns = [];
        
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $existing_columns[] = $row['Field'];
            }
        }
        
        foreach ($required_columns as $column) {
            if (in_array($column, $existing_columns)) {
                echo "<p class='text-green-600'>✅ $column - EXISTS</p>";
            } else {
                echo "<p class='text-red-600'>❌ $column - MISSING</p>";
            }
        }
        echo "</div>";
        ?>

        <div class="bg-yellow-50 border border-yellow-200 p-6 rounded-lg">
            <h2 class="text-xl font-semibold mb-4 text-yellow-800">🔧 Fix Instructions:</h2>
            <ol class="list-decimal list-inside space-y-2 text-yellow-700">
                <li>If any columns are marked as MISSING, run the SQL script: <code class="bg-yellow-100 px-2 py-1 rounded">fix_users_table.sql</code></li>
                <li>Access your InfinityFree database via phpMyAdmin</li>
                <li>Import the SQL file to update the table structure</li>
                <li>Test login with these credentials:</li>
                <ul class="list-disc list-inside ml-6 mt-2">
                    <li><strong>Admin:</strong> username: admin, password: admin123</li>
                    <li><strong>Editor:</strong> username: editor, password: editor123</li>
                    <li><strong>Public User:</strong> username: user, password: user123</li>
                </ul>
            </ol>
        </div>

        <div class="mt-6">
            <a href="<?php echo BASE_URL; ?>" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">← Back to Home</a>
        </div>
    </div>
</body>
</html>
