<?php

/**
 * Portfolio page for Luqman Printers
 */

// Set page variables
$current_page = 'portfolio';
$page_title = 'Print Portfolio';
$additional_css = ['portfolio'];
$additional_js = [];

// Include config and functions
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Include header
include 'includes/header.php';

// Define printing categories and their products
$print_categories = [
    'offset' => [
        'title' => 'Offset Printing',
        'description' => "Our offset printing services deliver superior quality and consistency for large print runs. Using traditional printing methods with plates and rollers, we achieve rich colors, sharp details, and a professional finish that digital printing can't match. Ideal for brochures, business cards, and high-volume commercial printing needs.",
        'items' => [
            'Brochures',
            'Business Cards',
            'Booklets & Bindery',
            'Cards & Stationery',
            'Coupons & Vouchers',
            'Magazines & Catalogs',
            'Annual Reports',
            'Packaging Inserts'
        ]
    ],
    'digital' => [
        'title' => 'Digital Printing',
        'description' => "Our digital printing services offer quick turnarounds and cost-effective solutions for smaller print runs. With state-of-the-art equipment, we deliver vibrant colors, consistent quality, and the flexibility to personalize each piece. Perfect for on-demand printing, variable data, and short-run projects with tight deadlines.",
        'items' => [
            'Banners',
            'Direct Mailers',
            'Decals & Magnets',
            'Feather Flags',
            'Promotional Products',
            'Point-Of-Purchase Displays',
            'Custom Posters',
            'Event Signage'
        ]
    ],
    'recycled' => [
        'title' => 'Handmade & Recycled Items',
        'description' => "Our eco-friendly printing options feature handcrafted items made from recycled materials. We transform waste paper and materials into beautiful, functional products with minimal environmental impact. These unique items combine sustainability with creativity, perfect for environmentally-conscious businesses and special events.",
        'items' => [
            'Recycled Notepads',
            'Handcrafted Gift Boxes',
            'Eco-Friendly Packaging',
            'Paper Bag Crafts'
        ]
    ]
];

?>
<main>
    <div class="container">
        <div class="section-title">
            <h2>Print Portfolio</h2>
            <p>Explore our wide range of printing capabilities and services. At Luqman Printers, we deliver exceptional quality across offset, digital, and handmade recycled products.</p>
        </div>

        <div class="portfolio-header">
            <a href="quotation.php" class="btn">REQUEST A QUOTE</a>
        </div>

        <?php foreach ($print_categories as $category_key => $category): ?>
            <div class="category-section">
                <h2 class="category-title"><?php echo $category['title']; ?></h2>
                <p class="category-description"><?php echo $category['description']; ?></p>

                <!-- Display the category banner image if available -->
                <div class="category-banner">
                    <img src="assets/images/portfolio/<?php echo $category_key; ?>/banner-<?php echo $category_key; ?>.jpg" alt="<?php echo $category['title']; ?> Banner" onerror="this.onerror=null; this.src='assets/images/placeholder.jpg';">
                </div>

                <div class="print-items">
                    <?php foreach ($category['items'] as $item): ?>
                        <?php
                        // Create a clean filename for the image (lowercase, no spaces)
                        $image_filename = strtolower(str_replace([' ', '&', '-'], '_', $item));

                        // Default fallback images for each category
                        $fallback_images = [
                            'offset' => ['business-card-2.jpg', 'brochure-2.jpg'],
                            'digital' => ['poster-1.jpg', 'banner-1.jpg'],
                            'recycled' => ['notebook-1.jpg']
                        ];

                        // Get a random fallback image from the category
                        $random_fallback = $fallback_images[$category_key][array_rand($fallback_images[$category_key])];
                        ?>
                        <div class="print-item">
                            <div class="item-image">
                                <img src="assets/images/portfolio/<?php echo $category_key; ?>/<?php echo $image_filename; ?>.jpg"
                                    alt="<?php echo $item; ?>"
                                    onerror="this.onerror=null; this.src='assets/images/portfolio/<?php echo $category_key; ?>/<?php echo $random_fallback; ?>';">
                            </div>
                            <h3><?php echo $item; ?></h3>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</main>

<?php
// Include footer
include 'includes/footer.php';
?>