-- Create database if not exists
CREATE DATABASE IF NOT EXISTS `ptnn_db`;
USE `ptnn_db`;

-- Patients table
CREATE TABLE IF NOT EXISTS patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    middle_name VARCHAR(50),
    last_name VARCHAR(50) NOT NULL,
    suffix VARCHAR(20),
    email VARCHAR(100),
    mobile VARCHAR(20),
    address VARCHAR(255),
    birthdate DATE,
    gender ENUM('Male','Female'),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);