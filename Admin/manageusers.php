<?php
session_start();
if (!isset($_SESSION['loggedino']) || $_SESSION['loggedino'] == false) {
    header("location: login.php");
    exit;
}
?>

<?php
include 'dbconnect.php';

// Delete
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $sql = "DELETE FROM `user_details` WHERE `aname`='$delete_id'";
    if ($conn->query($sql) != TRUE) {
        $message = "Error deleting record: " . $conn->error;
    }
}

$message = "";
$edit_mode = false;
$current_id = null;
$current_data = [];

// Edit
if (isset($_GET['edit'])) {
    $current_id = $_GET['edit'];
    $sql = "SELECT * FROM `user_details` WHERE `aname`='$current_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $current_data = $result->fetch_assoc();
        $edit_mode = true; // Set edit mode to true
    }
}

// Fetch all records
$sql = "SELECT * FROM user_details";
$result = $conn->query($sql);

// Fetch male and female counts
$sql1 = "SELECT LOWER(gender) as gender, COUNT(*) as count FROM user_details GROUP BY LOWER(gender)";
$result1 = $conn->query($sql1);

$male = 0;
$female = 0;

while ($row = $result1->fetch_assoc()) {
    $gender = strtolower($row['gender']); // Normalize to lowercase
    if ($gender === 'male') {
        $male = $row['count'];
    } elseif ($gender === 'female') {
        $female = $row['count'];
    }
}

// Calculate Age Groups
$age_groups = [
    '0-18' => 0,
    '19-30' => 0,
    '31-45' => 0,
    '46-60' => 0,
    '60+' => 0
];


$sql2 = "SELECT dob FROM user_details";
$result2 = $conn->query($sql2);

$current_year = date("Y");

while ($row = $result2->fetch_assoc()) {
    $birth_year = date("Y", strtotime($row['dob']));
    $age = $current_year - $birth_year;

    if ($age <= 18) {
        $age_groups['0-18']++;
    } elseif ($age <= 30) {
        $age_groups['19-30']++;
    } elseif ($age <= 45) {
        $age_groups['31-45']++;
    } elseif ($age <= 60) {
        $age_groups['46-60']++;
    } else {
        $age_groups['60+']++;
    }
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Page</title>
    <link rel="stylesheet" href="css/home.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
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
        <h4 class="st2"><a href="admin.php">Home</a></h4>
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

    <div class="chart-wrapper">
    <div class="pie">
        <canvas id="ageChart"></canvas>
    </div>
    <script>
        var ctx = document.getElementById('ageChart').getContext('2d');
        var ageChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['0-18', '19-30', '31-45', '46-60', '60+'],
                datasets: [{
                    data: [
                        <?php echo $age_groups['0-18']; ?>,
                        <?php echo $age_groups['19-30']; ?>,
                        <?php echo $age_groups['31-45']; ?>,
                        <?php echo $age_groups['46-60']; ?>,
                        <?php echo $age_groups['60+']; ?>
                    ],
                    backgroundColor: ['#ff6384', '#36a2eb', '#ffce56', '#4bc0c0', '#9966ff']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    </script>

<div class="pie2">
        <canvas id="genderChart"></canvas>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var ctx = document.getElementById("genderChart").getContext("2d");

            var genderChart = new Chart(ctx, {
                type: "pie",
                data: {
                    labels: ["Male", "Female"],
                    datasets: [{
                        data: [<?php echo $male; ?>, <?php echo $female; ?>],
                        backgroundColor: ["#3498db", "#e74c3c"], // Improved colors
                        borderColor: "#fff",
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false, // Allow better resizing
                    plugins: {
                        legend: {
                            display: true,
                            position: "top",
                            labels: {
                                color: "#fff", // White text for dark backgrounds
                                font: {
                                    size: 14
                                }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(tooltipItem) {
                                    let value = tooltipItem.raw;
                                    let total = <?php echo $male + $female; ?>;
                                    let percentage = ((value / total) * 100).toFixed(2) + "%";
                                    return `${tooltipItem.label}: ${value} (${percentage})`;
                                }
                            }
                        }
                    }
                }
            });

            console.log("Male Count:", <?php echo $male; ?>);
            console.log("Female Count:", <?php echo $female; ?>);
        });
    </script>
    </div>

    <div>
        <h1 style="color:white; text-align:center;">Manage Users</h1>

        <table>
            <thead>
                <tr>
                    <th>Country</th>
                    <th>Email</th>
                    <th>Fname</th>
                    <th>Lname</th>
                    <th>Aname</th>
                    <th>DOB</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['country']; ?></td>
                            <td><?php echo $row['email']; ?></td>
                            <td><?php echo $row['fname']; ?></td>
                            <td><?php echo $row['lname']; ?></td>
                            <td><?php echo $row['aname']; ?></td>
                            <td><?php echo $row['dob']; ?></td>
                            <td>
                                <a href="edituser.php?con=<?php echo $row["country"] ?>&e=<?php echo $row["email"] ?>&fn=<?php echo $row["fname"] ?>&ln=<?php echo $row["lname"] ?>&an=<?php echo $row["aname"] ?>&dob=<?php echo $row["dob"] ?>" class="update-button">Edit</a>
                                <a href="?delete_id=<?php echo $row['aname']; ?>" class="delete-button">Delete</a>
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