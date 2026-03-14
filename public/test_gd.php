<?php
// Test GD functionality
echo "GD Extension: " . (extension_loaded('gd') ? 'Enabled' : 'Disabled') . "<br>";
echo "GD Version: " . (function_exists('gd_info') ? gd_info()['GD Version'] : 'N/A') . "<br>";
echo "FreeType Support: " . (function_exists('imagettftext') ? 'Yes' : 'No') . "<br>";
echo "JPEG Support: " . (imagetypes() & IMG_JPG ? 'Yes' : 'No') . "<br>";
echo "PNG Support: " . (imagetypes() & IMG_PNG ? 'Yes' : 'No') . "<br><br>";

// Test image creation
$image = imagecreatetruecolor(400, 200);
if ($image) {
    echo "Image creation: Success<br>";

    // Create a gradient background
    for ($y = 0; $y < 200; $y++) {
        $color = imagecolorallocate($image, 100 + $y, 50, 150 + $y);
        imageline($image, 0, $y, 399, $y, $color);
    }

    $white = imagecolorallocate($image, 255, 255, 255);
    $black = imagecolorallocate($image, 0, 0, 0);

    // Add some text
    imagestring($image, 5, 20, 80, 'GD Test Image', $white);
    imagestring($image, 3, 20, 120, 'If you can see this, GD is working!', $black);

    // Output to browser
    header('Content-Type: image/png');
    header('Content-Disposition: inline; filename="gd_test.png"');
    imagepng($image);
    imagedestroy($image);
    exit;
} else {
    echo "Image creation: Failed<br>";
    echo "Check PHP GD extension configuration<br>";
}
?>