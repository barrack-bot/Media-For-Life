<?php
// Environment configuration
define('ENVIRONMENT', 'infinityfree'); // Set to 'infinityfree' when deploying to Infinity Free

// Base URL for assets
if (ENVIRONMENT === 'local') {
    define('BASE_URL', '/Media For Life/');
    define('SITE_URL', 'http://localhost/Media%20For%20Life/');
} else {
    define('BASE_URL', '/');
    define('SITE_URL', 'https://mediaforlife1.000webhostapp.com/');
}

// Database configuration and connection
if (ENVIRONMENT === 'local') {
    $host = 'localhost';
    $db = 'media_for_life';
    $user = 'root';
    $pass = ''; // Default for XAMPP
} else {
    // Infinity Free database settings
    $host = 'sql312.byetcluster.com';
    $db = 'if0_41214926_media_for_life';
    $user = 'if0_41214926';
    $pass = 'FjkkiYrrwiSQZmn';
}

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Start session
session_start();

// Helper functions
function sanitize($data) {
    global $conn;
    return mysqli_real_escape_string($conn, trim($data));
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function get_setting($key, $default = '') {
    global $conn;
    $stmt = $conn->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
    if ($stmt) {
        $stmt->bind_param("s", $key);
        if ($stmt->execute()) {
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                return $result->fetch_assoc()['setting_value'];
            }
        }
    }
    return $default;
}
?>