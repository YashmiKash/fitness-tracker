-- ===================================
-- FIT PLATFORM - SAMPLE DATA
-- ===================================

USE fit_platform;

-- Insert admin user (password: admin123)
INSERT INTO users (full_name, email, password, role, phone, address) VALUES 
('Admin User', 'admin@fit.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '+1234567890', '123 Admin Street, Admin City'),
('John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '+1234567891', '456 User Avenue, User City'),
('Jane Smith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '+1234567892', '789 Customer Lane, Customer City'),
('Mike Johnson', 'mike@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '+1234567893', '321 Fitness Road, Gym City'),
('Sarah Wilson', 'sarah@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '+1234567894', '654 Health Avenue, Wellness Town');

-- Insert product categories
INSERT INTO product_categories (name, description) VALUES
('Supplements', 'Nutritional supplements for fitness and health'),
('Equipment', 'Fitness equipment and accessories'),
('Apparel', 'Workout clothing and accessories'),
('Technology', 'Fitness tracking devices and apps'),
('Accessories', 'Various fitness accessories and gear');

-- Insert workout plans
INSERT INTO workout_plans (title, description, difficulty_level, duration, target_muscle, equipment_needed, instructions, calories_burned, image_url) VALUES
('Push-Up Challenge', 'A comprehensive push-up routine to build upper body strength and endurance. Perfect for beginners looking to build a solid foundation.', 'beginner', '30 minutes', 'Chest, Arms, Shoulders', 'None (bodyweight)', 'Start with 3 sets of 10 push-ups. Rest 60 seconds between sets. Focus on proper form: keep your body straight, lower until chest nearly touches ground. Gradually increase reps as you get stronger. Week 1: 3x10, Week 2: 3x12, Week 3: 3x15.', 150, '/placeholder.svg?height=200&width=300'),

('HIIT Cardio Blast', 'High-intensity interval training for maximum calorie burn and cardiovascular fitness. This workout will push your limits!', 'intermediate', '45 minutes', 'Full Body', 'Timer, Exercise Mat', '20 seconds high intensity, 10 seconds rest. Repeat for 8 rounds per exercise. Include burpees, mountain climbers, jumping jacks, high knees, squat jumps. Complete 4 different exercises with 2-minute rest between exercises.', 400, '/placeholder.svg?height=200&width=300'),

('Advanced Strength Training', 'Heavy lifting routine for experienced athletes focusing on compound movements. Build serious muscle and strength.', 'advanced', '60 minutes', 'Full Body', 'Barbell, Dumbbells, Bench, Squat Rack', 'Perform squats, deadlifts, bench press, rows. 4 sets of 6-8 reps with 2-3 minutes rest between sets. Focus on progressive overload. Week 1: 80% 1RM, Week 2: 82% 1RM, Week 3: 85% 1RM. Always warm up properly.', 300, '/placeholder.svg?height=200&width=300'),

('Core Crusher', 'Intense abdominal and core strengthening workout for a strong midsection. Feel the burn in every rep!', 'intermediate', '30 minutes', 'Core, Abs', 'Exercise Mat, Medicine Ball', 'Planks (60 sec), Russian twists (20 reps), bicycle crunches (30 reps), leg raises (15 reps), mountain climbers (30 sec). 3 sets of each exercise with 30 seconds rest between exercises. Focus on controlled movements.', 200, '/placeholder.svg?height=200&width=300'),

('Yoga Flow', 'Relaxing yoga sequence for flexibility, balance, and mindfulness. Perfect for recovery days or stress relief.', 'beginner', '45 minutes', 'Full Body', 'Yoga Mat', 'Flow through sun salutations, warrior poses, downward dog, tree pose, and relaxation poses. Focus on breathing and holding each pose for 30-60 seconds. End with 10 minutes of meditation and relaxation.', 180, '/placeholder.svg?height=200&width=300'),

('Upper Body Blast', 'Focused upper body workout targeting arms, chest, and back. Build impressive upper body strength and definition.', 'intermediate', '40 minutes', 'Arms, Chest, Back', 'Dumbbells, Pull-up Bar, Bench', 'Bicep curls (3x12), tricep dips (3x10), chest press (3x10), bent-over rows (3x12), pull-ups (3x8), shoulder press (3x10). Rest 60-90 seconds between sets. Focus on proper form over heavy weight.', 250, '/placeholder.svg?height=200&width=300'),

('Leg Day Destroyer', 'Comprehensive lower body workout for strength and power. Build tree trunk legs with this intense routine.', 'advanced', '50 minutes', 'Legs, Glutes', 'Barbell, Leg Press Machine, Dumbbells', 'Squats (4x8), lunges (3x12 each leg), calf raises (4x15), leg press (3x12), Romanian deadlifts (3x10), Bulgarian split squats (3x10 each leg). Focus on progressive overload and proper form.', 350, '/placeholder.svg?height=200&width=300'),

('Cardio Dance Party', 'Fun dance-based cardio workout that burns calories while having fun. No dance experience required!', 'beginner', '35 minutes', 'Full Body', 'None', 'Follow along with energetic dance moves including salsa steps, hip-hop moves, and aerobic combinations. Keep moving for the entire duration with short water breaks. Focus on having fun and moving to the beat!', 280, '/placeholder.svg?height=200&width=300'),

('Functional Fitness', 'Real-world movement patterns to improve daily life activities. Build practical strength and mobility.', 'intermediate', '40 minutes', 'Full Body', 'Kettlebells, Medicine Ball, Resistance Bands', 'Kettlebell swings, farmer walks, medicine ball slams, resistance band exercises, bodyweight movements. Focus on movements that translate to daily activities. 3 sets of each exercise.', 320, '/placeholder.svg?height=200&width=300'),

('Flexibility & Mobility', 'Comprehensive stretching and mobility routine to improve range of motion and prevent injuries.', 'beginner', '25 minutes', 'Full Body', 'Yoga Mat, Foam Roller', 'Dynamic warm-up, static stretches for all major muscle groups, foam rolling, joint mobility exercises. Hold stretches for 30-60 seconds. Focus on breathing and gradual progression.', 120, '/placeholder.svg?height=200&width=300');

-- Insert products
INSERT INTO products (name, description, price, sale_price, image_url, category_id, brand, sku, stock_quantity, is_featured) VALUES
('Premium Whey Protein', 'High-quality whey protein isolate for muscle building and recovery. 25g protein per serving with all essential amino acids. Mixes easily and tastes great!', 49.99, 39.99, '/placeholder.svg?height=200&width=200', 1, 'FitNutrition', 'FN-PWP-001', 50, TRUE),

('Resistance Bands Set', 'Complete set of 5 resistance bands with different resistance levels (10-50 lbs), door anchor, ankle straps, and exercise guide. Perfect for home workouts.', 29.99, NULL, '/placeholder.svg?height=200&width=200', 2, 'FlexFit', 'FF-RBS-001', 30, FALSE),

('Yoga Mat Pro', 'Non-slip premium yoga mat with extra cushioning (6mm thick). Perfect for all types of exercises and yoga. Eco-friendly and durable construction.', 39.99, 34.99, '/placeholder.svg?height=200&width=200', 2, 'ZenFit', 'ZF-YMP-001', 25, TRUE),

('Pre-Workout Energy Boost', 'Natural pre-workout supplement with caffeine, beta-alanine, and creatine for enhanced performance. No artificial colors or flavors. Fruit punch flavor.', 34.99, NULL, '/placeholder.svg?height=200&width=200', 1, 'EnergyMax', 'EM-PWE-001', 40, FALSE),

('Adjustable Dumbbells', 'Space-saving adjustable dumbbells from 5-50 lbs per dumbbell. Quick weight changes with secure locking mechanism. Perfect for home workouts.', 199.99, 179.99, '/placeholder.svg?height=200&width=200', 2, 'HomeFit', 'HF-ADU-001', 15, TRUE),

('Fitness Tracker Watch', 'Advanced fitness tracking with heart rate monitor, GPS, sleep tracking, and smartphone notifications. 7-day battery life and waterproof design.', 149.99, 129.99, '/placeholder.svg?height=200&width=200', 4, 'TechFit', 'TF-FTW-001', 20, TRUE),

('Workout Tank Top', 'Moisture-wicking performance tank top made from premium fabric. Available in multiple colors and sizes (S-XXL). Perfect for intense workouts.', 24.99, 19.99, '/placeholder.svg?height=200&width=200', 3, 'ActiveWear', 'AW-WTT-001', 100, FALSE),

('Protein Shaker Bottle', 'BPA-free shaker bottle with mixing ball and measurement markings. 28oz capacity with leak-proof lid. Dishwasher safe and easy to clean.', 12.99, NULL, '/placeholder.svg?height=200&width=200', 5, 'ShakeMaster', 'SM-PSB-001', 75, FALSE),

('Foam Roller', 'High-density foam roller for muscle recovery and myofascial release. 18-inch length with textured surface for deep tissue massage. Lightweight and portable.', 19.99, 16.99, '/placeholder.svg?height=200&width=200', 5, 'RecoveryPro', 'RP-FOR-001', 35, FALSE),

('Creatine Monohydrate', 'Pure creatine monohydrate powder for increased strength and muscle mass. Unflavored, 300g container. Third-party tested for purity and quality.', 19.99, NULL, '/placeholder.svg?height=200&width=200', 1, 'PurePower', 'PP-CRM-001', 60, FALSE),

('Kettlebell Set', 'Cast iron kettlebell set with 15lb, 25lb, and 35lb weights. Perfect for functional training and full-body workouts. Wide handle for comfortable grip.', 89.99, 79.99, '/placeholder.svg?height=200&width=200', 2, 'IronFit', 'IF-KBS-001', 12, TRUE),

('Sports Water Bottle', 'Insulated stainless steel water bottle that keeps drinks cold for 24 hours or hot for 12 hours. 32oz capacity with leak-proof cap and carrying handle.', 29.99, 24.99, '/placeholder.svg?height=200&width=200', 5, 'HydroMax', 'HM-SWB-001', 80, FALSE),

('Workout Gloves', 'Premium leather workout gloves with wrist support and breathable mesh. Perfect for weightlifting and gym workouts. Available in multiple sizes.', 16.99, 14.99, '/placeholder.svg?height=200&width=200', 5, 'GripMax', 'GM-WGL-001', 45, FALSE),

('Jump Rope', 'Speed jump rope with adjustable length and comfortable handles. Ball bearing system for smooth rotation. Great for cardio and coordination training.', 14.99, NULL, '/placeholder.svg?height=200&width=200', 2, 'CardioFit', 'CF-JRP-001', 55, FALSE),

('Multivitamin', 'Complete daily multivitamin with 23 essential vitamins and minerals. Supports energy, immunity, and overall health. 60 tablets per bottle.', 24.99, 22.99, '/placeholder.svg?height=200&width=200', 1, 'VitalHealth', 'VH-MVI-001', 70, FALSE);

-- Insert sample orders
INSERT INTO orders (user_id, order_number, total_amount, final_amount, status, payment_status, shipping_address) VALUES
(2, 'ORD-2024-001', 89.98, 89.98, 'delivered', 'paid', '456 User Avenue, User City, State 12345'),
(3, 'ORD-2024-002', 149.99, 149.99, 'shipped', 'paid', '789 Customer Lane, Customer City, State 67890'),
(2, 'ORD-2024-003', 44.98, 44.98, 'processing', 'paid', '456 User Avenue, User City, State 12345'),
(4, 'ORD-2024-004', 199.99, 199.99, 'delivered', 'paid', '321 Fitness Road, Gym City, State 11111'),
(5, 'ORD-2024-005', 67.97, 67.97, 'pending', 'paid', '654 Health Avenue, Wellness Town, State 22222');

-- Insert order items
INSERT INTO order_items (order_id, product_id, product_name, quantity, unit_price, total_price) VALUES
(1, 1, 'Premium Whey Protein', 1, 39.99, 39.99),
(1, 3, 'Yoga Mat Pro', 1, 34.99, 34.99),
(1, 8, 'Protein Shaker Bottle', 1, 12.99, 12.99),
(2, 6, 'Fitness Tracker Watch', 1, 129.99, 129.99),
(3, 7, 'Workout Tank Top', 1, 19.99, 19.99),
(3, 2, 'Resistance Bands Set', 1, 29.99, 29.99),
(4, 5, 'Adjustable Dumbbells', 1, 179.99, 179.99),
(5, 11, 'Kettlebell Set', 1, 79.99, 79.99),
(5, 9, 'Foam Roller', 1, 16.99, 16.99);

-- Insert system settings
INSERT INTO system_settings (setting_key, setting_value, description) VALUES
('site_name', 'FIT Platform', 'Website name'),
('site_email', 'info@fitplatform.com', 'Contact email'),
('currency', 'USD', 'Default currency'),
('tax_rate', '8.5', 'Tax rate percentage'),
('shipping_rate', '9.99', 'Standard shipping rate'),
('free_shipping_threshold', '75.00', 'Minimum order for free shipping'),
('admin_email', 'admin@fit.com', 'Administrator email'),
('support_phone', '+1-800-FIT-HELP', 'Support phone number');

-- Show confirmation
SELECT 'Sample data inserted successfully!' as message;
SELECT 
    (SELECT COUNT(*) FROM users) as total_users,
    (SELECT COUNT(*) FROM products) as total_products,
    (SELECT COUNT(*) FROM workout_plans) as total_workouts,
    (SELECT COUNT(*) FROM orders) as total_orders;
