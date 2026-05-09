<?php
require('databaseconn.php');

if (isset($_GET['delete'])) {
    // Check if a delete request has been made
    $studentID = $_GET['delete'];

    // Perform the deletion query
    $deleteQuery = "DELETE FROM student WHERE Student_ID = $studentID";
    $result = mysqli_query($conn, $deleteQuery);

    if ($result) {
        echo '<script>alert("Student deleted successfully.");</script>';
    } else {
        echo '<script>alert("Error deleting student.");</script>';
    }
}

// Redirect back to the managestudents.php page
header("Location: managestudents.php");
exit();
?>