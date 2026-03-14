<?php include '../config.php'; ?>
<?php include '../includes/activities.php'; ?>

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
$type = isset($_GET['type']) ? $_GET['type'] : 'podcast';
$table = $type == 'video' ? 'videos' : 'podcasts';

$result = $conn->query("SELECT $table.*, categories.name as category FROM $table LEFT JOIN categories ON $table.category_id = categories.id WHERE $table.id = $id");
if ($result->num_rows == 0) {
    echo "Content not found.";
    exit;
}
$row = $result->fetch_assoc();

// Increment views only if not viewed by this IP today
$user_ip = $_SERVER['REMOTE_ADDR'];
$today = date('Y-m-d');
$view_table = $type == 'video' ? 'video_views' : 'podcast_views';
$id_column = $type == 'video' ? 'video_id' : 'podcast_id';
$view_check = $conn->query("SELECT id FROM $view_table WHERE $id_column = $id AND user_ip = '$user_ip' AND viewed_date = '$today'");
if ($view_check && $view_check->num_rows == 0) {
    $conn->query("INSERT INTO $view_table ($id_column, user_ip) VALUES ($id, '$user_ip')");
    $conn->query("UPDATE $table SET views = views + 1 WHERE id = $id");
    $row['views']++; // Update the local variable to reflect the increment
}

// Log content view activity
logContentViewed($conn, 0, $type, $row['title'], $id);

// Get related content
$related_query = "SELECT id, title, thumbnail FROM $table WHERE category_id = ? AND id != ? ORDER BY views DESC LIMIT 3";
$stmt = $conn->prepare($related_query);
$stmt->bind_param("ii", $row['category_id'], $id);
$stmt->execute();
$related_result = $stmt->get_result();

// Prepare media URLs for sharing
$current_url = BASE_URL . 'episode.php?id=' . $id;
$thumbnail_url = '';
if ($row['thumbnail']) {
    if (strpos($row['thumbnail'], 'uploads/') === 0) {
        $thumbnail_url = BASE_URL . $row['thumbnail'];
    } else {
        $thumbnail_url = BASE_URL . 'uploads/images/' . $row['thumbnail'];
    }
}

$audio_url = '';
if ($type == 'podcast' && $row['audio_url']) {
    if (strpos($row['audio_url'], 'uploads/') === 0) {
        $audio_url = BASE_URL . $row['audio_url'];
    } else {
        $audio_url = BASE_URL . 'uploads/audio/' . $row['audio_url'];
    }
}
?>
<?php
// Set page-specific variables for header.php
$page_title = htmlspecialchars($row['title']);
$page_prefix = 'og: https://ogp.me/ns#';
$page_meta_tags = '
    <!-- Open Graph Meta Tags for Social Sharing -->
    <meta property="og:title" content="' . htmlspecialchars($row['title']) . '">
    <meta property="og:description" content="' . htmlspecialchars(substr($row['description'], 0, 160)) . '">
    <meta property="og:url" content="' . $current_url . '">
    <meta property="og:type" content="' . ($type == 'video' ? 'video.other' : 'music.song') . '">
    ' . ($thumbnail_url ? '<meta property="og:image" content="' . $thumbnail_url . '">
    <meta property="og:image:alt" content="' . htmlspecialchars($row['title']) . '">' : '') . '
    ' . ($audio_url ? '<meta property="og:audio" content="' . $audio_url . '">
    <meta property="og:audio:type" content="audio/mpeg">' : '') . '
    <meta property="og:site_name" content="Media For Life">

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="' . htmlspecialchars($row['title']) . '">
    <meta name="twitter:description" content="' . htmlspecialchars(substr($row['description'], 0, 160)) . '">
    ' . ($thumbnail_url ? '<meta name="twitter:image" content="' . $thumbnail_url . '">' : '') . '
';
?>
<?php include 'header.php'; ?>

