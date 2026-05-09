<?php
require('databaseconn.php');

if (isset($_GET['ISBN'])) {
    // Check if a delete request has been made
    $ISBN = $_GET['ISBN'];

    // Perform the deletion query
    $deleteQuery = "DELETE FROM book WHERE ISBN = '$ISBN'";
    $result = mysqli_query($conn, $deleteQuery);

    //CONFIRMATION MESSAGE FOR DELETE OPERATION
    if ($result) {
        echo '<script>alert("Book deleted successfully.");</script>';
    } else {
        echo '<script>alert("Error deleting Book.");</script>';
    }
}

// Redirect back to the booklist.php page
header("Location: booklist.php");
exit();
?>
