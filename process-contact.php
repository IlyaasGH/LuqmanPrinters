<?php

/**
 * Contact form processor for Luqman Printers
 */

// Include config and functions
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Initialize response
$response = [
    'success' => false,
    'message' => 'An error occurred while processing your request.'
];

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitize and validate form data
    $name = isset($_POST['name']) ? sanitize_input($_POST['name']) : '';
    $email = isset($_POST['email']) ? sanitize_input($_POST['email']) : '';
    $subject = isset($_POST['subject']) ? sanitize_input($_POST['subject']) : 'New Contact Form Submission';
    $message = isset($_POST['message']) ? sanitize_input($_POST['message']) : '';

    // Basic validation
    if (empty($name)) {
        $response['message'] = 'Please enter your name.';
    } elseif (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = 'Please enter a valid email address.';
    } elseif (empty($message)) {
        $response['message'] = 'Please enter your message.';
    } else {
        // All validation passed, process the form
        if (send_contact_form($_POST)) {
            $response['success'] = true;
            $response['message'] = 'Thank you! Your message has been sent successfully.';
        } else {
            $response['message'] = 'Sorry, there was an error sending your message. Please try again later.';
        }
    }
}

// Handle AJAX request
if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// Handle regular form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Set flash message
    session_start();
    $_SESSION['form_response'] = $response;

    // Redirect back to contact form
    header('Location: index.php#contact');
    exit;
}
