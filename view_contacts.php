<?php
        $servername = "localhost";
        $username = "root";
        $password = ""; // Assuming no password
        $dbname = "ramana";

        $conn = new mysqli($servername, $username, $password, $dbname);

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $sql = "SELECT FirstName, LastName, EmailID, PhoneNumber, Message FROM contact_info";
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
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No results found</td></tr>";
            }
        } else {
            echo "<tr><td colspan='5'>Error executing query: " . $conn->error . "</td></tr>";
        }

        $conn->close();
        ?>
    </tbody>
</table>

</body>
</html>