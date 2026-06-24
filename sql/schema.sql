-- =====================================================================
-- Student Management System - Database Schema
-- Run this file once in phpMyAdmin (or `mysql -u root -p < schema.sql`)
-- =====================================================================

CREATE DATABASE IF NOT EXISTS student_management
    DEFAULT CHARACTER SET utf8mb4
    DEFAULT COLLATE utf8mb4_unicode_ci;

USE student_management;

-- ---------------------------------------------------------------------
-- Users table: people who log into the system
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(50)  NOT NULL UNIQUE,
    email       VARCHAR(150) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,            -- bcrypt hash
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Students table: the records being managed
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS students (
    student_id        INT AUTO_INCREMENT PRIMARY KEY,
    full_name         VARCHAR(120) NOT NULL,
    email             VARCHAR(150) NOT NULL UNIQUE,
    phone             VARCHAR(20)  NOT NULL,
    gender            ENUM('Male','Female','Other') NOT NULL,
    department        VARCHAR(100) NOT NULL,
    registration_date DATE         NOT NULL
) ENGINE=InnoDB;

-- Optional: a sample row so the dashboard is not empty on first login
INSERT INTO students (full_name, email, phone, gender, department, registration_date)
VALUES ('Sample Student', 'sample@example.com', '0700000000', 'Other',
        'Computer Science', CURDATE());
