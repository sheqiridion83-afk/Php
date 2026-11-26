<?php
require_once '../config.php';
require_once '../includes/functions.php';

requireAdmin();

$statusFilter = trim($_GET['status'] ?? '');
$sql = "SELECT * FROM orders";
$parameters = [];

if ($statusFilter !== '') {
    $sql .= " WHERE status = :status";
    $parameters[':status'] = $statusFilter;
}

$sql .= " ORDER BY created_at DESC";
$orderStatement = $shopConnection->prepare($sql);
$orderStatement->execute($parameters);
$orders = $orderStatement->fetchAll();

$pageTitle = 'Manage orders';
$basePath = '../';
include '../includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <p class="eyebrow">ADMIN / ORDERS</p>
        <h1>Customer <em>orders.</em></h1>
    </div>
</section>

<section class="section container">
    <form method="get" action="orders.php" class="admin-filter-form">
        <label for="statusFilter" class="form-label">Filter by status</label>
        <select name="status" id="statusFilter" class="form-select">
            <option value="">All orders</option>
            <?php
            $statuses = ['pending', 'preparing', 'ready', 'delivered', 'cancelled'];

            foreach ($statuses as $status) {
                $selected = '';

                if ($statusFilter === $status) {
                    $selected = 'selected';
                }
                ?>
                <option value="<?php echo escape($status); ?>" <?php echo $selected; ?>><?php echo escape(ucfirst($status)); ?></option>
                <?php
            }
            ?>
        </select>
        <button type="submit" class="btn btn-orange">Apply filter</button>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle wallies-table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Contact</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($orders) > 0) { ?>
                    <?php foreach ($orders as $order) { ?>
                        <tr>
                            <td>#<?php echo (int)$order['id']; ?><br><small><?php echo escape(date('d M Y', strtotime($order['created_at']))); ?></small></td>
                            <td><?php echo escape($order['customer_name']); ?><br><small><?php echo escape($order['delivery_address']); ?></small></td>
                            <td><?php echo escape($order['phone']); ?><br><small><?php echo escape($order['customer_email']); ?></small></td>
                            <td><?php echo formatPrice($order['total']); ?></td>
                            <td><?php echo escape(ucfirst($order['status'])); ?></td>
                            <td><a href="order_details.php?id=<?php echo (int)$order['id']; ?>">Open order</a></td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="6">No orders match this filter.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
