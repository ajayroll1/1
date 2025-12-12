-- SQL Query to create admin user for Ajay (Plain Text Password)
-- Database: pages (MySQL)
-- Note: This project uses MySQL database
-- To create admin, use reset_admin.php or reset_admin_direct.php instead

-- For MySQL (if running manually):
USE `pages`;
DELETE FROM `admins`;
INSERT INTO `admins` (`email`, `password`, `name`) 
VALUES ('ajaymahto@gmail.com', '7992300726', 'Admin User');

-- ============================================
-- Admin Credentials:
-- Email: ajaymahto@gmail.com
-- Password: 7992300726 (Plain Text)
-- ============================================

