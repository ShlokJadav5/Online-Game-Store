<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  include 'dbconnect.php';

  $country = $_POST["country"];
  $email = $_POST["mail"];
  $fname = $_POST["fname"];
  $lname = $_POST["lname"];
  $aname = $_POST["aname"];
  $dob = $_POST["date"];
  $pass = $_POST["pass"];
  $gender = $_POST["gender"];

  $exitsql = "SELECT * FROM `user_details` WHERE email ='$email'";
  $exitsqla = "SELECT * FROM `user_details` WHERE aname ='$aname'";
  $result = mysqli_query($conn, $exitsql);
  $numExistRows = mysqli_num_rows($result);

  $result1 = mysqli_query($conn, $exitsqla);
  $numExistRows1 = mysqli_num_rows($result1);

  if ($numExistRows > 0 || $numExistRows1 > 0) {
    echo "<script>alert('App name or email already exists');</script>";
  } else {
    $sql = "INSERT INTO `user_details`(`country`, `email`, `fname`, `lname`, `aname`, `dob`, `password`,`gender`) 
                VALUES ('$country', '$email', '$fname', '$lname', '$aname', '$dob', '$pass','$gender')";
    $result = mysqli_query($conn, $sql);
    header("location: login.php");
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
  <style>
        .gender-container {
        display: flex;
        align-items: center;
        gap: 20px; /* Space between buttons */
        margin: 10px 0;
    }

    .gender-container label {
        font-size: 16px;
        color: #fff;
        font-weight: bold;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px; /* Space between radio and label */
    }

    .gender-container input {
        display: none;
    }

    .gender-container .custom-radio {
        width: 18px;
        height: 18px;
        border-radius: 50%;
        border: 2px solid #fff;
        display: inline-block;
        position: relative;
        transition: 0.3s ease;
    }

    .gender-container input:checked + label .custom-radio {
        background-color: white;
        border-color: black;
    }

    .gender-container label:hover .custom-radio {
        background-color: #666;
    }
  </style>
</head>

<body>
  <div class="login-form">
    <div class="logo"><img src="images/logo.png" alt=""></div><br><br>

    <h6>Sign In</h6>

    <form action="reg.php" method="post">

      <select class="textbox" name="country">
        <option value="">Select Country</option>
        <option value="India">India</option>
        <option value="Nepal">Nepal</option>
        <option value="Korea">Korea</option>
        <option value="Canada">Canada</option>
        <option value="China">China</option>
      </select>

      <div class="textbox">
        <label style="color: white;">Gender:</label>
        <div class="gender-container">
        <input type="radio" id="male" name="gender" value="Male" required checked>
          <label for="male">
            <span class="custom-radio"></span> Male
          </label>

          <input type="radio" id="female" name="gender" value="Female" required>
          <label for="female">
            <span class="custom-radio"></span> Female
          </label>
        </div>
      </div>

      <div class="textbox">
        <input type="email" placeholder="Email" name="mail">
        <span class="check-message hidden">Required</span>
      </div>

      <div class="textbox">
        <input type="text" placeholder="First name" name="fname">
        <span class="check-message hidden">Required</span>
      </div>

      <div class="textbox">
        <input type="text" placeholder="Last name" name="lname">
        <span class="check-message hidden">Required</span>
      </div>

      <div class="textbox">
        <input type="text" placeholder="Application name" name="aname">
        <span class="check-message hidden">Required</span>
      </div>

      <div class="textbox">
        <input type="text" placeholder="Date of birth" onfocus="(this.type='date')" name="date">
      </div>

      <div class="textbox">
        <input type="password" placeholder="Password" name="pass">
        <span class="check-message hidden">Required</span>
      </div>

      <input type="submit" value="Sign Up" class="login-btn" disabled>
      <div class="privacy-link">
        <a href="terms&con.php">Privacy Policy</a>
      </div>
    </form>

    <div class="dont-have-account">
      Already have an account!
      <a href="login.php">Log In</a>
    </div>
  </div>

  <script>
    var app = angular.module('myApp', []);
    app.controller('myController', function($scope) {
      $scope.isButtonEnabled = false;
    });
  </script>

  <script type="text/javascript">
    /* Required field validation */
    $(".textbox input").focusout(function() {
      if ($(this).val() == "") {
        $(this).siblings().removeClass("hidden");
        $(this).css("background", "#554343");
      } else {
        $(this).siblings().addClass("hidden");
        $(this).css("background", "#484848");
      }
    });

    /* Enable/Disable button */
    $(".textbox input").keyup(function() {
      var inputs = $(".textbox input");
      if (inputs[0].value != "" && inputs[5].value) {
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