<?php

/**
 * Quotation Request page for Luqman Printers
 */

// Set page variables
$current_page = 'quotation';
$page_title = 'Request a Quotation';

// Include config and functions
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Include header
include 'includes/header.php';

// Initialize variables for form fields
$name = $email = $phone = $message = '';
$project_type = $budget = $deadline = $requirements = '';

// Pre-select project type if service param is set
if (isset($_GET['service']) && !$form_submitted) {
    $service = strtolower(trim($_GET['service']));
    if ($service === 'logo') {
        $project_type = 'Business Cards';
    } elseif ($service === 'graphic') {
        $project_type = 'Custom';
    } elseif ($service === 'recycled') {
        $project_type = 'Custom';
    }
}
$form_submitted = false;
$form_error = '';
$form_success = '';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form_submitted = true;

    // Get form fields
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $project_type = $_POST['project_type'] ?? '';
    $budget = $_POST['budget'] ?? '';
    $deadline = $_POST['deadline'] ?? '';
    $requirements = $_POST['requirements'] ?? '';
    $message = $_POST['message'] ?? '';

    // Validate form fields
    $errors = [];

    if (empty($name)) {
        $errors[] = 'Name is required';
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email is required';
    }

    if (empty($project_type)) {
        $errors[] = 'Project type is required';
    }

    if (empty($budget)) {
        $errors[] = 'Budget information is required';
    }

    if (empty($message)) {
        $errors[] = 'Message is required';
    }

    // If no errors, process the form
    if (empty($errors)) {
        // Build message content
        $content = "Name: $name\n";
        $content .= "Email: $email\n";
        $content .= "Phone: $phone\n";
        $content .= "Inquiry Type: quote\n";
        $content .= "Message: $message\n";
        $content .= "\n--- Quote Request Details ---\n";
        $content .= "Project Type: $project_type\n";
        $content .= "Budget: $budget\n";
        $content .= "Deadline: $deadline\n";
        $content .= "Requirements: $requirements\n";

        // Send email (using function from functions.php)
        $subject = 'Quote Request from Website';

        // Check if the send_contact_form function exists
        if (function_exists('send_contact_form')) {
            // The function has been updated to store form data in the database and send email
            $sent = send_contact_form($name, $email, $subject, $content);

            if ($sent) {
                $form_success = 'Your quotation request has been sent successfully and stored in our database. We will get back to you soon with pricing details!';
                // Reset form fields after successful submission
                $name = $email = $phone = $message = '';
                $project_type = $budget = $deadline = $requirements = '';
            } else {
                $form_error = 'There was an error processing your request. Please try again later or contact us directly.';
            }
        } else {
            // Fallback if function doesn't exist
            $form_success = 'Your quotation request has been received. We will get back to you soon with pricing details!';
        }
    } else {
        $form_error = 'Please correct the following errors: ' . implode(', ', $errors);
    }
}
?>

