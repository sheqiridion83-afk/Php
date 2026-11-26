<?php
require_once '../config.php';
require_once '../includes/functions.php';

requireAdmin();

$orderId = (int)($_GET['id'] ?? 0);
$orderStatement = $shopConnection->prepare("SELECT * FROM orders WHERE id = :id");
$orderStatement->execute([':id' => $orderId]);
$order = $orderStatement->fetch();

if (!$order) {
    setMessage('The selected order could not be found.', 'warning');
    redirectTo('orders.php');
}

$itemStatement = $shopConnection->prepare("SELECT * FROM order_items WHERE order_id = :order_id");
$itemStatement->execute([':order_id' => $orderId]);
$orderItems = $itemStatement->fetchAll();

$pageTitle = 'Order details';
$basePath = '../';
include '../includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <p class="eyebrow">ADMIN / ORDER DETAILS</p>
        <h1>Order <em>#<?php echo (int)$order['id']; ?>.</em></h1>
    </div>
</section>

<section class="section container order-detail-layout">
    <div class="form-card">
        <h2>Customer details</h2>
        <p><strong>Name:</strong> <?php echo escape($order['customer_name']); ?></p>
        <p><strong>Email:</strong> <?php echo escape($order['customer_email']); ?></p>
        <p><strong>Phone:</strong> <?php echo escape($order['phone']); ?></p>
        <p><strong>Address:</strong> <?php echo escape($order['delivery_address']); ?></p>
        <p><strong>Notes:</strong> <?php echo escape($order['notes']); ?></p>
        <p><strong>Placed:</strong> <?php echo escape(date('d M Y, H:i', strtotime($order['created_at']))); ?></p>
    </div>

    <div class="summary-card">
        <h2>Order items</h2>
        <?php foreach ($orderItems as $item) { ?>
            <div class="summary-line">
                <span><?php echo (int)$item['quantity']; ?> x <?php echo escape($item['product_name']); ?></span>
                <strong><?php echo formatPrice($item['line_total']); ?></strong>
            </div>
        <?php } ?>
        <hr>
        <div class="summary-line"><span>Subtotal</span><strong><?php echo formatPrice($order['subtotal']); ?></strong></div>
        <div class="summary-line"><span>Delivery</span><strong><?php echo formatPrice($order['delivery_fee']); ?></strong></div>
        <div class="summary-line total-line"><span>Total</span><strong><?php echo formatPrice($order['total']); ?></strong></div>
    </div>

    <div class="form-card order-status-form">
        <h2>Update order status</h2>
        <form method="post" action="update_order.php">
            <input type="hidden" name="csrf_token" value="<?php echo escape(createToken()); ?>">
            <input type="hidden" name="order_id" value="<?php echo (int)$order['id']; ?>">

            <div class="mb-3">
                <label for="orderStatus" class="form-label">Status</label>
                <select name="status" id="orderStatus" class="form-select">
                    <?php
                    $statuses = ['pending', 'preparing', 'ready', 'delivered', 'cancelled'];

                    foreach ($statuses as $status) {
                        $selected = '';

                        if ($order['status'] === $status) {
                            $selected = 'selected';
                        }
                        ?>
                        <option value="<?php echo escape($status); ?>" <?php echo $selected; ?>><?php echo escape(ucfirst($status)); ?></option>
                        <?php
                    }
                    ?>
                </select>
            </div>

            <button type="submit" class="btn btn-orange">Save status</button>
            <a href="orders.php" class="btn btn-outline-secondary">Back to orders</a>
        </form>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
