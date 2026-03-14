<?php
// Database test script
include '../config.php';

echo "=== Database Connection Test ===\n\n";

// Test connection
$conn = new mysqli($config['host'], $config['user'], $config['pass'], $config['db']);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error . "\n");
}
echo "✓ Database connection successful\n\n";

// Test videos table exists and describe it
$result = $conn->query("DESCRIBE videos");
if (!$result) {
    echo "✗ Videos table does not exist or error: " . $conn->error . "\n";
    $conn->close();
    exit(1);
}

echo "=== Videos Table Schema ===\n";
while ($row = $result->fetch_assoc()) {
    echo "- {$row['Field']} ({$row['Type']}) " . ($row['Null'] === 'NO' ? 'NOT NULL' : 'NULL') . "\n";
}
echo "\n";

// Count videos
$result2 = $conn->query("SELECT COUNT(*) as count FROM videos");
if ($result2) {
    $row = $result2->fetch_assoc();
    echo "Total videos in database: {$row['count']}\n\n";
} else {
    echo "✗ Error querying videos table: " . $conn->error . "\n";
}

// Test categories table
$result3 = $conn->query("SELECT COUNT(*) as count FROM categories WHERE type='video'");
if ($result3) {
    $row = $result3->fetch_assoc();
    echo "Total video categories: {$row['count']}\n\n";
} else {
    echo "✗ Error querying categories table: " . $conn->error . "\n";
}

// Test insert query (dry run)
echo "=== Testing INSERT Query (Dry Run) ===\n";
$test_title = "Test Video " . time();
$test_description = "This is a test video";
$test_video_url = "uploads/videos/test.mp4";
$test_thumbnail = "uploads/images/test.jpg";
$test_category_id = 1;

$sql = "INSERT INTO videos (title, description, video_url, thumbnail, category_id) VALUES ('$test_title', '$test_description', '$test_video_url', '$test_thumbnail', $test_category_id)";
echo "Query: $sql\n";
echo "Note: This query will NOT be executed (dry run only)\n\n";

$conn->close();
echo "=== Test Complete ===\n";
?>
