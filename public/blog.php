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

<?php include 'header.php'; ?>

<!-- Hero Section -->
<section class="bg-gradient-to-r from-purple-600 to-pink-700 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-5xl font-bold mb-4">Explore Our Blog</h1>
        <p class="text-xl mb-8">Read inspiring articles, news, and teachings from Media For Life.</p>
        <div class="max-w-md mx-auto">
            <div class="relative">
                <input type="text" id="search" placeholder="Search blog posts..." class="w-full p-4 pr-12 rounded-lg text-gray-900 focus:outline-none focus:ring-2 focus:ring-white">
                <svg class="absolute right-4 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
        </div>
        <!-- Search Results Info -->
        <div id="search-info" class="hidden mt-4 text-center text-white">
            <p id="search-results-text" class="text-lg"></p>
        </div>
        <!-- Share Generator Button -->
        <div class="mt-8 flex justify-center">
            <a href="share-generator" class="inline-flex items-center px-8 py-3 bg-white text-purple-600 font-bold rounded-lg hover:bg-gray-100 transition duration-200 shadow-lg">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path>
                </svg>
                Create Share Cards
            </a>
        </div>
    </div>
</section>

<!-- Category Filters -->
<section class="bg-gradient-to-br from-slate-50 via-white to-blue-50/30 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center mb-8">
            <h2 class="text-3xl font-black text-gray-900 mb-4">Browse by Category</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Find articles that speak to your heart and inspire your faith journey</p>
            <div class="w-24 h-1 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full mx-auto mt-4"></div>
        </div>

        <!-- Category Pills -->
        <div class="flex flex-wrap justify-center gap-3" id="category-filters">
            <button class="category-btn active group relative px-6 py-3 bg-gradient-to-r from-purple-600 to-indigo-600 text-white font-semibold rounded-2xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 ring-2 ring-purple-300 ring-opacity-50" data-category="all">
                <span class="relative z-10 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                    All Posts
                </span>
            </button>
            <?php
            $cat_result = $conn->query("SELECT * FROM categories WHERE type='post'");
            while ($cat = $cat_result->fetch_assoc()) {
                echo '<button class="category-btn group relative px-6 py-3 bg-white border-2 border-gray-200 text-gray-700 font-semibold rounded-2xl hover:border-purple-300 hover:text-purple-600 transform hover:scale-105 transition-all duration-300 shadow-md hover:shadow-lg" data-category="' . $cat['id'] . '">';
                echo '<span class="relative z-10 flex items-center">';
                echo '<svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>';
                echo htmlspecialchars($cat['name']);
                echo '</span>';
                echo '</button>';
            }
            ?>
        </div>
    </div>
</section>

