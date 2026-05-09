<?php
require('databaseconn.php');

$query = "select * from book";
$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>L Booklist</title>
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
            margin-bottom: 100px;
            padding: 10px;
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
                    <th>Book Name</th>
                    <th>Publisher</th>
                    <th>Author</th>
                    <th>ISBN</th>
                    <th>Edition</th>
                    <th>Shelf Number</th>
                    <th>Category</th>
                    <th>Quantity</th>
                    <th>Details</th>
                    <th>Delete</th>

                </tr>
                <tr>
                    <?php
                    while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                        <td><?php echo $row['Title'] ?></td>
                        <td><?php echo $row['Publisher'] ?></td>
                        <td><?php echo $row['Author'] ?></td>
                        <td><?php echo $row['ISBN'] ?></td>
                        <td><?php echo $row['Edition_'] ?></td>
                        <td><?php echo $row['Shelf_no'] ?></td>
                        <td><?php echo $row['Category_name'] ?></td>
                        <td><?php echo $row['Quantity'] ?></td>
                        <td>
                            <a href="Bookdetails.php?ISBN=<?php echo $row['ISBN'] ?>" class="edit">Details</a>
                        </td>
                        
                        <td>
                            <a href="javascript:void(0);" class="delete" onclick="confirmDelete('<?php echo $row['ISBN']; ?>');">Delete</a>
                        </td>

                        <script>
                            function confirmDelete(authorName) {
                                if (confirm("Are you sure you want to delete the book by " + authorName + "?")) {
                                    // If the user confirms, you can redirect or perform the delete action here
                                    window.location.href = "deletebook.php?ISBN=" + authorName;
                                }
                            }
                        </script>

                </tr>
            <?php
                    }
            ?>

            </table>
            <button class="btnstudentadd"><a href="addbook.php" class="studentadd">Add Book</a></button>
        </div>

        <!-- Add more content here -->

        <div class="footer-menu">
            <?php include('Lfootermenu.php'); ?>
        </div>
</body>

</html>