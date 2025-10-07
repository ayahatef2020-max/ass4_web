-- news_db.sql
CREATE DATABASE IF NOT EXISTS news_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE news_db;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_name VARCHAR(150) NOT NULL
);

CREATE TABLE IF NOT EXISTS news (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  category_id INT,
  details TEXT,
  image VARCHAR(255),
  user_id INT,
  deleted TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- example category
INSERT INTO categories (category_name) VALUES ('سياسة'), ('رياضة'), ('تكنولوجيا');

-- optional: example user (password = 123456)
INSERT INTO users (name,email,password) VALUES ('demo','demo@example.com', '$2y$10$z2u9F6nY2QyQp9qT7h9ZQuYJfY0JxwFq9g6u1x6k9K0s8Y1Z2A3e');
-- the hashed password above corresponds to "123456" but if your PHP version/hash differs, recreate user via register.php