<!-- Blog Posts Grid -->
<section class="py-16 bg-gradient-to-br from-gray-50 via-white to-purple-50">
    <div class="max-w-7xl mx-auto px-4">
        <!-- Featured Post (if available) -->
        <?php
        $featured_result = $conn->query("
            SELECT p.*, c.name as category,
                   (SELECT COUNT(*) FROM post_likes WHERE post_id = p.id) as likes_count,
                   (SELECT COUNT(*) FROM post_comments WHERE post_id = p.id AND is_approved = TRUE) as comments_count
            FROM posts p
            LEFT JOIN categories c ON p.category_id = c.id
            ORDER BY p.views DESC LIMIT 1
        ");
        if ($featured_result->num_rows > 0) {
            $featured = $featured_result->fetch_assoc();
            echo '<div class="mb-16">';
            echo '<div class="bg-gradient-to-r from-purple-600 to-pink-600 rounded-2xl shadow-2xl overflow-hidden text-white relative">';
            echo '<div class="md:flex">';
            echo '<div class="md:w-1/2 p-8 md:p-12">';
            echo '<div class="mb-4">';
            echo '<span class="inline-flex items-center px-3 py-1 rounded-full bg-white bg-opacity-20 backdrop-blur-sm text-sm font-medium">';
            echo '<svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>';
            echo htmlspecialchars($featured['category']);
            echo '</span>';
            echo '</div>';
            echo '<h2 class="text-3xl md:text-4xl font-bold mb-4 leading-tight">' . htmlspecialchars($featured['title']) . '</h2>';
            echo '<p class="text-purple-100 text-lg mb-6 leading-relaxed">' . htmlspecialchars(substr(strip_tags($featured['content']), 0, 200)) . '...</p>';
            echo '<div class="flex items-center space-x-6 text-purple-100 mb-6">';
            echo '<div class="flex items-center"><svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg><span>' . number_format($featured['views']) . ' views</span></div>';
            echo '<div class="flex items-center"><svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg><span>' . $featured['likes_count'] . ' likes</span></div>';
            echo '<div class="flex items-center"><svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg><span>' . $featured['comments_count'] . ' comments</span></div>';
            echo '<div class="flex items-center"><svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg><span>' . date('M j, Y', strtotime($featured['created_at'])) . '</span></div>';
            echo '</div>';
            echo '<div class="flex flex-col sm:flex-row gap-3">';
            echo '<a href="read.php?id=' . $featured['id'] . '" class="inline-flex items-center justify-center px-6 py-3 bg-white text-purple-600 rounded-lg font-semibold hover:bg-gray-100 transition duration-200 shadow-lg">';
            echo 'Read Full Article <svg class="w-5 h-5 ml-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>';
            echo '</a>';
            echo '<button onclick="openSocialShareModal(\'' . urlencode($featured['title']) . '\', \'' . 'http://' . $_SERVER['HTTP_HOST'] . '/Media%20For%20Life/public/read.php?id=' . $featured['id'] . '\', \'' . urlencode(substr(strip_tags($featured['content']), 0, 150) . '...') . '\', \'' . ($featured['thumbnail'] && strpos($featured['thumbnail'], 'uploads/') === 0 ? '../' . $featured['thumbnail'] : $featured['thumbnail']) . '\', ' . $featured['id'] . ')" class="inline-flex items-center justify-center px-6 py-3 bg-transparent border-2 border-white text-white rounded-lg font-semibold hover:bg-white hover:text-purple-600 transition duration-200">';
            echo '<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path></svg>';
            echo 'Share Article';
            echo '</button>';
            echo '</div>';
            echo '</div>';
            if ($featured['thumbnail']) {
                $featured_src = $featured['thumbnail'];
                if (strpos($featured_src, 'uploads/') === 0) {
                    $featured_src = '../' . $featured_src;
                }
                echo '<div class="md:w-1/2 relative">';
                echo '<img src="' . htmlspecialchars($featured_src) . '" alt="' . htmlspecialchars($featured['title']) . '" class="w-full h-full object-cover">';
                echo '<div class="absolute inset-0 bg-gradient-to-r from-purple-600/20 to-pink-600/20"></div>';
                echo '</div>';
            }
            echo '</div>';
            echo '</div>';
            echo '</div>';
        }
        ?>

        <!-- All Posts Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="posts-list">
            <?php
            // Get posts with likes and comments counts
            $result = $conn->query("
                SELECT p.*, c.name as category,
                       (SELECT COUNT(*) FROM post_likes WHERE post_id = p.id) as likes_count,
                       (SELECT COUNT(*) FROM post_comments WHERE post_id = p.id AND is_approved = TRUE) as comments_count
                FROM posts p
                LEFT JOIN categories c ON p.category_id = c.id
                ORDER BY p.created_at DESC
            ");
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<article class="post-item bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition duration-300 transform hover:-translate-y-1" data-category="' . $row['category_id'] . '">';
                    echo '<div class="relative">';
                    if ($row['thumbnail']) {
                        // Handle both uploaded files and external URLs
                        $thumbnail_src = $row['thumbnail'];
                        if (strpos($thumbnail_src, 'uploads/') === 0) {
                            // Local uploaded file, add ../ prefix for public directory
                            $thumbnail_src = '../' . $thumbnail_src;
                        }
                        echo '<img src="' . htmlspecialchars($thumbnail_src) . '" alt="' . htmlspecialchars($row['title']) . '" class="w-full h-56 object-cover">';
                    } else {
                        echo '<div class="w-full h-56 bg-gradient-to-br from-purple-400 to-pink-500 flex items-center justify-center"><svg class="w-16 h-16 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path></svg></div>';
                    }
                    echo '<div class="absolute top-4 left-4">';
                    echo '<span class="bg-white bg-opacity-90 text-gray-800 px-3 py-1 rounded-full text-sm font-medium">' . htmlspecialchars($row['category']) . '</span>';
                    echo '</div>';
                    echo '</div>';
                    echo '<div class="p-6">';
                    echo '<h3 class="text-xl font-bold text-gray-900 mb-2">' . htmlspecialchars($row['title']) . '</h3>';
                    echo '<p class="text-gray-600 text-sm mb-4">' . htmlspecialchars(substr(strip_tags($row['content']), 0, 120)) . '...</p>';
                    echo '<div class="flex justify-between items-center text-sm text-gray-500 mb-4">';
                    echo '<span>' . date('M j, Y', strtotime($row['created_at'])) . '</span>';
                    echo '<div class="flex items-center space-x-3">';
                    echo '<span>' . $row['views'] . ' reads</span>';
                    echo '<span class="flex items-center"><svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>' . $row['likes_count'] . '</span>';
                    echo '<span class="flex items-center"><svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>' . $row['comments_count'] . '</span>';
                    echo '</div>';
                    echo '</div>';
                    echo '<div class="flex justify-between items-center">';
                    echo '<a href="read.php?id=' . $row['id'] . '" class="inline-flex items-center text-purple-600 hover:text-purple-800 font-medium">';
                    echo 'Read More <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>';
                    echo '</a>';
                    echo '<div class="flex items-center space-x-2">';
                    echo '<button onclick="toggleLike(' . $row['id'] . ')" class="inline-flex items-center text-gray-500 hover:text-red-500 transition duration-200 like-btn" data-post-id="' . $row['id'] . '">';
                    echo '<svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>';
                    echo '<span class="like-count">' . $row['likes_count'] . '</span>';
                    echo '</button>';
                    echo '<button onclick="openSocialShareModal(\'' . urlencode($row['title']) . '\', \'' . 'http://' . $_SERVER['HTTP_HOST'] . '/Media%20For%20Life/public/read.php?id=' . $row['id'] . '\', \'' . urlencode(substr(strip_tags($row['content']), 0, 150) . '...') . '\', \'' . ($row['thumbnail'] && strpos($row['thumbnail'], 'uploads/') === 0 ? '../' . $row['thumbnail'] : $row['thumbnail']) . '\', ' . $row['id'] . ')" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium">';
                    echo '<svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path></svg>';
                    echo 'Share';
                    echo '</button>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                    echo '</article>';
                }
            } else {
                echo '<div class="col-span-full text-center py-16">';
                echo '<svg class="w-24 h-24 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>';
                echo '<h3 class="text-xl font-medium text-gray-900 mb-2">No blog posts yet</h3>';
                echo '<p class="text-gray-500">Check back soon for new articles!</p>';
                echo '</div>';
            }
            ?>
        </div>
    </div>
