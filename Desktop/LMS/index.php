<?php
require('databaseconn.php');

// Initialize variables
$login_error = "";

// Check if the form has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Retrieve data from the form
    $username = $_POST["username"];
    $password = $_POST["password_"];

    // Validate librarian ID format using a regular expression
    if (preg_match("/^L23-\d{4}$/", $username)) {

        // Use prepared statement to prevent SQL injection
        $stmt = $conn->prepare("SELECT * FROM librarian WHERE L_ID=? AND Password_=?");
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {

            // Set the user's role in a session variable
            //Add a session variable to store the user's role (librarian or student) after successful login.
            $_SESSION['user_role'] = 'librarian';

            // Fetch and store user information
            $row = $result->fetch_assoc();
            $_SESSION['user_info'] = $row;

            // Redirect to the respective home page
            header("Location: librarian/index.php");
            exit; // Terminate script to prevent further execution
        }

        
        else{// Display an error message if the format is correct but not registered
            $login_error = "Incorrect Password or User name.";
            }

    }

    // Check if the username matches the student ID format
    else if (preg_match("/^T23-07-\d{5}$/", $username)) {

        // Use prepared statement to prevent SQL injection
        $stmt = $conn->prepare("SELECT * FROM student WHERE Student_ID=? AND Pasword_=?");
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();
        //prepared statements to prevent SQL injection.

        if ($result->num_rows == 1) {
            // Set the user's role in a session variable
            $_SESSION['user_role'] = 'student';

            // Fetch and store user information
            $row = $result->fetch_assoc();
            $_SESSION['user_info'] = $row;

            // Redirect to the respective home page
            header("Location: student/index.php");
            exit; // Terminate script to prevent further execution
        }

        else{// Display an error message if the format is correct but not registered
            $login_error = "Incorrect Password or User name.";
            }
    }


    else if (preg_match("/^A23-\d{4}$/", $username)) {

        // Use prepared statement to prevent SQL injection
        $stmt = $conn->prepare("SELECT * FROM admin WHERE A_ID=? AND pasword_=?");
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();
        //prepared statements to prevent SQL injection.

        if ($result->num_rows == 1) {
            // Set the user's role in a session variable
            $_SESSION['user_role'] = 'admin';

            // Fetch and store user information
            $row = $result->fetch_assoc();
            $_SESSION['user_info'] = $row;

            // Redirect to the respective home page
            header("Location: admin/index.php");
            exit; // Terminate script to prevent further execution
        }

        else{// Display an error message if the format is correct but not registered
            $login_error = "Incorrect Password or User name.";
            }
    }


    else{// Display an error message if the format is correct but not registered
    $login_error = "Incorrect Password or User name.";
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #f0f0f0;
        }

        .registration-form {
            background-color: #3498db;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 1, 2.9);
        }

        .registration-form input {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: none;
            border-radius: 5px;
        }

        .registration-form button {
            width: 100%;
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
    </style>
</head>

<body>

    <div class="registration-form">
        <center>
            <h2 id="h2">Log in</h2>
        </center>
        <form method="post" action="" enctype="multipart/form-data">
            <!-- Display error message here -->
            <center> <span style="color: purple ;"><?php echo $login_error; ?></span></center>
            <label for="username">User Name:</label>
            <input type="text" name="username" required>
            <label for="password_">User Password:</label>
            <input type="password" name="password_" required>
            <button type="submit">Log in</button>
        </form>
       
    </div>
</body>

</html>