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

$result = $conn->query("SELECT * FROM messages ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Messages - Velvet Vogue</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="add_product.php">Add Product</a>
        <a href="view_products.php">View Products</a>
        <a href="view_messages.php">Messages</a>
        <a href="logout.php">Logout</a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">

        <h1>Customer Messages 📩</h1>

        <div class="messages-container">

        <?php
        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
        ?>

            <div class="messages-card">
                <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($row['email']); ?></p>

                <div class="messages-text">
                    <?php echo nl2br(htmlspecialchars($row['messages'])); ?>
                </div>
            </div>

        <?php
            }
        } else {
            echo "<p>No messages found.</p>";
        }
        ?>

        </div>

    </div>

</div>

</body>
</html>