<?php
include '../config.php';
include '../includes/activities.php';

header('Content-Type: application/json');

$user_id = $_SESSION['user_id'] ?? 0;

// Get recent unread activities (limit to 10)
$notifications = getRecentActivities($conn, $user_id, 10);

echo json_encode([
    'success' => true,
    'notifications' => $notifications
]);
?>