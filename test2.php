<?php
$servername = "localhost"; // Or your server name
$username = "root"; // Your phpMyAdmin username
$password = ""; // Your phpMyAdmin password (null/empty)
$dbname = "ramana"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$firstName = $_POST['firstName'];
$lastName = $_POST['lastName'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$message = $_POST['message'];

// Prepare and bind SQL statement
$stmt = $conn->prepare("INSERT INTO contact_info (FirstName, LastName, EmailID, PhoneNumber, Message) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $firstName, $lastName, $email, $phone, $message);

// Execute the statement
if ($stmt->execute()) {
    // Redirect to homepage with a query parameter
    header("Location: project.html?status=success");
    exit(); // Important to stop further execution
} else {
    echo "Error: " . $stmt->error;
}

// Close connection and statement
$stmt->close();
$conn->close();
?>