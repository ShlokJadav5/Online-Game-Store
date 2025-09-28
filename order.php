<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] == false) {
    header("location: login.php");
    exit;
}
?>

<?php
include 'dbconnect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $cover_img = $_GET['cover_img'];
    $name = $_GET['name'];
    $id = $_GET['id'];
    $aname = $_SESSION['aname'];

    $sql = "INSERT INTO `order`( `aname`, `id`, `cover_img`, `name`) VALUES ('$aname','$id','$cover_img','$name')";
    $result = mysqli_query($conn, $sql);
    header("location: home.php");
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
        <?php
        $cover_img = $_GET['cover_img'];
        $name = $_GET['name'];
        $price = $_GET['price'];

        ?>
        <div class="logo"><img src="images/logo.png" alt=""></div><br><br>

        <h4 style="color: white; text-align:center;">Order Details</h4>

        <form  method="post">

            <div>
                <img width="300" style="margin-top:20px; margin-left:25px;"src="<?php echo $cover_img ?>" alt="">
                <h6 style="margin-top:20px; text-align:center;"><?php echo $name ?></h6>
                <h6 style="margin-top:20px; text-align:center;">Price: $<?php echo $price ?></h6>
            </div>


            <input type="submit" value="Purchase" class="login-btn" style="background: #037bee; color: #fff;">
        </form>
    </div>
</body>


</html>