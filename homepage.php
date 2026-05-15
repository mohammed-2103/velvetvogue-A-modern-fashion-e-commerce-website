<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Velvet Vogue | Fashion 2026</title>
    <meta name="description" content="Velvet Vogue - Premium fashion boutique for modern styles.">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="main-header">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

   

    <!-- NAVIGATION -->
    <nav>
        <a href="homepage.php">Home</a>
        <a href="products.php">Collection</a>
        <a href="contact.php">Contact</a>

        <?php if(isset($_SESSION['user'])){ ?>
            <a href="#">Welcome <?php echo $_SESSION['user']; ?></a>
            <a href="user_logout.php">Logout</a>
        <?php } else { ?>
            <a href="user_login.php">Login</a>
            <a href="user_register.php">Register</a>
        <?php } ?>
    </nav>

</header>

<!-- HERO SECTION -->
<section class="hero">
    <div class="hero-content">
        <h2>New Fashion Collection 2026</h2>
        <p>Style that defines you</p>
        <a href="products.php" class="buy-btn">Shop Now</a>
    </div>
</section>

<!-- ABOUT SECTION -->
<section class="about-preview">
    <h2>Why Choose Velvet Vogue?</h2>
    <p>
        We bring modern elegance and timeless fashion together.
        Discover styles crafted for confidence and comfort.
    </p>
</section>

<footer class="main-footer">

    <div class="footer-container">

        <!-- Quick Links -->
        <div class="footer-column">
            <h3>Quick Links</h3>
            <a href="#">About Us</a>
            <a href="#">Privacy Policy</a>
            <a href="#">Terms & Conditions</a>
            <a href="#">Delivery Details</a>
            <a href="#">Return Policy</a>
            <a href="#">Store Locations</a>
            <a href="#">Promotions</a>
        </div>

        <!-- Get In Touch -->
        <div class="footer-column">
            <h3>Get In Touch</h3>
            <a href="#"><i class="fab fa-instagram"></i> Instagram</a>
            <a href="#"><i class="fab fa-facebook"></i> Facebook</a>
            <a href="#"><i class="fab fa-whatsapp"></i> WhatsApp</a>
            <a href="#"><i class="fab fa-tiktok"></i> TikTok</a>
        </div>

        <!-- Contact Info -->
        <div class="footer-column">
            <h3>Online Store</h3>
            <p>No.10, welimada Road, badhulla</p>
            <p>0751802946</p>
            <p>care@velvetvogue.com</p>
        </div>

    </div>

    <div class="footer-bottom">
        © 2026 Velvet Vogue | All Rights Reserved
    </div>

</footer>

</body>
</html>