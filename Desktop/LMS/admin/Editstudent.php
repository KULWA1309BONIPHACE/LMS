<?php
require('databaseconn.php');

$student;
// Check if 'student' is set in the URL
if (isset($_GET['student'])) {
    $student = $_GET['student'];

    // Retrieve student data from the database based on ID
    $query = "SELECT * FROM student WHERE Student_ID = '$student'";
    $result = mysqli_query($conn, $query);

    if ($row = mysqli_fetch_assoc($result)) {
        // Retrieve student information
        $Student_ID = $row['Student_ID'];
        $First_name = $row['First_name'];
        $Middle_name = $row['Middle_name'];
        $Last_name = $row['Last_name'];
        $Gender = $row['Gender'];
        $Emaily = $row['Email'];
        $Year_of_study_ = $row['Year_of_study'];
        $Course_name = $row['Course_name'];
        $Pasword_ = $row['Pasword_'];
        $Student_phone = $row['Student_phone'];
    }
}
?>


<!DOCTYPE html>
<html>

<head>

    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VKH</title>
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

        .inside {
            margin-top: 20px;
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

        .studentadd {
            text-decoration: none;
            color: white;
        }

        input {
            width: 50%;
            margin-top: 10px;
            height: 19px;
        }

        .div3 {
            margin-top: 2px;
            width: 90%;
            background-color: lightblue;
            border-radius: 5px;
          
        }
        button{
            margin-top: 10px;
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
            <a href="index.php" class="partition">My Profile</a>
            <a href="managestudents.php" class="partition">Manage student</a>
            <a href="managelibrarian.php" class="partition">Manage Librarian</a>
        </div>

        <div class="lprofile">
            <div class="div3">

                <form action="Editstudent.php" method="post">

                    <div class="inside">
                        <label for="First_name"><b> First name:</b></label>
                        <input class="input" type="text" name="First_name" value="<?php echo  $First_name ?>" required>
                    </div>
                    <div class="inside">
                        <label for="Middle_name"><b> Middle name:</b></label>
                        <input class="input" type="text" name="Middle_name" value="<?php echo $Middle_name ?>" required><br>
                    </div>

                    <div class="inside">
                        <label for="Last_name"><b> Last name:</b></label>
                        <input class="input" type="text" name="Last_name" value="<?php echo $Last_name ?>" required><br>
                    </div>

                    <div class="inside">
                        <label for="Gender"><b> Gender:</b></label>
                        <input class="input" type="text" name="Gender" value="<?php echo $Gender ?>" required><br>
                    </div>
                    <div class="inside">
                        <label for="Email"><b> Email:</b></label>
                        <input class="input" type="email" name="Email" value="<?php echo $Emaily ?>" required><br>
                    </div>
                    <div class="inside">
                        <label for="Pasword_"><b> Password:</b></label>
                        <input class="input" type="password" name="Pasword_" value="<?php echo $Pasword_ ?>" required><br>
                    </div>
                    <div class="inside">
                        <label for="Year_of_study"><b> Year of study:</b></label>
                        <input class="input" type="number" name="Year_of_study" value="<?php echo $Year_of_study_ ?>" required><br>
                    </div>
                    <div class="inside">
                        <label for="Course_name"><b> Course name:</b></label>
                        <input class="input" type="text" name="Course_name" value="<?php echo $Course_name ?>" required><br>
                    </div>

                    <div class="inside">
                        <label for="Student_phone"><b> Student phone:</b></label>
                        <input class="input" type="number" name="Student_phone" value="<?php echo $Student_phone ?>" required><br>
                    </div>

                    <button class="submit" type="submit" name="submit">Update</button>

                </form>
            </div>

            <button class=""><a href="managestudents.php" class="studentadd">Return Back</a></button>
        </div>

        <!-- updating details to the database -->
        <?php
       

        if (isset($_POST['submit'])) {


            if (isset($_GET['student'])) 
            $student = $_GET['student'];
      
            $First_name = $_POST['First_name'];
            $Middle_name = $_POST['Middle_name'];
            $Last_name = $_POST['Last_name'];
            $Gender = $_POST['Gender'];
            $Email = $_POST['Email'];
            $Year_of_study_ = $_POST['Year_of_study'];
            $Course_name = $_POST['Course_name'];
            $Pasword_ = $_POST['Pasword_'];
            $Student_phone = $_POST['Student_phone'];

            $sql1 = "update student set First_name='$First_name', Middle_name='$Middle_name',Last_name='$Last_name', Gender='$Gender' ,Email='$Email',Year_of_study='$Year_of_study_',Course_name='$Course_name', Pasword_='$Pasword_', Student_phone='$Student_phone' where Student_phone ='$Student_phone'";

            if ($conn->query($sql1) === TRUE) {
                echo "<script type='text/javascript'>alert('Updating Successfully')</script>";
            } else { //echo $conn->error;
                echo "<script type='text/javascript'>alert('Error on Updating')</script>";
            }
        }
    
        ?>

        <!-- Add more content here -->

        <div class="footer-menu">
            <?php include('Lfootermenu.php'); ?>
        </div>

</body>

</html>