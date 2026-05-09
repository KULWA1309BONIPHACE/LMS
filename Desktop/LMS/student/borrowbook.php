<?php
require('databaseconn.php');

$ISBN=$_GET['ISBN'];

$user_info = $_SESSION['user_info'];
$Student_ID = $user_info['Student_ID'];

$sql="insert into borrowrecord (Student_ID,ISBn,borroweddate) values ('$Student_ID','$ISBN', curtime())";

if($conn->query($sql) === TRUE)
{
echo "<script type='text/javascript'>alert('Request Sent to Librarian.')</script>";
header( "Refresh:0.01; url=booklist.php", true, 303);
}
else
{
	echo "<script type='text/javascript'>alert('Request Already Sent.')</script>";
    header( "Refresh:0.01; url=booklist.php", true, 303);

}

?>