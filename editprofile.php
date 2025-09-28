<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] == false) {
    header("location: login.php");
    exit;
}
?>

<?php

include 'dbconnect.php';

$aname = $_SESSION['aname'];

$sql = "SELECT * FROM user_details where aname='$aname'";
$result = $conn->query($sql);


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["mail"];
    $fname = $_POST["fname"];
    $lname = $_POST["lname"];
    $dob = $_POST["date"];

  
        $sql = "UPDATE `user_details` SET `email`='$email',`fname`='$fname',`lname`='$lname',`dob`='$dob' WHERE aname='$aname' ";
        $result = mysqli_query($conn, $sql);
        header("location: profile.php");
    
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/jquery-3.5.1.js"></script>
    <script src="js/angular.min.js"></script>
</head>

<body>
    <div class="login-form">
        <div class="logo"><img src="images/logo.png" alt=""></div><br><br>

        <h6>Edit Details</h6>

        <form action="editprofile.php" method="post">

            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="textbox">
                        <input type="email" placeholder="Email" name="mail" value="<?php echo $row["email"] ?>">
                        <span class="check-message hidden">Required</span>
                    </div>

                    <div class="textbox">
                        <input type="text" placeholder="First name" name="fname" value="<?php echo $row["fname"] ?>">
                        <span class="check-message hidden">Required</span>
                    </div>

                    <div class="textbox">
                        <input type="text" placeholder="Last name" name="lname" value="<?php echo $row["lname"] ?>">
                        <span class="check-message hidden">Required</span>
                    </div>

                    <div class="textbox">
                        <input type="text" placeholder="Date of birth" onfocus="(this.type='date')" name="date" value="<?php echo $row["dob"] ?>">
                    </div>


                <?php endwhile; ?>
            <?php endif; ?>

            <input type="submit" value="Save Changes" class="login-btn" disabled>
        </form>

    </div>

    <script>
        var app = angular.module('myApp', []);

        app.controller('myController', function($scope) {
            $scope.isButtonEnabled = false;
        });
    </script>

    <script type="text/javascript">
        /*Required field*/
        $(".textbox input").focusout(function() {
            if ($(this).val() == "") {
                $(this).siblings().removeClass("hidden");
                $(this).css("background", "#554343");
            } else {
                $(this).siblings().addClass("hidden");
                $(this).css("background", "#484848");
            }
        });

        /*Button*/
        $(".textbox input").keyup(function() {
            var inputs = $(".textbox input");
            if (inputs[0].value != "" && inputs[1].value) {
                $(".login-btn").attr("disabled", false);
                $(".login-btn").addClass("active");
            } else {
                $(".login-btn").attr("disabled", true);
                $(".login-btn").removeClass("active");
            }
        });
    </script>
</body>


</html>