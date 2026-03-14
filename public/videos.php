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
<section class="bg-gradient-to-r from-green-600 to-teal-700 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-5xl font-bold mb-4">Watch Inspiring Videos</h1>
        <p class="text-xl mb-8">Discover powerful teachings and stories through our video collection from Media For Life.</p>
        <div class="max-w-md mx-auto">
            <input type="text" id="search" placeholder="Search videos..." class="w-full p-4 rounded-lg text-gray-900 focus:outline-none focus:ring-2 focus:ring-white">
        </div>
    </div>
</section>

<!-- Category Filters -->
<section class="bg-gradient-to-br from-slate-50 via-white to-blue-50/30 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center mb-8">
            <h2 class="text-3xl font-black text-gray-900 mb-4">Browse by Category</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Find videos that speak to your heart and inspire your faith journey</p>
            <div class="w-24 h-1 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full mx-auto mt-4"></div>
        </div>

        <!-- Category Pills -->
        <div class="flex flex-wrap justify-center gap-3" id="category-filters">
            <button class="category-btn active group relative px-6 py-3 bg-gradient-to-r from-purple-600 to-indigo-600 text-white font-semibold rounded-2xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 ring-2 ring-purple-300 ring-opacity-50" data-category="all">
                <span class="relative z-10 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                    All Videos
                </span>
            </button>
            <?php
            $cat_result = $conn->query("SELECT * FROM categories WHERE type='video'");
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

<!-- Videos Grid -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="videos-list">
            <?php
            $result = $conn->query("SELECT v.*, c.name as category FROM videos v LEFT JOIN categories c ON v.category_id = c.id ORDER BY v.created_at DESC");
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="video-item bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition duration-300 transform hover:-translate-y-1" data-category="' . $row['category_id'] . '">';
                    echo '<div class="relative">';
                    if ($row['thumbnail']) {
                        $thumbnail_src = $row['thumbnail'];
                        if (strpos($thumbnail_src, 'uploads/') === 0) {
                            $thumbnail_src = '../' . $thumbnail_src;
                        }
                        echo '<img src="' . htmlspecialchars($thumbnail_src) . '" alt="' . htmlspecialchars($row['title']) . '" class="w-full h-56 object-cover">';
                    } else {
                        echo '<div class="w-full h-56 bg-gradient-to-br from-green-400 to-teal-500 flex items-center justify-center"><svg class="w-16 h-16 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z"></path></svg></div>';
                    }
                    echo '<div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity duration-300">';
                    echo '<a href="episode?id=' . $row['id'] . '&type=video" class="bg-white text-gray-900 rounded-full p-4 hover:bg-gray-100 transition"><svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20"><path d="M8 5v10l8-5-8-5z"></path></svg></a>';
                    echo '</div>';
                    echo '</div>';
                    echo '<div class="p-6">';
                    echo '<h3 class="text-xl font-bold text-gray-900 mb-2">' . htmlspecialchars($row['title']) . '</h3>';
                    echo '<p class="text-gray-600 text-sm mb-3">' . htmlspecialchars(substr($row['description'], 0, 120)) . '...</p>';
                    echo '<div class="flex justify-between items-center">';
                    echo '<span class="text-green-600 text-sm font-medium">' . htmlspecialchars($row['category']) . '</span>';
                    echo '<span class="text-gray-500 text-sm">' . $row['views'] . ' views</span>';
                    echo '</div>';
                    echo '<a href="episode?id=' . $row['id'] . '&type=video" class="mt-4 inline-flex items-center text-green-600 hover:text-green-800 font-medium">';
                    echo 'Watch Now <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>';
                    echo '</a>';
                    echo '</div>';
                    echo '</div>';
                }
            } else {
                echo '<div class="col-span-full text-center py-16">';
                echo '<svg class="w-24 h-24 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>';
                echo '<h3 class="text-xl font-medium text-gray-900 mb-2">No videos yet</h3>';
                echo '<p class="text-gray-500">Check back soon for new content!</p>';
                echo '</div>';
            }
            ?>
        </div>
    </div>
</section>

<!-- YouTube Videos Section -->
<section class="py-16 bg-gradient-to-br from-red-50 via-white to-red-50/30">
    <div class="max-w-7xl mx-auto px-4">
        <!-- Section Header -->
        <div class="text-center mb-12">
            <h2 class="text-3xl font-black text-gray-900 mb-4">Latest from YouTube</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Watch our latest sermons and teachings directly from YouTube</p>
            <div class="w-24 h-1 bg-gradient-to-r from-red-500 to-red-600 rounded-full mx-auto mt-4"></div>
        </div>

        <!-- YouTube Videos Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="youtube-videos">
            <div class="col-span-full text-center py-8">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-red-100 rounded-full mb-4">
                    <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Loading YouTube Videos...</h3>
                <p class="text-gray-600">Fetching latest content from our channel</p>
            </div>
        </div>

        <!-- View More Button -->
        <div class="text-center mt-12">
            <a href="https://www.youtube.com/@Mediaforlife1" target="_blank" class="inline-flex items-center bg-red-600 text-white px-8 py-3 rounded-lg hover:bg-red-700 transition duration-200 font-semibold shadow-lg hover:shadow-xl">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                </svg>
                Visit Our YouTube Channel
            </a>
        </div>
    </div>
