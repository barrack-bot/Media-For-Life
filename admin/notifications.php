<?php
// notifications.php - Returns unread notification count
include '../config.php';
include '../includes/activities.php';

header('Content-Type: application/json');

// Get unread activities count
$user_id = $_SESSION['user_id'] ?? 0;
$unread_count = getUnreadActivitiesCount($conn, $user_id);

echo json_encode([
    'success' => true,
    'unread_count' => $unread_count
]);
?>