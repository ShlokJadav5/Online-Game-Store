<?php
session_start();
if (!isset($_SESSION['loggedino']) || $_SESSION['loggedino'] == false) {
    header("location: Admin/login.php");
    exit;
}
?>

<?php


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include('dbconnect.php');

    $name = $_POST['name'];
    $dis = $_POST['dis'];
    $price = $_POST['price'];

    // File upload handling
    $target_dir = "Gimages/"; // Ensure this directory exists and is writable
    $target_file = $target_dir . basename($_FILES["image"]["name"]);
    $uploadOk = 1;
    $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    //gi1
    $target_dir = "Gimages/"; // Ensure this directory exists and is writable
    $target_file1 = $target_dir . basename($_FILES["gi1"]["name"]);
    $fileType1 = strtolower(pathinfo($target_file1, PATHINFO_EXTENSION));

    //gi2
    $target_dir = "Gimages/"; // Ensure this directory exists and is writable
    $target_file2 = $target_dir . basename($_FILES["gi2"]["name"]);
    $fileType2 = strtolower(pathinfo($target_file2, PATHINFO_EXTENSION));

    //gi3
    $target_dir = "Gimages/"; // Ensure this directory exists and is writable
    $target_file3 = $target_dir . basename($_FILES["gi3"]["name"]);
    $fileType3 = strtolower(pathinfo($target_file3, PATHINFO_EXTENSION));

    //gi4
    $target_dir = "Gimages/"; // Ensure this directory exists and is writable
    $target_file4 = $target_dir . basename($_FILES["gi4"]["name"]);
    $fileType4 = strtolower(pathinfo($target_file4, PATHINFO_EXTENSION));



    // Check if file already exists
    if (file_exists($target_file)) {
        echo "<script>alert('Sorry, file already exists.');</script>";
        $uploadOk = 0;
    }

    // Check file size (5MB limit)
    if ($_FILES["image"]["size"] > 5000000) {
        echo "<script>alert('Sorry, your file is too large.');</script>";
        $uploadOk = 0;
    }

    // Allow certain file formats
    $allowedTypes = array("jpg", "png", "jpeg", "gif", "pdf");
    if (!in_array($fileType, $allowedTypes)) {
        echo "<script>alert('Sorry, only JPG, JPEG, PNG, GIF, & PDF files are allowed.');</script>";
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 due to error
    if ($uploadOk == 0) {
        echo "<script>alert('Sorry, your file was not uploaded.');</script>";
    } else {
        // If everything is OK, try to upload the file
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file) && move_uploaded_file($_FILES["gi1"]["tmp_name"], $target_file1) && move_uploaded_file($_FILES["gi2"]["tmp_name"], $target_file2) && move_uploaded_file($_FILES["gi3"]["tmp_name"], $target_file3) && move_uploaded_file($_FILES["gi4"]["tmp_name"], $target_file4)) {
            // Prepare SQL statement
            $stmt = $conn->prepare("INSERT INTO `games` (`cover_img`, `name`, `dis`, `price`,`gi1`,`gi2`,`gi3`,`gi4`) VALUES (?, ?, ?, ?,?,?,?,?)");
            $stmt->bind_param("sssdssss", $target_file, $name, $dis, $price,$target_file1,$target_file2,$target_file3,$target_file4); // assuming price is a double

            if ($stmt->execute()) {
                header("location: managegames.php");
                exit();
                $stmt->close();
            } else {
                echo "Error: " . $stmt->error;
            }
        } else {
            echo "<script>alert('Sorry, there was an error uploading your file.');</script>";
        }
    }

   
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Game</title>
    <link rel="stylesheet" href="Admin/css/style.css">
    <script src="js/jquery-3.5.1.js"></script>
    <script src="js/angular.min.js"></script>
</head>

<body>
    <div class="login-form">
        <div class="logo"><img src="images/logo.png" alt=""></div><br><br>

        <h6>Add Game Details </h6>

        <form method="post" enctype="multipart/form-data">

            <div class="textbox">
                <input type="file" name="image" required>
                <span class="check-message hidden">Required</span>
            </div>

            <div class="textbox">
                <input type="text" placeholder="Game name" name="name" required>
                <span class="check-message hidden">Required</span>
            </div>

            <div class="textbox">
                <input type="text" placeholder="Description" name="dis" required>
                <span class="check-message hidden">Required</span>
            </div>

            <div class="textbox">
                <input type="number" placeholder="Price" name="price" required>
                <span class="check-message hidden">Required</span>
            </div>

            <div class="textbox">
                <input type="file" name="gi1">
                <span class="check-message hidden">Required</span>
            </div>

            <div class="textbox">
                <input type="file" name="gi2" >
                <span class="check-message hidden">Required</span>
            </div>

            <div class="textbox">
                <input type="file" name="gi3" >
                <span class="check-message hidden">Required</span>
            </div>

            <div class="textbox">
                <input type="file" name="gi4" >
                <span class="check-message hidden">Required</span>
            </div>

            <input type="submit" value="Add Game" class="login-btn" disabled>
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

        /*Button*/
        $(".textbox input").keyup(function() {
            var inputs = $(".textbox input");
            if (inputs[0].value != "" && inputs[1].value != "" && inputs[2].value != "" && inputs[3].value != "") {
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
