<?php
require_once '../config.php';
require_once '../includes/functions.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectTo('products.php');
}

checkToken();

$productId = (int)($_POST['product_id'] ?? 0);

if ($productId > 0) {
    $findPhoto = $shopConnection->prepare("SELECT image_path FROM products WHERE id = :id");
    $findPhoto->execute([':id' => $productId]);
    $product = $findPhoto->fetch();

    $deleteProduct = $shopConnection->prepare("DELETE FROM products WHERE id = :id");
    $deleteProduct->execute([':id' => $productId]);

    if ($product && !empty($product['image_path'])) {
        $photoPath = '../' . $product['image_path'];

        if (file_exists($photoPath) && strpos($product['image_path'], 'assets/images/') === 0) {
            unlink($photoPath);
        }
    }

    setMessage('The product has been deleted.');
}

redirectTo('products.php');
