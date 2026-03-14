<?php
// mark_all_notifications_read.php
session_start();
require_once '../config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

// Mark all unread activities as read for current user
$user_id = $_SESSION['user_id'];
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

if ($is_admin) {
    // Admins can mark all activities as read
    $stmt = $conn->prepare("
        INSERT IGNORE INTO activity_reads (user_id, activity_id)
        SELECT ?, a.id FROM activities a
        LEFT JOIN activity_reads ar ON a.id = ar.activity_id AND ar.user_id = ?
        WHERE ar.id IS NULL
    ");
    $stmt->bind_param("ii", $user_id, $user_id);
} else {
    // Editors can mark their own and system activities as read
    $stmt = $conn->prepare("
        INSERT IGNORE INTO activity_reads (user_id, activity_id)
        SELECT ?, a.id FROM activities a
        LEFT JOIN activity_reads ar ON a.id = ar.activity_id AND ar.user_id = ?
        WHERE (a.user_id = ? OR a.user_id = 0) AND ar.id IS NULL
    ");
    $stmt->bind_param("iii", $user_id, $user_id, $user_id);
}

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'All notifications marked as read',
        'affected_rows' => $stmt->affected_rows
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to mark notifications as read'
    ]);
}

$stmt->close();
$conn->close();
?>