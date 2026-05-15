<?php
session_start();

if(isset($_POST['key']) && isset($_SESSION['cart']) && is_array($_SESSION['cart'])){

    $key = $_POST['key'];

    if(isset($_SESSION['cart'][$key])){
        unset($_SESSION['cart'][$key]);
    }

    // Re-index array safely
    $_SESSION['cart'] = array_values($_SESSION['cart']);
}

header("Location: cart.php");
exit();
?>