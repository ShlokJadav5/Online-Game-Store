<?php
session_start();
if (!isset($_SESSION['loggedino']) || $_SESSION['loggedino'] == false) {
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



// Delete
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $sql = "DELETE FROM `games` WHERE `id`='$delete_id'";
    if ($conn->query($sql) != TRUE) {
        $message = "Error deleting record: " . $conn->error;
    } 
}


// Fetch all records
$sql = "SELECT * FROM `orders`";
$result = $conn->query($sql);

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Page</title>
    <link rel="stylesheet" href="Admin/css/home.css">
    <script src="js/script.js"></script>
</head>

<body>
    <div class="hed">
        <img class="img" src="images/logo.png">

        <h2 class="st">Admin Page</h2>
        <h4 class="st2"><a href="Admin/admin.php">Home</a></h4>
        <h4 class="st2"><a href="Admin/manageusers.php">Manage Users</a></h4>
        <h4 class="st2"><a href="/EpicGames2/managegames.php">Manage Games</a></h4>
        <h4 class="st2"><a href="addgames.php">Add game</a></h4>
    </div>

    <div class="navigation">
        <button class="hamburger" onclick="show()">
            <div id="bar1" class="bar"></div>
            <div id="bar2" class="bar"></div>
            <div id="bar3" class="bar"></div>
        </button>

        <nav>
            <ul>
                <!--<li><a href="reg.php">Register Employee</a></li>-->
                <li><a href="Admin/logout.php">Logout</a></li>
            </ul>
        </nav>
    </div>

    <div>
        <h1 style="color:white; text-align:center;">Manage Games</h1>

        <table>
            <thead>
                <tr>
                    <th>User Aname</th>
                    <th>Order Id</th>
                    <th>Image</th>
                    <th>Game Id</th>
                    <th>Name</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td ><?php echo $row['aname']; ?></td>
                            <td><?php echo $row['oid']; ?></td>
                            <td><img width="300" src="<?php echo $row['cover_img']; ?>"></td>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['name']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">No records found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>

</html>