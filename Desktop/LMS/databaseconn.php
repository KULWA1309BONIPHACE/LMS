<?php
session_start();
$servername = "localhost";
$username = "root";
$pass = "";
$db_name = "LMS";

// Connection between the database and our code
$conn = new mysqli($servername, $username, $pass, $db_name);

// Checking if the connection is successful or not
if ($conn->connect_error) {
    echo "Connected unsuccessfully";
    die("Connection failed, please try again!!" . $conn->connect_error);
}
?>