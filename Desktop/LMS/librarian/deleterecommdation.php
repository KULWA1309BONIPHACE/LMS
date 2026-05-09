<?php
require('databaseconn.php');

if (isset($_GET['deletebook'])) {
    
    // Check if a delete request has been made
    $bookid = $_GET['deletebook'];

    // Perform the deletion query
    $deleteQuery = "DELETE FROM recomendedbook WHERE id = $bookid";
    $result = mysqli_query($conn, $deleteQuery);

    if ($result) {
        echo '<script>alert("Book Recommendation deleted successfully.");</script>';
    } else {
        echo '<script>alert("Error deleting this recommendation.");</script>';
    }
}

// Redirect back to the notificationsL.php page
header("Location: bookrecommendation.php");
exit();
?>
