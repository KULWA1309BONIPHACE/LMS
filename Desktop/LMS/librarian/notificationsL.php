<?php
require('databaseconn.php');

?>

<?php
if ($_SESSION['user_role']) {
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
                margin-left: 10px;
                flex-grow: 1;
                /* the flex-grow: 1 property to the lprofile class,
             which allows it to take up all the available horizontal s
             pace to the right of the pdiv */
                text-align: center;

            }

            .div2 {
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100%;
                width: 90%;
                background-color: lightgray;
                color: blue;
                border-radius: 7px;
                margin-top: 20px;

            }

            .input {
                padding: 10px;
                border-radius: 5px;
                width: 90%;
                border-color: blue;
                margin-top: 10px;

            }

            .submit {
                padding: 10px;
                border-radius: 5px;
                background-color: lightblue;
                width: 50%;
                margin-top: 10px;
                border-color: blue;
                cursor: pointer;
                margin-bottom: 20px;
            }

            .submit:hover {
                background-color: blue;
            }

            .submit2 {
                padding: 10px;
                border-radius: 5px;
                background-color: lightblue;
                width: 20%;
                margin-top: 10px;
                border-color: blue;
                cursor: pointer;
                margin-bottom: 20px;
                text-decoration: none;

            }

            .submit2:hover {
                background-color: blue;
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
                <div class="div2">
                    <form action="notificationsL.php" method="post">
                        <h2>Send Notifications to Student</h2><br>

                        <label for="Student_ID"><b>To Student:</b></label>
                        <input class="input" type="text" name="Student_ID" placeholder="Student ID" required><br><br>

                        <label for="Fine"><b>Fine:</b></label>
                        <input class="input" type="text" name="Fine" placeholder="Example: Tsh.5000/=" required><br><br>

                        <label for="Notification"><b>Notification:</b></label>
                        <input class="input" type="text" name="Notification" placeholder="Enter Notification" required>

                        <button class="submit" type="submit" name="submit">Send Notification</button>

                    </form>

                </div>
                <a href="viewnotifications.php"><button class="submit2" name="view">View Sent Notifications</button></a>
            </div>

            <!-- Add more content here -->

            <div class="footer-menu">
                <?php include('Lfootermenu.php'); ?>
            </div>


            <?php
            if (isset($_POST['submit'])) {

                $user_info = $_SESSION['user_info'];
                $L_ID = $user_info['L_ID'];

                $Student_ID = $_POST['Student_ID'];
                $Fine = $_POST['Fine'];
                $Notification = $_POST['Notification'];

                if (preg_match("/^T23-07-\d{5}$/", $Student_ID)) {

                    $sql1 = "insert into notifications (L_ID,Student_ID,Fine,Message) values ('$L_ID','$Student_ID','$Fine','$Notification')";

                    if ($conn->query($sql1) === TRUE) {
                        echo "<script type='text/javascript'>alert('Success')</script>";
                    } else { //echo $conn->error;
                        echo "<script type='text/javascript'>alert('Error')</script>";
                    }
                } 
                else {

                    echo "<script type='text/javascript'>alert('Incorrect Student ID')</script>";
                    
                }
            }
            ?>

    </body>

    </html>

<?php
} else {
    echo "<script type='text/javascript'>alert('Access Denied!')</script>";
}
?>