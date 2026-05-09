<?php

require('databaseconn.php');

// Check if the user is logged in as a librarian
if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {

    // Retrieve user information from the session
    $user_info = $_SESSION['user_info'];
    $A_ID = $user_info['A_ID'];
    $Full_name = $user_info['Full_name'];
    $Phone_no = $user_info['Phone_no'];
    $Email = $user_info['Email'];
    $pasword = $user_info['pasword_'];
} else {
    //if not logged in as a admin
    echo "<script type='text/javascript'>alert('Access Denied!!!')</script>";
    exit;
}

?>

<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin profile</title>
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

        .content {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
            width: 90%;
            background-color: lightgray;
            color: blue;
            border-radius: 7px;
            margin-top: 2px;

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
            margin-bottom: 20px;
        }

        .submit:hover {
            background-color: blue;
        }

        .inside {
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="top-menu">
        <?php include('LTopmenu.php'); ?>
    </div>

    <div class="container">
        <div class="pdiv">
            <a href="index.php" class="partition">My Profile</a>
            <a href="" class="partition">Manage student</a>
            <a href="" class="partition">Manage Librarian</a>
        </div>

        <div class="lprofile">
            <div class="content">

                <form action="AdproEdit.php" method="post">
                  
                    <div class="inside">
                        <label for="Full_name"><b> Full Name:</b></label>
                        <input class="input" type="text" name="Full_name" value="<?php echo $Full_name ?>" required>
                    </div>
                    <div class="inside">
                        <label for="Phone_no"><b> Phone Number:</b></label>
                        <input class="input" type="int" name="Phone_no" value="<?php echo $Phone_no ?>" required><br>
                    </div>

                    <div class="inside">
                        <label for="Email"><b> Email:</b></label>
                        <input class="input" type="email" name="Email" value="<?php echo $Email ?>" required><br>
                    </div>

                    <div class="inside">
                        <label for="pasword_"><b> Pasword:</b></label>
                        <input class="input" type="password" name="pasword_" value="<?php echo $pasword ?>" required><br>
                    </div>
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

            $Full_name = $_POST['Full_name'];
            $Phone_no = $_POST['Phone_no'];
            $Email = $_POST['Email'];
            $pasword_ = $_POST['pasword_'];
            $sql1 = "update admin set Full_name='$Full_name', Phone_no='$Phone_no',Email='$Email', pasword_='$pasword_' where A_ID='$A_ID'";

            if ($conn->query($sql1) === TRUE) {
                echo "<script type='text/javascript'>alert('Updating Successfully')</script>";
            } else { //echo $conn->error;
                echo "<script type='text/javascript'>alert('Error on Updating')</script>";
            }
        }

        ?>

</body>

</html>