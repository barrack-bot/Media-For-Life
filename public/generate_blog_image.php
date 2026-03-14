<?php
include '../config.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Log the request
error_log("Blog image generation requested for ID: " . $_GET['id']);

// Get blog post ID
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header('HTTP/1.1 400 Bad Request');
    exit('Invalid blog post ID');
}

// Get blog post
$result = $conn->query("SELECT posts.*, categories.name as category FROM posts LEFT JOIN categories ON posts.category_id = categories.id WHERE posts.id = $id");
if ($result->num_rows == 0) {
    header('HTTP/1.1 404 Not Found');
    exit('Blog post not found');
}

$row = $result->fetch_assoc();

// Check if GD is available
if (!function_exists('imagecreatetruecolor')) {
    error_log("GD library not available");
    header('HTTP/1.1 500 Internal Server Error');
    exit('GD library not available');
}

// Create image
$width = 1200;
$height = 630;

error_log("Creating image: {$width}x{$height}");

// Create base image with error checking
$image = imagecreatetruecolor($width, $height);
if (!$image) {
    error_log("Failed to create image");
    header('HTTP/1.1 500 Internal Server Error');
    exit('Failed to create image');
}

error_log("Image created successfully");

// Colors
$white = imagecolorallocate($image, 255, 255, 255);
$black = imagecolorallocate($image, 0, 0, 0);
$purple = imagecolorallocate($image, 147, 51, 234);
$pink = imagecolorallocate($image, 236, 72, 153);
$gray = imagecolorallocate($image, 107, 114, 128);

// Fill background with gradient
for ($y = 0; $y < $height; $y++) {
    $ratio = $y / $height;
    $r = (int)(147 + (236 - 147) * $ratio);
    $g = (int)(51 + (72 - 51) * $ratio);
    $b = (int)(234 + (153 - 234) * $ratio);
    $color = imagecolorallocate($image, $r, $g, $b);
    imageline($image, 0, $y, $width, $y, $color);
}

error_log("Background gradient applied");

// Add simple branding box on the left
$box_width = 400;
$box_height = 400;
$box_x = 50;
$box_y = ($height - $box_height) / 2;

// Draw a white box for branding
imagefilledrectangle($image, $box_x, $box_y, $box_x + $box_width, $box_y + $box_height, $white);
imagerectangle($image, $box_x, $box_y, $box_x + $box_width, $box_y + $box_height, $purple);

// Add Media For Life logo text in the box
imagestring($image, 5, $box_x + 50, $box_y + 150, 'MEDIA FOR', $purple);
imagestring($image, 5, $box_x + 70, $box_y + 180, 'LIFE', $purple);

// Add text content on the right
$text_x = 500;
$text_y = 100;

// Title
$title = htmlspecialchars_decode($row['title']);
$title = strip_tags($title);
$title = substr($title, 0, 50); // Limit title length
imagestring($image, 5, $text_x, $text_y, $title, $white);

error_log("Title added: " . $title);

// Category
$category = htmlspecialchars_decode($row['category']);
imagestring($image, 3, $text_x, $text_y + 50, 'CATEGORY: ' . $category, $white);

// Excerpt
$content = strip_tags(htmlspecialchars_decode($row['content']));
$excerpt = substr($content, 0, 200) . (strlen($content) > 200 ? '...' : '');
$excerpt_lines = wordwrap($excerpt, 40, "\n", true);
$excerpt_lines_array = explode("\n", $excerpt_lines);
$current_y = $text_y + 100;
foreach ($excerpt_lines_array as $line) {
    imagestring($image, 2, $text_x, $current_y, $line, $white);
    $current_y += 18;
}

error_log("Content added");

// Website branding at bottom
imagestring($image, 3, $text_x, $height - 60, 'Media For Life', $white);
imagestring($image, 2, $text_x, $height - 35, 'www.mediaforlife.org', $white);

// Clear any output buffering
if (ob_get_level()) {
    ob_clean();
}

// Output image
header('Content-Type: image/png');
header('Cache-Control: public, max-age=3600');
header('Content-Disposition: inline; filename="blog-share-' . $id . '.png"');

error_log("Outputting image");
imagepng($image);
imagedestroy($image);
error_log("Image generation completed");
?>