<?php include __DIR__ . '/../config.php'; ?>

<?php
// Track unique visitors to the site
$user_ip = $_SERVER['REMOTE_ADDR'];
$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';

// Create visitors table if it doesn't exist
$create_table = "CREATE TABLE IF NOT EXISTS visitors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ip_address VARCHAR(45) NOT NULL,
    user_agent TEXT,
    first_visit TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_visit TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    visit_count INT DEFAULT 1,
    UNIQUE KEY unique_visitor (ip_address)
)";
$conn->query($create_table);

// Track this visitor
$visitor_check = $conn->prepare("SELECT id FROM visitors WHERE ip_address = ?");
$visitor_check->bind_param("s", $user_ip);
$visitor_check->execute();
$visitor_result = $visitor_check->get_result();

if ($visitor_result->num_rows == 0) {
    // New visitor - record first time visit
    $insert_visitor = $conn->prepare("INSERT INTO visitors (ip_address, user_agent) VALUES (?, ?)");
    $insert_visitor->bind_param("ss", $user_ip, $user_agent);
    $insert_visitor->execute();
}
// Don't update existing visitors - only count first-time visits

// Get total unique visitors count
$visitor_count_result = $conn->query("SELECT COUNT(*) as total FROM visitors");
$total_visitors = $visitor_count_result->fetch_assoc()['total'];
?>

<?php
// Handle file requests for uploads directory
$request_uri = $_SERVER['REQUEST_URI'];
$parsed_url = parse_url($request_uri);
$path = $parsed_url['path'];

// Check if this is a direct file request for uploads
if (strpos($path, '/uploads/') === 0) {
    $file_path = __DIR__ . $path;
    
    // Check if file exists and is readable
    if (file_exists($file_path) && is_readable($file_path)) {
        // Get file extension for MIME type
        $extension = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
        $mime_types = [
            'mp3' => 'audio/mpeg',
            'mp4' => 'video/mp4',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'pdf' => 'application/pdf',
            'txt' => 'text/plain',
            'css' => 'text/css',
            'js' => 'application/javascript'
        ];
        
        $mime_type = $mime_types[$extension] ?? 'application/octet-stream';
        
        // Set headers and serve file
        header('Content-Type: ' . $mime_type);
        header('Content-Length: ' . filesize($file_path));
        header('Cache-Control: public, max-age=31536000'); // Cache for 1 year
        header('Expires: ' . gmdate('D, d M Y H:i:s \G\M\T', time() + 31536000) . ' GMT');
        
        readfile($file_path);
        exit;
    } else {
        // File not found
        http_response_code(404);
        $old_dir = getcwd();
        chdir(__DIR__);
        include '404.php';
        chdir($old_dir);
        exit;
    }
}

// Handle direct access to specific PHP files
$allowed_files = ['episode.php', 'read.php', 'videos.php', 'podcasts.php', 'blog.php', 'contact.php', 'subscribe.php'];
$file_name = basename($path, '.php');

if (in_array($file_name . '.php', $allowed_files) && file_exists(__DIR__ . '/' . $file_name . '.php')) {
    // Change working directory to the public folder
    $old_dir = getcwd();
    chdir(__DIR__);
    
    // Include the requested file
    include __DIR__ . '/' . $file_name . '.php';
    
    // Restore original working directory
    chdir($old_dir);
    exit;
}

// Handle admin directory requests
if (strpos($path, '/admin/') === 0 && file_exists(__DIR__ . '/../admin/' . basename($path))) {
    include __DIR__ . '/../admin/' . basename($path);
    exit;
}

