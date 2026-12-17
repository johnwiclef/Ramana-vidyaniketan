<?php
// backend.php (Modified for database 'ramana' and table 'announcements')
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ramana";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(['error' => "Connection failed: " . $conn->connect_error]));
}

// Check if PostedDate column exists, if not, remove ORDER BY
$checkColumnSql = "SHOW COLUMNS FROM announcements LIKE 'PostedDate'";
$checkColumnResult = $conn->query($checkColumnSql);

if ($checkColumnResult->num_rows > 0) {
    // PostedDate column exists, use ORDER BY
    $sql = "SELECT Announcement, StartDate, EndDate FROM announcements ORDER BY PostedDate DESC";
} else {
    // PostedDate column does not exist, do not use ORDER BY
    $sql = "SELECT Announcement, StartDate, EndDate FROM announcements";
}

$result = $conn->query($sql);

if (!$result) {
    die(json_encode(['error' => "Query failed: " . $conn->error]));
}

$data = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode($data);
$conn->close();
?>