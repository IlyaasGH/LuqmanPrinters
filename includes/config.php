<?php

/**
 * Configuration file for Luqman Printers
 */

// Site settings
define('SITE_NAME', 'Luqman Printers');
define('SITE_URL', 'http://localhost/LuqmanPrinters/');
define('SITE_EMAIL', 'info@luqmanprinters.com');
define('SITE_PHONE', '+1 (555) 123-4567');
define('SITE_ADDRESS', '123 Printing Avenue, Creative District');

// Database settings (if needed in the future)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'luqman_printers');

// Email settings (for contact form)
define('SMTP_HOST', 'smtp.example.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'no-reply@luqmanprinters.com');
define('SMTP_PASS', 'your-password');

// File upload settings
define('UPLOAD_DIR', 'uploads/');
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5MB

/**
 * Helper Functions
 */

// Sanitize input
function sanitize_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Generate page title
function get_page_title($title = '')
{
    if (empty($title)) {
        return SITE_NAME;
    } else {
        return $title . ' - ' . SITE_NAME;
    }
}

// Asset URL helper
function asset_url($path)
{
    return SITE_URL . 'assets/' . $path;
}

// Get current year
function current_year()
{
    return date('Y');
}
