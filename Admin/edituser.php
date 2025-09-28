<?php
session_start();
if (!isset($_SESSION['loggedino']) || $_SESSION['loggedino'] == false) {
    header("location: login.php");
    exit;
}
?>


<?php

if($_SERVER["REQUEST_METHOD"] == "POST"){

  include 'dbconnect.php';

  $country = $_POST["country"];
  $email = $_POST["mail"];
  $fname = $_POST["fname"];
  $lname = $_POST["lname"];
  $dob = $_POST["date"];
  $an= $_GET['an'];
  
  

    $sql="UPDATE `user_details` SET `country`='$country',`email`='$email',`fname`='$fname',`lname`='$lname',`dob`='$dob' WHERE aname='$an'";
    $result = mysqli_query($conn, $sql);
    header("location: manageusers.php");
  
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

      <?php 
        
         $con = $_GET['con'];
         $e = $_GET['e'];
         $fn = $_GET['fn'];
         $ln = $_GET['ln'];
         $dob = $_GET['dob'];
     ?> 


      <form method="post">

      <select  class="textbox" name="country"  >
                <option ><?php echo $con?></option>
                <option value="India">India</option>
                <option value="Nepal">Nepal</option>
                <option value="Korea">Korea</option>
                <option value="Canada">Canada</option>
                <option value="China">China</option>
            </select>

        <div class="textbox">
          <input type="email" placeholder="Email" name="mail" value="<?php echo $e?>">
          <span class="check-message hidden">Required</span>
        </div>

        <div class="textbox">
          <input type="text"  placeholder="First name" name="fname" value="<?php echo $fn?>">
          <span class="check-message hidden">Required</span>
        </div>

        <div class="textbox">
          <input type="text"  placeholder="Last name" name="lname" value="<?php echo $ln?>">
          <span class="check-message hidden">Required</span>
        </div>

        <div class="textbox">
          <input type="text" placeholder="Date of birth" onfocus="(this.type='date')" name="date" value="<?php echo $dob?>">
          <span class="check-message hidden">Required</span>
        </div>


    
        <input type="submit" value="Update Details" class="login-btn" style="background: #037bee; color: #fff;">
       
      </form>

    </div>

    <script type="text/javascript">
      /*Required field*/
      $(".textbox input").focusout(function(){
        if($(this).val() == ""){
          $(this).siblings().removeClass("hidden");
          $(this).css("background","#554343");
        }else{
          $(this).siblings().addClass("hidden");
          $(this).css("background","#484848");
        }
      });

      /*Button
      $(".textbox input").keyup(function(){
        var inputs = $(".textbox input");
        if(inputs[0].value != "" && inputs[1].value){
          $(".login-btn").attr("disabled",false);
          $(".login-btn").addClass("active");
        }else{
          $(".login-btn").attr("disabled",true);
          $(".login-btn").removeClass("active");
        }
      });*/
    </script>
  </body>
 
</html>