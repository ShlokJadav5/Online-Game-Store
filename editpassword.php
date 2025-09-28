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

$sql = "SELECT password FROM user_details where aname='$aname'";
$result = $conn->query($sql);


if ($_SERVER["REQUEST_METHOD"] == "POST") {



    $op = $_POST["op"];
    $np = $_POST["np"];
    $cnp = $_POST["cnp"];

    $row = $result->fetch_assoc();

    if ($row["password"] == $op) {

        if ($np == $cnp) {

            $sql = "UPDATE `user_details` SET `password`='$np' WHERE aname='$aname' ";
            $result = mysqli_query($conn, $sql);

            echo "<script>alert('Password changed successfully')</script>";
            echo "<script>window.location.href='profile.php'</script>";
        } else {
            echo "<script>alert('Both password dont match')</script>";
        }
    } else {
        echo "<script>alert('Old password is incorrect')</script>";
    }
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

        <h6>Edit Password</h6>

        <form action="editpassword.php" method="post">

            <div class="textbox">
                <input type="text" placeholder="Old Password" name="op">
                <span class="check-message hidden">Required</span>
            </div>

            <div class="textbox">
                <input type="text" placeholder="New Password" name="np">
                <span class="check-message hidden">Required</span>
            </div>

            <div class="textbox">
                <input type="text" placeholder="Confirm New Password" name="cnp">
                <span class="check-message hidden">Required</span>
            </div>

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