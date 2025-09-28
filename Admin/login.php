<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title></title>
    <link rel="stylesheet" href="css/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css?family=Hind&display=swap" rel="stylesheet">
    <script src="js/jquery-3.5.1.js"></script>
  </head>
  <body>
    <div class="login-form">
      <div class="logo"><img src="images/logo.png" alt=""></div><br><br>

      <h6>Log In</h6>

      <form action="login.php" method="post">
        <div class="textbox">
          <input type="text" placeholder="Name" name="name">
        </div>

        <div class="textbox">
          <input type="password" placeholder="Password" name="password">
        </div>

       

        <input type="submit" value="Log In Now" class="login-btn" disabled >
        <div class="privacy-link">
          <a href="/EPICGAMES/terms&con.php">Privacy Policy</a>
        </div>
      </form>

      
    </div>

    <script type="text/javascript">
      $(".textbox input").keyup(function(){
        var inputs = $(".textbox input");
        if(inputs[0].value != "" && inputs[1].value){
          $(".login-btn").attr("disabled",false);
          $(".login-btn").addClass("active");
        }else{
          $(".login-btn").attr("disabled",true);
          $(".login-btn").removeClass("active");
        }
      });
    </script>
  </body>

  <?php


if($_SERVER["REQUEST_METHOD"] == "POST"){

  include 'dbconnect.php';

  $name=$_POST["name"];
  $password=$_POST["password"];

  $sql="Select * from `admin` where name ='$name' and password='$password'";
  $result=mysqli_query($conn, $sql);
  $num=mysqli_num_rows($result);

 /* $sql="Select * from `employee_details` where aname ='$email' and password='$password'";
  $result1=mysqli_query($conn, $sql);
  $num1=mysqli_num_rows($result1);*/

  if($num == 1)
  {
    session_start();
    $_SESSION['loggedino'] = true;
    $_SESSION['name'] = $name;
    header("location: admin.php");
    
  }
 /* elseif($num1 == 1)
  {
    session_start();
    $_SESSION['loggedino'] = true;
    $_SESSION['aname'] = $email;
    header("location: employee.php");
  }*/
  else
  {
    echo"<script>alert('Invalid Details');</script>";
  }
}
   ?>
</html>