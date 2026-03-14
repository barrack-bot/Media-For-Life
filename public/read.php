<?php include '../config.php'; ?>

<?php
// Check maintenance mode
if (get_setting('maintenance_mode') == '1') {
    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>' . htmlspecialchars(get_setting('site_title', 'Site Maintenance')) . '</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-gray-100 flex items-center justify-center min-h-screen">
        <div class="text-center">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Under Maintenance</h1>
            <p class="text-gray-600 mb-8">We are currently performing maintenance. Please check back soon.</p>
            <a href="mailto:' . htmlspecialchars(get_setting('contact_email')) . '" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">Contact Us</a>
        </div>
    </body>
    </html>';
    exit;
}
?>

<?php
$id = intval($_GET['id']);
$result = $conn->query("SELECT posts.*, categories.name as category FROM posts LEFT JOIN categories ON posts.category_id = categories.id WHERE posts.id = $id");
if ($result->num_rows == 0) {
    echo "Post not found.";
    exit;
}
$row = $result->fetch_assoc();

// Increment views only if not viewed by this IP today
$user_ip = $_SERVER['REMOTE_ADDR'];
$today = date('Y-m-d');

// First, let's check if post_views table exists and create it if needed
$table_check = $conn->query("SHOW TABLES LIKE 'post_views'");
if ($table_check->num_rows == 0) {
    // Create the table if it doesn't exist
    $create_table = "CREATE TABLE IF NOT EXISTS post_views (
        id INT AUTO_INCREMENT PRIMARY KEY,
        post_id INT NOT NULL,
        user_ip VARCHAR(45) NOT NULL,
        viewed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        viewed_date DATE GENERATED ALWAYS AS (DATE(viewed_at)) STORED,
        UNIQUE KEY unique_view (post_id, user_ip, viewed_date)
    )";
    $conn->query($create_table);
}

$view_check = $conn->query("SELECT id FROM post_views WHERE post_id = $id AND user_ip = '$user_ip' AND viewed_date = '$today'");
if ($view_check && $view_check->num_rows == 0) {
    // Try to insert into post_views table
    $insert_view = $conn->query("INSERT INTO post_views (post_id, user_ip) VALUES ($id, '$user_ip')");
    if ($insert_view) {
        // Update the posts table views count
        $conn->query("UPDATE posts SET views = views + 1 WHERE id = $id");
        $row['views']++; // Update the local variable to reflect the increment
    } else {
        // If post_views table fails, at least update the main posts table
        $conn->query("UPDATE posts SET views = views + 1 WHERE id = $id");
        $row['views']++;
    }
}

// Get real likes and comments count
$likes_result = $conn->query("SELECT COUNT(*) as count FROM post_likes WHERE post_id = $id");
$likes_count = $likes_result->fetch_assoc()['count'];

$comments_result = $conn->query("SELECT COUNT(*) as count FROM post_comments WHERE post_id = $id AND is_approved = TRUE");
$comments_count = $comments_result->fetch_assoc()['count'];

// Check if current user liked this post
$user_ip = $_SERVER['REMOTE_ADDR'];
$liked_result = $conn->query("SELECT id FROM post_likes WHERE post_id = $id AND user_ip = '$user_ip'");
$user_liked = $liked_result->num_rows > 0;

// Get related posts (same category, excluding current)
if (!empty($row['category_id'])) {
    $related_result = $conn->query("SELECT id, title, thumbnail FROM posts WHERE category_id = {$row['category_id']} AND id != $id ORDER BY views DESC LIMIT 3");
} else {
    $related_result = null;
}
?>

<?php include 'header.php'; ?>

