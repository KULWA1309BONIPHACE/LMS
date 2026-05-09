<?php
require('databaseconn.php');

$MESSAGE = "";

// Check if the user is logged in as a librarian
if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'librarian') {

    // Retrieve user information from the session
    $user_info = $_SESSION['user_info'];
    $L_ID = $user_info['L_ID'];


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Getting input from the user
    $L_ID = $user_info['L_ID'];
    $Title = $_POST["Title"];
    $ISBN = $_POST["ISBN"];
    $Edition = $_POST["Edition_"];
    $Publisher = $_POST["Publisher"];
    $Author = $_POST["Author"];
    $Category_name = $_POST["Category_name"];
    $Quantity = $_POST["Quantity"];
    $bookdetails = $_POST["bookdetails"];
    $Shelf_no =  $_POST["Shelf_no"];


     // Inserting user information into the database, other above.
     $sql = "INSERT INTO book (ISBN, Edition_, Publisher, Author, Title, Shelf_no, Category_name, Quantity, L_ID, Book_details)
     VALUES ('$ISBN', '$Edition', '$Publisher', '$Author','$Title' ,'$Shelf_no', '$Category_name', '$Quantity', '$L_ID', '$bookdetails')";

 if ($conn->query($sql) === TRUE) {
     $MESSAGE = "Successful Book Added.";
 } else {
     echo "Error submitting data, try again!. " . $sql . "<br>" . $conn->error;
 }

 $conn->close();
}
}
else {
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

        .btnstudentadd {
            margin-top: 20px;
            padding: 5px;
            background-color: rgb(14, 116, 14);
            text-decoration: none;
            color: white;
            border-radius: 5px;
            border: none;
        }

        .studentadd {
            text-decoration: none;
            color: white;
        }

        .input {
            margin-top: 20px;
            padding: 6px;
            width: 40%;
            font-size: 17px;
            border-color: blue;
            border-radius: 7px;
        }

        textarea {
            font-size: 17px;
            margin-top: 10px;
            width: 80%;
            border-color: blue;
            border-radius: 7px;
            margin-bottom: 20PX;
        }

        .div2 {
            color: blue;
            background-color: lightblue;
            border-radius: 7px;
        }
        #reset,
        #register {
            width: 30%;
            height: 30px;
            background-color: blue;
            color: white;
            border-radius: 5px;
            border-color: orange;
            margin-bottom: 10px;
            font-size: 14px;
        }

        
        #register:hover{
            background-color: rgb(14, 106, 129);
        }

        #reset:hover{
            background-color: rgb(14, 106, 129);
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
                <form method="post" action="" enctype="multipart/form-data">
                     
                <span style="color: purple ;"><?php echo $MESSAGE; ?></span><br>

                    <label for="Title">Book Title:</label>
                    <input type="text" name="Title" class="input"><br><br>

                    <label for="ISBN">ISBN:</label>
                    <input type="text" name="ISBN" class="input" required><br><br>

                    <label for="Edition">Book Edition:</label>
                    <input type="text" name="Shelf_no" class="input" required><br><br>

                    <label for="Publisher">Book Publisher:</label>
                    <input type="text" name="Publisher" class="input" required><br><br>

                    <label for="Author">Book Author:</label>
                    <input type="text" name="Author" class="input" required><br><br>

                    <label for="Category_name">Category Name:</label>
                    <input type="text" name="Category_name" class="input" required><br><br>

                    <label for="Quantity">Quantity:</label>
                    <input type="text" name="Quantity" class="input" required><br><br>

                    <label for="Shelf_no">Shelf Number:</label>
                    <input type="text" name="Shelf_no" class="input" required><br><br>


                    <label for="bookdetails">Book details:</label><br>
                    <textarea name="bookdetails" rows="7" cols="100"></textarea>

                    <center>
                        <input type="reset" id="reset"><br>
                        <input type="submit" id="register">
                    </center>
                </form>

            </div>

            <button class="btnstudentadd"><a href="booklist.php" class="studentadd">Return Back</a></button>

        </div>

        <!-- Add more content here -->

        <div class="footer-menu">
            <?php include('Lfootermenu.php'); ?>
        </div>
</body>

</html>