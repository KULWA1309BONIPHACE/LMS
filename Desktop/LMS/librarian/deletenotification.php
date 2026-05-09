<?php
require('databaseconn.php');

if (isset($_GET['delete'])) {
    
    // Check if a delete request has been made
    $notificationID = $_GET['delete'];

    // Perform the deletion query
    $deleteQuery = "DELETE FROM notifications WHERE not_ID = $notificationID";
    $result = mysqli_query($conn, $deleteQuery);

    if ($result) {
        echo '<script>alert("Notification deleted successfully.");</script>';
    } else {
        echo '<script>alert("Error deleting notification.");</script>';
    }
}

// Redirect back to the notificationsL.php page
header("Location: notificationsL.php");
exit();
?>
