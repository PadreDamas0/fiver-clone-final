-- Fresh Database Schema for casil_fiverr
-- Drop existing database and recreate to ensure clean state
DROP DATABASE IF EXISTS casil_fiverr;
CREATE DATABASE casil_fiverr;
USE casil_fiverr;

-- Users table with role-based system
CREATE TABLE fiverr_clone_users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password TEXT NOT NULL,
    is_client BOOLEAN DEFAULT 1,
    user_role ENUM('client', 'freelancer', 'fiverr_administrator') DEFAULT 'client',
    bio_description TEXT,
    display_picture TEXT,
    contact_number VARCHAR(255),
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories table
CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(255) NOT NULL UNIQUE,
    description TEXT,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Subcategories table
CREATE TABLE subcategories (
    subcategory_id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    subcategory_name VARCHAR(255) NOT NULL,
    description TEXT,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE CASCADE,
    UNIQUE KEY unique_subcategory_per_category (category_id, subcategory_name)
);

-- Proposals table with category support
CREATE TABLE proposals (
    proposal_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    description TEXT NOT NULL,
    image TEXT,
    min_price INT NOT NULL,
    max_price INT NOT NULL,
    view_count INT DEFAULT 0,
    category_id INT NULL,
    subcategory_id INT NULL,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES fiverr_clone_users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE SET NULL,
    FOREIGN KEY (subcategory_id) REFERENCES subcategories(subcategory_id) ON DELETE SET NULL
);

-- Offers table
CREATE TABLE offers (
    offer_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    description TEXT NOT NULL,
    proposal_id INT NOT NULL,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES fiverr_clone_users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (proposal_id) REFERENCES proposals(proposal_id) ON DELETE CASCADE
);

-- Insert default categories
INSERT INTO categories (category_name, description) VALUES 
('Technology', 'All technology-related services'),
('Design & Creative', 'Design, graphics, and creative services'),
('Writing & Translation', 'Content writing and translation services'),
('Digital Marketing', 'Marketing and promotional services'),
('Business', 'Business consulting and services');

-- Insert default subcategories
INSERT INTO subcategories (category_id, subcategory_name, description) VALUES 
-- Technology subcategories
(1, 'Web Development', 'Frontend, backend, and full-stack development'),
(1, 'Mobile App Development', 'iOS and Android app development'),
(1, 'Game Development', 'Video game development and design'),
(1, 'DevOps', 'Development operations and infrastructure'),
(1, 'Data Science', 'Data analysis and machine learning'),

-- Design & Creative subcategories
(2, 'Logo Design', 'Brand identity and logo creation'),
(2, 'Web Design', 'Website and UI/UX design'),
(2, 'Graphic Design', 'Print and digital graphic design'),
(2, 'Video Editing', 'Video production and editing'),

-- Writing & Translation subcategories
(3, 'Content Writing', 'Blog posts, articles, and web content'),
(3, 'Copywriting', 'Marketing and sales copy'),
(3, 'Translation', 'Language translation services'),
(3, 'Proofreading', 'Editing and proofreading services'),

-- Digital Marketing subcategories
(4, 'Social Media Marketing', 'Social media management and advertising'),
(4, 'SEO', 'Search engine optimization'),
(4, 'PPC Advertising', 'Pay-per-click advertising campaigns'),
(4, 'Email Marketing', 'Email campaign management'),

-- Business subcategories
(5, 'Business Consulting', 'Strategic business advice'),
(5, 'Virtual Assistant', 'Administrative support services'),
(5, 'Market Research', 'Market analysis and research'),
(5, 'Financial Planning', 'Financial advice and planning');

-- Create default admin user (password: admin123)
INSERT INTO fiverr_clone_users (username, email, password, is_client, user_role, bio_description, contact_number) VALUES 
('admin', 'admin@casilfiverr.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 'fiverr_administrator', 'System Administrator', '+1234567890');

-- Create sample client user (password: client123)
INSERT INTO fiverr_clone_users (username, email, password, is_client, user_role, bio_description, contact_number) VALUES 
('client_user', 'client@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 'client', 'Looking for quality services', '+1234567891');

-- Create sample freelancer user (password: freelancer123)
INSERT INTO fiverr_clone_users (username, email, password, is_client, user_role, bio_description, contact_number) VALUES 
('freelancer_user', 'freelancer@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 'freelancer', 'Professional web developer with 5+ years experience', '+1234567892');

-- Create sample proposals
INSERT INTO proposals (user_id, description, image, min_price, max_price, category_id, subcategory_id) VALUES 
(3, 'I will create a modern responsive website for your business', 'sample-web.jpg', 500, 2000, 1, 1),
(3, 'I will design a professional logo for your brand', 'sample-logo.jpg', 50, 300, 2, 6),
(3, 'I will write engaging content for your blog or website', 'sample-content.jpg', 25, 150, 3, 10);

-- Create indexes for better performance
CREATE INDEX idx_proposals_category ON proposals(category_id);
CREATE INDEX idx_proposals_subcategory ON proposals(subcategory_id);
CREATE INDEX idx_proposals_user ON proposals(user_id);
CREATE INDEX idx_offers_proposal ON offers(proposal_id);
CREATE INDEX idx_offers_user ON offers(user_id);
CREATE INDEX idx_subcategories_category ON subcategories(category_id);
