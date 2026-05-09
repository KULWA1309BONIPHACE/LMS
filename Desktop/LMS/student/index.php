<?php
require('databaseconn.php');

// Check if the user is logged in as a librarian
if (isset($_SESSION['user_role'])){

    // Retrieve user information from the session
    $user_info = $_SESSION['user_info'];
    $Student_ID = $user_info['Student_ID'];
    $First_name = $user_info['First_name'];
    $Middle_name = $user_info['Middle_name'];
    $Last_name = $user_info['Last_name'];
    $Gender = $user_info['Gender'];
    $Email = $user_info['Email'];
    $Pasword_ = $user_info['Pasword_'];
    $Year_of_study = $user_info['Year_of_study'];
    $Course_name = $user_info['Course_name'];
    $Student_phone = $user_info['Student_phone'];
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
    <title>S Homepage</title>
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
            margin-top: 45px;
            margin-bottom: 100px;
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
            <a href="notifications.php" class="partition">Notifications</a>
            <a href="booklist.php" class="partition">Books list</a>
            <a href="borrowedbook.php" class="partition">Borrowed Books</a>
            <a href="recommendedbook.php" class="partition">Recommend Books</a>

        </div>

        <div class="lprofile">

            <div>
                <img class="card-img-top" src="profilepicha.png" alt="Profile picture">
                <div>
                    <h1>
                        Student Profile
                    </h1>
                    <p><b>Student ID: <span style="color: blue;"><?php echo $Student_ID ?></span></b></p>
                    <p><b>First Name: <span style="color: blue;"><?php echo " " . $First_name ?></span></b></p>
                    <p><b>Middle Name: <span style="color: blue;"><?php echo " " .  $Middle_name ?></span></b></p>
                    <p><b>Last Name: <span style="color: blue;"><?php echo " " . $Last_name ?></span></b></p>
                    <p><b>Gender: <span style="color: blue;"><?php echo " " . $Gender ?></span></b></p>
                    <p><b>Email: <span style="color: blue;"><?php echo " " . $Email ?></span></b></p>
                    <p><b>Year of Study: <span style="color: blue;"><?php echo " " . $Year_of_study ?></span></b></p>
                    <p><b>Course Name:<span style="color: blue;"><?php echo " " . $Course_name ?></span></b></p>
                    <p><b>Student Phone:<span style="color: blue;"><?php echo " " . $Student_phone ?></span></b></p>
                </div>
            </div>

        </div>

        <!-- Add more content here -->

        <div class="footer-menu">
            <?php include('Lfootermenu.php'); ?>
        </div>
</body>

</html>