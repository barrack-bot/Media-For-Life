<?php
include '../config.php';

// Validate request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('HTTP/1.1 400 Bad Request');
    exit(json_encode(['error' => 'Invalid request method']));
}

header('Content-Type: application/json');

// Get parameters
$platform = $_POST['platform'] ?? 'facebook';
$title = $_POST['title'] ?? '';
$excerpt = $_POST['excerpt'] ?? '';
$imageUrl = $_POST['imageUrl'] ?? '';
$postId = $_POST['postId'] ?? 0;

// Validate inputs
if (empty($title)) {
    http_response_code(400);
    exit(json_encode(['error' => 'Title is required']));
}

// Check if GD is available
if (!function_exists('imagecreatetruecolor')) {
    http_response_code(500);
    exit(json_encode(['error' => 'GD library not available']));
}

// Platform-specific dimensions and styles
$platforms = [
    'facebook' => ['width' => 1200, 'height' => 630, 'name' => 'Facebook'],
    'twitter' => ['width' => 1024, 'height' => 512, 'name' => 'Twitter/X'],
    'instagram' => ['width' => 1080, 'height' => 1080, 'name' => 'Instagram'],
    'linkedin' => ['width' => 1200, 'height' => 627, 'name' => 'LinkedIn'],
    'pinterest' => ['width' => 1000, 'height' => 1500, 'name' => 'Pinterest'],
    'tiktok' => ['width' => 1080, 'height' => 1920, 'name' => 'TikTok'],
];

if (!isset($platforms[$platform])) {
    http_response_code(400);
    exit(json_encode(['error' => 'Invalid platform']));
}

$config = $platforms[$platform];
$width = $config['width'];
$height = $config['height'];

