<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            display: flex;
            margin: 0;
            min-height: 100vh;
            flex-direction: column;
        }

        /* Footer style */
        .footer {
            background-color: rgb(24, 135, 226);
            color: #fff;
            padding: 4px;
            display: flex;
            justify-content: space-between;
            align-items: center;
           
        
        }

        /* Adjust this if needed to control the positioning of the footer */
        .footer-container {
            position: absolute;
            bottom: 0;
            width: 100%;
            
        }
        
        /* Style for the footer links */
        .footer ul {
            list-style: none;
            display: flex;
        }

        .footer a {
            text-decoration: none;
            color: #fff;
        }
        .copyright{
            margin-right: 400px;
            margin-right: 5px;
            
        }
    </style>
</head>

<body>
    <div class="footer-container">
        <div class="footer">
            <!-- Footer content goes here -->
            <p><a href="">Library Policies</a></p>
            <p class="copyright">&copy; 2023 Virtual Knowledge Hub. All rights reserved.</p>
        </div>
    </div>

</body>

</html>
