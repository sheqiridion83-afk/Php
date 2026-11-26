<?php
require_once 'config.php';
require_once 'includes/functions.php';

$pageTitle = 'Our story';
include 'includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <p class="eyebrow">A LITTLE ABOUT US</p>
        <h1>Not just a <em>burger place.</em></h1>
        <p>We are here for the good bites and the good moments around them.</p>
    </div>
</section>

<section class="section container story-layout">
    <div class="story-photo">
        <img src="https://images.unsplash.com/photo-1595255673620-8b962c73ce8b?auto=format&fit=crop&w=1200&q=85" alt="Real burger, fries and milkshake food photograph">
    </div>

    <div class="story-content">
        <p class="eyebrow">THE WALLIES WAY</p>
        <h2>Simple ingredients.<br><em>Big personality.</em></h2>
        <p>Wallies Burgers started with one idea: make the kind of burger you actually look forward to eating. We keep our menu focused, prepare orders fresh and believe a good meal can turn an ordinary day around.</p>
        <p>Whether you are grabbing lunch, sharing fries or treating yourself after a long day, there is a place for you at our table.</p>
        <a class="btn btn-orange" href="menu.php">Find your favourite &rarr;</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
