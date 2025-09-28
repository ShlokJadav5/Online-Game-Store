<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] == false) {
    header("location: login.php");
    exit;
}
?>

<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "epic games";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$aname = $_SESSION['aname'];

// Fetch all records
$sql = "SELECT * FROM `orders` WHERE aname='$aname'";
$result = $conn->query($sql);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/home.css">
    <script src="js/script.js"></script>
</head>

<body>
    <div class="hed">
        <img class="img" src="images/logo.png">
        <h2 class="st">Store</h2>

    </div>
    <div class="navigation">
        <button class="hamburger" onclick="show()">
            <div id="bar1" class="bar"></div>
            <div id="bar2" class="bar"></div>
            <div id="bar3" class="bar"></div>
        </button>

        <nav>
            <ul>
                <li><a href="home.php">Home</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>

    </div>
    <h1 style="color:white; text-align:center;">Your Games</h1>
    <section class="products">


        <div class="all-products">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="product">
                        <img src="<?php echo $row['cover_img']; ?>">
                        <div class="product-info">
                            <h4 class="product-title"><?php echo $row['name']; ?></h4>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
    </section>

</body>

</html>