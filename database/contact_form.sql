-- Create database if it doesn't exist
CREATE DATABASE IF NOT EXISTS luqman_printers;

-- Use the database
USE luqman_printers;

-- Create contact_messages table
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    inquiry_type ENUM('general', 'quote', 'support', 'feedback') NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create quote_requests table (related to contact_messages)
CREATE TABLE IF NOT EXISTS quote_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    contact_message_id INT NOT NULL,
    project_type VARCHAR(50) NOT NULL,
    budget VARCHAR(50) NOT NULL,
    deadline DATE,
    requirements TEXT,
    FOREIGN KEY (contact_message_id) REFERENCES contact_messages(id) ON DELETE CASCADE
);

-- Index for faster queries
CREATE INDEX idx_inquiry_type ON contact_messages(inquiry_type);
CREATE INDEX idx_created_at ON contact_messages(created_at);
