<?php
// Debug script to test file routing
include '../config.php';

echo "<!DOCTYPE html>";
echo "<html><head><title>Routing Debug</title></head><body>";
echo "<h1>File Routing Debug Test</h1>";

$request_uri = $_SERVER['REQUEST_URI'];
$parsed_url = parse_url($request_uri);
$path = $parsed_url['path'];

echo "<p><strong>Request URI:</strong> " . htmlspecialchars($request_uri) . "</p>";
echo "<p><strong>Parsed Path:</strong> " . htmlspecialchars($path) . "</p>";
echo "<p><strong>Current Working Directory:</strong> " . getcwd() . "</p>";
echo "<p><strong>Public Directory:</strong> " . __DIR__ . "</p>";

// Test database connection
if ($conn->connect_error) {
    echo "<p style='color: red;'>❌ Database connection failed: " . $conn->connect_error . "</p>";
} else {
    echo "<p style='color: green;'>✅ Database connection successful!</p>";
}

// Test file existence
$allowed_files = ['episode.php', 'read.php', 'videos.php', 'podcasts.php', 'blog.php', 'contact.php', 'subscribe.php'];
$file_name = basename($path, '.php');

echo "<h2>File Tests:</h2>";
foreach ($allowed_files as $file) {
    $full_path = __DIR__ . '/' . $file;
    $exists = file_exists($full_path);
    $readable = is_readable($full_path);
    echo "<p style='color: " . ($exists ? 'green' : 'red') . ";'>";
    echo "$file: " . ($exists ? "EXISTS" : "MISSING") . " - " . ($readable ? "READABLE" : "NOT READABLE");
    echo "</p>";
}

// Test specific file if requested
if (in_array($file_name . '.php', $allowed_files)) {
    echo "<h2>Testing: $file_name.php</h2>";
    $full_path = __DIR__ . '/' . $file_name . '.php';
    
    if (file_exists($full_path)) {
        echo "<p style='color: green;'>✅ File exists</p>";
        
        // Try to get first few lines
        $lines = file($full_path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        echo "<p><strong>First 5 lines:</strong></p>";
        echo "<pre style='background: #f0f0f0; padding: 10px;'>";
        for ($i = 0; $i < min(5, count($lines)); $i++) {
            echo htmlspecialchars($lines[$i]) . "\n";
        }
        echo "</pre>";
    } else {
        echo "<p style='color: red;'>❌ File does not exist</p>";
    }
}

echo "<hr>";
echo "<p><a href='" . BASE_URL . "'>← Back to Home</a></p>";
echo "</body></html>";
?>
