<?php
// Database connection
$servername = "localhost"; // Assuming your database is on the same server
$username = "root";
$password = ""; // Replace with your root password if set
$dbname = "ramana";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "SELECT image_data, image_type FROM folder1 WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($imageData, $imageType);
    $stmt->fetch();
    $stmt->close();

    if ($imageData) {
        header("Content-Type: " . $imageType); // Set correct content type
        echo $imageData;
    } else {
        echo "Image not found.";
    }
} else{
    echo "ID not provided";
}

$conn->close();
?>