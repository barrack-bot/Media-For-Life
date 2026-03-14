<?php
include 'config.php';
include 'includes/activities.php';

session_start();
$_SESSION['user_id'] = 1; // Assuming admin user ID

$activities = getAllActivities($conn, 1000);
echo 'Number of activities: ' . count($activities) . PHP_EOL;
if (count($activities) > 0) {
    echo 'Sample activities:' . PHP_EOL;
    foreach (array_slice($activities, 0, 5) as $activity) {
        echo 'ID: ' . $activity['id'] . ', Type: ' . $activity['type'] . ', Title: ' . $activity['title'] . PHP_EOL;
    }
} else {
    echo 'No activities found in database.' . PHP_EOL;
}
?>
