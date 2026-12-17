<?php
// get_image_ids.php
$servername = "localhost"; // Or your database server address
$username = "root";       // Or your database username
$password = "";           // Or your database password
$dbname = "ramana";        // Or your database name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(['error' => "Connection failed: " . $conn->connect_error])); // Return JSON error
}

$sql = "SELECT id FROM folderr1"; // Or your table name
$result = $conn->query($sql);

$ids = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $ids[] = $row['id'];
    }
}

echo json_encode($ids); // Return image IDs as JSON
$conn->close();
?>