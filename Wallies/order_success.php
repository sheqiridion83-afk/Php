<?php
require_once 'config.php';
require_once 'includes/functions.php';

requireLogin();

$orderId = (int)($_GET['id'] ?? 0);

$statement = $shopConnection->prepare("SELECT * FROM orders WHERE id = :id AND user_id = :user_id");
$statement->execute([
    ':id' => $orderId,
    ':user_id' => $_SESSION['user_id']
]);
$order = $statement->fetch();

if (!$order) {
    redirectTo('account.php');
}

$pageTitle = 'Order received';
include 'includes/header.php';
?>

<section class="section container">
    <div class="success-card">
        <div class="success-icon">&#10003;</div>
        <p class="eyebrow">ORDER RECEIVED</p>
        <h1>You're all <em>set.</em></h1>
        <p>Thanks for ordering from Wallies. We have your order and will get it moving soon.</p>
        <div class="order-number">
            ORDER #<?php echo (int)$order['id']; ?> · <?php echo formatPrice($order['total']); ?>
        </div>
        <a class="btn btn-orange" href="account.php">View my orders</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