</section>

<script>
document.getElementById('search').addEventListener('input', function() {
    const query = this.value.toLowerCase();
    const items = document.querySelectorAll('.video-item');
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
        const items = document.querySelectorAll('.video-item');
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

// YouTube API Configuration
const YOUTUBE_API_KEY = 'AIzaSyDNWODR0qtzY8mE2Na6i9NVUkruFj0g0ms'; // Replace with your actual YouTube API key
const CHANNEL_ID = 'UCI1N-UmJtq4UfxWjtqKOl7A'; // Replace with your actual channel ID
const YOUTUBE_API_URL = 'https://www.googleapis.com/youtube/v3';

// Fetch YouTube videos
async function fetchYouTubeVideos() {
    try {
        // Get channel uploads playlist ID
        const channelResponse = await fetch(`${YOUTUBE_API_URL}/channels?part=contentDetails&id=${CHANNEL_ID}&key=${YOUTUBE_API_KEY}`);
        const channelData = await channelResponse.json();
        
        if (!channelData.items || channelData.items.length === 0) {
            showYouTubeError('Channel not found');
            return;
        }
        
        const uploadsPlaylistId = channelData.items[0].contentDetails.relatedPlaylists.uploads;
        
        // Get videos from uploads playlist
        const playlistResponse = await fetch(`${YOUTUBE_API_URL}/playlistItems?part=snippet,contentDetails&playlistId=${uploadsPlaylistId}&maxResults=6&order=date&key=${YOUTUBE_API_KEY}`);
        const playlistData = await playlistResponse.json();
        
        if (!playlistData.items || playlistData.items.length === 0) {
            showYouTubeError('No videos found');
            return;
        }
        
        // Get video details including view counts
        const videoIds = playlistData.items.map(item => item.contentDetails.videoId).join(',');
        const videosResponse = await fetch(`${YOUTUBE_API_URL}/videos?part=snippet,statistics&id=${videoIds}&key=${YOUTUBE_API_KEY}`);
        const videosData = await videosResponse.json();
        
        displayYouTubeVideos(videosData.items);
        
    } catch (error) {
        console.error('Error fetching YouTube videos:', error);
        showYouTubeError('Failed to load videos');
    }
}

// Display YouTube videos
function displayYouTubeVideos(videos) {
    const container = document.getElementById('youtube-videos');
    
    if (!videos || videos.length === 0) {
        showYouTubeError('No videos available');
        return;
    }
    
    const videosHTML = videos.map(video => {
        const videoId = video.id;
        const title = video.snippet.title;
        const description = video.snippet.description;
        const thumbnail = video.snippet.thumbnails.medium.url;
        const publishedAt = new Date(video.snippet.publishedAt).toLocaleDateString();
        const viewCount = parseInt(video.statistics.viewCount || 0).toLocaleString();
        
        return `
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition duration-300 transform hover:-translate-y-1">
                <div class="relative">
                    <img src="${thumbnail}" alt="${title}" class="w-full h-48 object-cover">
                    <div class="absolute inset-0 bg-black bg-opacity-0 hover:bg-opacity-30 transition-all duration-300 flex items-center justify-center">
                        <a href="https://www.youtube.com/watch?v=${videoId}" target="_blank" class="bg-red-600 text-white rounded-full p-3 hover:bg-red-700 transition transform hover:scale-110">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z"/>
                            </svg>
                        </a>
                    </div>
                    <div class="absolute top-2 right-2 bg-black bg-opacity-75 text-white text-xs px-2 py-1 rounded">
                        YouTube
                    </div>
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2">${title}</h3>
                    <p class="text-gray-600 text-sm mb-3 line-clamp-2">${description}</p>
                    <div class="flex justify-between items-center text-sm text-gray-500">
                        <span>${viewCount} views</span>
                        <span>${publishedAt}</span>
                    </div>
                    <a href="https://www.youtube.com/watch?v=${videoId}" target="_blank" class="mt-3 inline-flex items-center text-red-600 hover:text-red-800 font-medium text-sm">
                        Watch on YouTube 
                        <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                        </svg>
                    </a>
                </div>
            </div>
        `;
    }).join('');
    
    container.innerHTML = videosHTML;
}

// Show error message
function showYouTubeError(message) {
    const container = document.getElementById('youtube-videos');
    container.innerHTML = `
        <div class="col-span-full text-center py-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-red-100 rounded-full mb-4">
                <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">${message}</h3>
            <p class="text-gray-600 mb-4">Please check back later or visit our YouTube channel directly</p>
            <a href="https://www.youtube.com/@Mediaforlife1" target="_blank" class="inline-flex items-center text-red-600 hover:text-red-800 font-medium">
                Visit YouTube Channel
                <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                </svg>
            </a>
        </div>
    `;
}

// Load YouTube videos when page loads
document.addEventListener('DOMContentLoaded', function() {
    // Only fetch if API key is configured
    if (YOUTUBE_API_KEY && YOUTUBE_API_KEY !== 'AIzaSyYOUR_API_KEY_HERE') {
        fetchYouTubeVideos();
    } else {
        // Show placeholder with instructions
        showYouTubeError('YouTube API key not configured');
    }
});
</script>

<?php include 'footer.php'; ?>