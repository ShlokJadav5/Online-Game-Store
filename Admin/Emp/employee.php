<?php
session_start();
if (!isset($_SESSION['loggedino']) || $_SESSION['loggedino'] == false) {
    header("location: login.php");
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Page</title>
    <link rel="stylesheet" href="home2.css">
    <script src="script.js"></script>
</head>

<body>

    <div class="hed">
        <img class="img" src="images/logo.png">

        <h2 class="st">Employee Page</h2>
        <h4 class="st2"><a href="#">User Details</a></h4>
        <h4 class="st2"><a href="#">Order Details</a></h4>
    </div>
    <div class="navigation">
        <button class="hamburger" onclick="show()">
            <div id="bar1" class="bar"></div>
            <div id="bar2" class="bar"></div>
            <div id="bar3" class="bar"></div>
        </button>

        <nav>
            <ul>
                <li><a href="#">Name</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
</body>

</html>