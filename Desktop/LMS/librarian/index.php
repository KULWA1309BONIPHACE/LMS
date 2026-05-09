<?php

require('databaseconn.php');

// Check if the user is logged in as a librarian
if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'librarian') {

    // Retrieve user information from the session
    $user_info = $_SESSION['user_info'];
    $First_name = $user_info['First_name'];
    $Last_name = $user_info['Last_name'];
    $L_ID = $user_info['L_ID'];
    $phone = $user_info['phone'];
    $Email = $user_info['email'];
} else {
    // Redirect to the login page if not logged in as a librarian
    header("Location: ../index.php");
    exit;
}

?>

<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>L Homepage</title>
    <style>
        body {
            display: flex;
            flex-direction: column;
            /* Make the body a column layout */
            align-items: center;
            /* Center horizontally */
            margin: 0;
            /* Remove default margin */
            padding: 0;
            /* Remove default padding */
        }

        /* Style for the top menu */
        .top-menu {
            text-align: center;
            width: 100%;

        }

        /* Style for the footer menu */
        .footer-menu {

            width: 100%;
            text-align: center;
            position: fixed;
            /* Fixed position at the bottom */
            bottom: 0;
        }

        .container {
            display: flex;
            justify-content: space-between;
            /* Distribute space evenly between children */
            align-items: flex-start;
            width: 100%;
            padding: 10px;
            margin-bottom: 100px;
            margin-top: 45px;
            /* Add margin for spacing */
        }

        .pdiv {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 10px;
            width: auto;
        }

        .partition {
            border: 1px solid #f3f1f1;
            padding: 20px;
            text-align: center;
            width: 90%;
            background-color: lightslategrey;
            border-radius: 5px;
            text-decoration: none;
            /* Remove underline */
            color: black;
            /* Set the link color */

        }

        .partition:hover {
            background-color: lightskyblue;
        }

        .lprofile {
            margin-top: 12px;
            margin-left: 10px;
            flex-grow: 1;
            /* the flex-grow: 1 property to the lprofile class,
             which allows it to take up all the available horizontal s
             pace to the right of the pdiv */
            text-align: center;
        }

        .card-img-top {
            margin-top: 15px;
        }
    </style>
</head>

<body>
    <div class="top-menu">
        <?php include('LTopmenu.php'); ?>
    </div>

    <div class="container">
        <div class="pdiv">
            <a href="index.php" class="partition">Home</a>
            <a href="notificationsL.php" class="partition">Notifications</a>
            <a href="managestudents.php" class="partition">Manage student</a>
            <a href="booklist.php" class="partition">Books list</a>
            <a href="addbook.php" class="partition">Add Books</a>
            <a href="issueReturn.php" class="partition">Issue/Return Requests</a>
            <a href="bookrecommendation.php" class="partition">Book Recommendations</a>
        </div>

        <div class="lprofile">
            <div>
                <img class="card-img-top" src="profilepicha.png" alt="Profile picture">
                <div>
                    <h1>
                        librarian Profile
                    </h1>
                    <p><b>Librarian ID: <span style="color: blue;"><?php echo $L_ID ?></span></b></p>
                    <p><b>First Name: <span style="color: blue;"><?php echo " " . $First_name ?></span></b></p>
                    <p><b>Last Name:<span style="color: blue;"><?php echo " " . $Last_name ?></span></b></p>
                    <p><b>Email:<span style="color: blue;"><?php echo " " . $Email ?></span></b></p>
                    <p><b>Phone Number:<span style="color: blue;"><?php echo " " . $phone ?></span></b></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Add more content here -->

    <div class="footer-menu">
        <?php include('Lfootermenu.php'); ?>
    </div>
</body>

</html>