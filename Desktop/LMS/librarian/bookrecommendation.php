<?php
require('databaseconn.php');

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
            background-color: blue;
            width: 50%;
            margin-top: 10px;
            border-color: blue;
            cursor: pointer;
            margin-bottom: 20px;
            color: white;
        }

        .submit:hover {
            background-color: lightblue;
        }

        .submit2 {
            padding: 10px;
            border-radius: 5px;
            background-color: blue;
            width: 20%;
            margin-top: 10px;
            border-color: blue;
            cursor: pointer;
            margin-bottom: 20px;
            text-decoration: none;
            color: white;

        }

        .submit2:hover {
            background-color: lightblue;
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
                <form action="" method="post">
                    <h2>Upload Book Recommendetion to Student</h2><br>

                    <label for="BookTitle"><b>Book Title:</b></label>
                    <input class="input" type="text" name="BookTitle" placeholder="Enter Title" required><br><br>

                    <label for="BookAuthor"><b>Book Author:</b></label>
                    <input class="input" type="text" name="BookAuthor" placeholder="Enter Book Author" required><br><br>

                    <label for="Category_name"><b>Specify Courses:</b></label>
                    <input class="input" type="text" name="Category_name" placeholder="Example: CNISE, IDIT." required>

                    <input type="submit" class="submit">

                </form>

            </div>
            <a href="viewrecommendedbook.php"><button class="submit2" name="viewUbooks">View Uploaded Recommendations</button></a>
        </div>

        <?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $BookTitle = $_POST['BookTitle'];
            $BookAuthor = $_POST['BookAuthor'];
            $Category_name = $_POST['Category_name'];


            $sqli = "insert into recomendedbook (BookTitle, BookAuthor, Category_name) values ('$BookTitle','$BookAuthor','$Category_name')";

            if ($conn->query($sqli) === TRUE) {
                echo "<script type='text/javascript'>alert('Successful Upload')</script>";
               
            } else { //echo $conn->error;
                echo "<script type='text/javascript'>alert('Error on Uploading')</script>";
            }
        }

        ?>

        <!-- Add more content here -->

        <div class="footer-menu">
            <?php include('Lfootermenu.php'); ?>
        </div>

</body>

</html>