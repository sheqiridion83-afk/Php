<?php
require_once 'config.php';
require_once 'includes/functions.php';

requireLogin();

$cartProducts = getCartProducts($shopConnection);

if (count($cartProducts) === 0) {
    setMessage('Your cart is empty. Add something from the menu first.', 'warning');
    redirectTo('menu.php');
}

$subtotal = calculateSubtotal($cartProducts);
$deliveryCost = 2.00;
$total = $subtotal + $deliveryCost;
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkToken();

    $phone = trim($_POST['phone'] ?? '');
    $deliveryAddress = trim($_POST['delivery_address'] ?? '');
    $orderNotes = trim($_POST['order_notes'] ?? '');

    if (strlen($phone) < 5) {
        $errorMessage = 'Please enter a valid phone number.';
    } elseif (strlen($deliveryAddress) < 6) {
        $errorMessage = 'Please enter your complete delivery address.';
    } else {
        try {
            $shopConnection->beginTransaction();

            $orderSql = "INSERT INTO orders
                (user_id, customer_name, customer_email, phone, delivery_address, notes, subtotal, delivery_fee, total, status)
                VALUES
                (:user_id, :customer_name, :customer_email, :phone, :delivery_address, :notes, :subtotal, :delivery_fee, :total, 'pending')";

            $orderStatement = $shopConnection->prepare($orderSql);
            $orderStatement->execute([
                ':user_id' => $_SESSION['user_id'],
                ':customer_name' => $_SESSION['user_name'],
                ':customer_email' => $_SESSION['user_email'],
                ':phone' => $phone,
                ':delivery_address' => $deliveryAddress,
                ':notes' => $orderNotes,
                ':subtotal' => $subtotal,
                ':delivery_fee' => $deliveryCost,
                ':total' => $total
            ]);

            $orderId = $shopConnection->lastInsertId();

            $itemSql = "INSERT INTO order_items
                (order_id, product_id, product_name, unit_price, quantity, line_total)
                VALUES
                (:order_id, :product_id, :product_name, :unit_price, :quantity, :line_total)";

            $itemStatement = $shopConnection->prepare($itemSql);

            foreach ($cartProducts as $cartProduct) {
                $itemStatement->execute([
                    ':order_id' => $orderId,
                    ':product_id' => $cartProduct['id'],
                    ':product_name' => $cartProduct['name'],
                    ':unit_price' => $cartProduct['price'],
                    ':quantity' => $cartProduct['quantity'],
                    ':line_total' => $cartProduct['line_total']
                ]);
            }

            $shopConnection->commit();
            unset($_SESSION['cart']);

            redirectTo('order_success.php?id=' . $orderId);

        } catch (PDOException $error) {
            if ($shopConnection->inTransaction()) {
                $shopConnection->rollBack();
            }

            $errorMessage = 'Your order could not be saved. Please try again.';
        }
    }
}

$pageTitle = 'Checkout';
include 'includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <p class="eyebrow">ALMOST THERE</p>
        <h1>Let's get it <em>to you.</em></h1>
    </div>
</section>

<section class="section container checkout-layout">
    <div class="form-card">
        <h2>Delivery details</h2>

        <?php if ($errorMessage !== '') { ?>
            <div class="alert alert-warning">
                <?php echo escape($errorMessage); ?>
            </div>
        <?php } ?>

        <form method="post" action="checkout.php">
            <input type="hidden" name="csrf_token" value="<?php echo escape(createToken()); ?>">

            <div class="mb-3">
                <label for="customerName" class="form-label">Full name</label>
                <input type="text" id="customerName" class="form-control" value="<?php echo escape($_SESSION['user_name']); ?>" disabled>
            </div>

            <div class="mb-3">
                <label for="customerEmail" class="form-label">Email address</label>
                <input type="email" id="customerEmail" class="form-control" value="<?php echo escape($_SESSION['user_email']); ?>" disabled>
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">Phone number</label>
                <input type="text" id="phone" name="phone" class="form-control" placeholder="+383 4X XXX XXX" value="<?php echo escape($_POST['phone'] ?? ''); ?>" required>
            </div>

            <div class="mb-3">
                <label for="deliveryAddress" class="form-label">Delivery address</label>
                <textarea id="deliveryAddress" name="delivery_address" class="form-control" rows="3" placeholder="Street, building, city..." required><?php echo escape($_POST['delivery_address'] ?? ''); ?></textarea>
            </div>

            <div class="mb-3">
                <label for="orderNotes" class="form-label">Order notes <span class="text-muted">(optional)</span></label>
                <textarea id="orderNotes" name="order_notes" class="form-control" rows="2" placeholder="Anything we should know?"><?php echo escape($_POST['order_notes'] ?? ''); ?></textarea>
            </div>

            <button type="submit" name="place_order" class="btn btn-orange w-100">Place my order · <?php echo formatPrice($total); ?></button>
        </form>
    </div>

    <div class="summary-card">
        <h2>Your order</h2>

        <?php foreach ($cartProducts as $cartProduct) { ?>
            <div class="summary-line">
                <span><?php echo (int)$cartProduct['quantity']; ?> x <?php echo escape($cartProduct['name']); ?></span>
                <strong><?php echo formatPrice($cartProduct['line_total']); ?></strong>
            </div>
        <?php } ?>

        <hr>

        <div class="summary-line">
            <span>Subtotal</span>
            <strong><?php echo formatPrice($subtotal); ?></strong>
        </div>
        <div class="summary-line">
            <span>Delivery</span>
            <strong><?php echo formatPrice($deliveryCost); ?></strong>
        </div>
        <div class="summary-line total-line">
            <span>Total</span>
            <strong><?php echo formatPrice($total); ?></strong>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
