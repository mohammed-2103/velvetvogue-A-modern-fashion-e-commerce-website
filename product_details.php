<?php
$conn = new mysqli("localhost", "root", "", "velvetvogue");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_GET['id'])) {
    die("Product not found");
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM products WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Product not found");
}

$product = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $product['name']; ?> - Velvet Vogue</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="main-header">
    <h1>Velvet Vogue</h1>
    <nav>
        <a href="homepage.php">Home</a>
        <a href="products.php">Collection</a>
        <a href="cart.php">Cart</a>
    </nav>
</header>

<section class="product-detail">

    <div class="detail-container">

        <!-- IMAGE -->
        <div class="detail-image">
            <img src="images/<?php echo $product['image']; ?>" class="detail-img">
        </div>

        <!-- INFO -->
        <div class="detail-info">
            <h2><?php echo $product['name']; ?></h2>
            <h3>Rs. <?php echo $product['price']; ?></h3>

            <form action="add_to_cart.php" method="POST">

                <input type="hidden" name="id" value="<?php echo $product['id']; ?>">

                <!-- COLOR -->
                <div class="color-section">
                    <p>Select Color:</p>
                    <div class="color-options">
                        <label>
                            <input type="radio" name="color" value="Black" required>
                            <span class="color-box black"></span>
                        </label>

                        <label>
                            <input type="radio" name="color" value="Blue">
                            <span class="color-box blue"></span>
                        </label>

                        <label>
                            <input type="radio" name="color" value="White">
                            <span class="color-box white"></span>
                        </label>
                    </div>
                </div>

                <!-- SIZE -->
                <div class="size-section">
                    <p>Select Size:</p>
                    <div class="size-options">
                        <label><input type="radio" name="size" value="S" required> <span>S</span></label>
                        <label><input type="radio" name="size" value="M"> <span>M</span></label>
                        <label><input type="radio" name="size" value="L"> <span>L</span></label>
                        <label><input type="radio" name="size" value="XL"> <span>XL</span></label>
                    </div>
                </div>

                <!-- QUANTITY -->
                <div class="qty-section">
                    <p>Quantity:</p>
                    <input type="number" name="quantity" value="1" min="1" required>
                </div>

                <button type="submit">Add to Cart</button>

            </form>

        </div>

    </div>

</section>

</body>
</html>