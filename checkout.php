<?php
session_start();
$conn = new mysqli("localhost", "root", "", "velvetvogue");

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    die("Cart is empty");
}

$user = $_SESSION['user'] ?? "Guest";

$total = 0;

/* Calculate total */
foreach ($_SESSION['cart'] as $item) {
    $id = $item['id'];
    $quantity = $item['quantity'];

    $result = $conn->query("SELECT * FROM products WHERE id=$id");
    $product = $result->fetch_assoc();

    $total += $product['price'] * $quantity;
}

/* Insert into orders */
$stmt = $conn->prepare("INSERT INTO orders (user_name, total) VALUES (?, ?)");
$stmt->bind_param("sd", $user, $total);
$stmt->execute();

$order_id = $stmt->insert_id;

/* Insert each product into order_items */
foreach ($_SESSION['cart'] as $item) {

    $id = $item['id'];
    $color = $item['color'];
    $size = $item['size'];
    $quantity = $item['quantity'];

    $result = $conn->query("SELECT * FROM products WHERE id=$id");
    $product = $result->fetch_assoc();

    $price = $product['price'];

    $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, color, size, quantity, price) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iissid", $order_id, $id, $color, $size, $quantity, $price);
    $stmt->execute();
}

/* Clear cart */
unset($_SESSION['cart']);

echo "<h2>Order Placed Successfully 🎉</h2>";
echo "<p>Your Order ID: $order_id</p>";
?>