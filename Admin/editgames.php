<?php
session_start();
if (!isset($_SESSION['loggedino']) || $_SESSION['loggedino'] == false) {
    header("location: login.php");
    exit;
}
?>


<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    include 'dbconnect.php';

    //$cover_img = $_POST['cover_img'];
    $name = $_POST['name'];
    $dis = $_POST['dis'];
    $price = $_POST['price'];

  /*  $gi1 = $_POST['gi1'];
    $gi2 = $_POST['gi2'];
    $gi3 = $_POST['gi3'];
    $gi4 = $_POST['gi4'];*/
    $id= $_GET['id'];



    $sql = "UPDATE `games` SET `name`='$name',`dis`='$dis',`price`='$price' WHERE  id='$id'";
    $result = mysqli_query($conn, $sql);
    header("location: /EpicGames7/managegames.php");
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

        <h6>Edit Game Details</h6>

        <?php

        $cover_img = $_GET['cover_img'];
        
        $name = $_GET['name'];
        $dis = $_GET['dis'];
        $price = $_GET['price'];
        $gi1 = $_GET['gi1'];
        $gi2 = $_GET['gi2'];
        $gi3 = $_GET['gi3'];
        $gi4 = $_GET['gi4'];
        ?>


        <form method="post">

<!--
            <div class="textbox">
                <input type="file" name="cover_img" >
                
                <span class="check-message hidden">Required</span>
            </div>
-->
            <div class="textbox">
                <input type="text" placeholder="Game name" name="name" value="<?php echo $name ?>">
                <span class="check-message hidden">Required</span>
            </div>

            <div class="textbox">
                <input type="text" placeholder="Discription" name="dis" value="<?php echo $dis ?>">
                <span class="check-message hidden">Required</span>
            </div>

            <div class="textbox">
                <input type="number" placeholder="Price" name="price" value="<?php echo $price ?>">
                <span class="check-message hidden">Required</span>
            </div>
<!--
            <div class="textbox">
                <input type="file" name="gi1" value="<?php echo $gi1 ?>">
                <span class="check-message hidden">Required</span>
            </div>

            <div class="textbox">
                <input type="file" name="gi2" value="<?php echo $gi2 ?>">
                <span class="check-message hidden">Required</span>
            </div>

            <div class="textbox">
                <input type="file" name="gi3" value="<?php echo $gi3 ?>">
                <span class="check-message hidden">Required</span>
            </div>

            <div class="textbox">
                <input type="file" name="gi4" value="<?php echo $gi4 ?>">
                <span class="check-message hidden">Required</span>
            </div>
-->
            <input type="submit" value="Update Details" class="login-btn" style="background: #037bee; color: #fff;">

        </form>

    </div>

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