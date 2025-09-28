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


$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/ud2.css">
    <link rel="stylesheet" href="bootstrap-4.0.0-dist/css/bootstrap.min.css">
    <title>Document</title>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col md 4 mt-1">
                <div class="card text-center sidebar">
                    <div class="card-body">
                        <img src="images/logo.png" class="rounded-circle" width="150">
                        <div class="mt-3">
                        </div>
                    </div>
                </div>
            </div>

            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
            <div class="col-md-8 mt-1">
                <div class="card md-3 content">
                    <h1 class="m-3 pt-3">about</h1>
                    <div class="card-body">

                        <div class="row">
                            <div class="col-m-3">
                                <h5>Application Name</h5>
                            </div>
                            <div class="col-md-9 text-secondary">
                            <?php echo $row["aname"] ?>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-m-3">
                                <h5>Full Name</h5>
                            </div>
                            <div class="col-md-9 text-secondary">
                            <?php echo $row["fname"] ?> <?php echo $row["lname"] ?>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="cal-md-3">
                                <h5>Email</h5>
                            </div>
                            <div class="col-md-9 text-secondary">
                            <?php echo $row["email"] ?>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-3">
                                <h5>Date Of Birth</h5>
                            </div>
                            <div class="col-md-9 text-secondary">
                            <?php echo $row["dob"] ?>
                            </div>
                        </div>
                        <hr>
                       <div class="row">
                            <div class="col-m-3">
                                <h5>Country</h5>
                            </div>
                            <div class="col-md-9 text-secondary">
                            <?php echo $row["country"] ?>
                            </div>
                        </div>
                    </div>
                </div>

                <?php endwhile; ?>
	<?php endif; ?>
                <div class="card mb-3 content">

                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <button><a href="editprofile.php">Edit Profile</a></button>
                            </div>
                            <div class="col-md-9 text-secondary">
                                <button><a href="editpassword.php">Change Password</a></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</body>

</html>