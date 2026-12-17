<?php
session_start();

// initializing variables
$startdate = "";
$enddate = "";
$announcement = "";
$errors = array();

// connect to the database
$db = mysqli_connect('localhost', 'root', '', 'ramana');

// ADD ANNOUNCEMENT
if (isset($_POST['add_announcement'])) {
    // receive all input values from the form
    $startdate = mysqli_real_escape_string($db, $_POST['startdate']);
    $enddate = mysqli_real_escape_string($db, $_POST['enddate']);
    $announcement = mysqli_real_escape_string($db, $_POST['announcement']);

    // form validation: ensure that the form is correctly filled ...
    // by adding (array_push()) corresponding error unto $errors array
    if (empty($startdate)) {
        array_push($errors, "Start Date is required");
    }
    if (empty($enddate)) {
        array_push($errors, "End Date is required");
    }
    if (empty($announcement)) {
        array_push($errors, "Announcement is required");
    }

    if (!empty($startdate) && !empty($enddate)) {
        if (strtotime($startdate) > strtotime($enddate)) {
            array_push($errors, "Start date must be before end date");
        }
    }

    // Finally, add announcement if there are no errors in the form
    if (count($errors) == 0) {
        $query = "INSERT INTO announcements (StartDate, EndDate, Announcement) 
                    VALUES('$startdate', '$enddate', '$announcement')";
        if (mysqli_query($db, $query)) {
            $_SESSION['success'] = "Announcement added successfully";
            header('location: announcements.php'); // Redirect to a page displaying announcements
        } else {
            array_push($errors, "Database error: " . mysqli_error($db));
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Announcement</title>
</head>
<body>
    <?php if (count($errors) > 0) : ?>
        <div class="error">
            <?php foreach ($errors as $error) : ?>
                <p><?php echo $error ?></p>
            <?php endforeach ?>
        </div>
    <?php endif ?>

    <form method="post" action="announcements.php">
        <label for="startdate">Start Date:</label><br>
        <input type="date" id="startdate" name="startdate" value="<?php echo $startdate; ?>"><br><br>

        <label for="enddate">End Date:</label><br>
        <input type="date" id="enddate" name="enddate" value="<?php echo $enddate; ?>"><br><br>

        <label for="announcement">Announcement:</label><br>
        <textarea id="announcement" name="announcement"><?php echo $announcement; ?></textarea><br><br>

        <button type="submit" name="add_announcement">Add Announcement</button>
    </form>
</body>
</html>