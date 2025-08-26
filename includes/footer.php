<?php

/**
 * Footer template for Luqman Printers
 */
?>
<footer>
    <div class="container">
        <div class="footer-content">
            <div class="footer-col">
                <h3>About Luqman Printers</h3>
                <p>We are a premier printing service provider committed to quality, innovation, and customer satisfaction. With years of experience, we deliver exceptional printing solutions for businesses and individuals.</p>
            </div>
            <div class="footer-col">
                <h3>Quick Links</h3>
                <ul class="footer-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="index.php#services">Services</a></li>
                    <li><a href="portfolio.php">Portfolio</a></li>
                    <li><a href="index.php#about">About Us</a></li>
                    <li><a href="index.php#contact">Contact Us</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Contact Information</h3>
                <ul class="footer-links">
                    <li><i class="fas fa-map-marker-alt"></i> 123 Printing Avenue, Creative District</li>
                    <li><i class="fas fa-phone"></i> +1 (555) 123-4567</li>
                    <li><i class="fas fa-envelope"></i> info@luqmanprinters.com</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> Luqman Printers. All Rights Reserved.</p>
        </div>
    </div>
</footer>

<script src="assets/js/main.js"></script>
<?php if (isset($additional_js)) {
    foreach ($additional_js as $js) { ?>
        <script src="assets/js/<?php echo $js; ?>.js"></script>
<?php }
} ?>
</body>

</html>