<?php
session_start();
include 'dbconnect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $otp = mysqli_real_escape_string($conn, $_POST["otp"]);
    $email = $_SESSION['email'];

    // Check OTP
    $query = "SELECT * FROM `user_details` WHERE email = '$email' AND otp = '$otp'";
    $result = mysqli_query($conn, $query);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $aname = $row['aname'];
    }
    

    if (mysqli_num_rows($result) > 0) {
        // OTP is correct
        $_SESSION["loggedin"] = true;
        $_SESSION["aname"]=$aname;
        // Clear OTP after successful login
        $update_query = "UPDATE `user_details` SET otp = NULL WHERE email = '$email'";
        mysqli_query($conn, $update_query);

        header("location: home.php"); // Redirect to dashboard
        exit();
    } else {
        echo "<script>alert('Invalid OTP!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en" ng-app="loginApp">
<head>
    <meta charset="utf-8">
    <title>OTP Login</title>
    <link rel="stylesheet" href="css/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css?family=Hind&display=swap" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.8.2/angular.min.js"></script>
</head>
<body ng-controller="loginController">
    <div class="login-form">
        <div class="logo"><img src="images/logo.png" alt=""></div><br><br>

        <h6>Enter OTP</h6>

        <form action="otp_verification.php" method="post">
            <div class="textbox">
                <input type="text" name="otp" placeholder="Enter OTP" ng-model="otp" required>
            </div>

            <input type="submit" value="Verify OTP" 
       class="login-btn" 
       ng-disabled="!otp" 
       ng-class="{'active': otp}">

        </form>
    </div>

    <script>
        var app = angular.module('loginApp', []);
        app.controller('loginController', function($scope) {
            $scope.otp = '';
        });
    </script>
</body>
</html>
