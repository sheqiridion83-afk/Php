<?php
$basePath = $basePath ?? '';
$pageTitle = $pageTitle ?? 'Fresh burgers, good mood';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo escape($pageTitle); ?> | Wallies Burgers</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="<?php echo escape($basePath); ?>assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container nav-container">
        <a class="brand" href="<?php echo escape($basePath); ?>index.php">
            <span class="brand-mark">W</span>
            <span>wallies<span class="brand-light">burgers</span></span>
        </a>

        <button class="navbar-toggler mobile-menu-button" type="button" data-bs-toggle="collapse" data-bs-target="#walliesNavigation" aria-controls="walliesNavigation" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <nav class="collapse navbar-collapse main-nav" id="walliesNavigation">
            <a href="<?php echo escape($basePath); ?>index.php">Home</a>
            <a href="<?php echo escape($basePath); ?>menu.php">Our menu</a>
            <a href="<?php echo escape($basePath); ?>about.php">Our story</a>
            <a href="<?php echo escape($basePath); ?>contact.php">Contact</a>
            <a href="<?php echo escape($basePath); ?>admin/dashboard.php">Admin</a>
        </nav>

        <div class="nav-actions">
            <a class="cart-link" href="<?php echo escape($basePath); ?>cart.php">Cart <span><?php echo getCartQuantity(); ?></span></a>

            <?php if (isLoggedIn()) { ?>
                <a class="nav-account" href="<?php echo escape($basePath); ?>account.php">My account</a>
            <?php } else { ?>
                <a class="nav-account" href="<?php echo escape($basePath); ?>login.php">Sign in</a>
            <?php } ?>
        </div>
    </div>
</header>

<main>
    <div class="container message-area">
        <?php displayMessage(); ?>
    </div>
