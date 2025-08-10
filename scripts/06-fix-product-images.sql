-- Update product images with correct file paths
-- Run this in phpMyAdmin to fix the image display issue

USE fit_platform;

-- Update all product images with the correct file names
UPDATE products SET image_url = 'assets/images/products/premium-whey-protein.jpg' WHERE name LIKE '%Premium Whey Protein%';
UPDATE products SET image_url = 'assets/images/products/resistance-bands-set.jpg' WHERE name LIKE '%Resistance Bands%';
UPDATE products SET image_url = 'assets/images/products/yoga-mat-pro.jpg' WHERE name LIKE '%Yoga Mat%';
UPDATE products SET image_url = 'assets/images/products/pre-workout-energy.jpg' WHERE name LIKE '%Pre-Workout%';
UPDATE products SET image_url = 'assets/images/products/adjustable-dumbbells.jpg' WHERE name LIKE '%Adjustable Dumbbells%';
UPDATE products SET image_url = 'assets/images/products/fitness-tracker-watch.jpg' WHERE name LIKE '%Fitness Tracker%';
UPDATE products SET image_url = 'assets/images/products/workout-tank-top.jpg' WHERE name LIKE '%Tank Top%';
UPDATE products SET image_url = 'assets/images/products/protein-shaker-bottle.jpg' WHERE name LIKE '%Shaker Bottle%';
UPDATE products SET image_url = 'assets/images/products/foam-roller.jpg' WHERE name LIKE '%Foam Roller%';
UPDATE products SET image_url = 'assets/images/products/creatine-monohydrate.jpg' WHERE name LIKE '%Creatine%';
UPDATE products SET image_url = 'assets/images/products/kettlebell-set.jpg' WHERE name LIKE '%Kettlebell%';
UPDATE products SET image_url = 'assets/images/products/sports-water-bottle.jpg' WHERE name LIKE '%Water Bottle%';
UPDATE products SET image_url = 'assets/images/products/workout-gloves.jpg' WHERE name LIKE '%Gloves%';
UPDATE products SET image_url = 'assets/images/products/jump-rope.jpg' WHERE name LIKE '%Jump Rope%';
UPDATE products SET image_url = 'assets/images/products/multivitamin.jpg' WHERE name LIKE '%Multivitamin%';

-- Check the results
SELECT id, name, image_url FROM products ORDER BY id;

-- Show confirmation
SELECT 'Product images updated successfully!' as message;
