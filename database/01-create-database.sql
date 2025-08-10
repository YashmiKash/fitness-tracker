-- ===================================
-- FIT PLATFORM - DATABASE CREATION
-- ===================================

-- Create database
CREATE DATABASE IF NOT EXISTS fit_platform 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

-- Use the database
USE fit_platform;

-- Show confirmation
SELECT 'Database fit_platform created successfully!' as message;
