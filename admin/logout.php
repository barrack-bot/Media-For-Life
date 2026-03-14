<?php
include '../config.php';
include '../includes/activities.php';

// Log logout activity before destroying session
if (isset($_SESSION['username'])) {
    logAdminLogout($conn, $_SESSION['user_id'], $_SESSION['username']);
}

session_destroy();

// Redirect based on user type
if (isset($_GET['redirect'])) {
    header("Location: ../public/" . $_GET['redirect']);
} else {
    // Default redirect - if coming from public area, go back to blog
    header("Location: ../public/blog");
}
exit();
?>