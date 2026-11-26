<?php
require_once '../config.php';
require_once '../includes/functions.php';

requireAdmin();

$productStatement = $shopConnection->prepare("SELECT * FROM products ORDER BY created_at DESC");
$productStatement->execute();
$products = $productStatement->fetchAll();

$pageTitle = 'Manage products';
$basePath = '../';
include '../includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <p class="eyebrow">ADMIN / MENU</p>
        <h1>Menu <em>items.</em></h1>
        <p>Create, edit, view or delete products from the restaurant menu.</p>
    </div>
</section>

<section class="section container">
    <div class="admin-section-heading">
        <h2>All products</h2>
        <a href="product_form.php" class="btn btn-orange">Add a product +</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle wallies-table">
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Featured</th>
                    <th>Available</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($products) > 0) { ?>
                    <?php foreach ($products as $product) { ?>
                        <tr>
                            <td>
                                <?php if (!empty($product['image_path'])) { ?>
                                    <?php
                                    $adminPhotoPath = $product['image_path'];

                                    if (strpos($adminPhotoPath, 'http://') !== 0 && strpos($adminPhotoPath, 'https://') !== 0) {
                                        $adminPhotoPath = '../' . $adminPhotoPath;
                                    }
                                    ?>
                                    <img src="<?php echo escape($adminPhotoPath); ?>" class="admin-product-thumbnail" alt="<?php echo escape($product['name']); ?> photo">
                                <?php } else { ?>
                                    <span class="admin-no-photo">No photo</span>
                                <?php } ?>
                            </td>
                            <td><?php echo escape($product['name']); ?></td>
                            <td><?php echo escape($product['category']); ?></td>
                            <td><?php echo formatPrice($product['price']); ?></td>
                            <td><?php echo $product['is_featured'] ? 'Yes' : 'No'; ?></td>
                            <td><?php echo $product['is_available'] ? 'Yes' : 'No'; ?></td>
                            <td>
                                <div class="admin-table-actions">
                                    <a href="product_form.php?id=<?php echo (int)$product['id']; ?>">Edit</a>
                                    <form method="post" action="delete_product.php" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                        <input type="hidden" name="csrf_token" value="<?php echo escape(createToken()); ?>">
                                        <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>">
                                        <button type="submit" class="btn btn-link text-danger p-0">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="7">There are no products in the database yet.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
