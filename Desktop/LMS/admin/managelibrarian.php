<?php
require('databaseconn.php');

$query = "select * from librarian";
$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html>

<head>

    <script>
        function confirmDelete(ID) {
            if (confirm("Are you sure you want to delete Librarian?")) {
                window.location.href = "deletelibrarian.php?deletelibrarian="+ID;
            }
        }
    </script>

    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>A Librarian</title>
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
            flex-direction: row;
            /* Change to row layout */
            justify-content: flex-start;
            /* Align items to the left */
            align-items: flex-start;
            /* Align items to the top */
            width: 100%;
            padding: 10px;
            margin-top: 45px;
            margin-bottom: 100px;
            /* Add margin for spacing */
        }

        /* Add a class to the outer div to set its width */
        .table-container {
            flex-grow: 1;
            /* The table container will grow to occupy remaining space */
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
            padding: 20px;

        }

        .table_row {
            background-color: NONE;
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

        .edit {
            padding: 7px;
            background-color: rgb(14, 116, 14);
            text-decoration: none;
            border-radius: 5px;
            color: white;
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
            <a href="index.php" class="partition">My Profile</a>
            <a href="managestudents.php" class="partition">Manage student</a>
            <a href="managelibrarian.php" class="partition">Manage Librarian</a>
        </div>

        <div class="lprofile">

            <table class="table" id="tables">
                <table class="table1">
                    <tr>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Librarian ID</th>
                        <th>Password</th>
                        <th>Email</th>
                        <th>Phone Number</th>
                        <th>Edit</th>
                        <th>Delete</th>
                    </tr>
                    <tr>
                        <?php
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>

                            <td><?php echo $row['First_name'] ?></td>
                            <td><?php echo $row['Last_name'] ?></td>
                            <td><?php echo $row['L_ID'] ?></td>
                            <td><?php echo $row['Password_'] ?></td>
                            <td><?php echo $row['email'] ?></td>
                            <td><?php echo $row['phone'] ?></td>
                            <td><a href="" class="edit">Edit</a></td>
                            <td>
                                <a href="javascript:void(0);" class="delete" onclick="confirmDelete(<?php echo $row['phone'] ?>);">Delete</a>
                            </td>

                    </tr>
                <?php
                        }
                ?>

                </table>
                <button class="btnstudentadd"><a href="RegLibrarian.php" class="studentadd">Add Librarian</a></button>
        </div>

        <!-- Add more content here -->

        <div class="footer-menu">
            <?php include('Lfootermenu.php'); ?>
        </div>

</body>

</html>