<?php
require_once '../config.php';
require_once '../includes/functions.php';

requireAdmin();

$productId = (int)($_GET['id'] ?? 0);
$product = null;
$errors = [];
$name = '';
$description = '';
$category = 'Burgers';
$price = '';
$imagePath = '';
$isFeatured = 0;
$isAvailable = 1;

if ($productId > 0) {
    $findProduct = $connection->prepare("SELECT * FROM products WHERE id = :id");
    $findProduct->execute([':id' => $productId]);
    $product = $findProduct->fetch();

    if (!$product) {
        setMessage('The selected product does not exist.', 'warning');
        redirectTo('products.php');
    }

    $name = $product['name'];
    $description = $product['description'];
    $category = $product['category'];
    $price = $product['price'];
    $imagePath = $product['image_path'];
    $isFeatured = (int)$product['is_featured'];
    $isAvailable = (int)$product['is_available'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkToken();

    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
    $isAvailable = isset($_POST['is_available']) ? 1 : 0;

    if (strlen($name) < 2) {
        $errors[] = 'Product name must contain at least 2 characters.';
    }

    if ($category === '') {
        $errors[] = 'Please enter a product category.';
    }

    if (!is_numeric($price) || (float)$price <= 0) {
        $errors[] = 'Please enter a valid price.';
    }

    $uploadedImage = saveProductPhoto($_FILES['product_photo'] ?? null);

    if (isset($_FILES['product_photo']) && $_FILES['product_photo']['error'] !== UPLOAD_ERR_NO_FILE && $uploadedImage === '') {
        $errors[] = 'Photo upload failed. Use JPG, PNG or WEBP under 4 MB.';
    }

    if ($uploadedImage !== '') {
        $imagePath = $uploadedImage;
    }

    if (count($errors) === 0) {
        if ($productId > 0) {
            $updateProduct = $connection->prepare(
                "UPDATE products SET name = :name, description = :description, category = :category, price = :price, image_path = :image_path, is_featured = :is_featured, is_available = :is_available WHERE id = :id"
            );

            $updateProduct->execute([
                ':name' => $name,
                ':description' => $description,
                ':category' => $category,
                ':price' => $price,
                ':image_path' => $imagePath,
                ':is_featured' => $isFeatured,
                ':is_available' => $isAvailable,
                ':id' => $productId
            ]);

            setMessage('The product has been updated.');
        } else {
            $insertProduct = $connection->prepare(
                "INSERT INTO products (name, description, category, price, image_path, is_featured, is_available) VALUES (:name, :description, :category, :price, :image_path, :is_featured, :is_available)"
            );

            $insertProduct->execute([
                ':name' => $name,
                ':description' => $description,
                ':category' => $category,
                ':price' => $price,
                ':image_path' => $imagePath,
                ':is_featured' => $isFeatured,
                ':is_available' => $isAvailable
            ]);

            setMessage('A new product has been added.');
        }

        redirectTo('products.php');
    }
}

$pageTitle = $productId > 0 ? 'Edit product' : 'Add product';
$basePath = '../';
include '../includes/header.php';
?>

<section class="section container narrow-form-container">
    <div class="form-card">
        <p class="eyebrow">ADMIN / MENU</p>
        <h1><?php echo $productId > 0 ? 'Edit' : 'Add'; ?> a <em>product.</em></h1>

        <?php if (count($errors) > 0) { ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error) { ?>
                    <p class="mb-1"><?php echo escape($error); ?></p>
                <?php } ?>
            </div>
        <?php } ?>

        <form action="product_form.php<?php echo $productId > 0 ? '?id=' . $productId : ''; ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo escape(createToken()); ?>">

            <div class="mb-3">
                <label for="productName" class="form-label">Product name</label>
                <input type="text" id="productName" name="name" class="form-control" value="<?php echo escape($name); ?>" required>
            </div>

            <div class="mb-3">
                <label for="productDescription" class="form-label">Description</label>
                <textarea id="productDescription" name="description" class="form-control" rows="4"><?php echo escape($description); ?></textarea>
            </div>

            <div class="mb-3">
                <label for="productCategory" class="form-label">Category</label>
                <input type="text" id="productCategory" name="category" class="form-control" value="<?php echo escape($category); ?>" required>
            </div>

            <div class="mb-3">
                <label for="productPrice" class="form-label">Price (€)</label>
                <input type="number" id="productPrice" name="price" class="form-control" value="<?php echo escape($price); ?>" min="0.01" step="0.01" required>
            </div>

            <div class="mb-3">
                <label for="productPhoto" class="form-label">Product photo</label>
                <input type="file" id="productPhoto" name="product_photo" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                <div class="form-text">Use a JPG, PNG or WEBP image. Maximum file size: 4 MB.</div>
                <div id="photoPreview"></div>
            </div>

            <?php if ($imagePath !== '') { ?>
                <?php
                $currentPhotoPath = $imagePath;

                if (strpos($currentPhotoPath, 'http://') !== 0 && strpos($currentPhotoPath, 'https://') !== 0) {
                    $currentPhotoPath = '../' . $currentPhotoPath;
                }
                ?>
                <div class="current-photo-preview mb-3">
                    <p>Current photo</p>
                    <img src="<?php echo escape($currentPhotoPath); ?>" alt="Current product photo">
                </div>
            <?php } ?>

            <div class="form-check mb-3">
                <input type="checkbox" id="isFeatured" name="is_featured" class="form-check-input" value="1" <?php echo $isFeatured === 1 ? 'checked' : ''; ?>>
                <label for="isFeatured" class="form-check-label">Show this product on the homepage</label>
            </div>

            <div class="form-check mb-3">
                <input type="checkbox" id="isAvailable" name="is_available" class="form-check-input" value="1" <?php echo $isAvailable === 1 ? 'checked' : ''; ?>>
                <label for="isAvailable" class="form-check-label">Product is available in the menu</label>
            </div>

            <button type="submit" name="save_product" class="btn btn-orange w-100">Save product</button>
            <a href="products.php" class="btn btn-outline-secondary w-100 mt-2">Cancel</a>
        </form>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
