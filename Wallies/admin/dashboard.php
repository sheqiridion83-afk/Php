<?php
require_once '../config.php';
require_once '../includes/functions.php';

requireAdmin();

$totalOrders = (int)$shopConnection->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalProducts = (int)$shopConnection->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalCustomers = (int)$accountsConnection->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
$totalMessages = (int)$shopConnection->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn();
$totalRevenue = (float)$shopConnection->query("SELECT COALESCE(SUM(total), 0) FROM orders WHERE status != 'cancelled'")->fetchColumn();
$pendingOrders = (int)$shopConnection->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();

$latestOrdersStatement = $shopConnection->prepare("SELECT id, customer_name, total, status, created_at FROM orders ORDER BY created_at DESC LIMIT 8");
$latestOrdersStatement->execute();
$latestOrders = $latestOrdersStatement->fetchAll();

$pageTitle = 'Admin dashboard';
$basePath = '../';
include '../includes/header.php';
?>

<section class="page-banner admin-banner">
    <div class="container">
        <p class="eyebrow">WALLIES CONTROL ROOM</p>
        <h1>Admin <em>dashboard.</em></h1>
        <p>Welcome back, <?php echo escape($_SESSION['user_name']); ?>.</p>
    </div>
</section>

<section class="section container">
    <div class="admin-navigation">
        <a href="products.php">Manage menu</a>
        <a href="orders.php">Manage orders</a>
        <a href="users.php">Manage users</a>
        <a href="messages.php">Contact messages</a>
        <a href="../index.php">View website</a>
    </div>

    <div class="row g-3 dashboard-statistics">
        <div class="col-lg-3 col-md-6">
            <div class="dashboard-stat-card">
                <span>Total orders</span>
                <strong><?php echo $totalOrders; ?></strong>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="dashboard-stat-card">
                <span>Menu products</span>
                <strong><?php echo $totalProducts; ?></strong>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="dashboard-stat-card">
                <span>Customers</span>
                <strong><?php echo $totalCustomers; ?></strong>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="dashboard-stat-card">
                <span>Pending orders</span>
                <strong><?php echo $pendingOrders; ?></strong>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="dashboard-wide-card">
                <span>Total order value</span>
                <strong><?php echo formatPrice($totalRevenue); ?></strong>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="dashboard-wide-card">
                <span>Contact messages</span>
                <strong><?php echo $totalMessages; ?></strong>
            </div>
        </div>
    </div>

    <div class="admin-section-heading">
        <div>
            <p class="eyebrow">LATEST ACTIVITY</p>
            <h2>Recent orders</h2>
        </div>
        <a href="orders.php" class="simple-link">See all orders &rarr;</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle wallies-table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($latestOrders) > 0) { ?>
                    <?php foreach ($latestOrders as $order) { ?>
                        <tr>
                            <td>#<?php echo (int)$order['id']; ?></td>
                            <td><?php echo escape($order['customer_name']); ?></td>
                            <td><?php echo formatPrice($order['total']); ?></td>
                            <td><?php echo escape(ucfirst($order['status'])); ?></td>
                            <td><?php echo escape(date('d M Y H:i', strtotime($order['created_at']))); ?></td>
                            <td><a href="order_details.php?id=<?php echo (int)$order['id']; ?>">Open</a></td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="6">No orders have been placed yet.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
