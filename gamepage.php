<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] == false) {
	header("location: login.php");
	exit;
}
?>

<?php
include 'dbconnect.php';



$name = $_GET['name'];
$aname = $_SESSION['aname'];
$id = $_GET['id'];

$sql = "SELECT * FROM `orders` where name = '$name' and aname ='$aname'";
$result = $conn->query($sql);
$num = mysqli_num_rows($result);
if ($num == 1) {
	$isdisabled = true;
} else {
	$isdisabled = false;
}

$sql = "SELECT * FROM `cart` where gid = '$id' and aname ='$aname'";
$result = $conn->query($sql);
$num = mysqli_num_rows($result);
if ($num == 1) {
	$isdisabled1 = true;
} else {
	$isdisabled1 = false;
}


$sql = "SELECT * FROM games where id = '$id'";
$result = $conn->query($sql);

if (isset($_POST['submit1'])) {
	$sql = "INSERT INTO `cart`(`gid`, `aname`) VALUES ('$id','$aname')";
	$result = $conn->query($sql);

	echo "<script>alert('Game Added to cart')</script>";
	echo "<script>window.location.href='cart.php'</script>";
}

$conn->close();

?>


<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
	<link rel="stylesheet" href="css/game.css">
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
				<li><a href="profile.php">Profile</a></li>
				<li><a href="pgames.php">Your Games</a></li>
				<li><a href="logout.php">Logout</a></li>
			</ul>
		</nav>

	</div>

	<?php

	$cover_img = $_GET['cover_img'];
	$id = $_GET['id'];
	$name = $_GET['name'];
	$dis = $_GET['dis'];
	$price = $_GET['price'];
	$gi1 = $_GET['gi1'];
	$gi2 = $_GET['gi2'];
	$gi3 = $_GET['gi3'];
	$gi4 = $_GET['gi4'];
	?>




	<script src="js/script.js"></script>
	<section class="container">
		<div class="slide-container">

			<div class="slides">
				<img src="<?php echo $cover_img ?>" class="active">
				<img src="<?php echo $gi1 ?>">
				<img src="<?php echo $gi2 ?>">
				<img src="<?php echo $gi3 ?>">
				<img src="<?php echo $gi4 ?>">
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

	<section class="details">
		<h2><u><?php echo $name ?></u></h2>
		<div class="ls" style="margin-top: 15px;">
			<p>
			<h3>About Game: <?php echo $dis ?></h3>
			</p>
		</div>
		<div class="ls">
			<p>
			<h3>Price: $<?php echo $price ?></h3>
			</p>
		</div>

		<?php if ($result->num_rows > 0): ?>
			<?php while ($row = $result->fetch_assoc()): ?>

				<?php if (!$isdisabled): ?>
					<?php if (!$isdisabled1): ?>
					<button class="btn" type="submit"><a href="order.php?cover_img=<?php echo $row["cover_img"] ?>&id=<?php echo $row["id"] ?>&name=<?php echo $row["name"] ?>&dis=<?php echo $row["dis"] ?>&price=<?php echo $row["price"] ?>&gi1=<?php echo $row["gi1"] ?>&gi2=<?php echo $row["gi2"] ?>&gi3=<?php echo $row["gi3"] ?>&gi4=<?php echo $row["gi4"] ?>">Purchase<a></button>
					
					<form method="post">
						
							<button class="btn" type="submit" name="submit1">Add to cart</button>
						<?php else: ?>
							<a>Already in cart</a>
						<?php endif; ?>
					</form>

				<?php else: ?>

					<a>Already Puchased</a>
				<?php endif; ?>
			<?php endwhile; ?>
		<?php else: ?>
			<tr>
				<td colspan="6">No records found</td>
			</tr>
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