<!-- Hero Section with Featured Image -->
<?php if ($row['thumbnail']) { ?>
    <?php
    $thumbnail_src = $row['thumbnail'];
    if (strpos($thumbnail_src, 'uploads/') === 0) {
        $thumbnail_src = '../' . $thumbnail_src;
    }
    ?>
<section class="relative h-96 lg:h-[500px] overflow-hidden">
    <div class="absolute inset-0">
        <img src="<?php echo htmlspecialchars($thumbnail_src); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>
    </div>

    <div class="relative z-10 flex items-end h-full pb-12">
        <div class="max-w-7xl mx-auto px-4 w-full">
            <div class="max-w-4xl">
                <!-- Category Badge -->
                <div class="mb-4">
                    <span class="inline-flex items-center px-4 py-2 rounded-full bg-purple-600 text-white text-sm font-medium shadow-lg">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                        </svg>
                        <?php echo htmlspecialchars($row['category']); ?>
                    </span>
                </div>

                <!-- Title -->
                <h1 class="text-4xl lg:text-6xl font-bold text-white mb-6 leading-tight"><?php echo htmlspecialchars($row['title']); ?></h1>

                <!-- Meta Information -->
                <div class="flex items-center space-x-6 text-white/90">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                        <span><?php echo number_format($row['views']); ?> views</span>
                    </div>
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span><?php echo date('M j, Y', strtotime($row['created_at'])); ?></span>
                    </div>
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span><?php echo ceil(str_word_count(strip_tags($row['content'])) / 200); ?> min read</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php } else { ?>
<!-- Fallback Hero for posts without images -->
<section class="bg-gradient-to-r from-purple-600 to-pink-600 py-24">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <div class="mb-6">
            <span class="inline-flex items-center px-4 py-2 rounded-full bg-white bg-opacity-20 backdrop-blur-sm text-white text-sm font-medium">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                </svg>
                <?php echo htmlspecialchars($row['category']); ?>
            </span>
        </div>
        <h1 class="text-4xl lg:text-6xl font-bold text-white mb-6 leading-tight"><?php echo htmlspecialchars($row['title']); ?></h1>
        <div class="flex items-center justify-center space-x-6 text-white/90">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
                <span><?php echo number_format($row['views']); ?> views</span>
            </div>
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span><?php echo date('M j, Y', strtotime($row['created_at'])); ?></span>
            </div>
        </div>
    </div>
</section>
<?php } ?>

<!-- Article Content -->
<section class="py-16 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4">
        <article class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Article Header -->
            <div class="px-8 py-6 border-b border-gray-100">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <div>
                            <div class="font-semibold text-gray-900">Media For Life</div>
                            <div class="text-sm text-gray-500">Published <?php echo date('F j, Y', strtotime($row['created_at'])); ?></div>
                        </div>
                    </div>

                    <!-- Share Button -->
                    <button onclick="shareBlogPost('<?php echo urlencode($row['title']); ?>', window.location.href, '<?php echo $row['thumbnail'] ? (strpos($row['thumbnail'], 'uploads/') === 0 ? '../' . $row['thumbnail'] : $row['thumbnail']) : ''; ?>', '<?php echo urlencode(substr(strip_tags($row['content']), 0, 200) . '...'); ?>', <?php echo $row['id']; ?>)" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200 shadow-lg cursor-pointer z-10 relative">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path>
                        </svg>
                        Share Article
                    </button>
                </div>
            </div>

            <!-- Article Content -->
            <div class="px-8 py-8">
                <div class="prose prose-lg max-w-none prose-headings:text-gray-900 prose-p:text-gray-700 prose-a:text-blue-600 prose-strong:text-gray-900 prose-ul:text-gray-700 prose-ol:text-gray-700">
                    <?php echo $row['content']; ?>
                </div>
            </div>

            <!-- Article Footer -->
            <div class="px-8 py-6 bg-gray-50 border-t border-gray-100">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <button onclick="toggleLike(<?php echo $row['id']; ?>)" class="flex items-center text-gray-500 hover:text-red-500 transition duration-200 like-btn <?php echo $user_liked ? 'text-red-500' : ''; ?>">
                            <svg class="w-5 h-5 mr-1" fill="<?php echo $user_liked ? 'currentColor' : 'none'; ?>" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                            <span class="text-sm like-count"><?php echo $likes_count; ?> likes</span>
                        </button>
                        <div class="flex items-center text-gray-500">
                            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                            <span class="text-sm comment-count"><?php echo $comments_count; ?> comments</span>
                        </div>
                    </div>

                    <div class="flex items-center space-x-2">
                        <button onclick="toggleLike(<?php echo $row['id']; ?>)" class="p-2 text-gray-400 hover:text-red-500 transition duration-200 like-btn <?php echo $user_liked ? 'text-red-500' : ''; ?>">
                            <svg class="w-5 h-5" fill="<?php echo $user_liked ? 'currentColor' : 'none'; ?>" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                        </button>
                        <button onclick="scrollToComments()" class="p-2 text-gray-400 hover:text-blue-500 transition duration-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                        </button>
                        <button onclick="openSocialShareModal('<?php echo urlencode($row['title']); ?>', '<?php echo 'http://' . $_SERVER['HTTP_HOST'] . '/Media%20For%20Life/public/read.php?id=' . $row['id']; ?>', '<?php echo urlencode(substr(strip_tags($row['content']), 0, 150) . '...'); ?>', '<?php echo ($row['thumbnail'] && strpos($row['thumbnail'], 'uploads/') === 0 ? '../' . $row['thumbnail'] : $row['thumbnail']); ?>', '<?php echo $row['id']; ?>')" class="p-2 text-gray-400 hover:text-green-500 transition duration-200" title="Share this article">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </article>
    </div>
