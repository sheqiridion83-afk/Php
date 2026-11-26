</main>

<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <a class="brand footer-brand" href="<?php echo escape($basePath); ?>index.php">
                <span class="brand-mark">W</span>
                <span>wallies<span class="brand-light">burgers</span></span>
            </a>
            <p>Good food, good people, no complicated stuff.</p>
        </div>

        <div>
            <h4>Explore</h4>
            <a href="<?php echo escape($basePath); ?>menu.php">Menu</a>
            <a href="<?php echo escape($basePath); ?>about.php">Our story</a>
            <a href="<?php echo escape($basePath); ?>contact.php">Contact</a>
        </div>

        <div>
            <h4>Opening hours</h4>
            <p>Monday – Sunday<br>11:00 – 23:00</p>
        </div>
    </div>

    <div class="footer-bottom">
        &copy; <?php echo date('Y'); ?> Wallies Burgers. Made fresh every day.
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="<?php echo escape($basePath); ?>assets/js/main.js"></script>
</body>
</html>
