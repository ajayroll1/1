-- Database: pages
-- Create all tables for certificates creation web app
-- Generated on: 2025-12-10
-- 
-- NOTE: This project uses MySQL database.
-- Tables are automatically created by init_database.php when the application runs.
-- 
-- If you need to create tables manually, run this SQL file or use init_database.php

-- MySQL Syntax:
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
USE `pages`;

-- --------------------------------------------------------
-- Table structure for table `admins`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `admins`;

CREATE TABLE `admins` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `email` VARCHAR(255) UNIQUE NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `certificates`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `certificates`;

CREATE TABLE `certificates` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `certificate_id` VARCHAR(50) UNIQUE NOT NULL,
  `student_name` VARCHAR(255) NOT NULL,
  `student_email` VARCHAR(255) NOT NULL,
  `student_phone` VARCHAR(20) NOT NULL,
  `course_name` VARCHAR(255) NOT NULL,
  `starting_date` DATE NOT NULL,
  `completion_date` DATE NOT NULL,
  `issue_date` DATE NOT NULL,
  `status` VARCHAR(20) DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Optional: Insert default admin user
-- Email: admin@learnhub.com
-- Password: Admin@123
-- Note: Uncomment and update the password hash if needed
-- --------------------------------------------------------

-- INSERT INTO `admins` (`email`, `password`, `name`) 
-- VALUES ('admin@learnhub.com', '$2y$10$YourHashedPasswordHere', 'Admin User');




