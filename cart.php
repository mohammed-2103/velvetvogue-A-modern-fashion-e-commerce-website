<?php
session_start();
$conn = new mysqli("localhost", "root", "", "velvetvogue");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Cart - Velvet Vogue</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2 style="text-align:center; margin-top:40px;">Your Shopping Cart 🛒</h2>

<div style="padding:50px 10%;">

<?php
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {

    echo "<h3>Your cart is empty.</h3>";

} else {

    $total = 0;

    foreach ($_SESSION['cart'] as $key => $item) {

        if (!is_array($item)) continue;

        $id = $item['id'] ?? 0;
        $color = $item['color'] ?? '';
        $size = $item['size'] ?? '';
        $quantity = $item['quantity'] ?? 1;

        if ($id == 0) continue;

        $result = $conn->query("SELECT * FROM products WHERE id=$id");

        if ($result && $result->num_rows > 0) {

            $product = $result->fetch_assoc();
            $subtotal = $product['price'] * $quantity;
            $total += $subtotal;
?>

        <div class="cart-item">
            
            <!-- PRODUCT IMAGE -->
            <img src="images/<?php echo $product['image']; ?>" class="cart-img">

            <!-- PRODUCT DETAILS -->
            <div>
                <h3><?php echo $product['name']; ?></h3>
                <p>Color: <?php echo htmlspecialchars($color); ?></p>
                <p>Size: <?php echo htmlspecialchars($size); ?></p>
                <p>Price: Rs. <?php echo $product['price']; ?></p>
                <p>Quantity: <?php echo $quantity; ?></p>
                <p><strong>Subtotal: Rs. <?php echo $subtotal; ?></strong></p>

                <form action="remove_from_cart.php" method="POST">
                    <input type="hidden" name="key" value="<?php echo $key; ?>">
                    <button type="submit" class="remove-btn">
                        Remove
                    </button>
                </form>
            </div>

        </div>

<?php
        }
    }
?>

    <h2>Total: Rs. <?php echo $total; ?></h2>

    <br>

    <a href="checkout.php" class="checkout-btn">
       Proceed to Checkout
    </a>

<?php } ?>

</div>

</body>
</html>