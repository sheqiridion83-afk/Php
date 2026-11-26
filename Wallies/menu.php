<?php
require_once 'config.php';
require_once 'includes/functions.php';

$pageTitle = 'Our menu';
$search = '';
$category = '';
$maximumPrice = 25;

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

if (isset($_GET['category'])) {
    $category = trim($_GET['category']);
}

if (isset($_GET['maximum_price'])) {
    $maximumPrice = (float)$_GET['maximum_price'];
}

$sql = "SELECT * FROM products WHERE is_available = 1 AND price <= :maximum_price";
$parameters = [];
$parameters[':maximum_price'] = $maximumPrice;

if ($search !== '') {
    $sql .= " AND (name LIKE :search_name OR description LIKE :search_description)";
    $parameters[':search_name'] = '%' . $search . '%';
    $parameters[':search_description'] = '%' . $search . '%';
}

if ($category !== '') {
    $sql .= " AND category = :category";
    $parameters[':category'] = $category;
}

$sql .= " ORDER BY category ASC, name ASC";
$statement = $shopConnection->prepare($sql);
$statement->execute($parameters);
$products = $statement->fetchAll();

$categoryStatement = $shopConnection->prepare("SELECT DISTINCT category FROM products WHERE is_available = 1 ORDER BY category ASC");
$categoryStatement->execute();
$categories = $categoryStatement->fetchAll(PDO::FETCH_COLUMN);

include 'includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <p class="eyebrow">MADE FOR YOUR CRAVINGS</p>
        <h1>The <em>menu.</em></h1>
        <p>Find your favourite. Or find a new one.</p>
    </div>
</section>

<section class="section container">
    <form class="menu-filter-form" method="get" action="menu.php">
        <div class="row g-3 align-items-end">
            <div class="col-lg-4 col-md-6">
                <label for="search" class="form-label">Search products</label>
                <input type="search" name="search" id="search" class="form-control" placeholder="Search the menu..." value="<?php echo escape($search); ?>">
            </div>

            <div class="col-lg-3 col-md-6">
                <label for="category" class="form-label">Category</label>
                <select name="category" id="category" class="form-select">
                    <option value="">All categories</option>
                    <?php
                    foreach ($categories as $categoryName) {
                        $selected = '';

                        if ($category === $categoryName) {
                            $selected = 'selected';
                        }
                        ?>
                        <option value="<?php echo escape($categoryName); ?>" <?php echo $selected; ?>>
                            <?php echo escape($categoryName); ?>
                        </option>
                        <?php
                    }
                    ?>
                </select>
            </div>

            <div class="col-lg-3 col-md-8">
                <label for="maximumPrice" class="form-label">Maximum price: <strong id="priceValue">€<?php echo number_format($maximumPrice, 2); ?></strong></label>
                <input type="range" name="maximum_price" id="maximumPrice" class="form-range" min="2" max="25" step="0.50" value="<?php echo escape($maximumPrice); ?>">
            </div>

            <div class="col-lg-2 col-md-4">
                <button type="submit" class="btn btn-orange w-100">Filter menu</button>
            </div>
        </div>
    </form>

    <div class="menu-results-heading">
        <h2>Something delicious</h2>
        <p><?php echo count($products); ?> product(s) found</p>
    </div>

    <div class="row g-4">
        <?php
        if (count($products) > 0) {
            foreach ($products as $product) {
                ?>
                <div class="col-lg-4 col-md-6">
                    <div class="product-card h-100">
                        <a class="product-picture" href="product.php?id=<?php echo (int)$product['id']; ?>">
                            <?php if (!empty($product['image_path'])) { ?>
                                <img src="<?php echo escape($product['image_path']); ?>" alt="<?php echo escape($product['name']); ?>">
                            <?php } else { ?>
                                <span class="food-placeholder">🍔</span>
                            <?php } ?>
                            <?php if ($product['is_featured'] == 1) { ?>
                                <small>WALLIES PICK</small>
                            <?php } ?>
                        </a>
                        <div class="product-info">
                            <div>
                                <h3><?php echo escape($product['name']); ?></h3>
                                <p><?php echo escape($product['description']); ?></p>
                            </div>
                            <strong><?php echo formatPrice($product['price']); ?></strong>
                        </div>
                        <a class="product-card-link" href="product.php?id=<?php echo (int)$product['id']; ?>">View details <span>&rarr;</span></a>
                    </div>
                </div>
                <?php
            }
        } else {
            ?>
            <div class="col-12">
                <div class="empty-state">
                    <div class="empty-icon">🍔</div>
                    <h2>No products found</h2>
                    <p>Try changing your search, category or maximum price.</p>
                    <a href="menu.php" class="btn btn-orange">Clear filters</a>
                </div>
            </div>
            <?php
        }
        ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