</section>

<!-- Comments Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4">
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-900">Comments</h3>
                <?php if (isset($_SESSION['public_user_id']) || isset($_SESSION['admin'])): ?>
                    <button id="show-comment-form" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-200">
                        <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                        </svg>
                        Add Comment
                    </button>
                <?php else: ?>
                    <a href="../admin/login.php?type=public&redirect=../public/read.php?id=<?php echo $row['id']; ?>" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-200">
                        <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        Login to Comment
                    </a>
                <?php endif; ?>
            </div>

            <!-- Comments List -->
            <div id="comments-list" class="space-y-6 mb-8">
                <!-- Comments will be loaded here via AJAX -->
            </div>

            <?php if (isset($_SESSION['public_user_id']) || isset($_SESSION['admin'])): ?>
                <!-- Comment Form (Hidden by default) -->
                <div id="comment-form-container" class="border-t pt-6 hidden">
                    <div class="flex justify-between items-center mb-4">
                        <h4 class="text-lg font-semibold text-gray-900">Leave a Comment</h4>
                        <button id="hide-comment-form" class="text-gray-500 hover:text-gray-700 text-sm">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            Cancel
                        </button>
                    </div>
                    <form id="comment-form" class="space-y-4">
                        <input type="hidden" name="post_id" value="<?php echo $row['id']; ?>">
                        <div>
                            <label for="comment_text" class="block text-sm font-medium text-gray-700 mb-1">Comment *</label>
                            <textarea id="comment_text" name="comment_text" rows="4" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"></textarea>
                        </div>
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition duration-200">
                            Post Comment
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Related Articles -->
<?php if ($related_result && $related_result->num_rows > 0) { ?>
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Related Articles</h2>
            <p class="text-gray-600">More articles you might enjoy</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php while ($related = $related_result->fetch_assoc()) { ?>
                <article class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition duration-300 transform hover:-translate-y-1">
                    <div class="relative">
                        <?php if ($related['thumbnail']) {
                            $related_src = $related['thumbnail'];
                            if (strpos($related_src, 'uploads/') === 0) {
                                $related_src = '../' . $related_src;
                            }
                        ?>
                            <img src="<?php echo htmlspecialchars($related_src); ?>" alt="<?php echo htmlspecialchars($related['title']); ?>" class="w-full h-48 object-cover">
                        <?php } else { ?>
                            <div class="w-full h-48 bg-gradient-to-br from-purple-400 to-pink-500 flex items-center justify-center">
                                <svg class="w-12 h-12 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                        <?php } ?>
                        <div class="absolute top-4 left-4">
                            <span class="bg-white bg-opacity-90 text-gray-800 px-3 py-1 rounded-full text-sm font-medium"><?php echo htmlspecialchars($row['category']); ?></span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-2"><?php echo htmlspecialchars($related['title']); ?></h3>
                        <a href="read.php?id=<?php echo $related['id']; ?>" class="inline-flex items-center text-purple-600 hover:text-purple-800 font-medium">
                            Read More <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                        </a>
                    </div>
                </article>
            <?php } ?>
        </div>
    </div>
</section>
<?php } ?>

<script>
async function shareBlogPost(title, url, imageUrl, excerpt, postId) {
    const decodedTitle = decodeURIComponent(title);
    const decodedExcerpt = decodeURIComponent(excerpt);

    console.log('Starting share process for:', decodedTitle);
    console.log('Web Share API supported:', !!navigator.share);
    console.log('Is HTTPS:', location.protocol === 'https:');

    // Check if Web Share API is supported and we're on HTTPS
    if (!navigator.share || location.protocol !== 'https:') {
        console.log('Web Share API not supported or not HTTPS, using fallback');
        fallbackShare(url, decodedTitle, decodedExcerpt);
        return;
    }

    // Create rich share data with image and link
    const shareData = {
        title: decodedTitle,
        text: decodedTitle + '\n\n' + decodedExcerpt + '\n\nRead more: ' + url + '\n\n#MediaForLife',
        url: url
    };

    // Try to include the generated composite blog image
    let imageIncluded = false;

    // Try to generate composite image using HTML5 Canvas (client-side)
    try {
        console.log('Attempting to generate composite image using Canvas...');
        const imageFile = await generateBlogImageCanvas(decodedTitle, decodedExcerpt, postId);
        if (imageFile) {
            shareData.files = [imageFile];
            imageIncluded = true;
            console.log('Blog composite image generated and included in share, size:', imageFile.size);
        }
    } catch (canvasError) {
        console.log('Canvas image generation failed:', canvasError.message);

        // Fallback to server-side image generation
        try {
            console.log('Trying server-side image generation...');
            const imageGenUrl = `generate_blog_image.php?id=${postId}`;

            const imageResponse = await fetch(imageGenUrl);
            console.log('Server image response status:', imageResponse.status);

            if (imageResponse.ok) {
                const imageBlob = await imageResponse.blob();
                console.log('Server image blob size:', imageBlob.size);

                if (imageBlob.size > 1000) {
                    let finalImageFile;
                    if (imageBlob.type === 'image/png') {
                        finalImageFile = await convertPngToJpeg(imageBlob);
                    } else {
                        finalImageFile = new File([imageBlob], 'blog-share-image.jpg', { type: 'image/jpeg' });
                    }

                    shareData.files = [finalImageFile];
                    imageIncluded = true;
                    console.log('Server-generated image included in share, size:', finalImageFile.size);
                }
            }
        } catch (serverError) {
            console.log('Server image generation also failed:', serverError.message);
        }
    }

    // If no image was included, try thumbnail as fallback
    if (!imageIncluded && imageUrl) {
        try {
            console.log('Trying thumbnail as fallback...');
            const thumbResponse = await fetch(imageUrl);
            if (thumbResponse.ok) {
                const thumbBlob = await thumbResponse.blob();
                const thumbFile = new File([thumbBlob], 'blog-thumbnail.jpg', { type: 'image/jpeg' });
                shareData.files = [thumbFile];
                imageIncluded = true;
                console.log('Blog thumbnail included as fallback');
            }
        } catch (thumbError) {
            console.log('Could not include thumbnail either:', thumbError.message);
        }
    }

    // Check if the share data is supported
    let canShare = false;
    try {
        canShare = navigator.canShare && navigator.canShare(shareData);
        console.log('Can share data:', canShare);
    } catch (e) {
        console.log('Error checking canShare:', e.message);
    }

    if (canShare) {
        try {
            console.log('Sharing with data:', {
                title: shareData.title,
                text: shareData.text?.substring(0, 50) + '...',
                url: shareData.url,
                files: shareData.files ? [`${shareData.files[0].name} (${shareData.files[0].size} bytes)`] : 'none'
            });

            const result = await navigator.share(shareData);
            console.log('Share result:', result);
            showNotification('Blog post shared successfully!', 'green');
        } catch (error) {
            console.log('Share error:', error.name, error.message);
            if (error.name !== 'AbortError') {
                console.error('Error sharing blog post:', error);
                fallbackShare(url, decodedTitle, decodedExcerpt);
            }
        }
    } else {
        console.log('Share data not supported, using fallback');
        fallbackShare(url, decodedTitle, decodedExcerpt);
    }
}

// Generate blog share image using HTML5 Canvas
async function generateBlogImageCanvas(title, excerpt, postId) {
    return new Promise((resolve) => {
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');

        // Set canvas dimensions (1200x630 is ideal for social sharing)
        canvas.width = 1200;
        canvas.height = 630;

        // Create gradient background
        const gradient = ctx.createLinearGradient(0, 0, canvas.width, canvas.height);
        gradient.addColorStop(0, '#8B5CF6'); // Purple
        gradient.addColorStop(1, '#EC4899'); // Pink

        ctx.fillStyle = gradient;
        ctx.fillRect(0, 0, canvas.width, canvas.height);

        // Add Media For Life branding box on the left
        const boxWidth = 400;
        const boxHeight = 400;
        const boxX = 50;
        const boxY = (canvas.height - boxHeight) / 2;

        // White box with purple border
        ctx.fillStyle = '#FFFFFF';
        ctx.fillRect(boxX, boxY, boxWidth, boxHeight);
        ctx.strokeStyle = '#8B5CF6';
        ctx.lineWidth = 3;
        ctx.strokeRect(boxX, boxY, boxWidth, boxHeight);

        // Add "MEDIA FOR LIFE" text in the box
        ctx.fillStyle = '#8B5CF6';
        ctx.font = 'bold 24px Arial';
        ctx.textAlign = 'center';
        ctx.fillText('MEDIA FOR', boxX + boxWidth/2, boxY + 150);
        ctx.fillText('LIFE', boxX + boxWidth/2, boxY + 190);

        // Add title on the right
        ctx.fillStyle = '#FFFFFF';
        ctx.font = 'bold 32px Arial';
        ctx.textAlign = 'left';

        const titleX = 500;
        let titleY = 120;

        // Word wrap title
        const titleWords = title.split(' ');
        let titleLine = '';
        const maxTitleWidth = 600;

        for (let i = 0; i < titleWords.length; i++) {
            const testLine = titleLine + titleWords[i] + ' ';
            const metrics = ctx.measureText(testLine);
            if (metrics.width > maxTitleWidth && i > 0) {
                ctx.fillText(titleLine, titleX, titleY);
                titleLine = titleWords[i] + ' ';
                titleY += 40;
            } else {
                titleLine = testLine;
            }
        }
        ctx.fillText(titleLine, titleX, titleY);

        // Add excerpt
        ctx.font = '18px Arial';
        const excerptX = 500;
        let excerptY = titleY + 60;

        const excerptWords = excerpt.split(' ');
        let excerptLine = '';
        const maxExcerptWidth = 600;
        let linesAdded = 0;

        for (let i = 0; i < excerptWords.length && linesAdded < 4; i++) {
            const testLine = excerptLine + excerptWords[i] + ' ';
            const metrics = ctx.measureText(testLine);
            if (metrics.width > maxExcerptWidth && i > 0) {
                ctx.fillText(excerptLine, excerptX, excerptY);
                excerptLine = excerptWords[i] + ' ';
                excerptY += 25;
                linesAdded++;
            } else {
                excerptLine = testLine;
            }
        }
        if (linesAdded < 4) {
            ctx.fillText(excerptLine, excerptX, excerptY);
        }

        // Add website branding at bottom
        ctx.font = '16px Arial';
        ctx.fillText('Media For Life - www.mediaforlife.org', titleX, canvas.height - 40);

        // Convert canvas to blob and create file
        canvas.toBlob((blob) => {
            if (blob) {
                const imageFile = new File([blob], 'blog-share-image.jpg', { type: 'image/jpeg' });
                resolve(imageFile);
            } else {
                resolve(null);
            }
        }, 'image/jpeg', 0.9);
    });
}

// Convert PNG to JPEG for better WhatsApp compatibility
async function convertPngToJpeg(pngBlob) {
    return new Promise((resolve) => {
        const img = new Image();
        img.onload = () => {
            const canvas = document.createElement('canvas');
            const ctx = canvas.getContext('2d');

            // Set canvas size
            canvas.width = img.width;
            canvas.height = img.height;

            // Fill with white background (since PNG might have transparency)
            ctx.fillStyle = '#FFFFFF';
            ctx.fillRect(0, 0, canvas.width, canvas.height);

            // Draw the image
            ctx.drawImage(img, 0, 0);

            // Convert to JPEG
            canvas.toBlob((jpegBlob) => {
                const jpegFile = new File([jpegBlob], 'blog-share-image.jpg', { type: 'image/jpeg' });
                resolve(jpegFile);
            }, 'image/jpeg', 0.9);
        };
        img.src = URL.createObjectURL(pngBlob);
    });
}

function fallbackShare(url, title, excerpt) {
    // Create social media sharing URLs
    const encodedUrl = encodeURIComponent(url);
    const encodedTitle = encodeURIComponent(title);
    const fullText = `${title}\n\n${excerpt}\n\nRead more: ${url}\n\n#MediaForLife`;
    const encodedText = encodeURIComponent(fullText);

    // Show a custom share dialog
    const shareDialog = document.createElement('div');
    shareDialog.innerHTML = `
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" id="share-dialog">
            <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
                <h3 class="text-lg font-semibold mb-4">Share this article</h3>
                <div class="grid grid-cols-2 gap-3 mb-4">
                    <a href="https://www.facebook.com/sharer/sharer.php?u=${encodedUrl}" target="_blank" class="flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        Facebook
                    </a>
                    <a href="https://twitter.com/intent/tweet?text=${encodedText}&url=${encodedUrl}" target="_blank" class="flex items-center justify-center px-4 py-2 bg-blue-400 text-white rounded-lg hover:bg-blue-500 transition duration-200">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                        Twitter
                    </a>
                    <a href="https://wa.me/?text=${encodedText}%20${encodedUrl}" target="_blank" class="flex items-center justify-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition duration-200">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/></svg>
                        WhatsApp
                    </a>
                    <button onclick="copyToClipboard('${url}', '${title}', '${excerpt}')" class="flex items-center justify-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        </svg>
                        Copy Link
                    </button>
                </div>
                <button onclick="closeShareDialog()" class="w-full px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition duration-200">
                    Close
                </button>
            </div>
        </div>
    `;
    document.body.appendChild(shareDialog);
}

function closeShareDialog() {
    const dialog = document.getElementById('share-dialog');
    if (dialog) {
        dialog.remove();
    }
}

function copyToClipboard(url, title, excerpt) {
    const shareText = `${title}\n\n${excerpt}\n\nRead more: ${url}\n\n#MediaForLife`;

    // Try modern clipboard API first
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(shareText).then(() => {
            showNotification('Blog post details copied to clipboard!', 'green');
            closeShareDialog();
        }).catch(() => {
            // Fallback for older browsers
            oldSchoolCopy(shareText);
        });
    } else {
        oldSchoolCopy(shareText);
    }
}

