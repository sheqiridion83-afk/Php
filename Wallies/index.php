<?php
require_once 'config.php';
require_once 'includes/functions.php';

$pageTitle = 'Home';

$sql = "SELECT * FROM products WHERE is_available = 1 AND is_featured = 1 ORDER BY id DESC LIMIT 3";
$statement = $shopConnection->prepare($sql);
$statement->execute();
$featuredProducts = $statement->fetchAll();

$slideProducts = $shopConnection->query("SELECT * FROM products WHERE is_available = 1 ORDER BY is_featured DESC, id ASC LIMIT 3")->fetchAll();

include 'includes/header.php';
?>

<section class="hero-section">
    <div class="container hero-grid">
        <div class="hero-content">
            <p class="eyebrow">REAL FOOD. REAL GOOD.</p>
            <h1>Big flavour.<br><em>No boring bites.</em></h1>
            <p class="hero-description">Freshly grilled burgers, crispy fries and the kind of sauces you'll think about later.</p>

            <div class="hero-buttons">
                <a class="btn btn-orange" href="menu.php">Explore the menu <span>&rarr;</span></a>
                <a class="simple-link" href="about.php">A little about us</a>
            </div>

            <p class="fresh-note"><span></span> Made fresh when you order</p>
        </div>

        <div class="hero-picture-area">
            <div class="hero-circle"></div>
            <div id="walliesPhotoSlider" class="carousel slide burger-carousel" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <?php
                    $slideNumber = 0;
                    foreach ($slideProducts as $slideProduct) {
                        $activeClass = '';

                        if ($slideNumber === 0) {
                            $activeClass = 'active';
                        }
                        ?>
                        <div class="carousel-item <?php echo $activeClass; ?>">
                            <div class="hero-slide-content">
                                <?php if (!empty($slideProduct['image_path'])) { ?>
                                    <img src="<?php echo escape($slideProduct['image_path']); ?>" alt="<?php echo escape($slideProduct['name']); ?>" class="hero-product-image">
                                <?php } else { ?>
                                    <div class="hero-food-placeholder">🍔</div>
                                <?php } ?>
                                <div class="hero-product-caption">
                                    <strong><?php echo escape($slideProduct['name']); ?></strong>
                                    <span><?php echo formatPrice($slideProduct['price']); ?></span>
                                </div>
                            </div>
                        </div>
                        <?php
                        $slideNumber++;
                    }
                    ?>
                </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#walliesPhotoSlider" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#walliesPhotoSlider" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
            <div class="hero-sticker">THE<br>GOOD<br>STUFF</div>
        </div>
    </div>
</section>

<section class="section container">
    <div class="section-heading">
        <div>
            <p class="eyebrow">THE CROWD FAVOURITES</p>
            <h2>Meet your new <em>usual.</em></h2>
        </div>
        <a class="simple-link" href="menu.php">See the full menu &rarr;</a>
    </div>

    <div class="row g-4">
        <?php
        if (count($featuredProducts) > 0) {
            foreach ($featuredProducts as $product) {
                ?>
                <div class="col-md-4">
                    <div class="product-card h-100">
                        <a class="product-picture" href="product.php?id=<?php echo (int)$product['id']; ?>">
                            <?php if (!empty($product['image_path'])) { ?>
                                <img src="<?php echo escape($product['image_path']); ?>" alt="<?php echo escape($product['name']); ?>">
                            <?php } else { ?>
                                <span class="food-placeholder">🍔</span>
                            <?php } ?>
                            <small>WALLIES PICK</small>
                        </a>
                        <div class="product-info">
                            <div>
                                <h3><?php echo escape($product['name']); ?></h3>
                                <p><?php echo escape($product['description']); ?></p>
                            </div>
                            <strong><?php echo formatPrice($product['price']); ?></strong>
                        </div>
                        <a class="product-card-link" href="product.php?id=<?php echo (int)$product['id']; ?>">View burger <span>&rarr;</span></a>
                    </div>
                </div>
                <?php
            }
        } else {
            ?>
            <div class="col-12">
                <div class="alert alert-info">Featured products will appear here when they are added in the dashboard.</div>
            </div>
            <?php
        }
        ?>
    </div>
</section>

<section class="text-strip">
    <div>GOOD BURGERS &nbsp; • &nbsp; GOOD MOOD &nbsp; • &nbsp; GOOD BURGERS &nbsp; • &nbsp; GOOD MOOD</div>
</section>

<section class="visit-section">
    <div class="container visit-content">
        <div>
            <p class="eyebrow">HUNGRY YET?</p>
            <h2>Your next favourite<br>is one click away.</h2>
        </div>
        <a class="btn btn-dark-custom" href="menu.php">Order something good &rarr;</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
