<?php
require_once 'config.php';
require_once 'includes/functions.php';

$pageTitle = 'Your cart';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkToken();

    if (isset($_POST['update_cart'])) {
        if (isset($_POST['quantities']) && is_array($_POST['quantities'])) {
            foreach ($_POST['quantities'] as $productId => $quantity) {
                $productId = (int)$productId;
                $quantity = (int)$quantity;

                if ($quantity <= 0) {
                    unset($_SESSION['cart'][$productId]);
                } else {
                    if ($quantity > 20) {
                        $quantity = 20;
                    }

                    $_SESSION['cart'][$productId] = $quantity;
                }
            }
        }

        setMessage('Your cart has been updated.');
        redirectTo('cart.php');
    }

    if (isset($_POST['remove_product'])) {
        $productId = (int)$_POST['remove_product'];
        unset($_SESSION['cart'][$productId]);
        setMessage('The product was removed from your cart.');
        redirectTo('cart.php');
    }
}

$cartProducts = getCartProducts($shopConnection);
$subtotal = calculateSubtotal($cartProducts);
$deliveryCost = 2.00;
$total = $subtotal + $deliveryCost;

include 'includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <p class="eyebrow">THE GOOD STUFF YOU PICKED</p>
        <h1>Your <em>bag.</em></h1>
    </div>
</section>

<section class="section container">
    <?php if (count($cartProducts) === 0) { ?>
        <div class="empty-state">
            <div class="empty-icon">🛍️</div>
            <h2>Your bag is empty.</h2>
            <p>Let's fix that with a burger.</p>
            <a class="btn btn-orange" href="menu.php">Browse the menu</a>
        </div>
    <?php } else { ?>
        <form method="post" action="cart.php">
            <input type="hidden" name="csrf_token" value="<?php echo escape(createToken()); ?>">

            <div class="cart-layout">
                <div class="cart-product-list">
                    <?php foreach ($cartProducts as $cartProduct) { ?>
                        <div class="cart-row">
                            <div class="cart-product-image">
                                <?php if (!empty($cartProduct['image_path'])) { ?>
                                    <img src="<?php echo escape($cartProduct['image_path']); ?>" alt="<?php echo escape($cartProduct['name']); ?>">
                                <?php } else { ?>
                                    🍔
                                <?php } ?>
                            </div>

                            <div class="cart-product-name">
                                <h3><?php echo escape($cartProduct['name']); ?></h3>
                                <p><?php echo formatPrice($cartProduct['price']); ?> each</p>
                            </div>

                            <input type="number" class="form-control cart-quantity" name="quantities[<?php echo (int)$cartProduct['id']; ?>]" min="0" max="20" value="<?php echo (int)$cartProduct['quantity']; ?>">

                            <strong><?php echo formatPrice($cartProduct['line_total']); ?></strong>
                        </div>
                    <?php } ?>

                    <button type="submit" name="update_cart" class="btn btn-outline-dark mt-3">Update cart</button>
                </div>

                <div class="summary-card">
                    <h2>Order summary</h2>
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
                    <a href="checkout.php" class="btn btn-orange w-100">Continue to checkout &rarr;</a>
                </div>
            </div>
        </form>

        <div class="cart-remove-list">
            <?php foreach ($cartProducts as $cartProduct) { ?>
                <form method="post" action="cart.php" class="remove-product-form">
                    <input type="hidden" name="csrf_token" value="<?php echo escape(createToken()); ?>">
                    <input type="hidden" name="remove_product" value="<?php echo (int)$cartProduct['id']; ?>">
                    <button type="submit" class="btn btn-link text-danger">Remove <?php echo escape($cartProduct['name']); ?></button>
                </form>
            <?php } ?>
        </div>
    <?php } ?>
</section>

<?php include 'includes/footer.php'; ?>
