-- Create database and table
CREATE DATABASE IF NOT EXISTS dynamic_cms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE dynamic_cms;

CREATE TABLE IF NOT EXISTS site_content (
    id INT AUTO_INCREMENT PRIMARY KEY,
    section VARCHAR(50) NOT NULL UNIQUE,
    content TEXT NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO site_content (section, content) VALUES
('header', '<header><h1>Welcome to My Website</h1></header>')
ON DUPLICATE KEY UPDATE content=VALUES(content);

INSERT INTO site_content (section, content) VALUES
('body', '<main><p>This is the body. Replace me in the admin panel.</p></main>')
ON DUPLICATE KEY UPDATE content=VALUES(content);

INSERT INTO site_content (section, content) VALUES
('footer', '<footer><p>© 2025 Your Name</p></footer>')
ON DUPLICATE KEY UPDATE content=VALUES(content);

INSERT IGNORE INTO admin_users (username, password_hash) VALUES
('admin', '$2y$10$LZ3d3q8gq9k9rm7pX0b2euCsYx1a9sQvQ8H1xO5qvH6Z2a4bQwV6W');
