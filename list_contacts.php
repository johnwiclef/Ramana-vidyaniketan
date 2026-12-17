<!DOCTYPE html>
<html>
<head>
    <title>Contact Information</title>
    <style>
        body {
            font-family: sans-serif;
        }
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .logout-btn {
            background-color: #4CAF50;
            border: none;
            color: white;
            padding: 10px 20px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin: 10px 0;
            cursor: pointer;
            border-radius: 5px;
        }
        .filter-container {
            width: 80%;
            margin: 20px auto;
            text-align: center;
        }
        .filter-input {
            padding: 8px;
            margin: 5px;
            border: 1px solid #ddd;
        }
        .filter-button {
            background-color: #008CBA;
            border: none;
            color: white;
            padding: 8px 16px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            cursor: pointer;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<center><h2>Contact Information</h2></center>

<div class="filter-container">
    <form method="get">
        <label for="filter_date">Filter by Date:</label>
        <input type="date" name="filter_date" id="filter_date" class="filter-input">
        <button type="submit" class="filter-button">Filter</button>
    </form>
</div>

<table>
    <thead>
        <tr>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email ID</th>
            <th>Phone Number</th>
            <th>Message</th>
            <th>Created At</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "ramana";

        $conn = new mysqli($servername, $username, $password, $dbname);

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $sql = "SELECT FirstName, LastName, EmailID, PhoneNumber, Message, created_at FROM contact_info";

        if (isset($_GET['filter_date']) && !empty($_GET['filter_date'])) {
            $filter_date = $_GET['filter_date'];
            $sql .= " WHERE DATE(created_at) = '$filter_date'";
        }

        $result = $conn->query($sql);

        if ($result) {
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row["FirstName"] . "</td>";
                    echo "<td>" . $row["LastName"] . "</td>";
                    echo "<td>" . $row["EmailID"] . "</td>";
                    echo "<td>" . $row["PhoneNumber"] . "</td>";
                    echo "<td>" . $row["Message"] . "</td>";
                    echo "<td>" . $row["created_at"] . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6'>No results found</td></tr>";
            }
        } else {
            echo "<tr><td colspan='6'>Error executing query: " . $conn->error . "</td></tr>";
        }

        $conn->close();
        ?>
    </tbody>
</table>

<center><a href="project.html" class="logout-btn">Logout</a> </center>

</body>
</html>