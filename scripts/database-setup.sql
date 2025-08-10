-- Create database
CREATE DATABASE IF NOT EXISTS fit_platform;
USE fit_platform;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Workout plans table
CREATE TABLE workout_plans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    difficulty_level ENUM('beginner', 'intermediate', 'advanced') NOT NULL,
    duration VARCHAR(50) NOT NULL,
    target_muscle VARCHAR(100) NOT NULL,
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    image_url VARCHAR(255),
    category VARCHAR(50) NOT NULL,
    stock_quantity INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Orders table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Order items table
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Insert sample admin user (password: admin123)
INSERT INTO users (full_name, email, password, role) VALUES 
('Admin User', 'admin@fit.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert sample workout plans
INSERT INTO workout_plans (title, description, difficulty_level, duration, target_muscle, image_url) VALUES
('Push-Up Challenge', 'A comprehensive push-up routine to build upper body strength', 'beginner', '30 minutes', 'Chest, Arms', '/placeholder.svg?height=200&width=300'),
('HIIT Cardio Blast', 'High-intensity interval training for maximum calorie burn', 'intermediate', '45 minutes', 'Full Body', '/placeholder.svg?height=200&width=300'),
('Advanced Strength Training', 'Heavy lifting routine for experienced athletes', 'advanced', '60 minutes', 'Full Body', '/placeholder.svg?height=200&width=300'),
('Core Crusher', 'Intense abdominal and core strengthening workout', 'intermediate', '30 minutes', 'Core', '/placeholder.svg?height=200&width=300'),
('Yoga Flow', 'Relaxing yoga sequence for flexibility and mindfulness', 'beginner', '45 minutes', 'Full Body', '/placeholder.svg?height=200&width=300');

-- Insert sample products
INSERT INTO products (name, description, price, image_url, category, stock_quantity) VALUES
('Premium Protein Powder', 'High-quality whey protein for muscle building', 49.99, '/placeholder.svg?height=200&width=200', 'Supplements', 50),
('Resistance Bands Set', 'Complete set of resistance bands for home workouts', 29.99, '/placeholder.svg?height=200&width=200', 'Equipment', 30),
('Yoga Mat Pro', 'Non-slip premium yoga mat for all exercises', 39.99, '/placeholder.svg?height=200&width=200', 'Equipment', 25),
('Pre-Workout Energy', 'Natural pre-workout supplement for enhanced performance', 34.99, '/placeholder.svg?height=200&width=200', 'Supplements', 40),
('Adjustable Dumbbells', 'Space-saving adjustable dumbbells for strength training', 199.99, '/placeholder.svg?height=200&width=200', 'Equipment', 15),
('Fitness Tracker Watch', 'Advanced fitness tracking with heart rate monitor', 149.99, '/placeholder.svg?height=200&width=200', 'Technology', 20);
