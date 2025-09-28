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



$sql = "SELECT * FROM cart where aname ='$aname'";
$result = $conn->query($sql);



if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    $sql = "DELETE FROM `cart` WHERE gid='$id' and aname='$aname'";
    header("location: cart.php");
    if ($conn->query($sql) != TRUE) {
        $message = "Error deleting record: " . $conn->error;
    }
}

?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Epic Games Style Shopping Cart</title>
    <link rel="stylesheet" href="css/shop.css">
</head>

<body>

    <div class="hed">
        <img class="img" src="images/logo.png">
    </div>


    </div>
    <div class="container">
        <div class="games">
            <h2>Games in cart</h2>
            <div id="products">
                <?php if ($result->num_rows <= 0): ?>
                    <h1 style="color:white; text-align:center;">No games are added in Cart</h1>

                <?php elseif ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()):

                        $gid = $row['gid'];

                        $sql1 = "SELECT * FROM games where id ='$gid'";
                        $result1 = $conn->query($sql1);

                    ?>
                        <?php while ($row = $result1->fetch_assoc()): ?>

                            <div class="product">
                                <?php $gid1 = $row['id']; ?>
                                <img src="<?php echo $row['cover_img']; ?>" alt="Game 1">
                                <div class="product-info">
                                    <h3><?php echo $row['name']; ?></h3>
                                    <span>$<?php echo $row['price']; ?></span>
                                </div>
                                <button style="margin-right:10px;" onclick="addToCart(<?php echo $row['id']; ?>,'<?php echo $row['name']; ?>',<?php echo $row['price']; ?>, '<?php echo $row['cover_img']; ?>', this)">Select to buy</button>

                                <button class="remove"><a href="?remove=<?php echo $row['id']; ?>" style="text-decoration: none;color:white;">Remove from Cart</a></button>
                            </div>
                        <?php endwhile; ?>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>

        <div id="cart" class="cart">
            <h2>Checkout</h2>
            <div id="cart-items">
                <p>Select Games for Checkout</p>
            </div>
            <div id="cart-total" class="cart-total">Total: $0</div>
            <button class="checkout-btn" onclick="checkout()">Checkout</button>
        </div>
    </div>

    <script>
        let cart = [];
let selectedButtons = {}; // Store button references

function addToCart(id, name, price, image, button) {
    if (!cart.some(item => item.id === id)) {
        cart.push({ id, name, price, image });

        // Disable button after selecting
        button.disabled = true;
        button.innerText = "Selected";

        // Store button reference
        selectedButtons[id] = button;
    }

    updateCart();
}

function checkout() {
    if (cart.length === 0) {
        alert('Your cart is empty!');
        return;
    }

    // Debugging: Log cart data before sending
    console.log("Sending Cart Data:", cart);

    fetch('checkout.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ cart: cart }) // Send as an array inside an object
    })
    .then(response => response.text()) // Get raw response
    .then(data => {
        console.log("Server Response:", data);
        try {
            let jsonData = JSON.parse(data);
            console.log("Parsed JSON:", jsonData);
            alert(jsonData.message);
            window.location.href = "pgames.php"; 
        } catch (e) {
            console.error("Invalid JSON response:", data);
        }
    })
    .catch(error => console.error("Fetch error:", error));
}



function updateCart() {
    const cartDiv = document.getElementById('cart-items');
    const totalDiv = document.getElementById('cart-total');
    cartDiv.innerHTML = '';
    let total = 0;

    if (cart.length === 0) {
        cartDiv.innerHTML = '<p>Your cart is empty.</p>';
        totalDiv.innerHTML = 'Total: $0';
        return;
    }

    cart.forEach((item, index) => {
        total += item.price;
        cartDiv.innerHTML += `
            <div class="cart-item">
                <img src="${item.image}" alt="${item.name}">
                <div class="cart-item-info">
                    <h4>${item.name}</h4>
                    <p>$${item.price}</p>
                </div>
                <button onclick="removeFromCart(${index}, '${item.name}')">Remove</button>
            </div>`;
    });

    totalDiv.innerHTML = `Total: $${total}`;
}

function removeFromCart(index, name) {
    if (index >= 0 && index < cart.length) {
        let removedGame = cart[index]; // Get the removed game
        cart.splice(index, 1); // Remove from cart

        // Re-enable the corresponding "Select to buy" button
        if (selectedButtons[removedGame.id]) {
            selectedButtons[removedGame.id].disabled = false;
            selectedButtons[removedGame.id].innerText = "Select to buy";
            delete selectedButtons[removedGame.id]; // Remove reference
        }

        updateCart();
    }
}



    </script>
</body>

</html>