try {
    // Create image
    $image = imagecreatetruecolor($width, $height);
    if (!$image) {
        throw new Exception('Failed to create image');
    }

    // Enable alpha blending
    imagealphablending($image, true);
    imagesavealpha($image, true);

    // Colors
    $white = imagecolorallocate($image, 255, 255, 255);
    $black = imagecolorallocate($image, 0, 0, 0);
    $purple = imagecolorallocate($image, 147, 51, 234);
    $pink = imagecolorallocate($image, 236, 72, 153);
    $darkPurple = imagecolorallocate($image, 88, 28, 135);
    $lightGray = imagecolorallocate($image, 243, 244, 246);
    $darkGray = imagecolorallocate($image, 55, 65, 81);

    // Load and draw background image if provided
    $backgroundLoaded = false;
    if (!empty($imageUrl)) {
        $backgroundLoaded = drawBackgroundImage($image, $imageUrl, $width, $height);
    }

    // If no background image, create gradient background
    if (!$backgroundLoaded) {
        createGradientBackground($image, $width, $height, $purple, $pink);
    }

    // Platform-specific rendering
    switch ($platform) {
        case 'facebook':
            renderFacebookCard($image, $width, $height, $title, $excerpt, $white, $purple, $darkGray);
            break;
        case 'twitter':
            renderTwitterCard($image, $width, $height, $title, $excerpt, $white, $purple, $darkGray);
            break;
        case 'instagram':
            renderInstagramCard($image, $width, $height, $title, $excerpt, $white, $purple, $pink);
            break;
        case 'linkedin':
            renderLinkedInCard($image, $width, $height, $title, $excerpt, $white, $purple, $darkGray);
            break;
        case 'pinterest':
            renderPinterestCard($image, $width, $height, $title, $excerpt, $white, $purple, $darkGray);
            break;
        case 'tiktok':
            renderTikTokCard($image, $width, $height, $title, $excerpt, $white, $purple, $pink);
            break;
    }

    // Output image
    ob_start();
    imagejpeg($image, null, 90);
    $imageData = ob_get_clean();
    imagedestroy($image);

    // Return base64 encoded image
    echo json_encode([
        'success' => true,
        'image' => 'data:image/jpeg;base64,' . base64_encode($imageData),
        'platform' => $platform,
        'dimensions' => "{$width}x{$height}"
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

// Helper functions
function drawBackgroundImage(&$image, $imageUrl, $width, $height) {
    try {
        // Download image from URL
        $imageData = @file_get_contents($imageUrl);
        if (!$imageData) {
            return false;
        }

        // Create temporary file
        $tempFile = tempnam(sys_get_temp_dir(), 'img_');
        file_put_contents($tempFile, $imageData);

        // Load image based on type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $tempFile);
        finfo_close($finfo);

        $sourceImage = null;
        switch ($mimeType) {
            case 'image/jpeg':
                $sourceImage = imagecreatefromjpeg($tempFile);
                break;
            case 'image/png':
                $sourceImage = imagecreatefrompng($tempFile);
                break;
            case 'image/gif':
                $sourceImage = imagecreatefromgif($tempFile);
                break;
            default:
                unlink($tempFile);
                return false;
        }

        if (!$sourceImage) {
            unlink($tempFile);
            return false;
        }

        // Draw image scaled to fit
        imagecopyresampled($image, $sourceImage, 0, 0, 0, 0, $width, $height, 
                          imagesx($sourceImage), imagesy($sourceImage));

        // Add dark overlay for text readability
        $overlay = imagecolorallocatealpha($image, 0, 0, 0, 50);
        imagefilledrectangle($image, 0, 0, $width, $height, $overlay);

        imagedestroy($sourceImage);
        unlink($tempFile);
        return true;
    } catch (Exception $e) {
        return false;
    }
}

function createGradientBackground(&$image, $width, $height, $color1, $color2) {
    for ($y = 0; $y < $height; $y++) {
        $ratio = $y / $height;
        $r = (int)(147 + (236 - 147) * $ratio);
        $g = (int)(51 + (72 - 51) * $ratio);
        $b = (int)(234 + (153 - 234) * $ratio);
        $color = imagecolorallocate($image, $r, $g, $b);
        imageline($image, 0, $y, $width, $y, $color);
    }
}

function renderFacebookCard(&$image, $width, $height, $title, $excerpt, $white, $purple, $darkGray) {
    // Branding box on left
    $boxWidth = 300;
    $boxHeight = 300;
    $boxX = 40;
    $boxY = ($height - $boxHeight) / 2;

    imagefilledrectangle($image, $boxX, $boxY, $boxX + $boxWidth, $boxY + $boxHeight, $white);
    imagerectangle($image, $boxX, $boxY, $boxX + $boxWidth, $boxY + $boxHeight, $purple);

    // Branding text
    drawText($image, 'MEDIA FOR LIFE', $boxX + $boxWidth/2 - 40, $boxY + 120, 5, $purple);

    // Title on right
    $titleX = $boxX + $boxWidth + 50;
    $titleY = 80;
    drawWrappedText($image, $title, $titleX, $titleY, 40, 5, $white, $width - $titleX - 40);

    // Excerpt
    $excerptY = $titleY + 120;
    drawWrappedText($image, $excerpt, $titleX, $excerptY, 35, 3, $white, $width - $titleX - 40);

    // Bottom branding
    drawText($image, 'www.mediaforlife.org', $titleX, $height - 40, 3, $white);
}

function renderTwitterCard(&$image, $width, $height, $title, $excerpt, $white, $purple, $darkGray) {
    // Top bar with branding
    imagefilledrectangle($image, 0, 0, $width, 80, $purple);
    drawText($image, '📖 Media For Life', 20, 30, 5, $white);

    // Title
    $titleY = 120;
    drawWrappedText($image, $title, 30, $titleY, 45, 5, $white, $width - 60);

    // Excerpt
    $excerptY = $titleY + 100;
    drawWrappedText($image, $excerpt, 30, $excerptY, 40, 3, $white, $width - 60);

    // Bottom hashtag
    drawText($image, '#MediaForLife #Faith #Inspiration', 30, $height - 40, 3, $white);
}

function renderInstagramCard(&$image, $width, $height, $title, $excerpt, $white, $purple, $pink) {
    // Centered design for square format
    $centerX = $width / 2;
    $centerY = $height / 2;

    // Branding at top
    drawText($image, 'MEDIA FOR LIFE', $centerX - 100, 80, 5, $white);

    // Title centered
    $titleY = 200;
    drawWrappedText($image, $title, 50, $titleY, 40, 5, $white, $width - 100);

    // Excerpt centered
    $excerptY = $titleY + 150;
    drawWrappedText($image, $excerpt, 50, $excerptY, 35, 3, $white, $width - 100);

    // Bottom call-to-action
    drawText($image, '✨ Tap to read more', $centerX - 80, $height - 100, 4, $pink);
    drawText($image, 'www.mediaforlife.org', $centerX - 100, $height - 50, 3, $white);
}

function renderLinkedInCard(&$image, $width, $height, $title, $excerpt, $white, $purple, $darkGray) {
    // LinkedIn style - professional
    imagefilledrectangle($image, 0, 0, $width, 100, $purple);
    drawText($image, 'Media For Life', 30, 50, 5, $white);

    // Title
    $titleY = 150;
    drawWrappedText($image, $title, 40, $titleY, 45, 5, $white, $width - 80);

    // Excerpt
    $excerptY = $titleY + 120;
    drawWrappedText($image, $excerpt, 40, $excerptY, 40, 3, $white, $width - 80);

    // Call-to-action
    drawText($image, 'Read the full article on our blog', 40, $height - 80, 4, $white);
    drawText($image, 'www.mediaforlife.org', 40, $height - 40, 3, $white);
}

function renderPinterestCard(&$image, $width, $height, $title, $excerpt, $white, $purple, $darkGray) {
    // Pinterest style - tall format
    // Branding at top
    imagefilledrectangle($image, 0, 0, $width, 120, $purple);
    drawText($image, 'MEDIA FOR LIFE', 40, 60, 5, $white);

    // Large title
    $titleY = 200;
    drawWrappedText($image, $title, 40, $titleY, 50, 5, $white, $width - 80);

    // Excerpt
    $excerptY = $titleY + 200;
    drawWrappedText($image, $excerpt, 40, $excerptY, 40, 3, $white, $width - 80);

    // Bottom branding
    imagefilledrectangle($image, 0, $height - 150, $width, $height, $purple);
    drawText($image, '✨ Discover inspiring content', 40, $height - 100, 4, $white);
    drawText($image, 'www.mediaforlife.org', 40, $height - 50, 3, $white);
}

function renderTikTokCard(&$image, $width, $height, $title, $excerpt, $white, $purple, $pink) {
    // TikTok style - vertical video format
    // Vibrant gradient background (already applied)
    
    // Centered content
    $centerX = $width / 2;
    
    // Branding at top
    drawText($image, '📱 MEDIA FOR LIFE', $centerX - 150, 100, 5, $white);

    // Large title
    $titleY = 400;
    drawWrappedText($image, $title, 50, $titleY, 45, 5, $white, $width - 100);

    // Excerpt
    $excerptY = $titleY + 200;
    drawWrappedText($image, $excerpt, 50, $excerptY, 40, 3, $white, $width - 100);

    // Call-to-action at bottom
    imagefilledrectangle($image, 0, $height - 200, $width, $height, imagecolorallocatealpha($image, 0, 0, 0, 80));
    drawText($image, '👆 Tap to read full article', $centerX - 150, $height - 100, 4, $pink);
    drawText($image, '#MediaForLife #Faith #Inspiration', $centerX - 200, $height - 50, 3, $white);
}

function drawText(&$image, $text, $x, $y, $font, $color) {
    imagestring($image, $font, $x, $y, $text, $color);
}

function drawWrappedText(&$image, $text, $x, $y, $maxWidth, $font, $color, $containerWidth) {
    $words = explode(' ', $text);
    $line = '';
    $lineHeight = 20;
    $currentY = $y;

    foreach ($words as $word) {
        $testLine = $line . ($line ? ' ' : '') . $word;
        $textWidth = strlen($testLine) * 7; // Approximate width per character

        if ($textWidth > $maxWidth && $line) {
            imagestring($image, $font, $x, $currentY, $line, $color);
            $line = $word;
            $currentY += $lineHeight;
        } else {
            $line = $testLine;
        }
    }

    if ($line) {
        imagestring($image, $font, $x, $currentY, $line, $color);
    }
}
?>
