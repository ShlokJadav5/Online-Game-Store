<?php
session_start();
include 'dbconnect.php';

$aname = $_SESSION['aname'];
header('Content-Type: application/json');

// Read and decode JSON input
$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data['cart'])) {
    echo json_encode(["status" => "error", "message" => "No data received"]);
    exit;
}

$cart = $data['cart'];

if (!is_array($cart) || empty($cart)) {
    echo json_encode(["status" => "error", "message" => "Cart is empty"]);
    exit;
}

// Prepare insert query for `orders` table
$sql = "INSERT INTO orders (aname, id, name, cover_img) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode(["status" => "error", "message" => "Database error: " . $conn->error]);
    exit;
}

$game_ids = []; // Store successfully inserted game IDs

// Insert each game into `orders`
foreach ($cart as $game) {
    $game_id = $game['id'];
    $game_name = $game['name'];
    $cover_img = $game['image'];

    $stmt->bind_param("siss", $aname, $game_id, $game_name, $cover_img);
    
    if ($stmt->execute()) {
        $game_ids[] = $game_id; // Collect IDs of successfully purchased games
    }
}

// ✅ Delete only purchased games from `cart`
if (!empty($game_ids)) {
    $placeholders = implode(',', array_fill(0, count($game_ids), '?'));
    $delete_sql = "DELETE FROM cart WHERE aname = ? AND gid IN ($placeholders)";
    $delete_stmt = $conn->prepare($delete_sql);
    
    if ($delete_stmt) {
        // Bind dynamically using `call_user_func_array()`
        $types = str_repeat('i', count($game_ids)); // 'i' for integer values
        $params = array_merge([$aname], $game_ids);
        
        $delete_stmt->bind_param(str_repeat('s', 1) . $types, ...$params);
        $delete_stmt->execute();
    }
}

// ✅ Success response
echo json_encode(["status" => "success", "message" => "Games are Bought Successfully"]);
$conn->close();
?>
