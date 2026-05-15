<?php
session_start();

if (!isset($_POST['id'])) {
    header("Location: products.php");
    exit();
}

$id = intval($_POST['id']);
$color = $_POST['color'] ?? '';
$size = $_POST['size'] ?? '';
$quantity = intval($_POST['quantity'] ?? 1);

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/* Create unique cart key */
$cart_key = $id . "_" . $color . "_" . $size;

if (isset($_SESSION['cart'][$cart_key])) {
    $_SESSION['cart'][$cart_key]['quantity'] += $quantity;
} else {
    $_SESSION['cart'][$cart_key] = [
        'id' => $id,
        'color' => $color,
        'size' => $size,
        'quantity' => $quantity
    ];
}

header("Location: cart.php");
exit();
?>