<?php
// Generate a beautiful share card image for social media
header('Content-Type: image/png');
header('Cache-Control: no-cache, no-store, must-revalidate');

// Get parameters
$title = isset($_GET['title']) ? urldecode($_GET['title']) : 'Media For Life';
$excerpt = isset($_GET['excerpt']) ? urldecode($_GET['excerpt']) : 'Inspiring faith and purpose';
$thumbnail = isset($_GET['thumbnail']) ? urldecode($_GET['thumbnail']) : '';
$postId = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Create image dimensions (Instagram story/WhatsApp optimal: 1080x1920)
$width = 1080;
$height = 1920;

// Create image
$image = imagecreatetruecolor($width, $height);

// Define colors
$white = imagecolorallocate($image, 255, 255, 255);
$darkGray = imagecolorallocate($image, 30, 30, 30);
$purple = imagecolorallocate($image, 147, 51, 234);
$pink = imagecolorallocate($image, 236, 72, 153);
$lightGray = imagecolorallocate($image, 240, 240, 240);
$gold = imagecolorallocate($image, 217, 119, 6);

// Fill background with gradient effect (simulated with rectangles)
for ($y = 0; $y < $height; $y++) {
    $ratio = $y / $height;
    $r = intval(147 + (236 - 147) * $ratio);
    $g = intval(51 + (72 - 51) * $ratio);
    $b = intval(234 + (153 - 234) * $ratio);
    $color = imagecolorallocate($image, $r, $g, $b);
    imageline($image, 0, $y, $width, $y, $color);
}

// Add semi-transparent overlay
$overlay = imagecreatetruecolor($width, $height);
imagefilledrectangle($overlay, 0, 0, $width, $height, imagecolorallocate($overlay, 0, 0, 0));
imagecopymerge($image, $overlay, 0, 0, 0, 0, $width, $height, 30);
imagedestroy($overlay);

// Load and add thumbnail if available
$thumbnailPath = $thumbnail;
if (!empty($thumbnailPath) && file_exists($thumbnailPath)) {
    $thumbInfo = getimagesize($thumbnailPath);
    if ($thumbInfo !== false) {
        if ($thumbInfo[2] == IMAGETYPE_JPEG) {
            $thumbImage = imagecreatefromjpeg($thumbnailPath);
        } elseif ($thumbInfo[2] == IMAGETYPE_PNG) {
            $thumbImage = imagecreatefrompng($thumbnailPath);
        } else {
            $thumbImage = null;
        }
        
        if ($thumbImage) {
            // Resize and position thumbnail at top
            $thumbWidth = $width;
            $thumbHeight = intval($width * ($thumbInfo[1] / $thumbInfo[0]));
            if ($thumbHeight > 600) {
                $thumbHeight = 600;
            }
            
            $thumbResized = imagecreatetruecolor($thumbWidth, $thumbHeight);
            imagecopyresampled($thumbResized, $thumbImage, 0, 0, 0, 0, $thumbWidth, $thumbHeight, $thumbInfo[0], $thumbInfo[1]);
            imagecopy($image, $thumbResized, 0, 100, 0, 0, $thumbWidth, $thumbHeight);
            
            imagedestroy($thumbResized);
            imagedestroy($thumbImage);
        }
    }
}

// Add semi-transparent dark overlay for text readability
$overlay2 = imagecreatetruecolor($width, 900);
imagefilledrectangle($overlay2, 0, 0, $width, 900, imagecolorallocate($overlay2, 0, 0, 0));
imagecopymerge($image, $overlay2, 0, 700, 0, 0, $width, 900, 70);
imagedestroy($overlay2);

// Add decorative top border
imagefilledrectangle($image, 0, 0, $width, 8, $gold);

// Add "MEDIA FOR LIFE" branding at top
$fontPath = __DIR__ . '/../fonts/arial.ttf';
if (!file_exists($fontPath)) {
    $fontPath = __DIR__ . '/arial.ttf';
}

// Fallback to system font if TTF not available
$fontSize = 48;
$brandText = "✨ MEDIA FOR LIFE ✨";
$brandY = 50;

// Add brand text (using built-in fonts as fallback)
imagestring($image, 5, 50, $brandY, $brandText, $white);

// Add title
$titleFontSize = 36;
$titleY = 850;
$titleLines = explode("\n", wordwrap($title, 20, "\n"));

foreach ($titleLines as $line) {
    imagestring($image, 5, 50, $titleY, $line, $white);
    $titleY += 50;
}

// Add excerpt
$excerptFontSize = 24;
$excerptY = $titleY + 40;
$excerptLines = explode("\n", wordwrap($excerpt, 30, "\n"));

foreach ($excerptLines as $line) {
    if ($excerptY < $height - 200) {
        imagestring($image, 3, 50, $excerptY, $line, $lightGray);
        $excerptY += 40;
    }
}

// Add bottom branding and call-to-action
$bottomY = $height - 150;
imagestring($image, 4, 50, $bottomY, "🙏 Inspiring Faith & Purpose 🙏", $gold);
imagestring($image, 3, 50, $bottomY + 60, "Visit: Media For Life", $white);
imagestring($image, 3, 50, $bottomY + 100, "Discover more inspiring content", $lightGray);

// Output PNG
imagepng($image);
imagedestroy($image);
?>