<!-- Add inline CSS styles -->
<style>
    /**
 * Quotation page styles for Luqman Printers
 * August 20, 2025
 */

    /* Base styles */
    body {
        font-family: "Poppins", Arial, sans-serif;
        line-height: 1.6;
    }

    p {
        margin-bottom: 10px;
        color: #333;
    }

    /* Container */
    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 15px;
    }

    /* Breadcrumbs */
    .breadcrumbs {
        margin-bottom: 2rem;
        background-color: #f5f5f5;
    }

    .breadcrumbs ul {
        display: flex;
        list-style: none;
        padding: 0.5rem 1rem;
        margin: 0;
    }

    .breadcrumbs li {
        margin-right: 10px;
    }

    .breadcrumbs li a {
        color: #3a1c71;
        text-decoration: none;
    }

    .breadcrumbs li a:hover {
        text-decoration: underline;
    }

    .breadcrumbs li:not(:last-child):after {
        content: ">";
        margin-left: 10px;
        color: #888;
    }

    /* Section title */
    .section-title {
        text-align: center;
        margin-bottom: 2rem;
    }

    .section-title h2 {
        color: #3a1c71;
        font-size: 2.5em;
        margin-bottom: 15px;
        position: relative;
        display: inline-block;
    }

    .section-title h2:after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 100px;
        height: 3px;
        background: linear-gradient(135deg, #3a1c71, #d76d77);
    }

    .section-title p {
        color: #666;
        font-size: 1.1em;
        max-width: 800px;
        margin: 0 auto;
    }

    /* Heading styles */
    h1 {
        color: #3a1c71;
        margin-bottom: 15px;
        font-size: 2.5em;
    }

    h2 {
        color: #3a1c71;
        margin-top: 30px;
        margin-bottom: 15px;
        font-size: 2em;
    }

    h3 {
        color: #d76d77;
        margin-top: 20px;
        margin-bottom: 10px;
        font-size: 1.5em;
    }

    /* Quotation form section */
    .quotation-section {
        margin-bottom: 30px;
    }

    .form-container {
        display: flex;
        flex-wrap: wrap;
        gap: 2rem;
    }

    .form-left {
        flex: 1;
        min-width: 300px;
    }

    .form-right {
        flex: 1;
        min-width: 300px;
        padding: 20px;
        background-color: #f9f9f9;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    /* Form styling */
    form {
        margin-top: 20px;
        margin-bottom: 30px;
        background-color: #f9f9f9;
        padding: 25px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .form-field {
        margin-bottom: 20px;
    }

    label {
        font-weight: 600;
        color: #333;
        display: block;
        margin-bottom: 5px;
    }

    /* Mark required fields */
    label:after {
        content: "*";
        color: #d76d77;
        margin-left: 3px;
    }

    label[for="phone"]:after,
    label[for="deadline"]:after {
        content: "";
    }

    input[type="text"],
    input[type="email"],
    input[type="tel"],
    input[type="date"],
    select,
    textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
        box-sizing: border-box;
        margin-bottom: 15px;
        font-family: inherit;
        font-size: 1em;
        transition: border-color 0.3s;
    }

    input[type="text"]:focus,
    input[type="email"]:focus,
    input[type="tel"]:focus,
    input[type="date"]:focus,
    select:focus,
    textarea:focus {
        border-color: #d76d77;
        outline: none;
        box-shadow: 0 0 5px rgba(215, 109, 119, 0.3);
    }

    textarea {
        height: 150px;
        resize: vertical;
    }

    button[type="submit"] {
        background: linear-gradient(135deg, #3a1c71, #d76d77);
        color: white;
        padding: 12px 25px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 16px;
        font-weight: bold;
        letter-spacing: 1px;
        transition: background 0.3s;
    }

    button[type="submit"]:hover {
        background: linear-gradient(135deg, #2c1556, #c05963);
    }

    /* Quote fields */
    .quote-fields {
        background-color: #f5f5f5;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        border-left: 4px solid #d76d77;
    }

    /* Icon styling */
    .fas {
        color: #d76d77;
        width: 25px;
        text-align: center;
        margin-right: 10px;
    }

    /* Success and error messages */
    .alert {
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 4px;
    }

    .alert-success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .alert-danger {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    /* Project types list */
    .project-types {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 1rem;
        margin: 2rem 0;
    }

    .project-type-card {
        background: #fff;
        padding: 1.5rem;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        text-align: center;
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .project-type-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .project-type-card i {
        font-size: 2.5rem;
        margin-bottom: 1rem;
        display: block;
    }

    .project-info {
        margin: 2rem 0;
        padding: 1.5rem;
        background-color: #f0f4ff;
        border-radius: 8px;
        border-left: 4px solid #3a1c71;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        h1 {
            font-size: 2em;
        }

        form {
            padding: 15px;
        }

        .form-container {
            flex-direction: column;
        }

        .project-types {
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        }
    }
</style>

<?php
// Set breadcrumbs
$breadcrumbs = [
    'Request Quotation' => 'quotation.php'
];

// Generate breadcrumbs
echo generate_breadcrumbs($breadcrumbs);
?>

<main>
    <div class="container">
        <div class="section-title">
            <h2>Request a Quotation</h2>
            <p>Get precise pricing for your printing project with our quick quote system</p>
        </div>

        <?php if ($form_success): ?>
            <div class="alert alert-success" role="alert">
                <?php echo $form_success; ?>
            </div>
        <?php endif; ?>

        <?php if ($form_error): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo $form_error; ?>
            </div>
        <?php endif; ?>

        <div class="project-info">
            <h3><i class="fas fa-info-circle"></i> How Our Quotation Process Works</h3>
            <p>Fill out the form below with as much detail as possible. Our team will review your requirements and provide an accurate quote within 24 hours. For urgent requests, please call us directly.</p>
        </div>

        <div class="project-types">
            <div class="project-type-card">
                <i class="fas fa-id-card"></i>
                <h4>Business Cards</h4>
                <p>Premium quality cards with various finishes</p>
            </div>
            <div class="project-type-card">
                <i class="fas fa-book-open"></i>
                <h4>Brochures</h4>
                <p>Bi-fold, tri-fold or custom brochures</p>
            </div>
            <div class="project-type-card">
                <i class="fas fa-file-alt"></i>
                <h4>Flyers</h4>
                <p>Single-page promotional materials</p>
            </div>
            <div class="project-type-card">
                <i class="fas fa-image"></i>
                <h4>Posters</h4>
                <p>Large format posters in various sizes</p>
            </div>
            <div class="project-type-card">
                <i class="fas fa-flag"></i>
                <h4>Banners</h4>
                <p>Indoor and outdoor advertising banners</p>
            </div>
            <div class="project-type-card">
                <i class="fas fa-palette"></i>
                <h4>Custom Projects</h4>
                <p>Special requirements and unique designs</p>
            </div>
        </div>

        <div class="quotation-section">
            <h2>Fill in Your Project Details</h2>
            <div class="form-container">
                <div class="form-left">
                    <form id="quotationForm" method="post" action="">
                        <div class="form-field">
                            <label for="name">Your Name</label>
                            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" required>
                        </div>

                        <div class="form-field">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                        </div>

                        <div class="form-field">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>">
                        </div>

                        <div class="form-field">
                            <label for="project_type">Project Type</label>
                            <select id="project_type" name="project_type" required>
                                <option value="" <?php echo empty($project_type) ? 'selected' : ''; ?>>Select Project Type</option>
                                <option value="Business Cards" <?php echo $project_type === 'Business Cards' ? 'selected' : ''; ?>>Business Cards</option>
                                <option value="Brochures" <?php echo $project_type === 'Brochures' ? 'selected' : ''; ?>>Brochures</option>
                                <option value="Flyers" <?php echo $project_type === 'Flyers' ? 'selected' : ''; ?>>Flyers</option>
                                <option value="Posters" <?php echo $project_type === 'Posters' ? 'selected' : ''; ?>>Posters</option>
                                <option value="Banners" <?php echo $project_type === 'Banners' ? 'selected' : ''; ?>>Banners</option>
                                <option value="Custom" <?php echo $project_type === 'Custom' ? 'selected' : ''; ?>>Custom Project</option>
                            </select>
                        </div>

                        <div class="form-field">
                            <label for="budget">Budget Range</label>
                            <select id="budget" name="budget" required>
                                <option value="" <?php echo empty($budget) ? 'selected' : ''; ?>>Select Budget Range</option>
                                <option value="Under PKR 5,000" <?php echo $budget === 'Under PKR 5,000' ? 'selected' : ''; ?>>Under PKR 5,000</option>
                                <option value="PKR 5,000 - 15,000" <?php echo $budget === 'PKR 5,000 - 15,000' ? 'selected' : ''; ?>>PKR 5,000 - 15,000</option>
                                <option value="PKR 15,000 - 30,000" <?php echo $budget === 'PKR 15,000 - 30,000' ? 'selected' : ''; ?>>PKR 15,000 - 30,000</option>
                                <option value="PKR 30,000 - 50,000" <?php echo $budget === 'PKR 30,000 - 50,000' ? 'selected' : ''; ?>>PKR 30,000 - 50,000</option>
                                <option value="PKR 50,000+" <?php echo $budget === 'PKR 50,000+' ? 'selected' : ''; ?>>PKR 50,000+</option>
                            </select>
                        </div>

                        <div class="form-field">
                            <label for="deadline">Deadline</label>
                            <input type="date" id="deadline" name="deadline" value="<?php echo htmlspecialchars($deadline); ?>">
                        </div>

                        <div class="form-field">
                            <label for="requirements">Project Specifications</label>
                            <textarea id="requirements" name="requirements" rows="3" placeholder="Size, quantity, paper type, finishing, etc."><?php echo htmlspecialchars($requirements); ?></textarea>
                        </div>

                        <div class="form-field">
                            <label for="message">Additional Information</label>
                            <textarea id="message" name="message" rows="5" required placeholder="Describe your project in detail..."><?php echo htmlspecialchars($message); ?></textarea>
                        </div>

                        <button type="submit"><i class="fas fa-paper-plane"></i> Submit Quote Request</button>
                    </form>
                </div>

                <div class="form-right">
                    <h3>Why Choose Us</h3>
                    <p><i class="fas fa-check-circle"></i> Quick turnaround times</p>
                    <p><i class="fas fa-check-circle"></i> Competitive pricing</p>
                    <p><i class="fas fa-check-circle"></i> High-quality materials</p>
                    <p><i class="fas fa-check-circle"></i> Professional design assistance</p>
                    <p><i class="fas fa-check-circle"></i> Eco-friendly printing options</p>

                    <h3>Need Help?</h3>
                    <p>If you need assistance with your quote, please contact us:</p>
                    <p><i class="fas fa-phone"></i> +92 300 1234567</p>
                    <p><i class="fas fa-envelope"></i> quotes@luqmanprinters.com</p>

                    <h3>Quote Response Time</h3>
                    <p>Standard projects: Within 24 hours</p>
                    <p>Complex projects: 1-2 business days</p>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add any JavaScript needed for the quotation form
        const projectSelect = document.getElementById('project_type');
        const requirementsField = document.getElementById('requirements');

        projectSelect.addEventListener('change', function() {
            // You could add specific placeholder text based on project type
            if (this.value === 'Business Cards') {
                requirementsField.placeholder = "Dimensions, paper weight, single/double sided, quantity, special finishes (glossy, matte, etc.)";
            } else if (this.value === 'Brochures') {
                requirementsField.placeholder = "Size, number of pages, paper type, folding style, quantity";
            } else if (this.value === 'Flyers') {
                requirementsField.placeholder = "Size, single/double sided, paper type, quantity";
            } else if (this.value === 'Posters') {
                requirementsField.placeholder = "Dimensions, paper type, finish, quantity";
            } else if (this.value === 'Banners') {
                requirementsField.placeholder = "Dimensions, material, indoor/outdoor, grommets/pole pockets, quantity";
            } else if (this.value === 'Custom') {
                requirementsField.placeholder = "Please describe your custom project in detail including size, materials, quantity, etc.";
            }
        });
    });
</script>

<?php include 'includes/footer.php'; ?>