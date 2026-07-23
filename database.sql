-- ==========================================
-- Portfolio Database Schema
-- Sunand Kumar Gupta - Portfolio Website
-- ==========================================

-- Create Database
CREATE DATABASE IF NOT EXISTS portfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Use Database
USE portfolio_db;

-- Create Contacts Table
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Add sample data (optional - for testing)
-- INSERT INTO contacts (name, email, subject, message) VALUES 
-- ('John Doe', 'john@example.com', 'Test Subject', 'This is a test message for the portfolio contact form.');

-- Grant privileges (adjust username and password as needed)
-- GRANT ALL PRIVILEGES ON portfolio_db.* TO 'root'@'localhost';
-- FLUSH PRIVILEGES;
