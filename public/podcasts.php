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
<section class="bg-blue-600 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-4xl font-bold mb-4">Podcasts</h1>
        <p class="text-xl">Discover our collection of inspiring podcasts.</p>
    </div>
</section>

<!-- Enhanced Category Filters -->
<section class="bg-gradient-to-br from-slate-50 via-white to-blue-50/30 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center mb-8">
            <h2 class="text-3xl font-black text-gray-900 mb-4">Browse by Category</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Find podcasts that speak to your heart and inspire your faith journey</p>
            <div class="w-24 h-1 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full mx-auto mt-4"></div>
        </div>

        <!-- Category Pills -->
        <div class="flex flex-wrap justify-center gap-3" id="category-filters">
            <button class="category-btn active group relative px-6 py-3 bg-gradient-to-r from-purple-600 to-indigo-600 text-white font-semibold rounded-2xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 ring-2 ring-purple-300 ring-opacity-50" data-category="all">
                <span class="relative z-10 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                    All Podcasts
                </span>
            </button>
            <?php
            $cat_result = $conn->query("SELECT * FROM categories WHERE type='podcast'");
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

<!-- Podcasts Grid -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="podcasts-list">
            <?php
            $result = $conn->query("SELECT p.*, c.name as category FROM podcasts p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC");
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="podcast-item bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition duration-300 transform hover:-translate-y-1" data-category="' . $row['category_id'] . '">';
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
                        echo '<div class="w-full h-56 bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center"><svg class="w-16 h-16 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M18 3a1 1 0 00-1.196-.98l-10 2A1 1 0 006 5v9.114A4.369 4.369 0 005 14c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2V7.82l8-1.6v5.894A4.37 4.37 0 0015 14c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2V3z"></path></svg></div>';
                    }
                    echo '<div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity duration-300">';
                    echo '<a href="episode.php?id=' . $row['id'] . '" class="bg-white text-gray-900 rounded-full p-4 hover:bg-gray-100 transition"><svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20"><path d="M8 5v10l8-5-8-5z"></path></svg></a>';
                    echo '</div>';
                    echo '</div>';
                    echo '<div class="p-6">';
                    echo '<h3 class="text-xl font-bold text-gray-900 mb-2">' . htmlspecialchars($row['title']) . '</h3>';
                    echo '<p class="text-gray-600 text-sm mb-3">' . htmlspecialchars(substr($row['description'], 0, 120)) . '...</p>';
                    echo '<div class="flex justify-between items-center">';
                    echo '<span class="text-blue-600 text-sm font-medium">' . htmlspecialchars($row['category']) . '</span>';
                    echo '<span class="text-gray-500 text-sm">' . $row['views'] . ' listens</span>';
                    echo '</div>';
                    echo '<a href="episode.php?id=' . $row['id'] . '" class="mt-4 inline-flex items-center text-blue-600 hover:text-blue-800 font-medium">';
                    echo 'Listen Now <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>';
                    echo '</a>';
                    echo '</div>';
                    echo '</div>';
                }
            } else {
                echo '<div class="col-span-full text-center py-16">';
                echo '<svg class="w-24 h-24 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"></path></svg>';
                echo '<h3 class="text-xl font-medium text-gray-900 mb-2">No podcasts yet</h3>';
                echo '<p class="text-gray-500">Check back soon for new content!</p>';
                echo '</div>';
            }
            ?>
        </div>
    </div>
</section>

<script>
document.querySelectorAll('.category-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const category = this.getAttribute('data-category');
        const items = document.querySelectorAll('.podcast-item');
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
</script>

<?php include 'footer.php'; ?>