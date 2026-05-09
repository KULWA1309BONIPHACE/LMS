<?php
require('databaseconn.php');

// Initialize variables
$phone = "";
$password = "";
$Cpassword = "";
$phoneError = "";
$passwordError = "";
$program = "";
$studyYear = "";
$gender = "";
$student_id_error = "";
$MESSAGE = "";

// Checking form registration
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Getting input from the user
    $phone = $_POST["phone"];
    $password = $_POST["password"];
    $Cpassword = $_POST["Cpassword"];
    $regno = $_POST["ID"];
    $firstName = $_POST["FirstName"];
    $middleName = $_POST["MiddleName"];
    $lastName = $_POST["LastName"];
    $email = $_POST["Email"];
    $program = $_POST["courses"];
    $studyYear = $_POST["studyyear"];
    $gender = $_POST["gender"];

    // Validate student ID format using a regular expression
    if (!preg_match("/^T23-07-\d{5}$/", $regno)) {
        $student_id_error = "Registration number should be in the format T23-07-xxxxx where 'xxxxx' is a 5-digit number.";
    } else {
        // Checking validity of phone number
        if (strlen($phone) > 10) {
            $phoneError = "Invalid Phone Number!.";
        }

        // Checking password matching
        if ($password !== $Cpassword) {
            $passwordError = "Password do not match!.";
        }

        // Inserting user information into the database, other above.
        $sql = "INSERT INTO student (Student_ID, First_name, Middle_name, Last_name, Gender, Email, Pasword_, Year_of_study, Course_name, Student_phone)
            VALUES ('$regno', '$firstName', '$middleName', '$lastName','$gender' ,'$email','$password', '$studyYear', '$program',  '$phone')";

        if ($conn->query($sql) === TRUE) {
            $MESSAGE = " Registration successful!.";
        } else {
            echo "Error submitting data, try again!. " . $sql . "<br>" . $conn->error;
        }

        $conn->close();
    }
}

?>

<!DOCTYPE html>
<HTML>

<Head>
    <title>Register Student</title>
    <style>
        body {
            display: flex;
            background-color: lightblue;
            justify-content: center;
            align-items: center;
            min-height: 100vh;

        }

        .top-menu {
            text-align: center;
            width: 100%;

        }

        .footer-menu {

            width: 100%;
            text-align: center;
            position: fixed;
            /* Fixed position at the bottom */
            bottom: 0;
        }

        #regno,
        #name1,
        #name2,
        #name3,
        #Email,
        #pass1,
        #pass2,
        #courses,
        #studyyear,
        #phone1,
        #gender {
            width: 100%;
            height: 35px;
            font-size: 18px;
            border-color: lightseagreen;
            border-radius: 5px;
            margin-bottom: 10px;
        }

        #reset,
        #register {
            width: 50%;
            height: 25px;
            background-color: blue;
            color: white;
            border-radius: 5px;
            border-color: orange;
            margin-bottom: 10px;
        }

        
        #register:hover{
            background-color: rgb(14, 106, 129);
        }

        #reset:hover{
            background-color: rgb(14, 106, 129);
        }

        #h2,
        #h1,
        #p2 {
            display: flex;
            color: white;
        
        }

        #div1 {
            margin-top: 100px;
            background-color: rgb(108 170 221);
            border-radius: 20px;
            padding: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 1, 2.9);
            margin-bottom: 150px;
            width: 60%;
        }
        .btnBack{
            margin-top: 10px;
            
            height: 23px;
            text-align: center;
            background-color: blue;
            border-color: orange;
            border-radius: 5px;
        }
        .btnBack:hover {
            background-color: rgb(14, 106, 129);
        }
        .linked{
            text-decoration: none;
            color: white;
        }
    </style>
</Head>

<body>

    <div class="top-menu">
        <?php include('LTopmenu.php'); ?>
    </div>

    <div id="div1">
        <center>
            <h1 id="h1">VIRTUAL KNOWLEDGE HUB</h1>
            <form method="post" action="" enctype="multipart/form-data">
                <h2 id="h2">STUDENT REGISTRATION</h2>
                <!-- Display successfull message here -->
                <span style="color: purple ;"><?php echo $student_id_error; ?></span><br>
                <span style="color: purple ;"><?php echo $MESSAGE; ?></span><br>
        </center>
        Registration number:
        <input type="text" id="regno" name="ID" placeholder="Example: T23-07-xxxxx" required>
        First Name:<br><input type="text" id="name1" name="FirstName" required>
        Middle Name:<br><input type="text" id="name2" name="MiddleName" required>
        Last Name:<br><input type="text" id="name3" name="LastName" required>
        Email:<br><input type="email" id="Email" name="Email" required>
        <span style="color: red;"><?php echo $passwordError; ?></span><br>
        Password:<br><input type="password" id="pass1" name="password" required>
        Confirm Password:<br><input type="password" id="pass2" name="Cpassword" required>

        Program:<select name="courses" id="courses" required>
            <option value="" selected disabled>Choose Your Program</option>
            <option value="Bsc.HIS">Bsc.HIS</option>
            <option value="Bsc.IDIT">Bsc.IDIT</option>
            <option value="Bsc.MTA">Bsc.MTA</option>
            <option value="Bsc.TE">Bsc.TE</option>
            <option value="Bsc.CE">Bsc.CE</option>
            <option value="Bsc.SE">Bsc.SE</option>
            <option value="Bsc.CSDFE">Bsc.CSDFE</option>
            <option value="Bsc.CNISE">Bsc.CNISE</option>
            <option value="Bsc.CS">Bsc.CS</option>
            <option value="Bsc.DCBE">Bsc.DCBE</option>
            <option value="Bsc.BIS">Bsc.BIS</option>
            <option value="Bsc.IS">Bsc.IS</option>
            <option value="Dip.CSDF">Dip.CSDF</option>
            <option value="Dip.ET">Dip.ET</option>
            <option value="Dip.ICT">Dip.ICT</option>
        </select>

        Year of Study: <select name="studyyear" id="studyyear" required>
            <option selected disabled>Choose Study Year</option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
        </select>

        <span style="color: red;"><?php echo $phoneError; ?></span><br>
        Phone Number:<br><input type="number" id="phone1" name="phone">

        Gender: <select name="gender" id="gender" required>
            <option value="" selected disabled>Choose Your Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>
        <center>
            <input type="reset" id="reset">
            <input type="submit" id="register">
        </center>

        </form>
        <center>
        <button class="btnBack"><a class="linked" href="managestudents.php">Return Back</a></button>
        </center>
    </div>

    
    <div class="footer-menu">

        <?php include('Lfootermenu.php'); ?>
    </div>
            
</body>

</HTML>