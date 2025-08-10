-- Step 3: Insert sample data

-- Insert admin user (password: admin123)
INSERT INTO users (full_name, email, password, role, phone, address) VALUES 
('Admin User', 'admin@fit.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '+1234567890', '123 Admin Street, Admin City'),
('John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '+1234567891', '456 User Avenue, User City'),
('Jane Smith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '+1234567892', '789 Customer Lane, Customer City');

-- Insert product categories
INSERT INTO product_categories (name, description) VALUES
('Supplements', 'Nutritional supplements for fitness and health'),
('Equipment', 'Fitness equipment and accessories'),
('Apparel', 'Workout clothing and accessories'),
('Technology', 'Fitness tracking devices and apps'),
('Accessories', 'Various fitness accessories and gear');

-- Insert workout plans
INSERT INTO workout_plans (title, description, difficulty_level, duration, target_muscle, equipment_needed, instructions, calories_burned, image_url) VALUES
('Push-Up Challenge', 'A comprehensive push-up routine to build upper body strength and endurance', 'beginner', '30 minutes', 'Chest, Arms, Shoulders', 'None (bodyweight)', 'Start with 3 sets of 10 push-ups. Rest 60 seconds between sets. Gradually increase reps as you get stronger.', 150, '/placeholder.svg?height=200&width=300'),

('HIIT Cardio Blast', 'High-intensity interval training for maximum calorie burn and cardiovascular fitness', 'intermediate', '45 minutes', 'Full Body', 'Timer, Mat', '20 seconds high intensity, 10 seconds rest. Repeat for 8 rounds per exercise. Include burpees, mountain climbers, jumping jacks.', 400, '/placeholder.svg?height=200&width=300'),

('Advanced Strength Training', 'Heavy lifting routine for experienced athletes focusing on compound movements', 'advanced', '60 minutes', 'Full Body', 'Barbell, Dumbbells, Bench', 'Perform squats, deadlifts, bench press, rows. 4 sets of 6-8 reps with 2-3 minutes rest between sets.', 300, '/placeholder.svg?height=200&width=300'),

('Core Crusher', 'Intense abdominal and core strengthening workout for a strong midsection', 'intermediate', '30 minutes', 'Core, Abs', 'Mat, Medicine Ball', 'Planks, Russian twists, bicycle crunches, leg raises. 3 sets of 15-20 reps each exercise.', 200, '/placeholder.svg?height=200&width=300'),

('Yoga Flow', 'Relaxing yoga sequence for flexibility, balance, and mindfulness', 'beginner', '45 minutes', 'Full Body', 'Yoga Mat', 'Flow through sun salutations, warrior poses, downward dog, and relaxation poses. Focus on breathing.', 180, '/placeholder.svg?height=200&width=300'),

('Upper Body Blast', 'Focused upper body workout targeting arms, chest, and back', 'intermediate', '40 minutes', 'Arms, Chest, Back', 'Dumbbells, Pull-up Bar', 'Bicep curls, tricep dips, chest press, rows. 3 sets of 12-15 reps with proper form.', 250, '/placeholder.svg?height=200&width=300'),

('Leg Day Destroyer', 'Comprehensive lower body workout for strength and power', 'advanced', '50 minutes', 'Legs, Glutes', 'Barbell, Leg Press Machine', 'Squats, lunges, calf raises, leg press. Focus on progressive overload and proper form.', 350, '/placeholder.svg?height=200&width=300'),

('Cardio Dance Party', 'Fun dance-based cardio workout that burns calories while having fun', 'beginner', '35 minutes', 'Full Body', 'None', 'Follow along with energetic dance moves. Keep moving for the entire duration with short water breaks.', 280, '/placeholder.svg?height=200&width=300');

-- Insert products
INSERT INTO products (name, description, price, sale_price, image_url, category_id, brand, sku, stock_quantity, is_featured) VALUES
('Premium Whey Protein', 'High-quality whey protein isolate for muscle building and recovery. 25g protein per serving.', 49.99, 39.99, '/placeholder.svg?height=200&width=200', 1, 'FitNutrition', 'FN-PWP-001', 50, TRUE),

('Resistance Bands Set', 'Complete set of 5 resistance bands with different resistance levels, door anchor, and exercise guide.', 29.99, NULL, '/placeholder.svg?height=200&width=200', 2, 'FlexFit', 'FF-RBS-001', 30, FALSE),

('Yoga Mat Pro', 'Non-slip premium yoga mat with extra cushioning. Perfect for all types of exercises and yoga.', 39.99, 34.99, '/placeholder.svg?height=200&width=200', 2, 'ZenFit', 'ZF-YMP-001', 25, TRUE),

('Pre-Workout Energy Boost', 'Natural pre-workout supplement with caffeine, beta-alanine, and creatine for enhanced performance.', 34.99, NULL, '/placeholder.svg?height=200&width=200', 1, 'EnergyMax', 'EM-PWE-001', 40, FALSE),

('Adjustable Dumbbells', 'Space-saving adjustable dumbbells from 5-50 lbs per dumbbell. Perfect for home workouts.', 199.99, 179.99, '/placeholder.svg?height=200&width=200', 2, 'HomeFit', 'HF-ADU-001', 15, TRUE),

('Fitness Tracker Watch', 'Advanced fitness tracking with heart rate monitor, GPS, sleep tracking, and smartphone notifications.', 149.99, 129.99, '/placeholder.svg?height=200&width=200', 4, 'TechFit', 'TF-FTW-001', 20, TRUE),

('Workout Tank Top', 'Moisture-wicking performance tank top available in multiple colors and sizes.', 24.99, 19.99, '/placeholder.svg?height=200&width=200', 3, 'ActiveWear', 'AW-WTT-001', 100, FALSE),

('Protein Shaker Bottle', 'BPA-free shaker bottle with mixing ball and measurement markings. 28oz capacity.', 12.99, NULL, '/placeholder.svg?height=200&width=200', 5, 'ShakeMaster', 'SM-PSB-001', 75, FALSE),

('Foam Roller', 'High-density foam roller for muscle recovery and myofascial release. 18-inch length.', 19.99, 16.99, '/placeholder.svg?height=200&width=200', 5, 'RecoveryPro', 'RP-FOR-001', 35, FALSE),

('Creatine Monohydrate', 'Pure creatine monohydrate powder for increased strength and muscle mass. Unflavored, 300g.', 19.99, NULL, '/placeholder.svg?height=200&width=200', 1, 'PurePower', 'PP-CRM-001', 60, FALSE),

('Kettlebell Set', 'Cast iron kettlebell set with 15lb, 25lb, and 35lb weights. Perfect for functional training.', 89.99, 79.99, '/placeholder.svg?height=200&width=200', 2, 'IronFit', 'IF-KBS-001', 12, TRUE),

('Sports Water Bottle', 'Insulated stainless steel water bottle that keeps drinks cold for 24 hours. 32oz capacity.', 29.99, 24.99, '/placeholder.svg?height=200&width=200', 5, 'HydroMax', 'HM-SWB-001', 80, FALSE);

-- Insert sample orders
INSERT INTO orders (user_id, order_number, total_amount, final_amount, status, payment_status, shipping_address) VALUES
(2, 'ORD-2024-001', 89.98, 89.98, 'delivered', 'paid', '456 User Avenue, User City, State 12345'),
(3, 'ORD-2024-002', 149.99, 149.99, 'shipped', 'paid', '789 Customer Lane, Customer City, State 67890'),
(2, 'ORD-2024-003', 44.98, 44.98, 'processing', 'paid', '456 User Avenue, User City, State 12345');

-- Insert order items
INSERT INTO order_items (order_id, product_id, product_name, quantity, unit_price, total_price) VALUES
(1, 1, 'Premium Whey Protein', 1, 39.99, 39.99),
(1, 3, 'Yoga Mat Pro', 1, 34.99, 34.99),
(1, 8, 'Protein Shaker Bottle', 1, 12.99, 12.99),
(2, 6, 'Fitness Tracker Watch', 1, 129.99, 129.99),
(3, 7, 'Workout Tank Top', 1, 19.99, 19.99),
(3, 2, 'Resistance Bands Set', 1, 29.99, 29.99);

-- Insert system settings
INSERT INTO system_settings (setting_key, setting_value, description) VALUES
('site_name', 'FIT Platform', 'Website name'),
('site_email', 'info@fitplatform.com', 'Contact email'),
('currency', 'USD', 'Default currency'),
('tax_rate', '8.5', 'Tax rate percentage'),
('shipping_rate', '9.99', 'Standard shipping rate'),
('free_shipping_threshold', '75.00', 'Minimum order for free shipping');