function oldSchoolCopy(text) {
    const textArea = document.createElement('textarea');
    textArea.value = text;
    textArea.style.position = 'fixed';
    textArea.style.left = '-999999px';
    textArea.style.top = '-999999px';
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();

    try {
        document.execCommand('copy');
        showNotification('Blog post details copied to clipboard!', 'green');
        closeShareDialog();
    } catch (err) {
        console.error('Fallback copy failed:', err);
        showNotification('Please copy the link manually', 'yellow');
        closeShareDialog();
    }

    document.body.removeChild(textArea);
}

function showNotification(message, color) {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 bg-${color}-500 text-white px-4 py-2 rounded-lg shadow-lg z-50`;
    notification.textContent = message;
    document.body.appendChild(notification);
    setTimeout(() => notification.remove(), 3000);
}

// Like functionality
async function toggleLike(postId) {
    try {
        const response = await fetch('handle_interactions.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=like&post_id=${postId}`
        });

        const data = await response.json();

        if (data.success) {
            // Update like count and button state
            document.querySelectorAll('.like-count').forEach(el => {
                el.textContent = `${data.like_count} likes`;
            });

            document.querySelectorAll('.like-btn').forEach(btn => {
                if (data.liked) {
                    btn.classList.add('text-red-500');
                    btn.querySelector('svg').setAttribute('fill', 'currentColor');
                } else {
                    btn.classList.remove('text-red-500');
                    btn.querySelector('svg').setAttribute('fill', 'none');
                }
            });

            showNotification(data.liked ? 'Post liked!' : 'Like removed!', 'green');
        } else {
            showNotification('Error updating like', 'red');
        }
    } catch (error) {
        console.error('Like error:', error);
        showNotification('Error updating like', 'red');
    }
}

