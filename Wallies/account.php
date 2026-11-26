<?php
require_once 'config.php';
require_once 'includes/functions.php';

requireLogin();

$orderStatement = $shopConnection->prepare("SELECT * FROM orders WHERE user_id = :user_id ORDER BY created_at DESC");
$orderStatement->execute([':user_id' => $_SESSION['user_id']]);
$orders = $orderStatement->fetchAll();

$pageTitle = 'My account';
include 'includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <p class="eyebrow">YOUR WALLIES SPACE</p>
        <h1>Hey, <?php echo escape(explode(' ', $_SESSION['user_name'])[0]); ?>.</h1>
        <p>Here is what is happening with your orders.</p>
    </div>
</section>

<section class="section container">
    <div class="account-heading">
        <div>
            <h2>Order history</h2>
            <p class="text-muted">Signed in as <?php echo escape($_SESSION['user_email']); ?></p>
        </div>
        <a class="simple-link" href="logout.php">Sign out &rarr;</a>
    </div>

    <?php if (count($orders) === 0) { ?>
        <div class="empty-state">
            <div class="empty-icon">🍔</div>
            <h2>No orders yet</h2>
            <p>Your first Wallies order is waiting.</p>
            <a class="btn btn-orange" href="menu.php">Explore the menu</a>
        </div>
    <?php } else { ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle wallies-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order) { ?>
                        <tr>
                            <td>#<?php echo (int)$order['id']; ?></td>
                            <td><?php echo escape(date('d M Y, H:i', strtotime($order['created_at']))); ?></td>
                            <td><?php echo formatPrice($order['total']); ?></td>
                            <td><?php echo escape(ucfirst($order['status'])); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</section>

<?php include 'includes/footer.php'; ?>
