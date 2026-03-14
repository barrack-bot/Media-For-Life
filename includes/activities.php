<?php
// Activity tracking functions

if (!function_exists('logActivity')) {
function logActivity($conn, $user_id, $type, $title, $description = '', $related_id = null) {
    if ($user_id === 0) {
        $user_id = null; // Set user_id to NULL for system activities
    }
    $stmt = $conn->prepare("INSERT INTO activities (user_id, type, title, description, related_id) VALUES (?, ?, ?, ?, ?)");
    
    // Check if prepare() succeeded
    if ($stmt === false) {
        error_log("Failed to prepare statement in logActivity: " . $conn->error);
        return false;
    }
    
    $stmt->bind_param("isssi", $user_id, $type, $title, $description, $related_id);
    $stmt->execute();
    $stmt->close();
    return true;
}

function getRecentActivities($conn, $user_id, $limit = 10) {
    // Check if user is admin
    $is_admin = false;
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        $is_admin = true;
    }

    if ($is_admin) {
        // Admins see all activities with read status
        $stmt = $conn->prepare("
            SELECT a.*,
                   CASE WHEN ar.id IS NOT NULL THEN 1 ELSE 0 END as is_read,
                   COALESCE(u.username, u.full_name, 'System') as user_name
            FROM activities a
            LEFT JOIN activity_reads ar ON a.id = ar.activity_id AND ar.user_id = ?
            LEFT JOIN users u ON a.user_id = u.id
            ORDER BY a.created_at DESC LIMIT ?
        ");
        $stmt->bind_param("ii", $user_id, $limit);
    } else {
        // Editors see their own activities plus system activities with read status
        $stmt = $conn->prepare("
            SELECT a.*,
                   CASE WHEN ar.id IS NOT NULL THEN 1 ELSE 0 END as is_read,
                   COALESCE(u.username, u.full_name, 'System') as user_name
            FROM activities a
            LEFT JOIN activity_reads ar ON a.id = ar.activity_id AND ar.user_id = ?
            LEFT JOIN users u ON a.user_id = u.id
            WHERE a.user_id = ? OR a.user_id IS NULL
            ORDER BY a.created_at DESC LIMIT ?
        ");
        $stmt->bind_param("iii", $user_id, $user_id, $limit);
    }

    if ($stmt === false) {
        error_log("Failed to prepare statement in getRecentActivities: " . $conn->error);
        return [];
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $activities = [];
    while ($row = $result->fetch_assoc()) {
        $activities[] = $row;
    }
    $stmt->close();
    return $activities;
}

function getAllActivities($conn, $limit = 1000) {
    $user_id = $_SESSION['user_id'] ?? 0;

    $stmt = $conn->prepare("
        SELECT a.*,
               CASE WHEN ar.id IS NOT NULL THEN 1 ELSE 0 END as is_read,
               COALESCE(u.username, u.full_name, 'System') as user_name
        FROM activities a
        LEFT JOIN activity_reads ar ON a.id = ar.activity_id AND ar.user_id = ?
        LEFT JOIN users u ON a.user_id = u.id
        ORDER BY a.created_at DESC LIMIT ?
    ");

    if ($stmt === false) {
        error_log("Failed to prepare statement in getAllActivities: " . $conn->error);
        return [];
    }

    $stmt->bind_param("ii", $user_id, $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    $activities = [];
    while ($row = $result->fetch_assoc()) {
        $activities[] = $row;
    }
    $stmt->close();
    return $activities;
}

function getUnreadActivitiesCount($conn, $user_id) {
    // Check if user is admin
    $is_admin = false;
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        $is_admin = true;
    }

    if ($is_admin) {
        // Admins see all activities not read by them
        $stmt = $conn->prepare("
            SELECT COUNT(*) as count
            FROM activities a
            LEFT JOIN activity_reads ar ON a.id = ar.activity_id AND ar.user_id = ?
            WHERE ar.id IS NULL
        ");
        $stmt->bind_param("i", $user_id);
    } else {
        // Editors see their own activities plus system activities not read by them
        $stmt = $conn->prepare("
            SELECT COUNT(*) as count
            FROM activities a
            LEFT JOIN activity_reads ar ON a.id = ar.activity_id AND ar.user_id = ?
            WHERE (a.user_id = ? OR a.user_id IS NULL) AND ar.id IS NULL
        ");
        $stmt->bind_param("ii", $user_id, $user_id);
    }

    if ($stmt === false) {
        error_log("Failed to prepare statement in getUnreadActivitiesCount: " . $conn->error);
        return 0;
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $count = $result->fetch_assoc()['count'];
    $stmt->close();
    return $count;
}

function markActivitiesAsRead($conn, $user_id, $activity_ids = null) {
    // Check if user is admin
    $is_admin = false;
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        $is_admin = true;
    }

    if ($activity_ids) {
        // Mark specific activities as read for this user
        $values = [];
        $types = '';
        $params = [];

        foreach ($activity_ids as $activity_id) {
            $values[] = '(?, ?)';
            $types .= 'ii';
            $params[] = $user_id;
            $params[] = $activity_id;
        }

        $stmt = $conn->prepare("INSERT IGNORE INTO activity_reads (user_id, activity_id) VALUES " . implode(',', $values));

        if ($stmt === false) {
            error_log("Failed to prepare statement in markActivitiesAsRead: " . $conn->error);
            return false;
        }

        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $stmt->close();
    } else {
        // Mark all visible activities as read for this user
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
                WHERE (a.user_id = ? OR a.user_id IS NULL) AND ar.id IS NULL
            ");
            $stmt->bind_param("iii", $user_id, $user_id, $user_id);
        }

        if ($stmt === false) {
            error_log("Failed to prepare statement in markActivitiesAsRead: " . $conn->error);
            return false;
        }

        $stmt->execute();
        $stmt->close();
    }
    return true;
}

// Specific activity logging functions
function logNewComment($conn, $comment_id, $post_title) {
    $title = "New comment on: " . substr($post_title, 0, 50);
    $description = "A new comment was submitted and is awaiting approval.";
    
    // Log as system activity (user_id = 0 for system-wide activities)
    return logActivity($conn, 0, 'comment', $title, $description, $comment_id);
}

function logNewSubscriber($conn, $subscriber_email) {
    $title = "New newsletter subscriber";
    $description = "Email: " . $subscriber_email;
    
    // Log as system activity
    return logActivity($conn, 0, 'subscriber', $title, $description);
}

function logNewContactMessage($conn, $message_id, $sender_name) {
    $title = "New contact message";
    $description = "From: " . $sender_name;
    
    // Log as system activity
    return logActivity($conn, 0, 'contact', $title, $description, $message_id);
}

function logPostLike($conn, $post_title) {
    $title = "Post liked: " . substr($post_title, 0, 50);
    $description = "Someone liked this post.";
    
    // Log as system activity
    return logActivity($conn, 0, 'post_like', $title, $description);
}

function logAdminLogin($conn, $user_id, $username) {
    $title = "Admin login";
    $description = "Administrator " . $username . " logged into the system.";
    return logActivity($conn, $user_id, 'admin_login', $title, $description);
}

function logAdminLogout($conn, $user_id, $username) {
    $title = "Admin logout";
    $description = "Administrator " . $username . " logged out of the system.";
    return logActivity($conn, $user_id, 'admin_logout', $title, $description);
}

function logContentCreated($conn, $user_id, $content_type, $title, $content_id) {
    $title_text = ucfirst($content_type) . " created: " . substr($title, 0, 50);
    $description = "New " . $content_type . " has been added to the website.";
    return logActivity($conn, $user_id, 'content_created', $title_text, $description, $content_id);
}

function logContentUpdated($conn, $user_id, $content_type, $title, $content_id) {
    $title_text = ucfirst($content_type) . " updated: " . substr($title, 0, 50);
    $description = "Existing " . $content_type . " has been modified.";
    return logActivity($conn, $user_id, 'content_updated', $title_text, $description, $content_id);
}

function logContentViewed($conn, $user_id, $content_type, $title, $content_id) {
    $title_text = ucfirst($content_type) . " viewed: " . substr($title, 0, 50);
    $description = "Content received a view.";
    return logActivity($conn, $user_id, 'content_view', $title_text, $description, $content_id);
}

function logSettingsChanged($conn, $user_id, $admin_username) {
    $title = "Settings updated";
    $description = "System settings were modified by " . $admin_username . ".";
    return logActivity($conn, $user_id, 'settings_changed', $title, $description);
}

function logBackupCreated($conn, $user_id, $filename, $file_size, $admin_username) {
    $title = "Database backup created";
    $description = "Backup file: " . $filename . " (" . number_format($file_size) . " bytes) created by " . $admin_username . ".";
    return logActivity($conn, $user_id, 'backup_created', $title, $description);
}
}
?>
