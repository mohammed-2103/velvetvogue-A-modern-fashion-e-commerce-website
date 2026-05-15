<?php
$conn = new mysqli("localhost", "root", "", "velvetvogue");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $messages = $_POST['message']; // form field name = message

    $stmt = $conn->prepare("INSERT INTO messages (name, email, messages) VALUES (?, ?, ?)");
    
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("sss", $name, $email, $messages);

    if ($stmt->execute()) {
        $success = "Message Sent Successfully!";
    } else {
        $success = "Something went wrong!";
    }

    $stmt->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Contact - Velvet Vogue</title>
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

<section class="contact-hero">

    <div class="contact-content">
        <h2>Contact Us</h2>

        <?php if($success != "") { ?>
            <p style="color:lightgreen;"><?php echo $success; ?></p>
        <?php } ?>

        <form method="POST">
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Your Email" required>
            <textarea name="message" placeholder="Your Message" required></textarea>
            <button type="submit">Send Message</button>
        </form>

    </div>

</section>

<footer>
    <p>© 2026 Velvet Vogue | Designed by JD</p>
</footer>

</body>
</html>