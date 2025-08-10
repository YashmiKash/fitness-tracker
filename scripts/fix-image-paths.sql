-- Fix image paths in database
-- Run this AFTER you've placed images in the correct folder

-- Method 1: Update with just filenames (recommended)
UPDATE products SET image_url = 'premium-whey-protein.jpg' WHERE name LIKE '%Premium Whey Protein%';
UPDATE products SET image_url = 'resistance-bands-set.jpg' WHERE name LIKE '%Resistance Bands%';
UPDATE products SET image_url = 'yoga-mat-pro.jpg' WHERE name LIKE '%Yoga Mat%';
UPDATE products SET image_url = 'pre-workout-energy.jpg' WHERE name LIKE '%Pre-Workout%';
UPDATE products SET image_url = 'adjustable-dumbbells.jpg' WHERE name LIKE '%Adjustable Dumbbells%';
UPDATE products SET image_url = 'fitness-tracker-watch.jpg' WHERE name LIKE '%Fitness Tracker%';
UPDATE products SET image_url = 'workout-tank-top.jpg' WHERE name LIKE '%Tank Top%';
UPDATE products SET image_url = 'protein-shaker-bottle.jpg' WHERE name LIKE '%Shaker Bottle%';
UPDATE products SET image_url = 'foam-roller.jpg' WHERE name LIKE '%Foam Roller%';
UPDATE products SET image_url = 'creatine-monohydrate.jpg' WHERE name LIKE '%Creatine%';
UPDATE products SET image_url = 'kettlebell-set.jpg' WHERE name LIKE '%Kettlebell%';
UPDATE products SET image_url = 'sports-water-bottle.jpg' WHERE name LIKE '%Water Bottle%';
UPDATE products SET image_url = 'workout-gloves.jpg' WHERE name LIKE '%Gloves%';
UPDATE products SET image_url = 'jump-rope.jpg' WHERE name LIKE '%Jump Rope%';
UPDATE products SET image_url = 'multivitamin.jpg' WHERE name LIKE '%Multivitamin%';

-- Check the results
SELECT id, name, image_url FROM products ORDER BY id;
