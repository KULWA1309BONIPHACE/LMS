<?php
require('databaseconn.php');

if (isset($_GET['deletelibrarian'])) {
    // Check if a delete request has been made
    $librarianid = $_GET['deletelibrarian'];

    // Perform the deletion query
    $deleteQuery = "DELETE FROM librarian WHERE  phone = $librarianid";
    $result = mysqli_query($conn, $deleteQuery);

    if ($result) {
        echo '<script>alert("Librarian deleted successfully.");</script>';
    } else {
        echo '<script>alert("Error deleting librarian.");</script>';
    }
}

// Redirect back to the managestudents.php page
header("Location: managelibrarian.php");
exit();
?>