// Get stats for hero section
$podcast_count = $conn->query("SELECT COUNT(*) as count FROM podcasts")->fetch_assoc()['count'];
$video_count = $conn->query("SELECT COUNT(*) as count FROM videos")->fetch_assoc()['count'];
$post_count = $conn->query("SELECT COUNT(*) as count FROM posts")->fetch_assoc()['count'];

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

    <!-- Hero Section - Redesigned with Carousel and Video -->
    <style>
        /* Hero Carousel Styles */
        .hero-carousel {
            position: relative;
            width: 100%;
            height: 100vh;
            overflow: hidden;
        }

        /* Mobile responsive hero - not full viewport height */
        @media (max-width: 1023px) {
            .hero-carousel {
                height: auto;
                min-height: 100vh;
                padding: 2rem 0;
            }
            
            .hero-content {
                padding: 1rem 0;
            }
        }

        /* Tablet adjustments */
        @media (min-width: 768px) and (max-width: 1023px) {
            .hero-carousel {
                min-height: auto;
                padding: 3rem 0;
            }
        }

        .hero-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            opacity: 0;
            transition: opacity 0.8s ease-in-out;
            z-index: 1;
        }

        .hero-slide.active {
            opacity: 1;
            z-index: 2;
        }

        .hero-slide-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.7) 0%, rgba(0, 0, 0, 0.85) 50%, rgba(0, 0, 0, 0.8) 100%);
            z-index: 3;
        }

        .hero-slide-overlay::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 30% 50%, rgba(59, 130, 246, 0.15) 0%, transparent 50%);
            z-index: 1;
        }

        .hero-slide-overlay::after {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 70% 50%, rgba(147, 51, 234, 0.1) 0%, transparent 50%);
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 4;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-nav-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
            background-color: rgba(255, 255, 255, 0.5);
            border: 2px solid white;
        }

        .hero-nav-dot.active {
            background-color: white;
            transform: scale(1.3);
        }

        .hero-nav-dot:hover {
            background-color: rgba(255, 255, 255, 0.8);
        }

        .video-card-glow {
            box-shadow: 0 0 40px rgba(59, 130, 246, 0.3);
        }

        .video-card-glow:hover {
            box-shadow: 0 0 60px rgba(59, 130, 246, 0.5);
        }
    </style>

    <section class="hero-carousel">
        <!-- Carousel Slides -->
        <?php
        $carousel_images = explode(',', get_setting('hero_carousel_images', 'hero_carousel_6937fe4664f561.94794364.png,hero_carousel_6937fe46627fe0.31484696.jpg,hero_carousel_6937fe46648636.84334602.png,hero_carousel_693657dcbef454.43554863.png,hero_carousel_693657dcbf32d2.30462894.png'));
        foreach ($carousel_images as $index => $image) {
            $image = trim($image);
            $image_path = $image;
            if (strpos($image_path, 'uploads/') === 0) {
                $image_path = BASE_URL . $image_path;
            } else {
                $image_path = BASE_URL . 'uploads/images/' . $image_path;
            }
            $active_class = $index === 0 ? 'active' : '';
            echo '<div class="hero-slide ' . $active_class . '" style="background-image: url(\'' . str_replace(' ', '%20', htmlspecialchars($image_path)) . '\');"></div>';
        }
        ?>

        <!-- Overlay -->
        <div class="hero-slide-overlay"></div>

        <!-- Hero Content -->
        <div class="hero-content">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                <div class="grid md:grid-cols-2 gap-8 md:gap-12 items-center">
                    <!-- Left Content -->
                    <div class="text-white space-y-6 md:space-y-8 relative z-10">
                        <!-- Badge -->
                        <div class="inline-flex items-center px-3 py-1.5 sm:px-4 sm:py-2 rounded-full bg-white/15 backdrop-blur-md border border-white/30 text-xs sm:text-sm font-semibold">
                            <svg class="w-3 h-3 sm:w-4 sm:h-4 mr-1.5 sm:mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Welcome to Our Community
                        </div>

                        <!-- Main Heading -->
                        <div class="space-y-4">
                            <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-7xl font-black leading-tight">
                                <?php echo htmlspecialchars(get_setting('site_title', 'Media For Life')); ?>
                            </h1>
                            <div class="w-16 sm:w-20 h-1 bg-gradient-to-r from-blue-400 to-cyan-400 rounded-full"></div>
                        </div>

                        <!-- Description -->
                        <p class="text-base sm:text-lg md:text-xl text-gray-100 leading-relaxed max-w-2xl">
                            <?php echo htmlspecialchars(get_setting('site_description', 'Discover inspiring podcasts, powerful videos, and transformative articles that uplift your spirit and enrich your faith journey.')); ?>
                        </p>

                        <!-- CTA Buttons -->
                        <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 pt-2 sm:pt-4">
                            <a href="podcasts.php" class="group inline-flex items-center justify-center px-6 sm:px-8 py-3 sm:py-4 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-bold rounded-xl hover:from-blue-700 hover:to-blue-800 transform hover:scale-105 transition-all duration-300 shadow-lg text-sm sm:text-base">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M18 3a1 1 0 00-1.196-.98l-10 2A1 1 0 006 5v9.114A4.369 4.369 0 005 14c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2V7.82l8-1.6v5.894A4.37 4.37 0 0015 14c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2V3z"/>
                                </svg>
                                Explore Podcasts
                            </a>
                            <a href="videos.php" class="group inline-flex items-center justify-center px-6 sm:px-8 py-3 sm:py-4 bg-white/20 backdrop-blur-md border-2 border-white text-white font-bold rounded-xl hover:bg-white/30 transform hover:scale-105 transition-all duration-300 text-sm sm:text-base">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z"/>
                                </svg>
                                Watch Videos
                            </a>
                        </div>

                        <!-- Stats -->
                        <div class="flex gap-4 sm:gap-8 pt-6 sm:pt-8 border-t border-white/20">
                            <div>
                                <div class="text-2xl sm:text-3xl font-black text-cyan-300"><?php echo $podcast_count; ?>+</div>
                                <div class="text-xs sm:text-sm text-gray-200">Podcasts</div>
                            </div>
                            <div>
                                <div class="text-2xl sm:text-3xl font-black text-green-300"><?php echo $video_count; ?>+</div>
                                <div class="text-xs sm:text-sm text-gray-200">Videos</div>
                            </div>
                            <div>
                                <div class="text-2xl sm:text-3xl font-black text-purple-300"><?php echo $post_count; ?>+</div>
                                <div class="text-xs sm:text-sm text-gray-200">Articles</div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Video Card -->
                    <div class="relative z-10">
                        <div class="relative group video-card-glow rounded-3xl overflow-hidden transition-all duration-300">
                            <!-- Video Background Glow -->
                            <div class="absolute -inset-1 bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-600 rounded-3xl blur opacity-30 group-hover:opacity-50 transition duration-1000"></div>

                            <!-- Video Card Content -->
                            <div class="relative bg-black/40 backdrop-blur-xl rounded-2xl sm:rounded-3xl p-4 sm:p-6 border border-white/20">
                                <!-- Video Container -->
                                <div class="relative mb-4 sm:mb-6 overflow-hidden rounded-2xl shadow-2xl">
                                    <video
                                        id="hero-video"
                                        class="w-full h-48 sm:h-56 md:h-64 lg:h-72 object-cover rounded-2xl"
                                        poster="<?php echo BASE_URL; ?>uploads/images/<?php echo htmlspecialchars(get_setting('hero_video_poster', 'background1.jpg')); ?>"
                                    >
                                        <source src="<?php
                                            $video_url = htmlspecialchars(get_setting('hero_video_url', 'uploads/videos/sharon check 1.mp4'));
                                            $video_url = ltrim($video_url, '/');
                                            if (strpos($video_url, '../') === 0) {
                                                $video_url = substr($video_url, 3);
                                            }
                                            echo BASE_URL . $video_url;
                                        ?>" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>

                                    <!-- Featured Badge -->
                                    <div class="absolute top-4 left-4 bg-gradient-to-r from-red-500 to-pink-500 text-white px-4 py-2 rounded-full text-sm font-bold flex items-center shadow-lg">
                                        <div class="w-2 h-2 bg-white rounded-full mr-2 animate-pulse"></div>
                                        Featured
                                    </div>
                                </div>

                                <!-- Video Info -->
                                <div class="space-y-3 sm:space-y-4">
                                    <h3 class="text-xl sm:text-2xl font-bold text-white">
                                        <?php echo htmlspecialchars(get_setting('hero_video_title', 'Featured Video')); ?>
                                    </h3>
                                    <p class="text-gray-200 text-sm leading-relaxed">
                                        <?php echo htmlspecialchars(get_setting('hero_video_description', 'Watch our latest inspiring video content')); ?>
                                    </p>
                                    <button id="play-video-btn" class="w-full bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-bold py-3 px-6 rounded-xl transition-all duration-300 flex items-center justify-center group">
                                        <svg id="play-icon" class="w-5 h-5 mr-2 group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M8 5v10l8-5-8-5z"/>
                                        </svg>
                                        <span id="play-text">Play Now</span>
                                    </button>
                                    <script>
                                    document.addEventListener('DOMContentLoaded', function() {
                                        const video = document.getElementById('hero-video');
                                        const playBtn = document.getElementById('play-video-btn');
                                        const playIcon = document.getElementById('play-icon');
                                        const playText = document.getElementById('play-text');
                                        
                                        if (video && playBtn) {
                                            playBtn.addEventListener('click', function() {
                                                if (video.paused) {
                                                    video.play();
                                                    playIcon.innerHTML = '<path d="M5 4h3v12H5V4zm7 0h3v12h-3V4z"/>';
                                                    playText.textContent = 'Pause';
                                                } else {
                                                    video.pause();
                                                    playIcon.innerHTML = '<path d="M8 5v10l8-5-8-5z"/>';
                                                    playText.textContent = 'Play Now';
                                                }
                                            });
                                            
                                            video.addEventListener('ended', function() {
                                                playIcon.innerHTML = '<path d="M8 5v10l8-5-8-5z"/>';
                                                playText.textContent = 'Play Again';
                                                video.load();
                                            });
                                        }
                                    });
                                    </script>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Carousel Navigation Dots -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 flex items-center gap-3 z-10">
            <?php
            $carousel_images = explode(',', get_setting('hero_carousel_images', 'hero_carousel_6937fe4664f561.94794364.png,hero_carousel_6937fe46627fe0.31484696.jpg,hero_carousel_6937fe46648636.84334602.png,hero_carousel_693657dcbef454.43554863.png,hero_carousel_693657dcbf32d2.30462894.png'));
            foreach ($carousel_images as $index => $image) {
                $active_class = $index === 0 ? 'active' : '';
                echo '<button class="hero-nav-dot ' . $active_class . '" data-slide="' . $index . '" aria-label="Slide ' . ($index + 1) . '"></button>';
            }
            ?>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 animate-bounce z-10">
            <svg class="w-6 h-6 text-white/70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
            </svg>
        </div>

        <!-- Carousel JavaScript -->
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.hero-slide');
            const dots = document.querySelectorAll('.hero-nav-dot');
            let currentSlide = 0;
            let slideInterval;
            const slideCount = slides.length;

            function showSlide(index) {
                slides.forEach(slide => slide.classList.remove('active'));
                dots.forEach(dot => dot.classList.remove('active'));

                slides[index].classList.add('active');
                dots[index].classList.add('active');
                currentSlide = index;
            }

            function nextSlide() {
                const newIndex = (currentSlide + 1) % slideCount;
                showSlide(newIndex);
            }

            dots.forEach((dot, index) => {
                dot.addEventListener('click', () => {
                    showSlide(index);
                    clearInterval(slideInterval);
                    slideInterval = setInterval(nextSlide, 6000);
                });
            });

            function startSlideShow() {
                slideInterval = setInterval(nextSlide, 6000);
            }

            const heroCarousel = document.querySelector('.hero-carousel');
            if (heroCarousel) {
                heroCarousel.addEventListener('mouseenter', () => clearInterval(slideInterval));
                heroCarousel.addEventListener('mouseleave', () => startSlideShow());
            }

            if (slides.length > 0) {
                showSlide(0);
                startSlideShow();
            }
        });
        </script>
    </section>

    <!-- Enhanced Stats Section -->
    <section class="relative py-20 overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute inset-0 bg-gradient-to-br from-slate-50 via-blue-50/30 to-indigo-50/50"></div>
        <div class="absolute inset-0" style="background-image: radial-gradient(circle at 25% 25%, rgba(59, 130, 246, 0.05) 0%, transparent 50%), radial-gradient(circle at 75% 75%, rgba(147, 51, 234, 0.05) 0%, transparent 50%);"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-4">
                    Our <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Impact</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Promoting creativity, educating audiences about media production, and providing entertainment.
                </p>
                <div class="w-24 h-1 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full mx-auto mt-6"></div>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
                <?php
                $podcast_count = $conn->query("SELECT COUNT(*) as count FROM podcasts")->fetch_assoc()['count'];
                $video_count = $conn->query("SELECT COUNT(*) as count FROM videos")->fetch_assoc()['count'];
                $post_count = $conn->query("SELECT COUNT(*) as count FROM posts")->fetch_assoc()['count'];
                $total_views = $total_visitors;
                ?>

                <!-- Podcasts Stat -->
                <div class="group relative">
                    <div class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-blue-800 rounded-2xl blur opacity-25 group-hover:opacity-40 transition duration-1000 group-hover:duration-200"></div>
                    <div class="relative bg-white rounded-2xl p-8 shadow-xl hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 border border-blue-50">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M18 3a1 1 0 00-1.196-.98l-10 2A1 1 0 006 5v9.114A4.369 4.369 0 005 14c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2V7.82l8-1.6v5.894A4.37 4.37 0 0015 14c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2V3z"/>
                                </svg>
                            </div>
                            <div class="text-right">
                                <div class="text-3xl lg:text-4xl font-black text-blue-600 mb-1"><?php echo number_format($podcast_count); ?>+</div>
                                <div class="text-sm font-semibold text-blue-500 uppercase tracking-wide">Podcasts</div>
                            </div>
                        </div>
                        <div class="w-full bg-blue-100 rounded-full h-2">
                            <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-2 rounded-full" style="width: <?php echo min(100, ($podcast_count / max(1, $podcast_count + $video_count + $post_count)) * 100); ?>%"></div>
                        </div>
                    </div>
                </div>

                <!-- Videos Stat -->
                <div class="group relative">
                    <div class="absolute -inset-1 bg-gradient-to-r from-green-600 to-green-800 rounded-2xl blur opacity-25 group-hover:opacity-40 transition duration-1000 group-hover:duration-200"></div>
                    <div class="relative bg-white rounded-2xl p-8 shadow-xl hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 border border-green-50">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z"/>
                                </svg>
                            </div>
                            <div class="text-right">
                                <div class="text-3xl lg:text-4xl font-black text-green-600 mb-1"><?php echo number_format($video_count); ?>+</div>
                                <div class="text-sm font-semibold text-green-500 uppercase tracking-wide">Videos</div>
                            </div>
                        </div>
                        <div class="w-full bg-green-100 rounded-full h-2">
                            <div class="bg-gradient-to-r from-green-500 to-green-600 h-2 rounded-full" style="width: <?php echo min(100, ($video_count / max(1, $podcast_count + $video_count + $post_count)) * 100); ?>%"></div>
                        </div>
                    </div>
                </div>

                <!-- Articles Stat -->
                <div class="group relative">
                    <div class="absolute -inset-1 bg-gradient-to-r from-purple-600 to-purple-800 rounded-2xl blur opacity-25 group-hover:opacity-40 transition duration-1000 group-hover:duration-200"></div>
                    <div class="relative bg-white rounded-2xl p-8 shadow-xl hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 border border-purple-50">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                            </div>
                            <div class="text-right">
                                <div class="text-3xl lg:text-4xl font-black text-purple-600 mb-1"><?php echo number_format($post_count); ?>+</div>
                                <div class="text-sm font-semibold text-purple-500 uppercase tracking-wide">Articles</div>
                            </div>
                        </div>
                        <div class="w-full bg-purple-100 rounded-full h-2">
                            <div class="bg-gradient-to-r from-purple-500 to-purple-600 h-2 rounded-full" style="width: <?php echo min(100, ($post_count / max(1, $podcast_count + $video_count + $post_count)) * 100); ?>%"></div>
                        </div>
                    </div>
                </div>

                <!-- Total Views Stat -->
                <div class="group relative">
                    <div class="absolute -inset-1 bg-gradient-to-r from-red-600 to-red-800 rounded-2xl blur opacity-25 group-hover:opacity-40 transition duration-1000 group-hover:duration-200"></div>
                    <div class="relative bg-white rounded-2xl p-8 shadow-xl hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 border border-red-50">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-red-600 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </div>
                            <div class="text-right">
                                <div class="text-3xl lg:text-4xl font-black text-red-600 mb-1"><?php echo number_format($total_views); ?>+</div>
                                <div class="text-sm font-semibold text-red-500 uppercase tracking-wide">Site Visitors</div>
                            </div>
                        </div>
                        <div class="w-full bg-red-100 rounded-full h-2">
                            <div class="bg-gradient-to-r from-red-500 to-red-600 h-2 rounded-full" style="width: 100%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Call to Action -->
            <div class="text-center mt-16">
                <p class="text-gray-600 mb-6">Join thousands of believers growing in faith through our content</p>
                <a href="#newsletter" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-bold rounded-2xl hover:from-blue-700 hover:to-purple-700 transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    Get Started Today
                </a>
            </div>
        </div>
    </section>

    <!-- Enhanced Featured Content -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center mb-16">
                <div class="inline-flex items-center px-4 py-2 rounded-full bg-gradient-to-r from-blue-50 to-purple-50 border border-blue-200 mb-6">
                    <svg class="w-5 h-5 text-blue-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    <span class="text-sm font-semibold text-blue-700">Featured Content</span>
                </div>
                <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-6">
                    Discover our <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">best Content</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                    Explore our most popular and inspiring media productions, featuring powerful stories, engaging podcasts, and creative videos designed to inform, inspire, and entertain.
                </p>
                <div class="w-24 h-1 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full mx-auto mt-8"></div>
            </div>

            <!-- Enhanced Latest Podcasts -->
            <div class="mb-20">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-12 gap-4">
                    <div>
                        <h3 class="text-3xl font-black text-gray-900 mb-2">Latest Podcasts</h3>
                        <p class="text-gray-600">Fresh audio content to inspire your faith journey</p>
                    </div>
                    <a href="podcasts.php" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-bold rounded-xl hover:from-blue-700 hover:to-blue-800 transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl group">
                        <span>View All Podcasts</span>
                        <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <?php
                    $result = $conn->query("SELECT p.*, c.name as category FROM podcasts p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC LIMIT 3");
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo '<div class="group relative bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-3 overflow-hidden border border-gray-100">';
                            echo '<div class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl blur opacity-25 group-hover:opacity-40 transition duration-1000 group-hover:duration-200 -z-10"></div>';

                            echo '<div class="relative">';
                            if ($row['thumbnail']) {
                                $thumbnail_src = $row['thumbnail'];
                                if (strpos($thumbnail_src, 'uploads/') === 0) {
                                    $thumbnail_src = BASE_URL . $thumbnail_src;
                                } else {
                                    $thumbnail_src = BASE_URL . 'uploads/images/' . $thumbnail_src;
                                }
                                echo '<div class="relative overflow-hidden">';
                                echo '<img src="' . htmlspecialchars($thumbnail_src) . '" alt="' . htmlspecialchars($row['title']) . '" class="w-full h-56 object-cover group-hover:scale-110 transition-transform duration-700">';
                                echo '<div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>';
                                echo '<div class="absolute bottom-4 left-4 right-4 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300 opacity-0 group-hover:opacity-100">';
                                echo '<button onclick="window.location.href=\'episode.php?id=' . $row['id'] . '\'" class="w-full bg-white/20 backdrop-blur-sm text-white py-2 px-4 rounded-lg font-semibold hover:bg-white hover:text-blue-600 transition-all duration-300 flex items-center justify-center cursor-pointer">';
                                echo '<svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M18 3a1 1 0 00-1.196-.98l-10 2A1 1 0 006 5v9.114A4.369 4.369 0 005 14c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2V7.82l8-1.6v5.894A4.37 4.37 0 0015 14c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2V3z"/></svg>';
                                echo 'Play Now';
                                echo '</button>';
                                echo '</div>';
                                echo '</div>';
                            } else {
                                echo '<div class="w-full h-56 bg-gradient-to-br from-blue-400 via-blue-500 to-purple-600 flex items-center justify-center relative overflow-hidden">';
                                echo '<div class="absolute inset-0 bg-black/20"></div>';
                                echo '<svg class="w-16 h-16 text-white relative z-10" fill="currentColor" viewBox="0 0 20 20"><path d="M18 3a1 1 0 00-1.196-.98l-10 2A1 1 0 006 5v9.114A4.369 4.369 0 005 14c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2V7.82l8-1.6v5.894A4.37 4.37 0 0015 14c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2V3z"/></svg>';
                                echo '</div>';
                            }

                            echo '<div class="absolute top-4 left-4 bg-gradient-to-r from-blue-600 to-blue-700 text-white px-4 py-2 rounded-full text-sm font-bold shadow-lg">';
                            echo htmlspecialchars($row['category']);
                            echo '</div>';

                            echo '<div class="absolute top-4 right-4 bg-black/50 backdrop-blur-sm text-white px-3 py-1 rounded-full text-xs font-medium flex items-center">';
                            echo '<svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>';
                            echo number_format($row['views']);
                            echo '</div>';
                            echo '</div>';

                            echo '<div class="p-6">';
                            echo '<h4 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2 group-hover:text-blue-600 transition-colors duration-300">' . htmlspecialchars($row['title']) . '</h4>';
                            echo '<p class="text-gray-600 text-sm mb-4 line-clamp-3 leading-relaxed">' . htmlspecialchars(substr($row['description'], 0, 120)) . '...</p>';

                            echo '<div class="flex items-center justify-between">';
                            echo '<div class="flex items-center text-gray-500 text-sm">';
                            echo '<svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
                            echo date('M j, Y', strtotime($row['created_at']));
                            echo '</div>';
                            echo '<a href="episode.php?id=' . $row['id'] . '" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-semibold text-sm group/link">';
                            echo '<span>Listen Now</span>';
                            echo '<svg class="w-4 h-4 ml-1 group-hover/link:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>';
                            echo '</a>';
                            echo '</div>';
                            echo '</div>';
                            echo '</div>';
                        }
                    } else {
                        echo '<div class="col-span-full text-center py-16 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl border-2 border-dashed border-blue-200">';
                        echo '<div class="max-w-md mx-auto">';
                        echo '<svg class="w-20 h-20 text-blue-300 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/></svg>';
                        echo '<h3 class="text-2xl font-bold text-gray-900 mb-3">Coming Soon</h3>';
                        echo '<p class="text-gray-600 leading-relaxed">We\'re working on amazing podcast content that will inspire and uplift your faith journey. Stay tuned!</p>';
                        echo '<div class="mt-6">';
                        echo '<a href="podcasts.php" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition-colors duration-300">';
                        echo '<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>';
                        echo 'Explore Podcasts';
                        echo '</a>';
                        echo '</div>';
                        echo '</div>';
                        echo '</div>';
                    }
                    ?>
                </div>
            </div>

            <!-- Enhanced Popular Videos -->
            <div class="mb-20">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-12 gap-4">
                    <div>
                        <h3 class="text-3xl font-black text-gray-900 mb-2">Popular Videos</h3>
                        <p class="text-gray-600">Most viewed video content inspiring faith and transformation</p>
                    </div>
                    <a href="videos.php" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white font-bold rounded-xl hover:from-green-700 hover:to-green-800 transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl group">
                        <span>View All Videos</span>
                        <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <?php
                    $result = $conn->query("SELECT v.*, c.name as category FROM videos v LEFT JOIN categories c ON v.category_id = c.id ORDER BY v.views DESC LIMIT 3");
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo '<div class="group relative bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-3 overflow-hidden border border-gray-100">';
                            echo '<div class="absolute -inset-1 bg-gradient-to-r from-green-600 to-teal-600 rounded-2xl blur opacity-25 group-hover:opacity-40 transition duration-1000 group-hover:duration-200 -z-10"></div>';

                            echo '<div class="relative">';
                            if ($row['thumbnail']) {
                                $thumbnail_src = $row['thumbnail'];
                                if (strpos($thumbnail_src, 'uploads/') === 0) {
                                    $thumbnail_src = BASE_URL . $thumbnail_src;
                                } else {
                                    $thumbnail_src = BASE_URL . 'uploads/images/' . $thumbnail_src;
                                }
                                echo '<div class="relative overflow-hidden">';
                                echo '<img src="' . htmlspecialchars($thumbnail_src) . '" alt="' . htmlspecialchars($row['title']) . '" class="w-full h-56 object-cover group-hover:scale-110 transition-transform duration-700">';
                                echo '<div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>';
                                echo '<div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">';
                                echo '<div onclick="window.location.href=\'episode.php?id=' . $row['id'] . '&type=video\'" class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center border border-white/30 hover:bg-white hover:scale-110 transition-all duration-300 cursor-pointer group/play">';
                                echo '<svg class="w-8 h-8 text-white group-hover/play:text-green-600 transition-colors duration-300" fill="currentColor" viewBox="0 0 20 20"><path d="M8 5v10l8-5-8-5z"/></svg>';
                                echo '</div>';
                                echo '</div>';
                                echo '</div>';
                            } else {
                                echo '<div class="w-full h-56 bg-gradient-to-br from-green-400 via-green-500 to-teal-600 flex items-center justify-center relative overflow-hidden">';
                                echo '<div class="absolute inset-0 bg-black/20"></div>';
                                echo '<svg class="w-16 h-16 text-white relative z-10" fill="currentColor" viewBox="0 0 20 20"><path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z"/></svg>';
                                echo '</div>';
                            }

                            echo '<div class="absolute top-4 left-4 bg-gradient-to-r from-green-600 to-green-700 text-white px-4 py-2 rounded-full text-sm font-bold shadow-lg">';
                            echo htmlspecialchars($row['category']);
                            echo '</div>';

                            echo '<div class="absolute top-4 right-4 bg-black/50 backdrop-blur-sm text-white px-3 py-1 rounded-full text-xs font-medium flex items-center">';
                            echo '<svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>';
                            echo number_format($row['views']);
                            echo '</div>';

                            echo '<div class="absolute bottom-4 left-4 right-4 bg-black/50 backdrop-blur-sm text-white px-4 py-2 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300">';
                            echo '<div class="flex items-center justify-between text-sm">';
                            echo '<span class="flex items-center"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>' . date('M j, Y', strtotime($row['created_at'])) . '</span>';
                            echo '<span class="flex items-center"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1.586a1 1 0 01.707.293l.707.707A1 1 0 0012.414 11H15m2 0h1.586a1 1 0 01.707.293l.707.707A1 1 0 0020.414 12H21"/></svg>' . gmdate('i:s', strtotime($row['created_at'])) . '</span>';
                            echo '</div>';
                            echo '</div>';
                            echo '</div>';

                            echo '<div class="p-6">';
                            echo '<h4 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2 group-hover:text-green-600 transition-colors duration-300">' . htmlspecialchars($row['title']) . '</h4>';
                            echo '<p class="text-gray-600 text-sm mb-4 line-clamp-3 leading-relaxed">' . htmlspecialchars(substr($row['description'], 0, 120)) . '...</p>';

                            echo '<div class="flex items-center justify-between">';
                            echo '<div class="flex items-center text-gray-500 text-sm">';
                            echo '<svg class="w-4 h-4 mr-1 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>';
                            echo 'Popular';
                            echo '</div>';
                            echo '<a href="episode.php?id=' . $row['id'] . '&type=video" class="inline-flex items-center text-green-600 hover:text-green-700 font-semibold text-sm group/link">';
                            echo '<span>Watch Now</span>';
                            echo '<svg class="w-4 h-4 ml-1 group-hover/link:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>';
                            echo '</a>';
                            echo '</div>';
                            echo '</div>';
                            echo '</div>';
                        }
                    } else {
                        echo '<div class="col-span-full text-center py-16 bg-gradient-to-br from-green-50 to-teal-50 rounded-2xl border-2 border-dashed border-green-200">';
                        echo '<div class="max-w-md mx-auto">';
                        echo '<svg class="w-20 h-20 text-green-300 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>';
                        echo '<h3 class="text-2xl font-bold text-gray-900 mb-3">Coming Soon</h3>';
                        echo '<p class="text-gray-600 leading-relaxed">Powerful video content that will inspire and transform lives is on the way. Stay connected!</p>';
                        echo '<div class="mt-6">';
                        echo '<a href="videos.php" class="inline-flex items-center px-6 py-3 bg-green-600 text-white font-semibold rounded-xl hover:bg-green-700 transition-colors duration-300">';
                        echo '<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>';
                        echo 'Explore Videos';
                        echo '</a>';
                        echo '</div>';
                        echo '</div>';
                        echo '</div>';
                    }
                    ?>
                </div>
            </div>

            <!-- Enhanced Recent Articles -->
            <div class="mb-20">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-12 gap-4">
                    <div>
                        <h3 class="text-3xl font-black text-gray-900 mb-2">Recent Articles</h3>
                        <p class="text-gray-600">Latest insights and teachings to deepen your faith</p>
                    </div>
                    <a href="blog.php" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-purple-600 to-purple-700 text-white font-bold rounded-xl hover:from-purple-700 hover:to-purple-800 transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl group">
                        <span>View All Articles</span>
                        <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <?php
                    $result = $conn->query("SELECT p.*, c.name as category FROM posts p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC LIMIT 3");
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo '<article class="group relative bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-3 overflow-hidden border border-gray-100">';
                            echo '<div class="absolute -inset-1 bg-gradient-to-r from-purple-600 to-pink-600 rounded-2xl blur opacity-25 group-hover:opacity-40 transition duration-1000 group-hover:duration-200 -z-10"></div>';

                            echo '<div class="relative">';
                            if ($row['thumbnail']) {
                                $thumbnail_src = $row['thumbnail'];
                                if (strpos($thumbnail_src, 'uploads/') === 0) {
                                    $src_path = BASE_URL . $thumbnail_src;
                                    $check_path = dirname(__DIR__) . '/' . $thumbnail_src;
                                } else {
                                    $src_path = BASE_URL . 'uploads/images/' . $thumbnail_src;
                                    $check_path = dirname(__DIR__) . '/uploads/images/' . $thumbnail_src;
                                }
                                if (file_exists($check_path)) {
                                    echo '<div class="relative overflow-hidden">';
                                    echo '<img src="' . htmlspecialchars($src_path) . '" alt="' . htmlspecialchars($row['title']) . '" class="w-full h-56 object-cover group-hover:scale-110 transition-transform duration-700">';
                                    echo '<div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>';
                                    echo '</div>';
                                } else {
                                    echo '<div class="w-full h-56 bg-gradient-to-br from-purple-400 via-purple-500 to-pink-600 flex items-center justify-center relative overflow-hidden">';
                                    echo '<div class="absolute inset-0 bg-black/20"></div>';
                                    echo '<svg class="w-16 h-16 text-white relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>';
                                    echo '</div>';
                                }
                            } else {
                                echo '<div class="w-full h-56 bg-gradient-to-br from-purple-400 via-purple-500 to-pink-600 flex items-center justify-center relative overflow-hidden">';
                                echo '<div class="absolute inset-0 bg-black/20"></div>';
                                echo '<svg class="w-16 h-16 text-white relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>';
                                echo '</div>';
                            }

                            echo '<div class="absolute top-4 left-4 bg-gradient-to-r from-purple-600 to-purple-700 text-white px-4 py-2 rounded-full text-sm font-bold shadow-lg">';
                            echo htmlspecialchars($row['category']);
                            echo '</div>';

                            echo '<div class="absolute top-4 right-4 bg-black/50 backdrop-blur-sm text-white px-3 py-1 rounded-full text-xs font-medium flex items-center">';
                            echo '<svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
                            echo date('M j', strtotime($row['created_at']));
                            echo '</div>';
                            echo '</div>';

                            echo '<div class="p-6">';
                            echo '<h4 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2 group-hover:text-purple-600 transition-colors duration-300">' . htmlspecialchars($row['title']) . '</h4>';
                            echo '<p class="text-gray-600 text-sm mb-4 line-clamp-3 leading-relaxed">' . htmlspecialchars(substr(strip_tags($row['content']), 0, 120)) . '...</p>';

                            echo '<div class="flex items-center justify-between">';
                            echo '<div class="flex items-center text-gray-500 text-sm">';
                            echo '<svg class="w-4 h-4 mr-1 text-purple-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>';
                            echo 'Published';
                            echo '</div>';
                            echo '<a href="read.php?id=' . $row['id'] . '" class="inline-flex items-center text-purple-600 hover:text-purple-700 font-semibold text-sm group/link">';
                            echo '<span>Read Article</span>';
                            echo '<svg class="w-4 h-4 ml-1 group-hover/link:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>';
                            echo '</a>';
                            echo '</div>';
                            echo '</div>';
                            echo '</article>';
                        }
                    } else {
                        echo '<div class="col-span-full text-center py-16 bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl border-2 border-dashed border-purple-200">';
                        echo '<div class="max-w-md mx-auto">';
                        echo '<svg class="w-20 h-20 text-purple-300 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>';
                        echo '<h3 class="text-2xl font-bold text-gray-900 mb-3">Coming Soon</h3>';
                        echo '<p class="text-gray-600 leading-relaxed">Transformative articles and teachings that will enrich your spiritual journey are being prepared. Stay tuned!</p>';
                        echo '<div class="mt-6">';
                        echo '<a href="blog.php" class="inline-flex items-center px-6 py-3 bg-purple-600 text-white font-semibold rounded-xl hover:bg-purple-700 transition-colors duration-300">';
                        echo '<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>';
                        echo 'Explore Articles';
                        echo '</a>';
                        echo '</div>';
                        echo '</div>';
                        echo '</div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Enhanced Newsletter Section -->
    <section id="newsletter" class="relative py-20 overflow-hidden">
        <!-- Background with animated elements -->
        <div class="absolute inset-0 bg-gradient-to-br from-blue-600 via-purple-600 to-indigo-700"></div>
        <div class="absolute inset-0">
            <div class="absolute top-10 left-10 w-32 h-32 bg-white/5 rounded-full blur-xl animate-pulse"></div>
            <div class="absolute bottom-10 right-10 w-40 h-40 bg-white/5 rounded-full blur-xl animate-pulse" style="animation-delay: 1s;"></div>
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-24 h-24 bg-white/10 rounded-full blur-lg animate-pulse" style="animation-delay: 2s;"></div>
        </div>

        <!-- Floating elements -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-20 left-20 text-white/10 animate-bounce" style="animation-delay: 0s; animation-duration: 3s;">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/><path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/></svg>
            </div>
            <div class="absolute bottom-32 right-32 text-white/10 animate-bounce" style="animation-delay: 1s; animation-duration: 4s;">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M18 3a1 1 0 00-1.196-.98l-10 2A1 1 0 006 5v9.114A4.369 4.369 0 005 14c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2V7.82l8-1.6v5.894A4.37 4.37 0 0015 14c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2V3z"/></svg>
            </div>
            <div class="absolute top-32 right-20 text-white/10 animate-bounce" style="animation-delay: 2s; animation-duration: 3.5s;">
                <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20"><path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z"/></svg>
            </div>
        </div>

        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <!-- Badge -->
            <div class="inline-flex items-center px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white text-sm font-medium mb-8">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                Stay Updated
            </div>

            <!-- Main heading -->
            <h2 class="text-4xl md:text-5xl font-black text-white mb-6">
                Never Miss an <span class="bg-gradient-to-r from-yellow-300 to-orange-300 bg-clip-text text-transparent">Update</span>
            </h2>

            <!-- Description -->
            <p class="text-xl text-blue-100 mb-12 max-w-2xl mx-auto leading-relaxed">
                Join thousands of believers who receive weekly inspiration, new content notifications, and exclusive spiritual insights delivered straight to your inbox.
            </p>

            <!-- Enhanced subscription form -->
            <div class="max-w-lg mx-auto">
                <form action="subscribe.php" method="post" class="relative">
                    <!-- Form container with glow effect -->
                    <div class="relative group">
                        <div class="absolute -inset-1 bg-gradient-to-r from-white/20 to-white/10 rounded-2xl blur opacity-75 group-hover:opacity-100 transition duration-1000 group-hover:duration-200"></div>

                        <div class="relative bg-white/10 backdrop-blur-xl rounded-2xl p-2 border border-white/20">
                            <div class="flex gap-2">
                                <div class="flex-1 relative">
                                    <input
                                        type="email"
                                        name="email"
                                        placeholder="Enter your email address"
                                        required
                                        class="w-full px-6 py-4 bg-white/5 border border-white/20 rounded-xl text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-white/50 focus:border-white/50 transition-all duration-300 text-lg"
                                    >
                                    <div class="absolute left-4 top-1/2 transform -translate-y-1/2 text-white/40">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                                        </svg>
                                    </div>
                                </div>

                                <button
                                    type="submit"
                                    class="px-8 py-4 bg-gradient-to-r from-white to-gray-100 text-blue-600 font-bold rounded-xl hover:from-gray-100 hover:to-white transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl flex items-center justify-center group"
                                >
                                    <span class="mr-2">Subscribe</span>
                                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>

                <!-- Trust indicators -->
                <div class="flex items-center justify-center gap-8 mt-8 text-white/60 text-sm">
                    <div class="flex items-center">
                        <svg class="w-4 h-4 mr-2 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        No Spam
                    </div>
                    <div class="flex items-center">
                        <svg class="w-4 h-4 mr-2 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                        </svg>
                        Unsubscribe Anytime
                    </div>
                    <div class="flex items-center">
                        <svg class="w-4 h-4 mr-2 text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/>
                        </svg>
                        Weekly Inspiration
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom wave -->
        <div class="absolute bottom-0 left-0 right-0">
            <svg viewBox="0 0 1440 120" class="w-full h-16 fill-current text-gray-100">
                <path d="M0,96L48,101.3C96,107,192,117,288,112C384,107,480,85,576,80C672,75,768,85,864,96C960,107,1056,117,1152,112C1248,107,1344,85,1392,74.7L1440,64L1440,120L1392,120C1344,120,1248,120,1152,120C1056,120,960,120,864,120C768,120,672,120,576,120C480,120,384,120,288,120C192,120,96,120,48,120L0,120Z"></path>
            </svg>
        </div>
    </section>

    <style>
        .carousel-container {
            position: relative;
            width: 100%;
            height: 100%;
        }

        .carousel-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            opacity: 0;
            transition: opacity 1.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .carousel-slide.active {
            opacity: 1;
        }

        .carousel-slide::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(0,0,0,0.1) 0%, rgba(0,0,0,0.2) 100%);
        }

        /* Animated gradient text */
        @keyframes gradient-x {
            0%, 100% {
                background-size: 200% 200%;
                background-position: left center;
            }
            50% {
                background-size: 200% 200%;
                background-position: right center;
            }
        }

        .animate-gradient-x {
            animation: gradient-x 3s ease infinite;
            background-size: 200% 200%;
        }

        /* Enhanced carousel dots */
        .carousel-dot {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .carousel-dot:hover {
            transform: scale(1.2);
        }

        /* Smooth scrolling for anchor links */
        html {
            scroll-behavior: smooth;
        }

        /* Custom focus styles */
        .carousel-dot:focus {
            outline: 2px solid rgba(255, 255, 255, 0.5);
            outline-offset: 2px;
        }

        /* Loading animation for video */
        video {
            transition: transform 0.7s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Watch Now Button States */
        #watch-now-btn.playing {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }

        #watch-now-btn.playing svg {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        /* Line clamp utilities */
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Responsive adjustments */
        @media (max-width: 640px) {
            .carousel-dot {
                width: 12px;
                height: 12px;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.carousel-slide');
            const dots = document.querySelectorAll('.carousel-dot');
            let currentSlide = 0;
            let slideInterval;
            let isPaused = false;

            function showSlide(index, instant = false) {
                // Remove active classes
                slides.forEach(slide => slide.classList.remove('active'));
                dots.forEach(dot => {
                    dot.classList.remove('bg-white', 'shadow-lg', 'scale-125');
                    dot.classList.add('bg-white/40');
                });

                // Add active classes with enhanced styling
                slides[index].classList.add('active');
                dots[index].classList.remove('bg-white/40');
                dots[index].classList.add('bg-white', 'shadow-lg', 'scale-125');

                currentSlide = index;

                // Dispatch custom event for slide change
                window.dispatchEvent(new CustomEvent('slideChanged', { detail: { currentSlide: index } }));
            }

            function nextSlide() {
                if (!isPaused) {
                    currentSlide = (currentSlide + 1) % slides.length;
                    showSlide(currentSlide);
                }
            }

            function startCarousel() {
                slideInterval = setInterval(nextSlide, 6000); // Slightly longer interval for better UX
                isPaused = false;
            }

            function stopCarousel() {
                clearInterval(slideInterval);
                isPaused = true;
            }

            function pauseTemporarily() {
                stopCarousel();
                setTimeout(startCarousel, 3000); // Resume after 3 seconds
            }

            // Add click event listeners to dots with enhanced feedback
            dots.forEach((dot, index) => {
                dot.addEventListener('click', (e) => {
                    e.preventDefault();
                    showSlide(index);
                    pauseTemporarily();

                    // Add ripple effect
                    const ripple = document.createElement('span');
                    ripple.className = 'absolute inset-0 bg-white/30 rounded-full animate-ping';
                    dot.appendChild(ripple);
                    setTimeout(() => ripple.remove(), 600);
                });

                // Keyboard navigation
                dot.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        showSlide(index);
                        pauseTemporarily();
                    }
                });

                dot.setAttribute('tabindex', '0');
                dot.setAttribute('role', 'button');
                dot.setAttribute('aria-label', `Go to slide ${index + 1}`);
            });

            // Enhanced hover interactions
            const heroSection = document.querySelector('section.relative');
            heroSection.addEventListener('mouseenter', stopCarousel);
            heroSection.addEventListener('mouseleave', () => {
                if (!isPaused) startCarousel();
            });

            // Touch/swipe support for mobile
            let touchStartX = 0;
            let touchEndX = 0;

            heroSection.addEventListener('touchstart', (e) => {
                touchStartX = e.changedTouches[0].screenX;
                stopCarousel();
            });

            heroSection.addEventListener('touchend', (e) => {
                touchEndX = e.changedTouches[0].screenX;
                const diff = touchStartX - touchEndX;

                if (Math.abs(diff) > 50) { // Minimum swipe distance
                    if (diff > 0) {
                        // Swipe left - next slide
                        currentSlide = (currentSlide + 1) % slides.length;
                    } else {
                        // Swipe right - previous slide
                        currentSlide = currentSlide === 0 ? slides.length - 1 : currentSlide - 1;
                    }
                    showSlide(currentSlide);
                    pauseTemporarily();
                } else {
                    startCarousel();
                }
            });

            // Keyboard navigation for the entire carousel
            document.addEventListener('keydown', (e) => {
                if (e.key === 'ArrowLeft') {
                    e.preventDefault();
                    currentSlide = currentSlide === 0 ? slides.length - 1 : currentSlide - 1;
                    showSlide(currentSlide);
                    pauseTemporarily();
                } else if (e.key === 'ArrowRight') {
                    e.preventDefault();
                    currentSlide = (currentSlide + 1) % slides.length;
                    showSlide(currentSlide);
                    pauseTemporarily();
                }
            });

            // Auto-start the carousel
            startCarousel();

            // Add loading state for images
            slides.forEach((slide, index) => {
                const img = new Image();
                img.src = slide.style.backgroundImage.replace(/url\(['"]?(.*?)['"]?\)/, '$1');
                img.onload = () => {
                    slide.classList.add('loaded');
                };
            });

            // Watch Now Button Functionality
            const watchNowBtn = document.getElementById('watch-now-btn');
            const watchBtnText = document.getElementById('watch-btn-text');
            const heroVideo = document.querySelector('video');

            if (watchNowBtn && heroVideo) {
                let isPlaying = false;

                function updateButtonState(playing) {
                    isPlaying = playing;
                    if (playing) {
                        watchBtnText.textContent = 'Playing...';
                        watchNowBtn.classList.add('playing');
                    } else {
                        watchBtnText.textContent = 'Watch Now';
                        watchNowBtn.classList.remove('playing');
                    }
                }

                // Handle button click
                watchNowBtn.addEventListener('click', (e) => {
                    e.preventDefault();

                    // Scroll to video if not in viewport
                    const videoRect = heroVideo.getBoundingClientRect();
                    const isInViewport = videoRect.top >= 0 && videoRect.bottom <= window.innerHeight;

                    if (!isInViewport) {
                        heroVideo.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });

                        // Wait for scroll to complete before playing
                        setTimeout(() => {
                            heroVideo.play().then(() => {
                                updateButtonState(true);
                            }).catch(() => {
                                // Handle autoplay restrictions
                                updateButtonState(false);
                            });
                        }, 800);
                    } else {
                        // Video is in view, play immediately
                        if (heroVideo.paused) {
                            heroVideo.play().then(() => {
                                updateButtonState(true);
                            }).catch(() => {
                                updateButtonState(false);
                            });
                        } else {
                            heroVideo.pause();
                            updateButtonState(false);
                        }
                    }
                });

                // Listen for video play/pause events to sync button state
                heroVideo.addEventListener('play', () => {
                    updateButtonState(true);
                });

                heroVideo.addEventListener('pause', () => {
                    updateButtonState(false);
                });

                heroVideo.addEventListener('ended', () => {
                    updateButtonState(false);
                });

                // Handle video click to sync button state
                heroVideo.addEventListener('click', () => {
                    setTimeout(() => {
                        updateButtonState(!heroVideo.paused);
                    }, 10);
                });
            }
        });
    </script>

<?php include 'footer.php'; ?>