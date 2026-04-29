-- Run this in phpMyAdmin or MySQL command line

CREATE DATABASE IF NOT EXISTS student_db;

USE student_db;

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(15),
    course VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample data
INSERT INTO students (name, email, phone, course) VALUES
('Rahul Sharma', 'rahul@gmail.com', '9876543210', 'B.Tech Computer Science'),
('Priya Patel', 'priya@gmail.com', '9123456789', 'BCA'),
('Amit Singh', 'amit@gmail.com', '9988776655', 'MCA');
