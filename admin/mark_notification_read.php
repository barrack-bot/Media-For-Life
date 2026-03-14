<?php
include '../config.php';
include '../includes/activities.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'] ?? 0;
    $activity_id = intval($_POST['activity_id'] ?? 0);

    if ($activity_id > 0 && $user_id > 0) {
        markActivitiesAsRead($conn, $user_id, [$activity_id]);
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid activity ID or user']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>