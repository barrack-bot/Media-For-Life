<?php
include __DIR__ . '/../config.php';
include __DIR__ . '/../includes/activities.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitize($_POST['email']);

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM subscribers WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Email already subscribed
        header("Location: ?message=already_subscribed");
        exit();
    } else {
        // Insert new subscriber
        $stmt = $conn->prepare("INSERT INTO subscribers (email) VALUES (?)");
        $stmt->bind_param("s", $email);
        if ($stmt->execute()) {
            // Log activity
            logNewSubscriber($conn, $email);
            header("Location: ?message=subscribed");
            exit();
        } else {
            header("Location: ?message=error");
            exit();
        }
    }
    $stmt->close();
} else {
    header("Location: ");
    exit();
}
?>