<?php
include '../config.php';
include '../includes/activities.php';
header('Content-Type: application/json');

$action = $_REQUEST['action'] ?? '';
$post_id = intval($_REQUEST['post_id'] ?? 0);
$user_ip = $_SERVER['REMOTE_ADDR'];

if (!$post_id) {
    echo json_encode(['success' => false, 'message' => 'Invalid post ID']);
    exit;
}

switch ($action) {
    case 'like':
        // Get post title for activity logging
        $post_result = $conn->query("SELECT title FROM posts WHERE id = $post_id");
        $post_title = $post_result->fetch_assoc()['title'];

        // Check if user already liked this post
        $check_like = $conn->prepare("SELECT id FROM post_likes WHERE post_id = ? AND user_ip = ?");
        $check_like->bind_param("is", $post_id, $user_ip);
        $check_like->execute();
        $result = $check_like->get_result();

        if ($result->num_rows > 0) {
            // Unlike
            $stmt = $conn->prepare("DELETE FROM post_likes WHERE post_id = ? AND user_ip = ?");
            $stmt->bind_param("is", $post_id, $user_ip);
            $stmt->execute();
            $liked = false;
        } else {
            // Like - log activity
            $stmt = $conn->prepare("INSERT INTO post_likes (post_id, user_ip) VALUES (?, ?)");
            $stmt->bind_param("is", $post_id, $user_ip);
            $stmt->execute();
            $liked = true;

            // Log activity for new like
            logPostLike($conn, $post_title);
        }

        // Get updated like count
        $count_result = $conn->query("SELECT COUNT(*) as count FROM post_likes WHERE post_id = $post_id");
        $like_count = $count_result->fetch_assoc()['count'];

        echo json_encode([
            'success' => true,
            'liked' => $liked,
            'like_count' => $like_count
        ]);
        break;

    case 'add_comment':
        // Check if user is logged in
        if (!isset($_SESSION['public_user_id'])) {
            echo json_encode(['success' => false, 'message' => 'You must be logged in to comment']);
            exit;
        }

        $user_id = $_SESSION['public_user_id'];
        $comment_text = sanitize($_POST['comment_text'] ?? '');

        if (empty($comment_text)) {
            echo json_encode(['success' => false, 'message' => 'Comment is required']);
            exit;
        }

        // Get post title for activity logging
        $post_result = $conn->query("SELECT title FROM posts WHERE id = $post_id");
        $post_title = $post_result->fetch_assoc()['title'];

        $stmt = $conn->prepare("INSERT INTO post_comments (post_id, user_id, comment_text) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $post_id, $user_id, $comment_text);

        if ($stmt->execute()) {
            $comment_id = $conn->insert_id;

            // Log activity for new comment
            logNewComment($conn, $comment_id, $post_title);

            // Get updated comment count
            $count_result = $conn->query("SELECT COUNT(*) as count FROM post_comments WHERE post_id = $post_id AND is_approved = TRUE");
            $comment_count = $count_result->fetch_assoc()['count'];

            echo json_encode([
                'success' => true,
                'comment_id' => $comment_id,
                'comment_count' => $comment_count,
                'message' => 'Comment submitted and awaiting approval'
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to submit comment']);
        }
        break;

    case 'get_comments':
        $comments = $conn->query("SELECT pc.*, pu.full_name, pu.username FROM post_comments pc LEFT JOIN users pu ON pc.user_id = pu.id WHERE pc.post_id = $post_id AND pc.is_approved = TRUE ORDER BY pc.created_at DESC");

        $comments_array = [];
        while ($comment = $comments->fetch_assoc()) {
            $author_name = !empty($comment['full_name']) ? $comment['full_name'] : (!empty($comment['author_name']) ? $comment['author_name'] : 'Anonymous');
            $comments_array[] = [
                'id' => $comment['id'],
                'author_name' => htmlspecialchars($author_name),
                'comment_text' => htmlspecialchars($comment['comment_text']),
                'created_at' => date('M j, Y g:i A', strtotime($comment['created_at']))
            ];
        }

        echo json_encode([
            'success' => true,
            'comments' => $comments_array
        ]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?>