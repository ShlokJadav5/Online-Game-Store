<?php
session_start();
include 'dbconnect.php';

// Load PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    // Check if user exists and verify password
    $query = "SELECT * FROM `user_details` WHERE email = '$email'";
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);

    if ($user && $password == $user['password']) { // Insecure direct comparison
      $otp = rand(100000, 999999); // Generate 6-digit OTP
  
      // Store OTP in database
      $update_query = "UPDATE user_details SET otp='$otp' WHERE email='$email'";
      mysqli_query($conn, $update_query);
  
      // Send OTP via Email
      $mail = new PHPMailer(true);
      try {
          $mail->isSMTP();
          $mail->Host = 'smtp.gmail.com';
          $mail->SMTPAuth = true;
          $mail->Username = 'shlokjadav1234@gmail.com'; // Your Gmail
          $mail->Password = 'ckdg ldex kkvn pgew'; // Your App Password
          $mail->SMTPSecure = 'tls';
          $mail->Port = 587;
          $mail->setFrom('shlokjadav1234@gmail.com', 'Epic Games');
          $mail->addAddress($email);
          $mail->Subject = 'Your OTP for Login';
          $mail->Body = "Your One-Time Password (OTP) is: $otp";
  
          if ($mail->send()) {
              $_SESSION['email'] = $email; // Store email in session
              header("location: otp_verification.php"); // Redirect to OTP page
              exit();
          } else {
              echo "<script>alert('Failed to send OTP. Try again!');</script>";
          }
      } catch (Exception $e) {
          echo "<script>alert('Mail Error: {$mail->ErrorInfo}');</script>";
      }
  } else {
      echo "<script>alert('Invalid email or password!');</script>";
  }
}
?>


<!DOCTYPE html>
<html lang="en" dir="ltr" ng-app="loginApp">
  <head>
    <meta charset="utf-8">
    <title>Login Page</title>
    <link rel="stylesheet" href="css/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css?family=Hind&display=swap" rel="stylesheet">
    <!-- Include AngularJS -->
    <script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.8.2/angular.min.js"></script>
  </head>
  <body ng-controller="loginController">
    <div class="login-form">
      <div class="logo"><img src="images/logo.png" alt=""></div><br><br>

      <h6>Log In</h6>

      <form action="login.php" method="post">
        <div class="textbox">
          <input type="email" placeholder="Email" name="email" ng-model="username">
        </div>

        <div class="textbox">
          <input type="password" placeholder="Password" name="password" ng-model="password">
        </div>

        <div class="options">
          <label class="remember-me">
            <span class="checkbox">
              <input type="checkbox" ng-model="termsAccepted">
              <span class="checked"></span>
            </span>
            Accept Terms and Conditions
          </label>
        </div>

        <!-- Add ng-class to conditionally apply 'active' class -->
        <input type="submit" value="Log In Now" class="login-btn" 
               ng-disabled="!username || !password || !termsAccepted" 
               ng-class="{'active': username && password && termsAccepted}">
               
        <div class="privacy-link">
          <a href="terms&amp;con.php">Privacy Policy</a>
        </div>
      </form>

      <div class="dont-have-account">
        Don't have an Epic Games account?
        <a href="reg.php">Sign Up</a>
      </div>
    </div>

    <!-- AngularJS Script -->
    <script type="text/javascript">
      var app = angular.module('loginApp', []);
      app.controller('loginController', function($scope) {
        // Initialize scope variables
        $scope.username = '';
        $scope.password = '';
        $scope.termsAccepted = false;
      });
    </script>
  </body>

</html>
