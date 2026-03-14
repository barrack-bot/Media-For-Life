<?php
include '../config.php';

header('Content-Type: application/json');

$postId = intval($_GET['id'] ?? 0);

if ($postId <= 0) {
    http_response_code(400);
    exit(json_encode(['success' => false, 'error' => 'Invalid post ID']));
}

$result = $conn->query("SELECT id, title, content, thumbnail FROM posts WHERE id = $postId");

if ($result->num_rows === 0) {
    http_response_code(404);
    exit(json_encode(['success' => false, 'error' => 'Post not found']));
}

$post = $result->fetch_assoc();

// Extract excerpt from content
$excerpt = strip_tags($post['content']);
$excerpt = substr($excerpt, 0, 200);
if (strlen($post['content']) > 200) {
    $excerpt .= '...';
}

// Handle thumbnail path
$thumbnail = $post['thumbnail'];
if ($thumbnail && strpos($thumbnail, 'uploads/') === 0) {
    $thumbnail = '../' . $thumbnail;
}

echo json_encode([
    'success' => true,
    'title' => $post['title'],
    'excerpt' => $excerpt,
    'thumbnail' => $thumbnail
]);
?>
