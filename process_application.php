<?php
// Database credentials
$servername = "localhost";
$username = "root";
$password = ""; // No password
$dbname = "ramana";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to sanitize input
function sanitize_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

// Get form data and sanitize
$fullname = sanitize_input($_POST['fullname']);
$gender = sanitize_input($_POST['gender']);
$dob = sanitize_input($_POST['dob']);
$phone = sanitize_input($_POST['phone']);
$email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
$fathername = sanitize_input($_POST['fathername']);
$mothername = sanitize_input($_POST['mothername']);
$address = sanitize_input($_POST['address']);
$grade = sanitize_input($_POST['grade']);

// Validate Full Name, Father's Name, and Mother's Name (Only letters and spaces)
if (!preg_match("/^[a-zA-Z\s]+$/", $fullname)) {
    die("Error: Full Name should only contain letters and spaces.");
}
if (!preg_match("/^[a-zA-Z\s]+$/", $fathername)) {
    die("Error: Father's Name should only contain letters and spaces.");
}
if (!preg_match("/^[a-zA-Z\s]+$/", $mothername)) {
    die("Error: Mother's Name should only contain letters and spaces.");
}

// Validate Email
if (!$email) {
    die("Error: Invalid email address.");
}

// Validate Phone
if (!preg_match("/^\d{10}$/", $phone)) {
    die("Error: Phone number must be 10 digits.");
}

// File Upload Handling
$upload_dir = "uploads/";
$allowed_types = array("pdf", "jpg", "jpeg", "png");

// Function to process file uploads
function uploadFile($file, $upload_dir, $allowed_types) {
    if ($file["name"] != "") {
        $file_ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
        if (!in_array($file_ext, $allowed_types)) {
            die("Error: Only PDF, JPG, JPEG, or PNG files are allowed.");
        }
        $target_file = $upload_dir . basename($file["name"]);
        if (move_uploaded_file($file["tmp_name"], $target_file)) {
            return $target_file;
        } else {
            return "";
        }
    }
    return "";
}

// Process file uploads
$tc_target_file = uploadFile($_FILES["tc"], $upload_dir, $allowed_types);
$marks_target_file = uploadFile($_FILES["marks"], $upload_dir, $allowed_types);
$birth_target_file = uploadFile($_FILES["birth"], $upload_dir, $allowed_types);

// SQL query to insert data
$sql = "INSERT INTO students (fullname, gender, dob, phone, email, fathername, mothername, address, grade, tc_path, marks_path, birth_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

// Prepare and bind
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssssisss", $fullname, $gender, $dob, $phone, $email, $fathername, $mothername, $address, $grade, $tc_target_file, $marks_target_file, $birth_target_file);

if ($stmt->execute()) {
    echo '<!DOCTYPE html>';
    echo '<html>';
    echo '<head>';
    echo '<title>Form Submitted</title>';
    echo '<style>';
    echo 'body { font-family: sans-serif; text-align: center; padding: 50px; background-color: #f4f4f4; }';
    echo '.success-message { color: green; font-size: 24px; margin-bottom: 20px; }';
    echo 'button { background-color: #4CAF50; border: none; color: white; padding: 15px 32px; text-align: center;
                  text-decoration: none; display: inline-block; font-size: 16px; border-radius: 5px; cursor: pointer; }';
    echo 'button:hover { background-color: #3e8e41; }';
    echo '</style>';
    echo '</head>';
    echo '<body>';
    echo '<div class="success-message">Form submitted successfully.</div>';
    echo '<button onclick="location.href=\'project.html\'">Go to Homepage</button>';
    echo '</body>';
    echo '</html>';
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>