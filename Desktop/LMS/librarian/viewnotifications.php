<?php
require('databaseconn.php');

$query = "select * from notifications";
$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html>

<head>

<script>
        function confirmDelete(notificationID) {
            if (confirm("Are you sure you want to delete this notification?")) {
                window.location.href = "deletenotification.php?delete=" + notificationID;
            }
        }
    </script>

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
        .view1{
            background-color: lightblue;
            width: 100%;
            margin-left: 15px;
        }

        
        table,

        td {
            border: 1px solid white;
            border-collapse: collapse;
            background-color: lightblue;
        }

        th {
            border: 1px solid white;
            border-collapse: collapse;
            background-color: rgb(24, 135, 226);
            color: white;
        }

        th,
        td {
            padding: 12px;
        }

        .table_row {
            background-color: NONE;
        }

        .delete {
            padding: 7px;
            background-color: rgb(177, 31, 31);
            color: white;
            text-decoration: none;
            border-radius: 5px;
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
            
        <table>
                <tr>
                    <th>Notification ID</th>
                    <th>Librarian ID</th>
                    <th>Student ID</th>
                    <th>Fine</th>
                    <th>Message</th>
                    <th>Date Sent</th>
                    <th>Time</th>
                    <th>Delete</th>

                </tr>
                <tr>
                    <?php
                    while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                        <td><?php echo $row['not_ID'] ?></td>
                        <td><?php echo $row['L_ID'] ?></td>
                        <td><?php echo $row['Student_ID'] ?></td>
                        <td><?php echo $row['Fine'] ?></td>
                        <td><?php echo $row['Message'] ?></td>
                        <td><?php echo $row['date_'] ?></td>
                        <td><?php echo $row['time_'] ?></td>
                        <td>
                    <a href="javascript:void(0);" class="delete" onclick="confirmDelete(<?php echo $row['not_ID'] ?>);">Delete</a>
                </td>

                </tr>
            <?php
                    }
            ?>

            </table>

            <button class="btnstudentadd"><a href="notificationsL.php" class="studentadd">Return Back</a></button>

        </div>

        <!-- Add more content here -->

        <div class="footer-menu">
            <?php include('Lfootermenu.php'); ?>
        </div>
</body>

</html>