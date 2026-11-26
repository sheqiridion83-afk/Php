<?php
require_once 'config.php';
require_once 'includes/functions.php';

$productId = 0;

if (isset($_GET['id'])) {
    $productId = (int)$_GET['id'];
}

$statement = $shopConnection->prepare("SELECT * FROM products WHERE id = :id AND is_available = 1");
$statement->bindParam(':id', $productId, PDO::PARAM_INT);
$statement->execute();
$product = $statement->fetch();

if (!$product) {
    http_response_code(404);
    $pageTitle = 'Product not found';
    include 'includes/header.php';
    ?>
    <section class="section container empty-state">
        <h1>We couldn't find that burger.</h1>
        <a href="menu.php" class="btn btn-orange">Return to menu</a>
    </section>
    <?php
    include 'includes/footer.php';
    exit;
}

$pageTitle = $product['name'];
include 'includes/header.php';
?>

<section class="section container product-detail-layout">
    <div class="product-detail-picture">
        <?php if (!empty($product['image_path'])) { ?>
            <img src="<?php echo escape($product['image_path']); ?>" alt="<?php echo escape($product['name']); ?>">
        <?php } else { ?>
            <span>🍔</span>
        <?php } ?>
    </div>

    <div class="product-detail-information">
        <p class="eyebrow"><?php echo escape(strtoupper($product['category'])); ?></p>
        <h1><?php echo escape($product['name']); ?></h1>
        <p><?php echo escape($product['description']); ?></p>
        <div class="detail-price"><?php echo formatPrice($product['price']); ?></div>

        <form method="post" action="cart_action.php" class="add-to-cart-form">
            <input type="hidden" name="csrf_token" value="<?php echo escape(createToken()); ?>">
            <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>">

            <div class="quantity-field">
                <label for="quantity">Quantity</label>
                <input type="number" name="quantity" id="quantity" class="form-control" value="1" min="1" max="20" required>
            </div>

            <button type="submit" name="add_to_cart" class="btn btn-orange">Add to cart &rarr;</button>
        </form>

        <a href="menu.php" class="simple-link">&larr; Back to menu</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