// Comments functionality
document.addEventListener('DOMContentLoaded', function() {
    loadComments(<?php echo $row['id']; ?>);

    // Comment form toggle functionality
    document.getElementById('show-comment-form').addEventListener('click', function() {
        document.getElementById('comment-form-container').classList.remove('hidden');
        this.style.display = 'none';
    });

    document.getElementById('hide-comment-form').addEventListener('click', function() {
        document.getElementById('comment-form-container').classList.add('hidden');
        document.getElementById('show-comment-form').style.display = 'block';
    });

    // Comment form submission
    document.getElementById('comment-form').addEventListener('submit', async function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        formData.append('action', 'add_comment'); // Add the action

        try {
            const response = await fetch('handle_interactions.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                showNotification(data.message, 'green');
                this.reset();
                loadComments(<?php echo $row['id']; ?>);

                // Update comment count
                document.querySelectorAll('.comment-count').forEach(el => {
                    el.textContent = `${data.comment_count} comments`;
                });
            } else {
                showNotification(data.message, 'red');
            }
        } catch (error) {
            console.error('Comment error:', error);
            showNotification('Error submitting comment', 'red');
        }
    });
});

async function loadComments(postId) {
    try {
        const response = await fetch(`handle_interactions.php?action=get_comments&post_id=${postId}`);
        const data = await response.json();

        if (data.success) {
            const commentsList = document.getElementById('comments-list');
            commentsList.innerHTML = '';

            if (data.comments.length > 0) {
                data.comments.forEach(comment => {
                    const commentDiv = document.createElement('div');
                    commentDiv.className = 'bg-gray-50 rounded-lg p-4';
                    commentDiv.innerHTML = `
                        <div class="flex items-start space-x-3">
                            <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-purple-500 rounded-full flex items-center justify-center flex-shrink-0">
                                <span class="text-white text-sm font-medium">${comment.author_name.charAt(0).toUpperCase()}</span>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center space-x-2 mb-1">
                                    <h4 class="font-medium text-gray-900">${comment.author_name}</h4>
                                    <span class="text-xs text-gray-500">${comment.created_at}</span>
                                </div>
                                <p class="text-gray-700">${comment.comment_text}</p>
                            </div>
                        </div>
                    `;
                    commentsList.appendChild(commentDiv);
                });
            } else {
                commentsList.innerHTML = '<p class="text-gray-500 text-center py-4">No comments yet. Be the first to comment!</p>';
            }
        }
    } catch (error) {
        console.error('Load comments error:', error);
    }
}

function scrollToComments() {
    document.getElementById('comments-list').scrollIntoView({ behavior: 'smooth' });
}
</script>

<?php include 'social_share_modal.php'; ?>
<?php include 'footer.php'; ?>