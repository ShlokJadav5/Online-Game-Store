<?php
session_start();
if (!isset($_SESSION['loggedino']) || $_SESSION['loggedino'] == false) {
    header("location: login.php");
    exit;
}
?>
<?php
include 'dbconnect.php';

$sql3 = "SELECT country, COUNT(*) as count FROM user_details GROUP BY country";
$result3 = $conn->query($sql3);

$countries = [];
$counts = [];

while ($row = $result3->fetch_assoc()) {
    $countries[] = $row['country'];  // Store country names
    $counts[] = $row['count'];  // Store user count for each country
}

$sql_sales = "SELECT DATE_FORMAT(`date of buying`, '%Y-%m') AS sale_month, COUNT(*) AS sales_count 
              FROM orders 
              GROUP BY sale_month 
              ORDER BY sale_month ASC";

$result_sales = $conn->query($sql_sales);

$sale_months = [];
$sale_counts = [];

while ($row = $result_sales->fetch_assoc()) {
    $sale_months[] = $row['sale_month'];  // Format: YYYY-MM
    $sale_counts[] = $row['sales_count']; // Number of sales in that month
}

$sql_users = "SELECT DATE_FORMAT(`date of joining`, '%Y-%m') AS join_month, COUNT(*) AS user_count 
              FROM user_details 
              GROUP BY join_month 
              ORDER BY join_month ASC";

$result_users = $conn->query($sql_users);

$join_months = [];
$user_counts = [];

while ($row = $result_users->fetch_assoc()) {
    $join_months[] = $row['join_month'];  // Format: YYYY-MM
    $user_counts[] = $row['user_count'];  // Number of users joined in that month
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Page</title>
    <link rel="stylesheet" href="css/home.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="js/script.js"></script>
    <style>
        .chart-row {
    display: flex;
    justify-content: space-around;
    align-items: center;
    flex-wrap: wrap; /* Allows wrapping if screen is small */
    gap: 20px;
    padding: 20px;
}
.chart-container {
    width: 30%; /* Adjust size for better visibility */
    min-width: 300px;
    background: #1e1e1e;
    padding: 15px;
    border-radius: 10px;
    box-shadow: 0px 4px 10px rgba(255, 255, 255, 0.2);
}
canvas {
    width: 100%;
    height: auto;
}

    </style>
</head>

<body>
    <div class="hed">
        <img class="img" src="images/logo.png">

        <h2 class="st">Admin Page</h2>

        <h4 class="st2"><a href="manageusers.php">Manage users</a></h4>
        <h4 class="st2"><a href="/EpicGames7/managegames.php">Manage Games</a></h4>
        <h4 class="st2"><a href="/EpicGames7/addgames.php">Add game</a></h4>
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
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </div>
    <h1 style="text-align: center; color: white; font-size: 50px;">Welcome,</h1>
    <h2 style="text-align: center; color: white; font-size: 30px;"><?php echo $_SESSION['name'] ?></h2>

    <div class="chart-row">
        <div class="chart-container"><canvas id="countryChart"></canvas></div>
        <div class="chart-container"><canvas id="monthlySalesChart"></canvas></div>
        <div class="chart-container"><canvas id="userJoinChart"></canvas></div>
    </div>

    <script>
        var ctx = document.getElementById('countryChart').getContext('2d');
        var countryChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($countries); ?>,
                datasets: [{
                    label: 'Number of Users',
                    data: <?php echo json_encode($counts); ?>,
                    backgroundColor: [
                        '#e74c3c', '#3498db', '#2ecc71', '#9b59b6', '#f1c40f',
                        '#34495e', '#e67e22', '#1abc9c', '#d35400', '#c0392b'
                    ],
                    borderColor: '#2c3e50',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var ctx = document.getElementById("monthlySalesChart").getContext("2d");

            var monthlySalesChart = new Chart(ctx, {
                type: "bar",
                data: {
                    labels: <?php echo json_encode($sale_months); ?>,
                    datasets: [{
                        label: "Sales per Month",
                        data: <?php echo json_encode($sale_counts); ?>,
                        backgroundColor: "#36a2eb",
                        borderColor: "#2c3e50",
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        x: {
                            title: {
                                display: true,
                                text: "Month",
                                color: "#fff"
                            }
                        },
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: "Number of Sales",
                                color: "#fff"
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: true,
                            labels: {
                                color: "#fff"
                            }
                        }
                    }
                }
            });
        });
    </script>


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var ctx = document.getElementById("userJoinChart").getContext("2d");

            var userJoinChart = new Chart(ctx, {
                type: "bar",
                data: {
                    labels: <?php echo json_encode($join_months); ?>,
                    datasets: [{
                        label: "Users Joined Per Month",
                        data: <?php echo json_encode($user_counts); ?>,
                        backgroundColor: "#ff6384",
                        borderColor: "#c0392b",
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        x: {
                            title: {
                                display: true,
                                text: "Month",
                                color: "#fff"
                            }
                        },
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: "Number of Users",
                                color: "#fff"
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: true,
                            labels: {
                                color: "#fff"
                            }
                        }
                    }
                }
            });
        });
    </script>


</body>

</html>