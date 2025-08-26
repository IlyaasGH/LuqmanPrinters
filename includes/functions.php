<?php

/**
 * Utility functions for Luqman Printers
 */

/**
 * Handle form submissions, store in database, and send email
 * 
 * @param string $name Sender's name
 * @param string $email Sender's email
 * @param string $subject Email subject
 * @param string $content Email content
 * @return boolean True if successful, false otherwise
 */
function send_contact_form($name, $email, $subject, $content)
{
    // Validate required fields
    if (empty($name) || empty($email) || empty($content)) {
        return false;
    }

    // Parse the content to extract form data
    $lines = explode("\n", $content);
    $form_data = [];

    foreach ($lines as $line) {
        if (strpos($line, ':') !== false) {
            list($key, $value) = explode(':', $line, 2);
            $form_data[trim($key)] = trim($value);
        }
    }

    // Get inquiry type from the content
    $inquiry_type = $form_data['Inquiry Type'] ?? 'general';
    $phone = $form_data['Phone'] ?? '';
    $message = $form_data['Message'] ?? '';

    // Get quote details if available
    $project_type = $form_data['Project Type'] ?? '';
    $budget = $form_data['Budget'] ?? '';
    $deadline = $form_data['Deadline'] ?? '';
    $requirements = $form_data['Requirements'] ?? '';

    try {
        // Include database class if not already included
        require_once 'database.php';
        $db = Database::getInstance();

        // Store contact message in database
        $query = "INSERT INTO contact_messages (name, email, phone, inquiry_type, message) VALUES (?, ?, ?, ?, ?)";
        $contact_id = $db->insert($query, "sssss", [$name, $email, $phone, $inquiry_type, $message]);

        // Store quote request if applicable
        if ($inquiry_type === 'quote' && !empty($project_type) && !empty($budget)) {
            $query = "INSERT INTO quote_requests (contact_message_id, project_type, budget, deadline, requirements) 
                      VALUES (?, ?, ?, ?, ?)";
            $db->insert($query, "issss", [$contact_id, $project_type, $budget, $deadline, $requirements]);
        }

        // Email headers
        $headers = "From: " . $name . " <" . $email . ">\r\n";
        $headers .= "Reply-To: " . $email . "\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

        // Email content
        $email_content = '<html><body>';
        $email_content .= '<h2>' . $subject . '</h2>';
        $email_content .= '<p><strong>Name:</strong> ' . $name . '</p>';
        $email_content .= '<p><strong>Email:</strong> ' . $email . '</p>';
        $email_content .= '<p><strong>Phone:</strong> ' . $phone . '</p>';
        $email_content .= '<p><strong>Inquiry Type:</strong> ' . $inquiry_type . '</p>';
        $email_content .= '<p><strong>Message:</strong><br>' . nl2br($message) . '</p>';

        // Add quote details if available
        if ($inquiry_type === 'quote') {
            $email_content .= '<h3>Quote Details:</h3>';
            $email_content .= '<p><strong>Project Type:</strong> ' . $project_type . '</p>';
            $email_content .= '<p><strong>Budget:</strong> ' . $budget . '</p>';
            $email_content .= '<p><strong>Deadline:</strong> ' . $deadline . '</p>';
            $email_content .= '<p><strong>Requirements:</strong><br> ' . nl2br($requirements) . '</p>';
        }

        $email_content .= '</body></html>';

        // Send email
        $to = SITE_EMAIL;
        return mail($to, $subject, $email_content, $headers);
    } catch (Exception $e) {
        error_log("Contact form error: " . $e->getMessage());
        return false;
    }
}

/**
 * Generate breadcrumbs
 * 
 * @param array $items Breadcrumb items array [title => url]
 * @return string HTML breadcrumbs
 */
function generate_breadcrumbs($items)
{
    $html = '<div class="breadcrumbs"><div class="container">';
    $html .= '<ul>';
    $html .= '<li><a href="index.py">Home</a></li>';

    $count = count($items);
    $i = 0;

    foreach ($items as $title => $url) {
        $i++;
        if ($i == $count) {
            // Last item (current page)
            $html .= '<li>' . $title . '</li>';
        } else {
            $html .= '<li><a href="' . $url . '">' . $title . '</a></li>';
        }
    }

    $html .= '</ul>';
    $html .= '</div></div>';

    return $html;
}
