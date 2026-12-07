CREATE DATABASE IF NOT EXISTS crud_app_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE crud_app_db;

CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    status ENUM('Pending', 'In Progress', 'Completed') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO tasks (title, description, status) VALUES
('Set up local XAMPP environment', 'Install Apache and MySQL and verify phpMyAdmin access.', 'Completed'),
('Build PHP PDO CRUD pages', 'Create index, create, edit, and delete scripts with prepared statements.', 'In Progress'),
('Deploy app and database online', 'Host the PHP app and cloud MySQL database and update README.', 'Pending');