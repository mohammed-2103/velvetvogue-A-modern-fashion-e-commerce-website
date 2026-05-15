<?php
$conn = new mysqli("localhost", "root", "", "velvetvogue");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$category = $_GET['category'] ?? "";
$search = $_GET['search'] ?? "";

$sql = "SELECT * FROM products WHERE 1";

if ($category != "") {
    $category = $conn->real_escape_string($category);
    $sql .= " AND category='$category'";
}

if ($search != "") {
    $search = $conn->real_escape_string($search);
    $sql .= " AND name LIKE '%$search%'";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Velvet Vogue - Collection</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="main-header">
    <h1>Velvet Vogue</h1>
    <nav>
        <a href="homepage.php">Home</a>
        <a href="products.php">Collection</a>
        <a href="contact.php">Contact</a>
    </nav>
</header>

<!-- MAIN CONTAINER -->
<section class="collection-container">

    <!-- CATEGORY SIDEBAR -->
    <div class="category-bar">
    <h2>Categories</h2>

    <div class="category-links">
        <a href="products.php">All</a>
        <a href="products.php?category=Men">Men</a>
        <a href="products.php?category=Women">Women</a>
        <a href="products.php?category=Kids">Kids</a>
    </div>
</div>

    <!-- PRODUCTS GRID -->
    <div class="products-grid">

    <?php
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
    ?>
        <div class="product-card">
            <img src="images/<?php echo htmlspecialchars($row['image']); ?>" class="product-img">
            <h3><?php echo htmlspecialchars($row['name']); ?></h3>
            <p class="price">Rs. <?php echo htmlspecialchars($row['price']); ?></p>
            <a href="product_details.php?id=<?php echo $row['id']; ?>" class="buy-btn">
                Shop Now
            </a>
        </div>
    <?php
        }
    } else {
        echo "<p>No products found</p>";
    }
    ?>

    </div>

</section>

<footer>
    <p>© 2026 Velvet Vogue | Designed by JD</p>
</footer>

</body>
</html