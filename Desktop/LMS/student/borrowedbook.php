<?php
require('databaseconn.php');

// Retrieve user information from the session
$user_info = $_SESSION['user_info'];
$Student_ID = $user_info['Student_ID'];


$query = "select * from borrowrecord where Student_ID = '$Student_ID'";
$result = mysqli_query($conn, $query);


?>

<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>S Bokkkborrowed</title>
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

        .delete:hover {
            background-color: rgb(47, 74, 131);
        }

        .delete {
            padding: 7px;
            background-color: rgb(46, 104, 230);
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
            <a href="notifications.php" class="partition">Notifications</a>
            <a href="booklist.php" class="partition">Books list</a>
            <a href="borrowedbook.php" class="partition">Borrowed Books</a>
            <a href="recommendedbook.php" class="partition">Recommend Books</a>

        </div>

        <div class="lprofile">

            <table>
                <tr>
                    <th>Borrow ID</th>
                    <th>Student ID</th>
                    <th>Book ISBN</th>
                    <th>Date Borrowed</th>
                    <th>Time Borrowed</th>
                    <th>Return Date</th>
                    <th>Request</th>

                </tr>
                <tr>

                    <?php
                    while ($row = mysqli_fetch_assoc($result)) {
                        $ISBN = $row['ISBn'];
                    ?>
                        <td><?php echo $row['borrow_id'] ?></td>
                        <td><?php echo $row['Student_ID'] ?></td>
                        <td><?php echo $row['ISBn'] ?></td>
                        <td><?php echo $row['borroweddate'] ?></td>
                        <td><?php echo $row['borrowedtime'] ?></td>
                        <td><?php echo $row['returndate'] ?></td>
                        <td>
                            <?php
                            echo "<a href=\"returnbook.php?ISBN=" . $ISBN . "\" class=\"delete\">Return</a>";
                            ?>
                        </td>

                </tr>
            <?php
                    }
            ?>

            </table>

        </div>

        <!-- Add more content here -->

        <div class="footer-menu">
            <?php include('Lfootermenu.php'); ?>
        </div>
</body>

</html>