<?php
// Database connection details
$servername = "localhost";
$username = "root"; // Or your database username
$password = "";     // Or your database password
$dbname = "ramana"; // Or your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get data from the form (assuming POST method)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $position = $_POST["position"];
    $message = $_POST["message"];

    // File upload handling
    $resume = $_FILES["resume"]["name"];
    $resume_tmp = $_FILES["resume"]["tmp_name"];
    $resume_destination = "uploads/" . $resume; // Create an 'uploads' directory

    // Move uploaded file
    if (move_uploaded_file($resume_tmp, $resume_destination)) {
        // SQL query to insert data into the table
        $sql = "INSERT INTO staff_applications (name, email, phone, position, resume, message) VALUES (?, ?, ?, ?, ?, ?)";

        // Prepare and bind parameters
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssss", $name, $email, $phone, $position, $resume_destination, $message); // 's' for string

        if ($stmt->execute()) {
            // Success message and redirect
            echo '<div style="background-color: #d4edda; color: #155724; padding: 20px; text-align: center; border: 1px solid #c3e6cb; border-radius: 5px; margin: 20px auto; width: 50%;">Application submitted successfully!</div>';
            echo '<script>setTimeout(function(){ window.location.href = "project.html"; }, 3000);</script>'; //Redirect after 3 seconds
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }

        $stmt->close();
    } else {
        echo "Error uploading resume.";
    }
}

$conn->close();
?>