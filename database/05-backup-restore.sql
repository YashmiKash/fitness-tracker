-- ===================================
-- FIT PLATFORM - BACKUP & RESTORE
-- ===================================

-- To create a backup (run this in command line):
-- mysqldump -u root -p fit_platform > fit_platform_backup.sql

-- To restore from backup (run this in command line):
-- mysql -u root -p fit_platform < fit_platform_backup.sql

-- Reset all data (DANGER - This will delete all data!)
-- USE fit_platform;
-- SET FOREIGN_KEY_CHECKS = 0;
-- TRUNCATE TABLE user_favorites;
-- TRUNCATE TABLE user_workout_progress;
-- TRUNCATE TABLE shopping_cart;
-- TRUNCATE TABLE order_items;
-- TRUNCATE TABLE orders;
-- TRUNCATE TABLE products;
-- TRUNCATE TABLE product_categories;
-- TRUNCATE TABLE workout_plans;
-- TRUNCATE TABLE users;
-- TRUNCATE TABLE system_settings;
-- SET FOREIGN_KEY_CHECKS = 1;

-- Quick data check
SELECT 
    'users' as table_name, COUNT(*) as record_count FROM users
UNION ALL
SELECT 
    'products' as table_name, COUNT(*) as record_count FROM products
UNION ALL
SELECT 
    'workout_plans' as table_name, COUNT(*) as record_count FROM workout_plans
UNION ALL
SELECT 
    'orders' as table_name, COUNT(*) as record_count FROM orders
UNION ALL
SELECT 
    'product_categories' as table_name, COUNT(*) as record_count FROM product_categories;
