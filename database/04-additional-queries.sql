-- ===================================
-- FIT PLATFORM - USEFUL QUERIES
-- ===================================

USE fit_platform;

-- Check all tables
SHOW TABLES;

-- Check user accounts
SELECT id, full_name, email, role, created_at FROM users;

-- Check products with categories
SELECT 
    p.id, 
    p.name, 
    p.price, 
    p.stock_quantity,
    pc.name as category_name,
    p.is_featured
FROM products p 
JOIN product_categories pc ON p.category_id = pc.id
ORDER BY p.created_at DESC;

-- Check orders with user info
SELECT 
    o.id,
    o.order_number,
    u.full_name,
    u.email,
    o.total_amount,
    o.status,
    o.created_at
FROM orders o
JOIN users u ON o.user_id = u.id
ORDER BY o.created_at DESC;

-- Check workout plans by difficulty
SELECT 
    title,
    difficulty_level,
    duration,
    target_muscle,
    calories_burned
FROM workout_plans
ORDER BY 
    CASE difficulty_level
        WHEN 'beginner' THEN 1
        WHEN 'intermediate' THEN 2
        WHEN 'advanced' THEN 3
    END;

-- Get featured products
SELECT 
    p.name,
    p.price,
    p.sale_price,
    pc.name as category,
    p.stock_quantity
FROM products p
JOIN product_categories pc ON p.category_id = pc.id
WHERE p.is_featured = TRUE
ORDER BY p.name;

-- Get low stock products
SELECT 
    name,
    stock_quantity,
    min_stock_level
FROM products
WHERE stock_quantity <= min_stock_level
ORDER BY stock_quantity ASC;
