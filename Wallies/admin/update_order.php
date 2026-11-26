<?php
require_once '../config.php';
require_once '../includes/functions.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectTo('orders.php');
}

checkToken();

$orderId = (int)($_POST['order_id'] ?? 0);
$status = $_POST['status'] ?? '';
$allowedStatuses = ['pending', 'preparing', 'ready', 'delivered', 'cancelled'];

if ($orderId > 0 && in_array($status, $allowedStatuses, true)) {
    $updateOrder = $shopConnection->prepare("UPDATE orders SET status = :status WHERE id = :id");
    $updateOrder->execute([
        ':status' => $status,
        ':id' => $orderId
    ]);

    setMessage('The order status has been updated.');
} else {
    setMessage('The order status was not valid.', 'warning');
}

redirectTo('order_details.php?id=' . $orderId);
