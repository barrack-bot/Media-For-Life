<?php
include '../config.php';
include '../includes/activities.php';

header('Content-Type: application/json');

$since = isset($_GET['since']) ? intval($_GET['since']) / 1000 : 0; // Convert milliseconds to seconds

// Get count of new activities since the given timestamp
$result = $conn->query("SELECT COUNT(*) as count FROM activities WHERE created_at > FROM_UNIXTIME($since) AND is_read = FALSE");
$new_count = $result->fetch_assoc()['count'];

echo json_encode([
    'success' => true,
    'new_count' => $new_count
]);
?>