<?php
require_once 'config.php';
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectTo('menu.php');
}

checkToken();

$productId = (int)($_POST['product_id'] ?? 0);
$quantity = (int)($_POST['quantity'] ?? 1);

if ($quantity < 1) {
    $quantity = 1;
}

if ($quantity > 20) {
    $quantity = 20;
}

$statement = $shopConnection->prepare("SELECT id FROM products WHERE id = :id AND is_available = 1");
$statement->bindParam(':id', $productId, PDO::PARAM_INT);
$statement->execute();
$product = $statement->fetch();

if ($product) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId] = $_SESSION['cart'][$productId] + $quantity;
    } else {
        $_SESSION['cart'][$productId] = $quantity;
    }

    if ($_SESSION['cart'][$productId] > 20) {
        $_SESSION['cart'][$productId] = 20;
    }

    setMessage('The product was added to your cart.');
} else {
    setMessage('This product is not available.', 'warning');
}

redirectTo('cart.php');
