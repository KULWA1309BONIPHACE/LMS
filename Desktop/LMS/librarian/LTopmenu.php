<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            display: flex;
            margin: 0;
            padding: 0;
        }

        /* Topbar style */
        .topbar {
            background-color: rgb(24, 135, 226);
            color: #fff;
            padding: 10px;
            text-align: right;
            position: fixed;
            width: 100%;
        }

        /* Style for the menu items */
        .topbar-menu {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .topbar-menu li {
            display: inline-block;
            margin-right: 10px;
            /* Adjust spacing between menu items */
        }

        ul {
            margin: 0px;
            padding: 0px;
            list-style: none;
        }

        ul li {
            float: right;
            width: 100px;
            height: 40px;
            opacity: .9;
            line-height: 40px;
            text-align: center;
            font-size: 20px;
            border: 1px solid rgb(24, 135, 226);
        }

        ul li a {
            text-decoration: none;
            color: black;
            display: block;
        }

        ul li a:hover {
            background-color: rgb(24, 135, 226);
        }

        ul li ul li {
            display: none;
        }

        ul li:hover ul li {
            display: block;
        }

        #picha {
            border-radius: 50%;
            height: 40px;
        }
    </style>
</head>

<body>
    <!-- Topbar menu -->
    <div class="topbar">
        <ul>
            <li><a><img id="picha" src="profilepicha.png"></a>
                <ul>
                    <li><a href="LprofileUpdate.php">Edit Profile</a></li>
                    <li><a href="logout.php">Log out</a></li>
                </ul>
            </li>
        </ul>

    </div>

    <!--  
ob_start(); // Start output buffering
// Rest of your code

// At the end of your script
ob_end_flush(); // Flush and send the output -->
</body>

</html>
