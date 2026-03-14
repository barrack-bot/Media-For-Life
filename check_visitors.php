    <?php
include 'config.php';
$conn = new mysqli($config['host'], $config['username'], $config['password'], $config['database']);
if ($conn->connect_error) die('Connection failed: ' . $conn->connect_error);

$result = $conn->query('SELECT COUNT(*) as total FROM visitors');
$row = $result->fetch_assoc();
echo 'Total visitors: ' . $row['total'] . PHP_EOL;

$result2 = $conn->query('SELECT * FROM visitors LIMIT 5');
while ($row2 = $result2->fetch_assoc()) {
    echo 'IP: ' . $row2['ip_address'] . ', Visits: ' . $row2['visit_count'] . ', First: ' . $row2['first_visit'] . ', Last: ' . $row2['last_visit'] . PHP_EOL;
}

$conn->close();
?>
