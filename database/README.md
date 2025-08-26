# Luqman Printers Contact Form Database Setup

This document provides instructions for setting up the database for the Luqman Printers contact form.

## Database Setup Instructions

1. **Automatic Setup (Recommended)**

   Simply navigate to the database setup script in your browser:

   ```
   http://localhost/LuqmanPrinters/database_setup.php
   ```

   This script will automatically create the database and tables for you.

2. **Manual Setup**

   If you prefer to set up the database manually, follow these steps:

   a. Create the database:

   ```sql
   CREATE DATABASE IF NOT EXISTS luqman_printers;
   ```

   b. Use the database:

   ```sql
   USE luqman_printers;
   ```

   c. Create the contact_messages table:

   ```sql
   CREATE TABLE IF NOT EXISTS contact_messages (
       id INT AUTO_INCREMENT PRIMARY KEY,
       name VARCHAR(100) NOT NULL,
       email VARCHAR(100) NOT NULL,
       phone VARCHAR(20),
       inquiry_type ENUM('general', 'quote', 'support', 'feedback') NOT NULL,
       message TEXT NOT NULL,
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   );
   ```

   d. Create the quote_requests table:

   ```sql
   CREATE TABLE IF NOT EXISTS quote_requests (
       id INT AUTO_INCREMENT PRIMARY KEY,
       contact_message_id INT NOT NULL,
       project_type VARCHAR(50) NOT NULL,
       budget VARCHAR(50) NOT NULL,
       deadline DATE,
       requirements TEXT,
       FOREIGN KEY (contact_message_id) REFERENCES contact_messages(id) ON DELETE CASCADE
   );
   ```

   e. Create indexes for better performance:

   ```sql
   CREATE INDEX idx_inquiry_type ON contact_messages(inquiry_type);
   CREATE INDEX idx_created_at ON contact_messages(created_at);
   ```

## Accessing the Admin Panel

Once the database is set up, you can access the admin panel to view contact form submissions:

```
http://localhost/LuqmanPrinters/admin_contact.php
```

Default login credentials:

- Username: admin
- Password: admin123

**Important:** For security purposes, please change these credentials in the `admin_contact.php` file before deploying to production.

## Database Structure

The contact form uses two tables:

1. **contact_messages**: Stores basic information about all contact form submissions

   - id: Unique identifier
   - name: Contact person's name
   - email: Contact email address
   - phone: Contact phone number (optional)
   - inquiry_type: Type of inquiry (general, quote, support, feedback)
   - message: The message content
   - created_at: Timestamp of when the message was submitted

2. **quote_requests**: Stores additional information for quote requests
   - id: Unique identifier
   - contact_message_id: Foreign key to contact_messages table
   - project_type: Type of printing project
   - budget: Budget range for the project
   - deadline: Project deadline (optional)
   - requirements: Additional project requirements (optional)

## Troubleshooting

If you encounter any issues with the database setup:

1. Ensure MySQL is running
2. Check that your database credentials in `includes/config.php` are correct
3. Make sure the MySQL user has permission to create databases and tables
4. Check for any error messages in the browser console or PHP logs
