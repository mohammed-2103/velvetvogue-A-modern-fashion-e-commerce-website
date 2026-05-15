<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "velvetvogue");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Products - Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard">

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="add_product.php">Add Product</a>
        <a href="view_products.php">View Products</a>
        <a href="view_messages.php">Messages</a>
        <a href="logout.php">Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h1>All Products</h1>

        <div class="product-grid">
            <?php while($row = $result->fetch_assoc()){ ?>
                <div class="product-card">

                    <img src="images/<?php echo $row['image']; ?>" class="product-img">

                    <h3><?php echo $row['name']; ?></h3>
                    <p><strong>Price:</strong> Rs. <?php echo $row['price']; ?></p>

                </div>
            <?php } ?>
        </div>

    </div>

</div>

</body>
</html>