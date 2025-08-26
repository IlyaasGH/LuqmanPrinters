<?php
// Include necessary files
require_once 'includes/config.php';
require_once 'includes/database.php';
require_once 'includes/functions.php';

// Check if admin is logged in (simple check, would normally use proper authentication)
session_start();
$is_admin = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

// Handle login form
if (!$is_admin && isset($_POST['username']) && isset($_POST['password'])) {
    // Very simple authentication - in a real app, use proper authentication with password hashing
    if ($_POST['username'] === 'admin' && $_POST['password'] === 'admin123') {
        $_SESSION['admin_logged_in'] = true;
        $is_admin = true;
    } else {
        $login_error = "Invalid username or password";
    }
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin_contact.php');
    exit;
}

// Set page title
$page_title = 'Admin - Contact Messages';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 0;
            background: #f7f7f7;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        header {
            background: linear-gradient(135deg, #3a1c71, #d76d77);
            color: white;
            padding: 1rem;
            text-align: center;
            margin-bottom: 2rem;
        }

        h1 {
            margin: 0;
            font-size: 2rem;
        }

        .admin-panel {
            display: flex;
            min-height: calc(100vh - 200px);
        }

        .login-form {
            max-width: 400px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }

        button {
            background: linear-gradient(135deg, #3a1c71, #d76d77);
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: linear-gradient(135deg, #2c1556, #c05963);
        }

        .alert {
            padding: 10px 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        th,
        td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #f2f2f2;
            font-weight: 600;
        }

        tr:hover {
            background: #f9f9f9;
        }

        .filters {
            margin-bottom: 20px;
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .filters select {
            padding: 8px;
            border-radius: 4px;
            border: 1px solid #ddd;
        }

        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }

        .pagination a,
        .pagination span {
            display: inline-block;
            padding: 8px 14px;
            margin: 0 4px;
            border-radius: 4px;
            background: white;
            border: 1px solid #ddd;
            text-decoration: none;
            color: #333;
        }

        .pagination a:hover {
            background: #f2f2f2;
        }

        .pagination .active {
            background: #3a1c71;
            color: white;
        }

        .logout {
            position: absolute;
            top: 15px;
            right: 20px;
            color: white;
            text-decoration: none;
        }

        .view-details {
            color: #3a1c71;
            cursor: pointer;
            text-decoration: underline;
        }

        .message-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
        }

        .modal-content {
            background: white;
            width: 80%;
            max-width: 800px;
            margin: 50px auto;
            padding: 25px;
            border-radius: 8px;
            position: relative;
        }

        .close-modal {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 24px;
            cursor: pointer;
        }

        .message-details {
            margin-top: 15px;
        }

        .message-details dl {
            display: grid;
            grid-template-columns: 150px 1fr;
            gap: 10px;
        }

        .message-details dt {
            font-weight: 600;
        }
    </style>
</head>

<body>
    <header>
        <h1>Luqman Printers - Admin Panel</h1>
        <?php if ($is_admin): ?>
            <a href="?logout=1" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        <?php endif; ?>
    </header>

    <div class="container">
        <?php if (!$is_admin): ?>
            <!-- Login Form -->
            <div class="login-form">
                <h2>Admin Login</h2>

                <?php if (isset($login_error)): ?>
                    <div class="alert alert-danger">
                        <?php echo $login_error; ?>
                    </div>
                <?php endif; ?>

                <form action="" method="post">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>

                    <button type="submit">Login</button>
                </form>
            </div>
        <?php else: ?>
            <!-- Admin Dashboard -->
            <h2>Contact Form Submissions</h2>

            <?php
            try {
                $db = Database::getInstance();

                // Pagination settings
                $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                $limit = 10;
                $offset = ($page - 1) * $limit;

                // Filter settings
                $filter_type = isset($_GET['type']) ? $_GET['type'] : '';

                // Build query based on filters
                $where_clause = '';
                $params = [];
                $types = '';

                if (!empty($filter_type)) {
                    $where_clause = 'WHERE inquiry_type = ?';
                    $params[] = $filter_type;
                    $types = 's';
                }

                // Count total results
                $count_query = "SELECT COUNT(*) as total FROM contact_messages " . $where_clause;
                $count_result = $db->select($count_query, $types, $params);
                $total_records = $count_result[0]['total'];
                $total_pages = ceil($total_records / $limit);

                // Get messages for current page
                $query = "SELECT * FROM contact_messages " . $where_clause . " ORDER BY created_at DESC LIMIT ?, ?";
                $params[] = $offset;
                $params[] = $limit;
                $types .= 'ii';

                $messages = $db->select($query, $types, $params);

                // Get quote details for messages
                $message_ids = array_column($messages, 'id');
                $quote_details = [];

                if (!empty($message_ids)) {
                    $placeholders = implode(',', array_fill(0, count($message_ids), '?'));
                    $types = str_repeat('i', count($message_ids));

                    $quote_query = "SELECT * FROM quote_requests WHERE contact_message_id IN ($placeholders)";
                    $quotes = $db->select($quote_query, $types, $message_ids);

                    foreach ($quotes as $quote) {
                        $quote_details[$quote['contact_message_id']] = $quote;
                    }
                }
            ?>

                <!-- Filters -->
                <div class="filters">
                    <form action="" method="get">
                        <label for="type">Filter by Type:</label>
                        <select name="type" id="type" onchange="this.form.submit()">
                            <option value="">All Types</option>
                            <option value="general" <?php echo $filter_type === 'general' ? 'selected' : ''; ?>>General Inquiry</option>
                            <option value="quote" <?php echo $filter_type === 'quote' ? 'selected' : ''; ?>>Quote Request</option>
                            <option value="support" <?php echo $filter_type === 'support' ? 'selected' : ''; ?>>Technical Support</option>
                            <option value="feedback" <?php echo $filter_type === 'feedback' ? 'selected' : ''; ?>>Feedback</option>
                        </select>
                    </form>
                </div>

                <!-- Messages Table -->
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Date</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Type</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($messages)): ?>
                            <tr>
                                <td colspan="6" style="text-align: center;">No messages found</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($messages as $message): ?>
                                <tr>
                                    <td><?php echo $message['id']; ?></td>
                                    <td><?php echo date('M j, Y H:i', strtotime($message['created_at'])); ?></td>
                                    <td><?php echo htmlspecialchars($message['name']); ?></td>
                                    <td><?php echo htmlspecialchars($message['email']); ?></td>
                                    <td><?php echo ucfirst($message['inquiry_type']); ?></td>
                                    <td>
                                        <span class="view-details" data-id="<?php echo $message['id']; ?>">View Details</span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                    <div class="pagination">
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <?php if ($i == $page): ?>
                                <span class="active"><?php echo $i; ?></span>
                            <?php else: ?>
                                <a href="?page=<?php echo $i; ?>&type=<?php echo $filter_type; ?>"><?php echo $i; ?></a>
                            <?php endif; ?>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>

                <!-- Message Details Modal -->
                <div id="messageModal" class="message-modal">
                    <div class="modal-content">
                        <span class="close-modal">&times;</span>
                        <h3>Message Details</h3>
                        <div id="messageDetails" class="message-details">
                            <!-- Details will be loaded here dynamically -->
                        </div>
                    </div>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        // Get modal elements
                        const modal = document.getElementById('messageModal');
                        const modalDetails = document.getElementById('messageDetails');
                        const closeModal = document.querySelector('.close-modal');

                        // Get all view details links
                        const viewLinks = document.querySelectorAll('.view-details');

                        // Message details
                        const messages = <?php echo json_encode($messages); ?>;
                        const quoteDetails = <?php echo json_encode($quote_details); ?>;

                        // Add click event to view details links
                        viewLinks.forEach(link => {
                            link.addEventListener('click', function() {
                                const messageId = this.getAttribute('data-id');

                                // Find the message by ID
                                const message = messages.find(msg => msg.id == messageId);

                                if (message) {
                                    // Build the details HTML
                                    let detailsHtml = '<dl>';
                                    detailsHtml += `<dt>Name:</dt><dd>${message.name}</dd>`;
                                    detailsHtml += `<dt>Email:</dt><dd>${message.email}</dd>`;
                                    detailsHtml += `<dt>Phone:</dt><dd>${message.phone || 'Not provided'}</dd>`;
                                    detailsHtml += `<dt>Type:</dt><dd>${message.inquiry_type.charAt(0).toUpperCase() + message.inquiry_type.slice(1)}</dd>`;
                                    detailsHtml += `<dt>Date:</dt><dd>${new Date(message.created_at).toLocaleString()}</dd>`;
                                    detailsHtml += `<dt>Message:</dt><dd>${message.message.replace(/\n/g, '<br>')}</dd>`;

                                    // Add quote details if this is a quote request
                                    if (message.inquiry_type === 'quote' && quoteDetails[message.id]) {
                                        const quote = quoteDetails[message.id];
                                        detailsHtml += `<dt>Project Type:</dt><dd>${quote.project_type}</dd>`;
                                        detailsHtml += `<dt>Budget:</dt><dd>${quote.budget}</dd>`;
                                        detailsHtml += `<dt>Deadline:</dt><dd>${quote.deadline || 'Not specified'}</dd>`;
                                        detailsHtml += `<dt>Requirements:</dt><dd>${quote.requirements ? quote.requirements.replace(/\n/g, '<br>') : 'None provided'}</dd>`;
                                    }

                                    detailsHtml += '</dl>';
                                    modalDetails.innerHTML = detailsHtml;
                                    modal.style.display = 'block';
                                }
                            });
                        });

                        // Close modal when clicking X
                        closeModal.addEventListener('click', function() {
                            modal.style.display = 'none';
                        });

                        // Close modal when clicking outside
                        window.addEventListener('click', function(event) {
                            if (event.target == modal) {
                                modal.style.display = 'none';
                            }
                        });
                    });
                </script>

            <?php
            } catch (Exception $e) {
                echo '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>';
            }
            ?>
        <?php endif; ?>
    </div>
</body>

</html>