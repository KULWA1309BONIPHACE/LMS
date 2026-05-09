<?php

require('databaseconn.php');

// Check if the user is logged in as a librarian
if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'librarian') {

    // Retrieve user information from the session
    $user_info = $_SESSION['user_info'];
    $First_name = $user_info['First_name'];
    $Last_name = $user_info['Last_name'];
    $L_ID = $user_info['L_ID'];
    $password = $user_info['Password_'];
} else {
    //if not logged in as a librarian
    echo "<script type='text/javascript'>alert('Access Denied!!!')</script>";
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

        .content {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 80%;
            background-color: lightgray;
            color: blue;
            border-radius: 7px;

            margin-bottom: 100px;
            height: 100%;
        }

        .input {
            padding: 10px;
            border-radius: 5px;
            width: 90%;
            border-color: blue;
        }

        .submit {
            padding: 10px;
            border-radius: 5px;
            background-color: lightblue;
            width: 50%;
            margin-top: 10px;
            border-color: blue;
            cursor: pointer;
        }

        .submit:hover {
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
            <a href="managepictures.php" class="partition">Manage Pictures</a>
        </div>

        <div class="lprofile">
            <div class="content">

                <form action="LprofileUpdate.php" method="post">

                    <label for="first_name"><b> First Name:</b></label>
                    <input class="input" input="text" name="first_name" value="<?php echo $First_name ?>" required><br>

                    <label for="last_name"><b> Last Name:</b></label>
                    <input class="input" type="text" name="last_name" value="<?php echo $Last_name ?>" required>

                    <label for="password"><b> Password:</b></label>
                    <input class="input" type="password" name="password" value="<?php echo $password ?>" required><br>

                    <button class="submit" type="submit" name="submit">Update Profile</button>

                    <form action="LprofileUpdate.php" method="post">

                        <label for="first_name"><b> First Name:</b></label>
                        <input class="input" input="text" name="first_name" value="<?php echo $First_name ?>" required><br>

                        <label for="last_name"><b> Last Name:</b></label>
                        <input class="input" type="text" name="last_name" value="<?php echo $Last_name ?>" required>

                        <label for="password"><b> Password:</b></label>
                        <input class="input" type="password" name="password" value="<?php echo $password ?>" required><br>

                        <button class="submit" type="submit" name="submit">Update Profile</button>

                        <form action="LprofileUpdate.php" method="post">

                            <label for="first_name"><b> First Name:</b></label>
                            <input class="input" input="text" name="first_name" value="<?php echo $First_name ?>" required><br>

                            <label for="last_name"><b> Last Name:</b></label>
                            <input class="input" type="text" name="last_name" value="<?php echo $Last_name ?>" required>

                            <label for="password"><b> Password:</b></label>
                            <input class="input" type="password" name="password" value="<?php echo $password ?>" required><br>

                            <button class="submit" type="submit" name="submit">Update Profile</button>

                            <form action="LprofileUpdate.php" method="post">

                                <label for="first_name"><b> First Name:</b></label>
                                <input class="input" input="text" name="first_name" value="<?php echo $First_name ?>" required><br>

                                <label for="last_name"><b> Last Name:</b></label>
                                <input class="input" type="text" name="last_name" value="<?php echo $Last_name ?>" required>

                                <label for="password"><b> Password:</b></label>
                                <input class="input" type="password" name="password" value="<?php echo $password ?>" required><br>

                                <button class="submit" type="submit" name="submit">Update Profile</button>

                                <form action="LprofileUpdate.php" method="post">

                                    <label for="first_name"><b> First Name:</b></label>
                                    <input class="input" input="text" name="first_name" value="<?php echo $First_name ?>" required><br>

                                    <label for="last_name"><b> Last Name:</b></label>
                                    <input class="input" type="text" name="last_name" value="<?php echo $Last_name ?>" required>

                                    <label for="password"><b> Password:</b></label>
                                    <input class="input" type="password" name="password" value="<?php echo $password ?>" required><br>

                                    <button class="submit" type="submit" name="submit">Update Profile</button>

                                    <form action="LprofileUpdate.php" method="post">

                                        <label for="first_name"><b> First Name:</b></label>
                                        <input class="input" input="text" name="first_name" value="<?php echo $First_name ?>" required><br>

                                        <label for="last_name"><b> Last Name:</b></label>
                                        <input class="input" type="text" name="last_name" value="<?php echo $Last_name ?>" required>

                                        <label for="password"><b> Password:</b></label>
                                        <input class="input" type="password" name="password" value="<?php echo $password ?>" required><br>

                                        <button class="submit" type="submit" name="submit">Update Profile</button>
                                    </form>

            </div>
        </div>

        <!-- Add more content here -->

        <div class="footer-menu">
            <?php include('Lfootermenu.php'); ?>
        </div>

        <!-- PART for updating details to the database -->

        <?php

        if (isset($_POST['submit'])) {

            $First_name = $_POST['first_name'];
            $Last_name = $_POST['last_name'];
            $password = $_POST['password'];
            $sql1 = "update librarian set First_name='$First_name', Last_name='$Last_name', Password_='$password' where L_ID='$L_ID'";

            if ($conn->query($sql1) === TRUE) {
                echo "<script type='text/javascript'>alert('Updating Successfully')</script>";
                header("Location: ../index.php");
                exit();
            } else { //echo $conn->error;
                echo "<script type='text/javascript'>alert('Error on Updating')</script>";
            }
        }

        ?>

</body>

</html>