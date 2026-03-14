<?php include '../config.php';

header('Content-Type: application/json');

// Get search query
$query = isset($_GET['q']) ? trim($_GET['q']) : '';
$category = isset($_GET['category']) ? intval($_GET['category']) : 'all';

if (empty($query)) {
    echo json_encode(['success' => false, 'message' => 'Empty search query']);
    exit;
}

try {
    // Build search query
    $searchQuery = "
        SELECT p.*, c.name as category,
               (SELECT COUNT(*) FROM post_likes WHERE post_id = p.id) as likes_count,
               (SELECT COUNT(*) FROM post_comments WHERE post_id = p.id AND is_approved = TRUE) as comments_count,
               MATCH(p.title, p.content) AGAINST(? IN NATURAL LANGUAGE MODE) as relevance_score
        FROM posts p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE MATCH(p.title, p.content) AGAINST(? IN NATURAL LANGUAGE MODE)
    ";
    
    $params = [$query, $query];
    
    // Add category filter if specified
    if ($category !== 'all') {
        $searchQuery .= " AND p.category_id = ?";
        $params[] = $category;
    }
    
    $searchQuery .= " ORDER BY relevance_score DESC, p.created_at DESC LIMIT 20";
    
    $stmt = $conn->prepare($searchQuery);
    
    // Bind parameters dynamically
    $types = str_repeat('s', count($params));
    $stmt->bind_param($types, ...$params);
    
    $stmt->execute();
    $results = $stmt->get_result();
    
    $posts = [];
    while ($row = $results->fetch_assoc()) {
        // Create excerpt with highlighted search terms
        $content = strip_tags($row['content']);
        $excerpt = substr($content, 0, 150);
        if (strlen($content) > 150) {
            $excerpt .= '...';
        }
        
        $posts[] = [
            'id' => $row['id'],
            'title' => $row['title'],
            'excerpt' => $excerpt,
            'content' => $row['content'],
            'category' => $row['category'],
            'category_id' => $row['category_id'],
            'thumbnail' => $row['thumbnail'],
            'views' => $row['views'],
            'likes_count' => $row['likes_count'],
            'comments_count' => $row['comments_count'],
            'created_at' => $row['created_at'],
            'relevance_score' => $row['relevance_score']
        ];
    }
    
    echo json_encode([
        'success' => true,
        'posts' => $posts,
        'count' => count($posts),
        'query' => $query
    ]);
    
} catch (Exception $e) {
    // Fallback to simple LIKE search if FULLTEXT search fails
    try {
        $fallbackQuery = "
            SELECT p.*, c.name as category,
                   (SELECT COUNT(*) FROM post_likes WHERE post_id = p.id) as likes_count,
                   (SELECT COUNT(*) FROM post_comments WHERE post_id = p.id AND is_approved = TRUE) as comments_count
            FROM posts p
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE (p.title LIKE ? OR p.content LIKE ?)
        ";
        
        $params = ["%$query%", "%$query%"];
        
        if ($category !== 'all') {
            $fallbackQuery .= " AND p.category_id = ?";
            $params[] = $category;
        }
        
        $fallbackQuery .= " ORDER BY p.created_at DESC LIMIT 20";
        
        $stmt = $conn->prepare($fallbackQuery);
        $types = str_repeat('s', count($params));
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $results = $stmt->get_result();
        
        $posts = [];
        while ($row = $results->fetch_assoc()) {
            $content = strip_tags($row['content']);
            $excerpt = substr($content, 0, 150);
            if (strlen($content) > 150) {
                $excerpt .= '...';
            }
            
            $posts[] = [
                'id' => $row['id'],
                'title' => $row['title'],
                'excerpt' => $excerpt,
                'content' => $row['content'],
                'category' => $row['category'],
                'category_id' => $row['category_id'],
                'thumbnail' => $row['thumbnail'],
                'views' => $row['views'],
                'likes_count' => $row['likes_count'],
                'comments_count' => $row['comments_count'],
                'created_at' => $row['created_at'],
                'relevance_score' => 0
            ];
        }
        
        echo json_encode([
            'success' => true,
            'posts' => $posts,
            'count' => count($posts),
            'query' => $query,
            'fallback' => true
        ]);
        
    } catch (Exception $fallbackError) {
        echo json_encode([
            'success' => false,
            'message' => 'Search failed',
            'error' => $fallbackError->getMessage()
        ]);
    }
}
?>