<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-blue-600 via-purple-600 to-indigo-800 text-white overflow-hidden">
    <div class="absolute inset-0 bg-black bg-opacity-30"></div>
    <div class="relative max-w-7xl mx-auto px-4 py-16 sm:py-24">
        <div class="max-w-4xl">
            <!-- Category Badge -->
            <div class="inline-flex items-center px-4 py-2 rounded-full bg-white bg-opacity-20 backdrop-blur-sm border border-white border-opacity-20 mb-6">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?php echo $type == 'video' ? 'M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z' : 'M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z'; ?>"></path>
                </svg>
                <span class="text-sm font-medium"><?php echo htmlspecialchars($row['category']); ?></span>
            </div>

            <!-- Title -->
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold mb-6 leading-tight">
                <?php echo htmlspecialchars($row['title']); ?>
            </h1>

            <!-- Description -->
            <p class="text-xl text-blue-100 mb-8 leading-relaxed max-w-3xl">
                <?php echo htmlspecialchars($row['description']); ?>
            </p>

            <!-- Stats -->
            <div class="flex items-center space-x-6 text-blue-100">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    <span><?php echo number_format($row['views']); ?> <?php echo $type == 'video' ? 'views' : 'listens'; ?></span>
                </div>
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span><?php echo date('M j, Y', strtotime($row['created_at'])); ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Background Pattern -->
    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 120" class="w-full h-16 fill-current text-gray-100">
            <path d="M0,64L48,69.3C96,75,192,85,288,80C384,75,480,53,576,48C672,43,768,53,864,64C960,75,1056,85,1152,80C1248,75,1344,53,1392,42.7L1440,32L1440,120L1392,120C1344,120,1248,120,1152,120C1056,120,960,120,864,120C768,120,672,120,576,120C480,120,384,120,288,120C192,120,96,120,48,120L0,120Z"></path>
        </svg>
    </div>
</section>