</section>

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

    // Create professional share text
    const professionalText = `📖 ${decodedTitle}

${decodedExcerpt}

✨ Discover more inspiring content at Media For Life
🔗 ${url}

#MediaForLife #Faith #Inspiration #ChristianLiving`;

    // Create rich share data with image and link
    const shareData = {
        title: `📖 ${decodedTitle} - Media For Life`,
        text: professionalText,
        url: url
    };

    // Try to create share image using blog thumbnail with overlays
    if (imageUrl) {
        try {
            console.log('Creating share image using blog thumbnail...');
            const shareImageFile = await createBlogShareImage(imageUrl, decodedTitle, decodedExcerpt, url);
            if (shareImageFile) {
                shareData.files = [shareImageFile];
                imageIncluded = true;
                console.log('Blog share image created and included, size:', shareImageFile.size);
            }
        } catch (thumbnailError) {
            console.log('Thumbnail share image creation failed:', thumbnailError.message);

            // Fallback to just using the original thumbnail
            try {
                console.log('Using original thumbnail as fallback...');
                const thumbResponse = await fetch(imageUrl);
                if (thumbResponse.ok) {
                    const thumbBlob = await thumbResponse.blob();
                    const thumbFile = new File([thumbBlob], 'blog-thumbnail.jpg', { type: 'image/jpeg' });
                    shareData.files = [thumbFile];
                    imageIncluded = true;
                    console.log('Original blog thumbnail included');
                }
            } catch (thumbError) {
                console.log('Could not include thumbnail either:', thumbError.message);
            }
        }
    }

    // If no thumbnail available, try Canvas generation as final fallback
    if (!imageIncluded) {
        try {
            console.log('No thumbnail available, trying Canvas generation...');
            const imageFile = await generateBlogImageCanvas(decodedTitle, decodedExcerpt, postId);
            if (imageFile) {
                shareData.files = [imageFile];
                imageIncluded = true;
                console.log('Canvas-generated image included in share, size:', imageFile.size);
            }
        } catch (canvasError) {
            console.log('Canvas image generation failed:', canvasError.message);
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

// Create blog share image using thumbnail with text overlays
async function createBlogShareImage(imageUrl, title, excerpt, url) {
    return new Promise((resolve) => {
        const img = new Image();
        img.crossOrigin = 'anonymous';
        img.onload = () => {
            const canvas = document.createElement('canvas');
            const ctx = canvas.getContext('2d');

            // Set canvas dimensions (1200x630 is ideal for social sharing)
            canvas.width = 1200;
            canvas.height = 630;

            // Draw the thumbnail image as background
            ctx.drawImage(img, 0, 0, canvas.width, canvas.height);

            // Add gradient overlay for better text readability
            const gradient = ctx.createLinearGradient(0, canvas.height * 0.6, 0, canvas.height);
            gradient.addColorStop(0, 'rgba(0, 0, 0, 0)');
            gradient.addColorStop(1, 'rgba(0, 0, 0, 0.8)');

            ctx.fillStyle = gradient;
            ctx.fillRect(0, canvas.height * 0.6, canvas.width, canvas.height * 0.4);

            // Add Media For Life branding box on the top-left
            const boxWidth = 300;
            const boxHeight = 80;
            const boxX = 40;
            const boxY = 40;

            // Semi-transparent background for branding
            ctx.fillStyle = 'rgba(139, 92, 246, 0.9)'; // Purple with transparency
            ctx.fillRect(boxX, boxY, boxWidth, boxHeight);

            // Add "MEDIA FOR LIFE" text in the box
            ctx.fillStyle = '#FFFFFF';
            ctx.font = 'bold 18px Arial';
            ctx.textAlign = 'center';
            ctx.fillText('MEDIA FOR LIFE', boxX + boxWidth/2, boxY + 30);

            // Add website URL
            ctx.font = '14px Arial';
            ctx.fillText('www.mediaforlife.org', boxX + boxWidth/2, boxY + 55);

            // Add title at the bottom
            ctx.fillStyle = '#FFFFFF';
            ctx.font = 'bold 32px Arial';
            ctx.textAlign = 'left';

            const titleX = 50;
            let titleY = canvas.height - 160;

            // Word wrap title with better formatting
            const titleWords = title.split(' ');
            let titleLine = '';
            const maxTitleWidth = canvas.width - 100;

            for (let i = 0; i < titleWords.length; i++) {
                const testLine = titleLine + titleWords[i] + ' ';
                const metrics = ctx.measureText(testLine);
                if (metrics.width > maxTitleWidth && i > 0) {
                    ctx.fillText(titleLine.trim(), titleX, titleY);
                    titleLine = titleWords[i] + ' ';
                    titleY += 38;
                    // Limit to 2 lines for title
                    if (titleY > canvas.height - 120) break;
                } else {
                    titleLine = testLine;
                }
            }
            if (titleLine.trim()) {
                ctx.fillText(titleLine.trim(), titleX, titleY);
            }

            // Add excerpt with better formatting
            ctx.font = '18px Arial';
            ctx.fillStyle = '#F3F4F6'; // Light gray for better readability
            const excerptX = 50;
            let excerptY = titleY + 60;

            const excerptWords = excerpt.split(' ');
            let excerptLine = '';
            const maxExcerptWidth = canvas.width - 100;
            let linesAdded = 0;

            for (let i = 0; i < excerptWords.length && linesAdded < 3; i++) {
                const testLine = excerptLine + excerptWords[i] + ' ';
                const metrics = ctx.measureText(testLine);
                if (metrics.width > maxExcerptWidth && i > 0) {
                    ctx.fillText(excerptLine.trim(), excerptX, excerptY);
                    excerptLine = excerptWords[i] + ' ';
                    excerptY += 24;
                    linesAdded++;
                } else {
                    excerptLine = testLine;
                }
            }
            if (linesAdded < 3 && excerptLine.trim()) {
                ctx.fillText(excerptLine.trim(), excerptX, excerptY);
            }

            // Add professional call-to-action
            ctx.font = 'bold 20px Arial';
            ctx.fillStyle = '#8B5CF6'; // Purple
            ctx.fillText('📖 Read Full Article →', 50, canvas.height - 40);

            // Add hashtag
            ctx.font = '16px Arial';
            ctx.fillStyle = '#FFFFFF';
            ctx.textAlign = 'right';
            ctx.fillText('#MediaForLife', canvas.width - 50, canvas.height - 40);

            // Convert canvas to blob and create file
            canvas.toBlob((blob) => {
                if (blob) {
                    const imageFile = new File([blob], 'blog-share-image.jpg', { type: 'image/jpeg' });
                    resolve(imageFile);
                } else {
                    resolve(null);
                }
            }, 'image/jpeg', 0.9);
        };

        img.onerror = () => {
            console.log('Failed to load thumbnail image for share image creation');
            resolve(null);
        };

        img.src = imageUrl;
    });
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
    // Create professional share text
    const professionalText = `📖 ${title}

${excerpt}

✨ Discover more inspiring content at Media For Life
🔗 ${url}

#MediaForLife #Faith #Inspiration #ChristianLiving`;

    // Create social media sharing URLs
    const encodedUrl = encodeURIComponent(url);
    const encodedTitle = encodeURIComponent(title);
    const encodedText = encodeURIComponent(professionalText);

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
    const shareText = `📖 ${title}

${excerpt}

✨ Discover more inspiring content at Media For Life
🔗 ${url}

#MediaForLife #Faith #Inspiration #ChristianLiving`;

    // Try modern clipboard API first
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(shareText).then(() => {
            showNotification('Blog post details copied to clipboard!', 'green');
            closeShareDialog();
        }).catch(() => {
            // Fallback for older browsers
            oldSchoolCopy(url, decodedTitle, decodedExcerpt);
        });
    } else {
        oldSchoolCopy(url, title, excerpt);
    }
}

function oldSchoolCopy(url, title, excerpt) {
    const shareText = `📖 ${title}

${excerpt}

✨ Discover more inspiring content at Media For Life
🔗 ${url}

#MediaForLife #Faith #Inspiration #ChristianLiving`;

    const textArea = document.createElement('textarea');
    textArea.value = shareText;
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

document.getElementById('search').addEventListener('input', function() {
    const query = this.value.toLowerCase();
    const items = document.querySelectorAll('.post-item');
    items.forEach(item => {
        const title = item.querySelector('h3').textContent.toLowerCase();
        const desc = item.querySelector('p').textContent.toLowerCase();
        if (title.includes(query) || desc.includes(query)) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
});

document.querySelectorAll('.category-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const category = this.getAttribute('data-category');
        const items = document.querySelectorAll('.post-item');
        items.forEach(item => {
            if (category === 'all' || item.getAttribute('data-category') === category) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });

        // Remove active class from all buttons
        document.querySelectorAll('.category-btn').forEach(b => {
            b.classList.remove('active', 'bg-gradient-to-r', 'from-purple-600', 'to-indigo-600', 'text-white', 'ring-2', 'ring-purple-300', 'ring-opacity-50');
            b.classList.add('bg-white', 'border-2', 'border-gray-200', 'text-gray-700');
        });

        // Add active class to clicked button
        this.classList.remove('bg-white', 'border-2', 'border-gray-200', 'text-gray-700');
        this.classList.add('active', 'bg-gradient-to-r', 'from-purple-600', 'to-indigo-600', 'text-white', 'ring-2', 'ring-purple-300', 'ring-opacity-50');
    });
});

// Like functionality for blog page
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
            // Find the specific like button and count for this post
            const likeBtn = document.querySelector(`.like-btn[data-post-id="${postId}"]`);
            const likeCount = likeBtn.querySelector('.like-count');

            // Update like count
            likeCount.textContent = data.like_count;

            // Update button state
            if (data.liked) {
                likeBtn.classList.add('text-red-500');
                likeBtn.querySelector('svg').setAttribute('fill', 'currentColor');
            } else {
                likeBtn.classList.remove('text-red-500');
                likeBtn.querySelector('svg').setAttribute('fill', 'none');
            }

            showNotification(data.liked ? 'Post liked!' : 'Like removed!', 'green');
        } else {
            showNotification('Error updating like', 'red');
        }
    } catch (error) {
        console.error('Like error:', error);
        showNotification('Error updating like', 'red');
    }
}
</script>

<?php include 'social_share_modal.php'; ?>
<?php include 'footer.php'; ?>