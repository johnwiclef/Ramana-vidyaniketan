<?php
// Database credentials
$servername = "localhost"; // Changed to localhost
$username = "root";     // Changed to root
$password = "";         // Changed to null (empty string)
$dbname = "ramana";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the year from the filter (if any)
$filterYear = isset($_GET['year']) ? $_GET['year'] : null;

// SQL query to retrieve data from the 'staff_applications' table with optional year filter
$sql = "SELECT id, name, email, phone, position, resume, message, created_at FROM staff_applications"; // Changed table name
if ($filterYear) {
    $sql .= " WHERE YEAR(created_at) = " . intval($filterYear); // Filter by year
}

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
<title>Staff Applications Data</title>
<style>
body {
    font-family: sans-serif;
    margin: 20px;
}
table {
    border-collapse: collapse;
    width: 100%;
}
th, td {
    border: 1px solid #ddd;
    padding: 8px;
    text-align: left;
}
th {
    background-color: #f2f2f2;
}
.filter-form {
    margin-bottom: 20px;
}
</style>
</head>
<body>

<div class="filter-form">
    <form method="get">
        <label for="year">Filter by Year:</label>
        <input type="number" id="year" name="year" value="<?php echo $filterYear; ?>">
        <button type="submit">Filter</button>
    </form>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Position</th>
            <th>Resume</th>
            <th>Message</th>
            <th>Created At</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["id"] . "</td>";
                echo "<td>" . $row["name"] . "</td>";
                echo "<td>" . $row["email"] . "</td>";
                echo "<td>" . $row["phone"] . "</td>";
                echo "<td>" . $row["position"] . "</td>";
                // Modified line to add a "View" link
                echo "<td><a href='" . $row["resume"] . "' target='_blank'>View</a></td>";
                echo "<td>" . $row["message"] . "</td>";
                echo "<td>" . $row["created_at"] . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='8'>0 results</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php $conn->close(); ?>

</body>
</html>