<!-- Media Player Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-6xl mx-auto px-4">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            <div class="md:flex">
                <!-- Media Player -->
                <div class="md:w-2/3 p-8">
                    <div class="mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">Now Playing</h2>
                        <?php if ($type == 'podcast' && $row['audio_url']) { ?>
                            <?php
                            $audio_src = $row['audio_url'];
                            if (strpos($audio_src, 'uploads/') === 0) {
                                $audio_src = '../' . $audio_src;
                            }
                            ?>
                            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-6 border border-blue-100">
                                <div class="flex items-center mb-4">
                                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center mr-4">
                                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-900">Audio Player</h3>
                                        <p class="text-sm text-gray-600">Click play to start listening</p>
                                    </div>
                                </div>
                                <audio controls class="w-full" style="height: 60px;">
                                    <source src="<?php echo htmlspecialchars($audio_src); ?>" type="audio/mpeg">
                                    Your browser does not support the audio element.
                                </audio>
                            </div>
                        <?php } elseif ($type == 'video' && $row['video_url']) { ?>
                            <?php
                            $video_url = $row['video_url'];
                            $embed_url = '';

                            // Convert various video platform URLs to embed URLs
                            if (preg_match('/youtube\.com\/watch\?v=([a-zA-Z0-9_-]+)/', $video_url, $matches)) {
                                // YouTube regular URL
                                $embed_url = 'https://www.youtube.com/embed/' . $matches[1];
                            } elseif (preg_match('/youtu\.be\/([a-zA-Z0-9_-]+)/', $video_url, $matches)) {
                                // YouTube short URL
                                $embed_url = 'https://www.youtube.com/embed/' . $matches[1];
                            } elseif (preg_match('/youtube\.com\/embed\/([a-zA-Z0-9_-]+)/', $video_url, $matches)) {
                                // YouTube embed URL (already correct)
                                $embed_url = $video_url;
                            } elseif (preg_match('/vimeo\.com\/(\d+)/', $video_url, $matches)) {
                                // Vimeo URL
                                $embed_url = 'https://player.vimeo.com/video/' . $matches[1];
                            } elseif (preg_match('/dailymotion\.com\/video\/([a-zA-Z0-9]+)/', $video_url, $matches)) {
                                // Dailymotion URL
                                $embed_url = 'https://www.dailymotion.com/embed/video/' . $matches[1];
                            } elseif (preg_match('/\.mp4$|\.avi$|\.mov$|\.wmv$|\.flv$|\.webm$/i', $video_url)) {
                                // Direct video file - use HTML5 video player instead of iframe
                                $video_src = $video_url;
                                if (strpos($video_src, 'uploads/') === 0) {
                                    $video_src = '../' . $video_src;
                                }
                                $use_html5_player = true;
                            } else {
                                // Unknown format - try to use as embed URL directly
                                $embed_url = $video_url;
                            }
                            ?>
                            <div class="bg-gradient-to-r from-green-50 to-teal-50 rounded-xl p-6 border border-green-100">
                                <div class="flex items-center mb-4">
                                    <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-teal-600 rounded-lg flex items-center justify-center mr-4">
                                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-900">Video Player</h3>
                                        <p class="text-sm text-gray-600">Click play to start watching</p>
                                    </div>
                                </div>
                                <?php if (isset($use_html5_player) && $use_html5_player): ?>
                                    <!-- HTML5 Video Player for direct video files -->
                                    <video controls class="w-full rounded-lg" style="max-height: 500px;">
                                        <source src="<?php echo htmlspecialchars($video_src); ?>" type="video/mp4">
                                        Your browser does not support the video element.
                                    </video>
                                <?php elseif ($embed_url): ?>
                                    <!-- Embedded Video Player for platforms like YouTube, Vimeo, etc. -->
                                    <div class="relative" style="padding-bottom: 56.25%; height: 0;">
                                        <iframe src="<?php echo htmlspecialchars($embed_url); ?>"
                                                class="absolute top-0 left-0 w-full h-full rounded-lg"
                                                frameborder="0"
                                                allowfullscreen>
                                        </iframe>
                                    </div>
                                <?php else: ?>
                                    <!-- Fallback for unsupported video formats -->
                                    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                                        <div class="flex items-center">
                                            <svg class="w-5 h-5 text-red-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                            </svg>
                                            <div>
                                                <h4 class="text-sm font-medium text-red-800">Video format not supported</h4>
                                                <p class="text-sm text-red-700">This video format is not currently supported for playback.</p>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php } ?>
                    </div>

                    <!-- Share & Download Section -->
                    <div class="bg-gray-50 rounded-xl p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Share & Download</h3>
                        <div class="space-y-4">
                            <!-- Social Sharing -->
                            <div>
                                <h4 class="text-sm font-medium text-gray-700 mb-2">Share on Social Media</h4>
                                <div class="flex flex-wrap gap-3">
                                    <button onclick="shareContent('<?php echo urlencode($row['title']); ?>', window.location.href, '<?php echo $thumbnail_url; ?>', '<?php echo ($type == 'video' ? ($row['video_url'] && strpos($row['video_url'], 'uploads/') === 0 ? '../' . $row['video_url'] : $row['video_url']) : ($audio_url && strpos($audio_url, 'uploads/') === 0 ? '../' . $audio_url : $audio_url)); ?>')"
                                            class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path>
                                        </svg>
                                        Share
                                    </button>
                                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode($current_url); ?>&quote=<?php echo urlencode($row['title'] . ' - ' . substr($row['description'], 0, 100) . '...'); ?>"
                                       target="_blank"
                                       class="inline-flex items-center px-4 py-2 bg-blue-700 text-white rounded-lg hover:bg-blue-800 transition duration-200">
                                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                        </svg>
                                        Facebook
                                    </a>
                                    <a href="https://twitter.com/intent/tweet?text=<?php echo urlencode($row['title'] . ' 🎧'); ?>&url=<?php echo urlencode($current_url); ?>&via=mediaforlife"
                                       target="_blank"
                                       class="inline-flex items-center px-4 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600 transition duration-200">
                                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                                        </svg>
                                        Twitter
                                    </a>
                                </div>
                            </div>

                            <!-- Download Links -->
                            <?php if ($audio_url || $thumbnail_url): ?>
                            <div>
                                <h4 class="text-sm font-medium text-gray-700 mb-2">Download Media</h4>
                                <div class="flex flex-wrap gap-3">
                                    <?php if ($audio_url): ?>
                                    <a href="<?php echo htmlspecialchars($audio_url); ?>" download
                                       class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition duration-200">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        Download Audio
                                    </a>
                                    <?php endif; ?>
                                    <?php if ($thumbnail_url): ?>
                                    <a href="<?php echo htmlspecialchars($thumbnail_url); ?>" download
                                       class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition duration-200">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        Download Image
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="md:w-1/3 bg-gradient-to-br from-gray-50 to-gray-100 p-8">
                    <!-- Thumbnail -->
                    <?php if ($row['thumbnail']) { ?>
                        <?php
                        $thumbnail_src = $row['thumbnail'];
                        if (strpos($thumbnail_src, 'uploads/') === 0) {
                            $thumbnail_src = '../' . $thumbnail_src;
                        }
                        ?>
                        <div class="mb-6">
                            <img src="<?php echo htmlspecialchars($thumbnail_src); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>" class="w-full rounded-xl shadow-lg">
                        </div>
                    <?php } ?>

                    <!-- Content Info -->
                    <div class="space-y-4">
                        <div class="bg-white rounded-lg p-4 shadow-sm">
                            <h4 class="font-semibold text-gray-900 mb-2">Content Details</h4>
                            <div class="space-y-2 text-sm text-gray-600">
                                <div class="flex justify-between">
                                    <span>Type:</span>
                                    <span class="font-medium"><?php echo ucfirst($type); ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Category:</span>
                                    <span class="font-medium"><?php echo htmlspecialchars($row['category']); ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Published:</span>
                                    <span class="font-medium"><?php echo date('M j, Y', strtotime($row['created_at'])); ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Views:</span>
                                    <span class="font-medium"><?php echo number_format($row['views']); ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- Related Content -->
                        <?php if ($related_result->num_rows > 0) { ?>
                            <div class="bg-white rounded-lg p-4 shadow-sm">
                                <h4 class="font-semibold text-gray-900 mb-4">Related <?php echo ucfirst($type); ?>s</h4>
                                <div class="space-y-3">
                                    <?php while ($related = $related_result->fetch_assoc()) { ?>
                                        <a href="episode.php?id=<?php echo $related['id']; ?>&type=<?php echo $type; ?>" class="block group">
                                            <div class="flex items-center space-x-3">
                                                <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-purple-500 rounded-lg flex items-center justify-center flex-shrink-0">
                                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?php echo $type == 'video' ? 'M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z' : 'M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3'; ?>"></path>
                                                    </svg>
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-sm font-medium text-gray-900 group-hover:text-blue-600 transition duration-200 truncate">
                                                        <?php echo htmlspecialchars($related['title']); ?>
                                                    </p>
                                                </div>
                                            </div>
                                        </a>
                                    <?php } ?>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
async function shareContent(title, url, imageUrl, mediaUrl) {
    const decodedTitle = decodeURIComponent(title);
    const shareData = {
        title: decodedTitle,
        text: decodedTitle + ' - Watch now on Media For Life',
        url: url
    };

    // Try to include files if Web Share API Level 2 is supported
    if (navigator.canShare) {
        const files = [];

        try {
            // Always try to include thumbnail image if available
            if (imageUrl) {
                const imageResponse = await fetch(imageUrl);
                const imageBlob = await imageResponse.blob();
                const imageFile = new File([imageBlob], 'thumbnail.jpg', { type: 'image/jpeg' });
                files.push(imageFile);
            }

            // For videos, try to include the video file if it's a direct upload
            if (mediaUrl && (mediaUrl.includes('uploads/videos/') || mediaUrl.includes('.mp4') || mediaUrl.includes('.avi') ||
                            mediaUrl.includes('.mov') || mediaUrl.includes('.wmv') || mediaUrl.includes('.flv') || mediaUrl.includes('.webm'))) {
                try {
                    console.log('Attempting to include video file:', mediaUrl);

                    // Try to fetch the video file (with timeout and size limit)
                    const controller = new AbortController();
                    const timeoutId = setTimeout(() => controller.abort(), 10000); // 10 second timeout

                    const videoResponse = await fetch(mediaUrl, {
                        signal: controller.signal,
                        method: 'GET'
                    });

                    clearTimeout(timeoutId);

                    if (videoResponse.ok) {
                        const contentLength = videoResponse.headers.get('content-length');
                        const videoBlob = await videoResponse.blob();

                        // Check size (limit to 50MB)
                        if (!contentLength || parseInt(contentLength) <= 52428800 || videoBlob.size <= 52428800) {
                            const videoFileName = mediaUrl.split('/').pop() || 'video.mp4';
                            let mimeType = 'video/mp4'; // default

                            // Determine MIME type based on extension
                            if (videoFileName.includes('.avi')) mimeType = 'video/avi';
                            else if (videoFileName.includes('.mov')) mimeType = 'video/quicktime';
                            else if (videoFileName.includes('.wmv')) mimeType = 'video/x-ms-wmv';
                            else if (videoFileName.includes('.flv')) mimeType = 'video/x-flv';
                            else if (videoFileName.includes('.webm')) mimeType = 'video/webm';

                            const videoFile = new File([videoBlob], videoFileName, { type: mimeType });
                            files.push(videoFile);
                            console.log('Video file included in share:', videoFileName, 'Size:', videoBlob.size);
                        } else {
                            console.log('Video file too large for sharing:', contentLength || videoBlob.size, 'bytes');
                        }
                    } else {
                        console.log('Failed to fetch video file:', videoResponse.status);
                    }
                } catch (videoError) {
                    console.log('Could not include video file in share:', videoError.message);
                }
            }
            // For audio files (podcasts)
            else if (mediaUrl && (mediaUrl.includes('.mp3') || mediaUrl.includes('.wav') || mediaUrl.includes('.ogg'))) {
                try {
                    const audioResponse = await fetch(mediaUrl);
                    const audioBlob = await audioResponse.blob();
                    const audioFileName = mediaUrl.split('/').pop() || 'audio.mp3';
                    const audioFile = new File([audioBlob], audioFileName, { type: 'audio/mpeg' });
                    files.push(audioFile);
                    console.log('Audio file included in share');
                } catch (audioError) {
                    console.log('Could not include audio file in share:', audioError);
                }
            }

            if (files.length > 0) {
                shareData.files = files;
            }
        } catch (fileError) {
            console.log('Could not include files in share, falling back to link only');
        }
    }

    if (navigator.share) {
        try {
            await navigator.share(shareData);
            showNotification('Shared successfully!', 'green');
        } catch (error) {
            if (error.name !== 'AbortError') {
                console.error('Error sharing:', error);
                fallbackShare(url);
            }
        }
    } else {
        fallbackShare(url);
    }
}

function fallbackShare(url) {
    navigator.clipboard.writeText(url).then(() => {
        showNotification('Link copied to clipboard!', 'green');
    }).catch(() => {
        // Fallback for older browsers
        const textArea = document.createElement('textarea');
        textArea.value = url;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
        showNotification('Link copied to clipboard!', 'green');
    });
}

function showNotification(message, color) {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 bg-${color}-500 text-white px-4 py-2 rounded-lg shadow-lg z-50`;
    notification.textContent = message;
    document.body.appendChild(notification);
    setTimeout(() => notification.remove(), 3000);
}
</script>

<?php include 'footer.php'; ?>