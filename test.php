<?php
// Enable error reporting for debugging during development (can be disabled in production)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Check if POST data is properly set
if (!isset($_POST['start_date'], $_POST['end_date'], $_POST['announcement'])) {
    die("<p style='color: red;'>Invalid request: Missing data.</p>");
}

// Sanitize inputs to prevent XSS and SQL Injection
$start_date = trim($_POST['start_date']);
$end_date = trim($_POST['end_date']);
$announcement = htmlspecialchars(trim($_POST['announcement']), ENT_QUOTES, 'UTF-8');

// Validate start_date and end_date
$current_date = date('Y-m-d'); // Get current date in 'YYYY-MM-DD' format
$current_month_start = date('Y-m-01'); //Get first day of current month

if (strtotime($start_date) < strtotime($current_month_start)) {
    die("<p style='color: red;'>Invalid Start Date: You cannot select a date from a previous month. Please select a date from the current month or a future month.</p>");
}

if (strtotime($start_date) < strtotime($current_date)) {
    die("<p style='color: red;'>Invalid Start Date: It cannot be a past date. Please select today or a future date.</p>");
}

if (strtotime($end_date) < strtotime($start_date)) {
    die("<p style='color: red;'>Invalid End Date: It cannot be earlier than the Start Date.</p>");
}

// Establish database connection securely
$conn = new mysqli('localhost', 'root', '', 'ramana');

// Check database connection
if ($conn->connect_error) {
    error_log("Database connection failed: " . $conn->connect_error);
    die("<p style='color: red;'>Database connection failed: " . $conn->connect_error . ". Please try again later.</p>"); // Include error message for debugging
}

// Prepare and execute SQL query using a prepared statement
$stmt = $conn->prepare("INSERT INTO announcements (StartDate, EndDate, Announcement, PostedDate) VALUES (?, ?, ?, NOW())");
$stmt->bind_param("sss", $start_date, $end_date, $announcement);

if ($stmt->execute()) {
    // Success response with auto-redirect
    echo '<!DOCTYPE html>';
    echo '<html>';
    echo '<head>';
    echo '<title>Announcement Added</title>';
    echo '<style>';
    echo 'body { font-family: Arial, sans-serif; text-align: center; padding: 50px; background-color: #f9f9f9; }';
    echo '.success-message { color: green; font-size: 24px; margin-bottom: 20px; }';
    echo 'button { background-color: #4CAF50; border: none; color: white; padding: 10px 20px; font-size: 16px; border-radius: 5px; cursor: pointer; }';
    echo 'button:hover { background-color: #45a049; }';
    echo '</style>';
    echo '</head>';
    echo '<body>';
    echo '<div class="success-message">Announcement added successfully!</div>';
    echo '<button onclick="location.href=\'project.html\'">Go to Homepage</button>';
    echo '<script>';
    echo 'setTimeout(() => { window.location.href = "project.html"; }, 5000);'; // Auto-redirect after 5 seconds
    echo '</script>';
    echo '</body>';
    echo '</html>';
} else {
    error_log("Error adding announcement: " . $stmt->error);
    echo "<p style='color: red;'>Failed to add announcement: " . $stmt->error . ". Please try again later.</p>"; // Include error message for debugging
}

// Close the prepared statement and database connection
$stmt->close();
$conn->close();
?>