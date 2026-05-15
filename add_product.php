<?php
session_start();

/* ADMIN CHECK */
if (!isset($_SESSION['admin'])) {
    echo "Access Denied. Please login as Admin.";
    exit();
}

$conn = new mysqli("localhost", "root", "", "velvetvogue");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $image = $_POST['image'];

    $stmt = $conn->prepare("INSERT INTO products (name, price, category, image) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sdss", $name, $price, $category, $image);

    if ($stmt->execute()) {
        $success = "✅ Product Added Successfully!";
    } else {
        $success = "❌ Error Adding Product!";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product - Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2 style="text-align:center;margin-top:40px;">Add Product</h2>

<div style="width:400px;margin:30px auto;">

<?php if($success != "") { ?>
    <p style="color:green;"><?php echo $success; ?></p>
<?php } ?>

<form method="POST">
    <input type="text" name="name" placeholder="Product Name" required style="width:100%;padding:10px;margin-bottom:10px;">
    
    <input type="number" step="0.01" name="price" placeholder="Price" required style="width:100%;padding:10px;margin-bottom:10px;">
    
    <select name="category" required style="width:100%;padding:10px;margin-bottom:10px;">
        <option value="">Select Category</option>
        <option value="Men">Men</option>
        <option value="Women">Women</option>
        <option value="Kids">Kids</option>
    </select>

    <input type="text" name="image" placeholder="Image File Name (example: tshirt.jpg)" required style="width:100%;padding:10px;margin-bottom:15px;">

    <button type="submit" style="width:100%;padding:12px;background:black;color:white;border:none;border-radius:6px;">
        Add Product
    </button>
</form>

</div>

</body>
</html>