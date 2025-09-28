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
$sql = "SELECT * FROM games";
$result = $conn->query($sql);

$price_ranges = [
    'Free' => 0,
    '$1 - $10' => 0,
    '$11 - $30' => 0,
    '$31 - $60' => 0,
    '$61+' => 0
];

$sql_price = "SELECT price FROM games";
$result_price = $conn->query($sql_price);

while ($row = $result_price->fetch_assoc()) {
    $price = $row['price'];

    if ($price == 0) {
        $price_ranges['Free']++;
    } elseif ($price <= 10) {
        $price_ranges['$1 - $10']++;
    } elseif ($price <= 30) {
        $price_ranges['$11 - $30']++;
    } elseif ($price <= 60) {
        $price_ranges['$31 - $60']++;
    } else {
        $price_ranges['$61+']++;
    }
}

$game_types = [];
$type_counts = [];

$sql_type = "SELECT dis, COUNT(*) as count FROM games GROUP BY dis";
$result_type = $conn->query($sql_type);

while ($row = $result_type->fetch_assoc()) {
    $game_types[] = $row['dis']; // Store game types
    $type_counts[] = $row['count']; // Store their counts
}


$conn->close();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Page</title>
    <link rel="stylesheet" href="Admin/css/home.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="js/script.js"></script>
    <style>
      .chart-wrapper {
    display: flex;
    justify-content: space-around; /* Distributes the charts */
    align-items: center;
    flex-wrap: wrap; /* Ensures charts stack if space is limited */
    padding: 20px;
}

.pie, .pie2 {
    max-width: 300px; /* Ensures the charts do not take too much space */
    max-height: 300px;
    flex: 1; /* Ensures equal spacing */
}

canvas {
    max-width: 100%;
    height: auto;
}

    </style>
</head>

<body>
    <div class="hed">
        <img class="img" src="images/logo.png">

        <h2 class="st">Admin Page</h2>
        <h4 class="st2"><a href="Admin/admin.php">Home</a></h4>
        <h4 class="st2"><a href="Admin/manageusers.php">Manage Users</a></h4>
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
    <div class="chart-wrapper">

    <div class="pie">
        <canvas id="priceChart"></canvas>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var ctx = document.getElementById("priceChart").getContext("2d");

            var priceChart = new Chart(ctx, {
                type: "pie",
                data: {
                    labels: ["Free", "$1 - $10", "$11 - $30", "$31 - $60", "$61+"],
                    datasets: [{
                        data: [
                            <?php echo $price_ranges['Free']; ?>,
                            <?php echo $price_ranges['$1 - $10']; ?>,
                            <?php echo $price_ranges['$11 - $30']; ?>,
                            <?php echo $price_ranges['$31 - $60']; ?>,
                            <?php echo $price_ranges['$61+']; ?>
                        ],
                        backgroundColor: ["#4CAF50", "#2196F3", "#FFC107", "#FF5722", "#9C27B0"],
                        borderColor: "#fff",
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: "top"
                        }
                    }
                }
            });
        });
    </script>

<div class="pie2">
    <canvas id="typeChart"></canvas>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var ctx = document.getElementById("typeChart").getContext("2d");

        var typeChart = new Chart(ctx, {
            type: "pie",
            data: {
                labels: <?php echo json_encode($game_types); ?>,
                datasets: [{
                    data: <?php echo json_encode($type_counts); ?>,
                    backgroundColor: ["#e74c3c", "#3498db", "#2ecc71", "#f1c40f", "#9b59b6", "#34495e", "#1abc9c", "#d35400"],
                    borderColor: "#fff",
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: "top"
                    }
                }
            }
        });
    });
</script>
</div>


    <div>
        <h1 style="color:white; text-align:center;">Manage Games</h1>

        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Discription</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><img width="300" src="<?php echo $row['cover_img']; ?>" alt=""></td>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['name']; ?></td>
                            <td><?php echo $row['dis']; ?></td>
                            <td><?php echo $row['price']; ?></td>
                            <td>
                                <a href="Admin/editgames.php?cover_img=<?php echo $row["cover_img"] ?>&id=<?php echo $row["id"] ?>&name=<?php echo $row["name"] ?>&dis=<?php echo $row["dis"] ?>&price=<?php echo $row["price"] ?>&gi1=<?php echo $row["gi1"] ?>&gi2=<?php echo $row["gi2"] ?>&gi3=<?php echo $row["gi3"] ?>&gi4=<?php echo $row["gi4"] ?>" class="update-button">Edit</a>
                                <a href="?delete_id=<?php echo $row['id']; ?>" class="delete-button">Delete</a>
                            </td>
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