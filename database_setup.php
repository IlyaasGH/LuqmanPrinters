<?php

/**
 * Database Setup Script for Luqman Printers
 * 
 * This script will create the necessary database and tables for the contact form
 */

// Include configuration
require_once 'includes/config.php';

// Connect to MySQL without selecting a database
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS);

// Check connection
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Create database if it doesn't exist
$mysqli->query("CREATE DATABASE IF NOT EXISTS " . DB_NAME);
echo "Database created or already exists.<br>";

// Select the database
$mysqli->select_db(DB_NAME);

// Create tables
$tables = [
    // Contact messages table
    "CREATE TABLE IF NOT EXISTS contact_messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        phone VARCHAR(20),
        inquiry_type ENUM('general', 'quote', 'support', 'feedback') NOT NULL,
        message TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",

    // Quote requests table
    "CREATE TABLE IF NOT EXISTS quote_requests (
        id INT AUTO_INCREMENT PRIMARY KEY,
        contact_message_id INT NOT NULL,
        project_type VARCHAR(50) NOT NULL,
        budget VARCHAR(50) NOT NULL,
        deadline DATE,
        requirements TEXT,
        FOREIGN KEY (contact_message_id) REFERENCES contact_messages(id) ON DELETE CASCADE
    )",

    // Create indexes
    "CREATE INDEX IF NOT EXISTS idx_inquiry_type ON contact_messages(inquiry_type)",
    "CREATE INDEX IF NOT EXISTS idx_created_at ON contact_messages(created_at)"
];

// Execute queries
$success = true;
foreach ($tables as $query) {
    if (!$mysqli->query($query)) {
        echo "Error creating table: " . $mysqli->error . "<br>";
        $success = false;
    }
}

if ($success) {
    echo "All tables created successfully!<br>";
    echo "<p>You can now use the contact form with database storage.</p>";
    echo "<p><a href='contact.php'>Go to Contact Form</a> | <a href='admin_contact.php'>Go to Admin Panel</a></p>";
}

// Close connection
$mysqli->close();
