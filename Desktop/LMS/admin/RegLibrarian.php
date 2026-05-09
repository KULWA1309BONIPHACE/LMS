<?php
require('databaseconn.php');

// Initialize variables
$librarian_id_error = "";
$REG = "";

// Check if the form has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Retrieve data from the form
    $first_name = $_POST["first_name"];
    $last_name = $_POST["last_name"];
    $librarian_id = $_POST["librarian_id"];
    $Email = $_POST["Email"];
    $password = $_POST["password"];
    $Phone = $_POST["phone"];

    // Validate librarian ID format using a regular expression
    if (!preg_match("/^L23-\d{4}$/", $librarian_id)) {
        $librarian_id_error = "Librarian ID should be in the format L23-xxxx where 'xxxx' is a 4-digit number.";
    } else {

        // Insert data into the database
        $sql = "INSERT INTO librarian (First_name, Last_name, L_ID, Password_,email,phone) 
        VALUES ('$first_name', '$last_name', '$librarian_id', '$password', '$Email', '$Phone')";

        if ($conn->query($sql) === TRUE) {
            $REG = "Registration successful!";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }

        // Close the database connection
        $conn->close();
    }
}

?>

<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>L Registration</title>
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

        .registration-form {
            background-color: #3498db;
            margin-top: 100px;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 1, 2.9);
            width: 40%;
            margin-bottom: 200px;
        }

        .registration-form input {
            width: 95%;
            padding: 10px;
            margin-bottom: 10px;
            border: none;
            border-radius: 5px;
            
        }

        .registration-form button {
            width: 50%;
            padding: 10px;
            background-color: #2980b9;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        #h2 {
            color: white;
        }
        
        button:hover{
            background-color: rgb(14, 106, 129);
        }
        .linked {
            text-decoration: none;
            color: white;
        }
    </style>
</head>

<body>
    <div class="top-menu">
        <?php include('LTopmenu.php'); ?>
    </div>

    <div class="registration-form">
        <!-- Display successfull message here -->
        <center>
            <span style="color: purple ;"><?php echo $REG; ?></span><br>

            <h2 id="h2">Librarian Registration</h2>
        </center>
        <form method="post" action="" enctype="multipart/form-data">

            <label for="first_name">First Name:</label>
            <input type="text" name="first_name" required>

            <label for="last_name">Last Name:</label>
            <input type="text" name="last_name" required>
            <!-- Display error message here -->
            <center>
                <span style="background-color: white;color: red ;text-align: center;border-radius: 5px;"><?php echo $librarian_id_error; ?></span><br>
            </center>

            <label for="librarian_id">Librarian ID:</label>
            <input type="text" name="librarian_id" placeholder="Example: L23-XXXX" required>

            <label for="Email">Email:</label>
            <input type="email" name="Email" required>

            <label for="password">Password:</label>
            <input type="password" name="password" required>

            <label for="phone">Phone:</label>
            <input type="number" name="phone" required>
            <center>
                <button type="reset">Reset</button><br><br>

                <button type="submit">Register</button><br><br>
        </form>

        <button><a class="linked" href="managelibrarian.php">Return Back</a></button>
        </center>
    </div>


    <!-- Add more content here -->

    <div class="footer-menu">
        <?php include('Lfootermenu.php'); ?>
    </div>
</body>

</html>