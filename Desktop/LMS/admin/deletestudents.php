<?php
require('databaseconn.php');

if (isset($_GET['deletestudent'])) {
    // Check if a delete request has been made
    $studentid = $_GET['deletestudent'];

    // Perform the deletion query
    $deleteQuery = "DELETE FROM student WHERE  Student_phone = $studentid";
    $result = mysqli_query($conn, $deleteQuery);

    if ($result) {
        echo '<script>alert("Student deleted successfully.");</script>';
    } else {
        echo '<script>alert("Error deleting Student.");</script>';
    }
}

// Redirect back to the managestudents.php page
header("Location: managestudents.php");
exit();
?>