<?php

/**
 * Header template for Luqman Printers
 */
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - Luqman Printers' : 'Luqman Printers - Professional Printing Services'; ?></title>

    <!-- Favicon -->
    <link rel="icon" href="assets/images/favicon/LP_logo1.jpg" type="image/jpeg">
    <link rel="shortcut icon" href="assets/images/favicon/LP_logo1.jpg" type="image/jpeg">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Montserrat:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <?php if (isset($additional_css)) {
        foreach ($additional_css as $css) { ?>
            <link rel="stylesheet" href="assets/css/<?php echo $css; ?>.css">
    <?php }
    } ?>
</head>

<body>
    <header>
        <div class="container">
            <nav>
                <div class="logo"><img src="logo.png" alt="LP Logo" style="margin-right: 10px; max-width: 15%;">Luqman Printers</div>
                <ul>
                    <li><a href="index.py#home" <?php echo ($current_page == 'home') ? 'class="active"' : ''; ?>>Home</a></li>
                    <li><a href="index.py#services" <?php echo ($current_page == 'services') ? 'class="active"' : ''; ?>>Services</a></li>
                    <li><a href="portfolio.php" <?php echo ($current_page == 'portfolio') ? 'class="active"' : ''; ?>>Portfolio</a></li>
                    <li><a href="creative_design.php" <?php echo ($current_page == 'creative_design') ? 'class="active"' : ''; ?>>Creative Designs</a></li>
                    <li><a href="index.py#testimonials" <?php echo ($current_page == 'testimonials') ? 'class="active"' : ''; ?>>Testimonials</a></li>
                    <li><a href="index.py#about" <?php echo ($current_page == 'about') ? 'class="active"' : ''; ?>>About Us</a></li>
                    <li><a href="index.py#contact" <?php echo ($current_page == 'contact') ? 'class="active"' : ''; ?>>Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>