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



$sql = "SELECT * FROM games";
$result = $conn->query($sql);

$sql = "SELECT * FROM games where `id` =56";
$result1 = $conn->query($sql);

$sql = "SELECT * FROM games where `id` =55";
$result2 = $conn->query($sql);

$sql = "SELECT * FROM games where `id` =57";
$result3 = $conn->query($sql);

$sql = "SELECT * FROM games where `id` =58";
$result4 = $conn->query($sql);

$sql = "SELECT * FROM games where `id` =59";
$result5 = $conn->query($sql);



$conn->close();
?>


<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
	<link rel="stylesheet" href="css/home.css">
</head>

<body>
	<div class="hed">
		<img class="img" src="images/logo.png">
		<h2 class="st">Store</h2>
	</div>
	<a href="cart.php"><img class="img1" src="images/cart.png" ></a>

	<div class="navigation">
		<button class="hamburger" onclick="show()">
			<div id="bar1" class="bar"></div>
			<div id="bar2" class="bar"></div>
			<div id="bar3" class="bar"></div>
		</button>

		<nav>
			<ul>
			    <li><a href="profile.php">Profile</a></li>
				<li><a href="pgames.php">Your Games</a></li>
				<li><a href="logout.php">Logout</a></li>
			</ul>
		</nav>

	</div>
	<script src="js/script.js"></script>

	<section class="container">
		<div class="slide-container">


			<?php if ($result1->num_rows > 0): ?>
				<?php while ($row = $result1->fetch_assoc()): ?>
					<div class="slides">
						<a href="gamepage.php?cover_img=<?php echo $row["cover_img"] ?>&id=<?php echo $row["id"] ?>&name=<?php echo $row["name"] ?>&dis=<?php echo $row["dis"] ?>&price=<?php echo $row["price"] ?>&gi1=<?php echo $row["gi1"] ?>&gi2=<?php echo $row["gi2"] ?>&gi3=<?php echo $row["gi3"] ?>&gi4=<?php echo $row["gi4"] ?>">
							<img src="<?php echo $row['cover_img']; ?>" class="active"></a>
					<?php endwhile; ?>
				<?php endif; ?>
				<?php if ($result1->num_rows > 0): ?>
					<?php while ($row = $result2->fetch_assoc()): ?>
						<a href="gamepage.php?cover_img=<?php echo $row["cover_img"] ?>&id=<?php echo $row["id"] ?>&name=<?php echo $row["name"] ?>&dis=<?php echo $row["dis"] ?>&price=<?php echo $row["price"] ?>&gi1=<?php echo $row["gi1"] ?>&gi2=<?php echo $row["gi2"] ?>&gi3=<?php echo $row["gi3"] ?>&gi4=<?php echo $row["gi4"] ?>">
							<img src="<?php echo $row['cover_img']; ?>" ></a>
					<?php endwhile; ?>
				<?php endif; ?>
				<?php if ($result1->num_rows > 0): ?>
					<?php while ($row = $result3->fetch_assoc()): ?>
						<a href="gamepage.php?cover_img=<?php echo $row["cover_img"] ?>&id=<?php echo $row["id"] ?>&name=<?php echo $row["name"] ?>&dis=<?php echo $row["dis"] ?>&price=<?php echo $row["price"] ?>&gi1=<?php echo $row["gi1"] ?>&gi2=<?php echo $row["gi2"] ?>&gi3=<?php echo $row["gi3"] ?>&gi4=<?php echo $row["gi4"] ?>">
							<img src="<?php echo $row['cover_img']; ?>" ></a>
					<?php endwhile; ?>
				<?php endif; ?>
				<?php if ($result1->num_rows > 0): ?>
					<?php while ($row = $result4->fetch_assoc()): ?>
						<a href="gamepage.php?cover_img=<?php echo $row["cover_img"] ?>&id=<?php echo $row["id"] ?>&name=<?php echo $row["name"] ?>&dis=<?php echo $row["dis"] ?>&price=<?php echo $row["price"] ?>&gi1=<?php echo $row["gi1"] ?>&gi2=<?php echo $row["gi2"] ?>&gi3=<?php echo $row["gi3"] ?>&gi4=<?php echo $row["gi4"] ?>">
							<img src="<?php echo $row['cover_img']; ?>" ></a>
					<?php endwhile; ?>
				<?php endif; ?>
				<?php if ($result1->num_rows > 0): ?>
					<?php while ($row = $result5->fetch_assoc()): ?>
						<a href="gamepage.php?cover_img=<?php echo $row["cover_img"] ?>&id=<?php echo $row["id"] ?>&name=<?php echo $row["name"] ?>&dis=<?php echo $row["dis"] ?>&price=<?php echo $row["price"] ?>&gi1=<?php echo $row["gi1"] ?>&gi2=<?php echo $row["gi2"] ?>&gi3=<?php echo $row["gi3"] ?>&gi4=<?php echo $row["gi4"] ?>">
							<img src="<?php echo $row['cover_img']; ?>"></a>
					<?php endwhile; ?>
				<?php endif; ?>
					</div>


					<div class="buttons">
						<span class="next">&#10095;</span>
						<span class="prev">&#10094;</span>
					</div>

					<div class="dotsContainer">
						<div class="dot active" attr='0' onclick="switchImage(this)"></div>
						<div class="dot" attr='1' onclick="switchImage(this)"></div>
						<div class="dot" attr='2' onclick="switchImage(this)"></div>
						<div class="dot" attr='3' onclick="switchImage(this)"></div>
						<div class="dot" attr='4' onclick="switchImage(this)"></div>

					</div>

		</div>
		</div>
	</section>

	<section class="products" >
		

				<div class="all-products">
				<?php if ($result->num_rows > 0): ?>
					<?php while ($row = $result->fetch_assoc()): ?>
					<div class="product">
						<img src="<?php echo $row['cover_img']; ?>">
						<div class="product-info">
							<h4 class="product-title"><?php echo $row['name']; ?></h4>
							<p class="product-price">$<?php echo $row['price']; ?></p>
							<a href="gamepage.php?cover_img=<?php echo $row["cover_img"] ?>&id=<?php echo $row["id"] ?>&name=<?php echo $row["name"] ?>&dis=<?php echo $row["dis"] ?>&price=<?php echo $row["price"] ?>&gi1=<?php echo $row["gi1"] ?>&gi2=<?php echo $row["gi2"] ?>&gi3=<?php echo $row["gi3"] ?>&gi4=<?php echo $row["gi4"] ?>" class="product-btn">View Details</a>
						</div>
					</div>
				<?php endwhile; ?>
			<?php endif; ?>
	</section>

	<script type="text/javascript">
		// Access the Images
		let slideImages = document.querySelectorAll('.slides img');
		// Access the next and prev buttons
		let next = document.querySelector('.next');
		let prev = document.querySelector('.prev');
		// Access the indicators
		let dots = document.querySelectorAll('.dot');

		var counter = 0;

		// Code for next button
		next.addEventListener('click', slideNext);

		function slideNext() {
			slideImages[counter].style.animation = 'next1 0.5s ease-in forwards';
			if (counter >= slideImages.length - 1) {
				counter = 0;
			} else {
				counter++;
			}
			slideImages[counter].style.animation = 'next2 0.5s ease-in forwards';
			indicators();
		}

		// Code for prev button
		prev.addEventListener('click', slidePrev);

		function slidePrev() {
			slideImages[counter].style.animation = 'prev1 0.5s ease-in forwards';
			if (counter == 0) {
				counter = slideImages.length - 1;
			} else {
				counter--;
			}
			slideImages[counter].style.animation = 'prev2 0.5s ease-in forwards';
			indicators();
		}

		// Auto slideing
		function autoSliding() {
			deletInterval = setInterval(timer, 3000);

			function timer() {
				slideNext();
				indicators();
			}
		}
		autoSliding();

		// Stop auto sliding when mouse is over
		const container = document.querySelector('.slide-container');
		container.addEventListener('mouseover', function() {
			clearInterval(deletInterval);
		});

		// Resume sliding when mouse is out
		container.addEventListener('mouseout', autoSliding);

		// Add and remove active class from the indicators
		function indicators() {
			for (i = 0; i < dots.length; i++) {
				dots[i].className = dots[i].className.replace(' active', '');
			}
			dots[counter].className += ' active';
		}

		// Add click event to the indicator
		function switchImage(currentImage) {
			currentImage.classList.add('active');
			var imageId = currentImage.getAttribute('attr');
			if (imageId > counter) {
				slideImages[counter].style.animation = 'next1 0.5s ease-in forwards';
				counter = imageId;
				slideImages[counter].style.animation = 'next2 0.5s ease-in forwards';
			} else if (imageId == counter) {
				return;
			} else {
				slideImages[counter].style.animation = 'prev1 0.5s ease-in forwards';
				counter = imageId;
				slideImages[counter].style.animation = 'prev2 0.5s ease-in forwards';
			}
			indicators();
		}
	</script>
</body>

</html>