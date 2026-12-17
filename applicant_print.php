<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ramana";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the year filter from the URL parameter, if provided
$yearFilter = isset($_GET['year']) ? $_GET['year'] : null;
$gradeFilter = isset($_GET['grade']) ? $_GET['grade'] : null;

$sql = "SELECT * FROM students"; // Default query

$whereClauses = [];

// Add year filter if provided
if ($yearFilter) {
    $whereClauses[] = "YEAR(created_at) = " . intval($yearFilter); // Replace created_at with your actual timestamp column name
}

// Add grade filter if provided
if ($gradeFilter) {
    $whereClauses[] = "grade = '" . $conn->real_escape_string($gradeFilter) . "'";
}

// Combine where clauses if any
if (!empty($whereClauses)) {
    $sql .= " WHERE " . implode(" AND ", $whereClauses);
}

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<style>";
    echo "body { font-family: Arial, sans-serif; background-color: #f4f4f4; }";
    echo ".student-record { border: 1px solid #ddd; padding: 20px; margin: 20px auto; width: 80%; background-color: white; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); }";
    echo ".student-record h2 { margin-top: 0; }";
    echo ".student-record p { margin: 5px 0; }";
    echo ".student-record a { text-decoration: none; color: #007bff; }";
    echo ".student-record a:hover { text-decoration: underline; }";
    echo ".logout-button { background-color: #4CAF50; color: white; padding: 8px 16px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; display: block; text-align: center; margin: 20px auto; width: fit-content; }";
    echo ".logout-button:hover { background-color: #45a049; }";
    echo "</style>";

    // Year and Grade filter form
    echo "<form method='get' style='text-align: center; margin-bottom: 20px;'>";
    echo "<label for='year'>Filter by Year:</label>";
    echo "<input type='number' name='year' id='year' value='" . ($yearFilter ? $yearFilter : '') . "' placeholder='YYYY'>";

    echo "<label for='grade'>Filter by Grade:</label>";
    echo "<select name='grade' id='grade'>";
    echo "<option value=''>All Grades</option>";
    // Fetch unique grades from the database and populate the dropdown
    $gradesQuery = $conn->query("SELECT DISTINCT grade FROM students");
    if ($gradesQuery->num_rows > 0) {
        while ($gradeRow = $gradesQuery->fetch_assoc()) {
            $selected = ($gradeFilter == $gradeRow['grade']) ? 'selected' : '';
            echo "<option value='" . $gradeRow['grade'] . "' " . $selected . ">" . $gradeRow['grade'] . "</option>";
        }
    }
    echo "</select>";

    echo "<button type='submit'>Filter</button>";
    echo "</form>";

    // output data of each row
    while ($row = $result->fetch_assoc()) {
        echo "<div class='student-record'>";
        echo "<h2>Student Details</h2>";
        echo "<p><strong>ID:</strong> " . $row["id"] . "</p>";
        echo "<p><strong>Full Name:</strong> " . $row["fullname"] . "</p>";
        echo "<p><strong>Gender:</strong> " . $row["gender"] . "</p>";
        echo "<p><strong>Date of Birth:</strong> " . $row["dob"] . "</p>";
        echo "<p><strong>Phone:</strong> " . $row["phone"] . "</p>";
        echo "<p><strong>Email:</strong> " . $row["email"] . "</p>";
        echo "<p><strong>Father Name:</strong> " . $row["fathername"] . "</p>";
        echo "<p><strong>Mother Name:</strong> " . $row["mothername"] . "</p>";
        echo "<p><strong>Address:</strong> " . $row["address"] . "</p>";
        echo "<p><strong>Grade:</strong> " . $row["grade"] . "</p>";

        // Displaying file paths (tc_path, marks_path, birth_path)
        if (!empty($row["tc_path"])) {
            if (file_exists($row["tc_path"])) {
                echo "<p><strong>Transfer Certificate:</strong> <a href='" . $row["tc_path"] . "' target='_blank'>View TC</a></p>";
            } else {
                echo "<p><strong>Transfer Certificate:</strong> File not found: " . htmlspecialchars($row["tc_path"]) . "</p>";
            }
        } else {
            echo "<p><strong>Transfer Certificate:</strong> Not available</p>";
        }

        if (!empty($row["marks_path"])) {
            if (file_exists($row["marks_path"])) {
                echo "<p><strong>Marks Sheet:</strong> <a href='" . $row["marks_path"] . "' target='_blank'>View Marks</a></p>";
            } else {
                echo "<p><strong>Marks Sheet:</strong> File not found: " . htmlspecialchars($row["marks_path"]) . "</p>";
            }
        } else {
            echo "<p><strong>Marks Sheet:</strong> Not available</p>";
        }

        if (!empty($row["birth_path"])) {
            if (file_exists($row["birth_path"])) {
                echo "<p><strong>Birth Certificate:</strong> <a href='" . $row["birth_path"] . "' target='_blank'>View Birth Certificate</a></p>";
            } else {
                echo "<p><strong>Birth Certificate:</strong> File not found: " . htmlspecialchars($row["birth_path"]) . "</p>";
            }
        } else {
            echo "<p><strong>Birth Certificate:</strong> Not available</p>";
        }

        echo "</div>";
    }

    echo "<a href='project.html' class='logout-button'>Logout</a>";
} else {
    echo "<p style='text-align: center; margin-top: 50px;'>0 results</p>";
}

$conn->close();
?>