<?php
require_once 'includes/auth.php';

// Check if user is logged in to show appropriate navigation
$is_logged_in = isLoggedIn();
$page_title = "About Us";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - FIT Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3B82F6',
                        secondary: '#8B5CF6'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-dumbbell text-primary text-2xl"></i>
                    <span class="text-2xl font-bold text-gray-800">FIT</span>
                </div>
                <div class="hidden md:flex items-center space-x-6">
                    <?php if ($is_logged_in): ?>
                        <a href="dashboard.php" class="text-gray-600 hover:text-primary transition">
                            <i class="fas fa-tachometer-alt mr-1"></i>Dashboard
                        </a>
                        <a href="workouts.php" class="text-gray-600 hover:text-primary transition">
                            <i class="fas fa-dumbbell mr-1"></i>Workouts
                        </a>
                        <a href="products.php" class="text-gray-600 hover:text-primary transition">
                            <i class="fas fa-shopping-bag mr-1"></i>Shop
                        </a>
                    <?php else: ?>
                        <a href="index.html" class="text-gray-600 hover:text-primary transition">Home</a>
                    <?php endif; ?>
                    <a href="about.php" class="text-primary font-semibold">About</a>
                    <a href="contact.php" class="text-gray-600 hover:text-primary transition">Contact</a>
                    <?php if ($is_logged_in): ?>
                        <div class="relative group">
                            <button class="flex items-center space-x-2 text-gray-600 hover:text-primary transition">
                                <i class="fas fa-user-circle"></i>
                                <span><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                                <i class="fas fa-chevron-down text-sm"></i>
                            </button>
                            <div class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                                <a href="profile.php" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">
                                    <i class="fas fa-user mr-2"></i>My Profile
                                </a>
                                <hr class="my-1">
                                <a href="logout.php" class="block px-4 py-2 text-red-600 hover:bg-gray-100">
                                    <i class="fas fa-sign-out-alt mr-2"></i>Sign Out
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="login.php" class="bg-primary text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">Login</a>
                    <?php endif; ?>
                </div>
                <div class="md:hidden">
                    <button onclick="toggleMobileMenu()" class="text-gray-600">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
            <div id="mobile-menu" class="hidden md:hidden pb-4">
                <?php if ($is_logged_in): ?>
                    <a href="dashboard.php" class="block py-2 text-gray-600">Dashboard</a>
                    <a href="workouts.php" class="block py-2 text-gray-600">Workouts</a>
                    <a href="products.php" class="block py-2 text-gray-600">Shop</a>
                <?php else: ?>
                    <a href="index.html" class="block py-2 text-gray-600">Home</a>
                <?php endif; ?>
                <a href="about.php" class="block py-2 text-primary font-semibold">About</a>
                <a href="contact.php" class="block py-2 text-gray-600">Contact</a>
                <?php if ($is_logged_in): ?>
                    <a href="logout.php" class="block py-2 text-red-600">Sign Out</a>
                <?php else: ?>
                    <a href="login.php" class="block py-2 text-primary">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="bg-gradient-to-br from-primary to-secondary text-white py-20">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-5xl font-bold mb-6">About FIT Platform</h1>
            <p class="text-xl text-blue-100 max-w-3xl mx-auto">
                Empowering individuals to achieve their fitness goals through innovative technology, 
                expert guidance, and a supportive community.
            </p>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-4xl font-bold text-gray-800 mb-6">Our Mission</h2>
                    <p class="text-lg text-gray-600 mb-6">
                        At FIT Platform, we believe that fitness should be accessible, enjoyable, and sustainable for everyone. 
                        Our mission is to break down barriers to fitness by providing comprehensive tools, resources, and 
                        support that adapt to your lifestyle and goals.
                    </p>
                    <p class="text-lg text-gray-600 mb-8">
                        Whether you're a beginner taking your first steps toward a healthier lifestyle or an experienced 
                        athlete looking to optimize your performance, we're here to guide you every step of the way.
                    </p>
                    <div class="flex items-center space-x-4">
                        <div class="bg-primary text-white p-3 rounded-full">
                            <i class="fas fa-heart text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Health First</h3>
                            <p class="text-gray-600">Your wellbeing is our top priority</p>
                        </div>
                    </div>
                </div>
                <div>
                    <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                         alt="Fitness Mission" class="rounded-lg shadow-lg w-full">
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Our Core Values</h2>
                <p class="text-xl text-gray-600">The principles that guide everything we do</p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="bg-white p-8 rounded-lg shadow-md text-center hover:shadow-lg transition">
                    <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-users text-primary text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Community</h3>
                    <p class="text-gray-600">Building a supportive network where everyone can thrive together.</p>
                </div>
                <div class="bg-white p-8 rounded-lg shadow-md text-center hover:shadow-lg transition">
                    <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-lightbulb text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Innovation</h3>
                    <p class="text-gray-600">Continuously improving our platform with cutting-edge technology.</p>
                </div>
                <div class="bg-white p-8 rounded-lg shadow-md text-center hover:shadow-lg transition">
                    <div class="bg-orange-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-medal text-orange-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Excellence</h3>
                    <p class="text-gray-600">Delivering the highest quality content and user experience.</p>
                </div>
                <div class="bg-white p-8 rounded-lg shadow-md text-center hover:shadow-lg transition">
                    <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-handshake text-secondary text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Integrity</h3>
                    <p class="text-gray-600">Being honest, transparent, and trustworthy in all our interactions.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Meet Our Team</h2>
                <p class="text-xl text-gray-600">Passionate professionals dedicated to your fitness journey</p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-gray-50 rounded-lg p-6 text-center hover:shadow-lg transition">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&h=150&q=80" 
                         alt="Team Member" class="w-24 h-24 rounded-full mx-auto mb-4 object-cover">
                    <h3 class="text-xl font-semibold mb-2">Alex Johnson</h3>
                    <p class="text-primary font-medium mb-2">Founder & CEO</p>
                    <p class="text-gray-600 text-sm">Former Olympic trainer with 15+ years of experience in fitness technology.</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-6 text-center hover:shadow-lg transition">
                    <img src="https://images.unsplash.com/photo-1552058544-f2b08422138a?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&h=150&q=80"
                         alt="Team Member" class="w-24 h-24 rounded-full mx-auto mb-4 object-cover">
                    <h3 class="text-xl font-semibold mb-2">Sarah Martinez</h3>
                    <p class="text-primary font-medium mb-2">Head of Nutrition</p>
                    <p class="text-gray-600 text-sm">Registered dietitian specializing in sports nutrition and wellness programs.</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-6 text-center hover:shadow-lg transition">
                    <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&h=150&q=80" 
                         alt="Team Member" class="w-24 h-24 rounded-full mx-auto mb-4 object-cover">
                    <h3 class="text-xl font-semibold mb-2">Mike Chen</h3>
                    <p class="text-primary font-medium mb-2">Lead Trainer</p>
                    <p class="text-gray-600 text-sm">Certified personal trainer and fitness expert with expertise in strength training.</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-6 text-center hover:shadow-lg transition">
                    <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&h=150&q=80" 
                         alt="Team Member" class="w-24 h-24 rounded-full mx-auto mb-4 object-cover">
                    <h3 class="text-xl font-semibold mb-2">Emma Wilson</h3>
                    <p class="text-primary font-medium mb-2">Product Manager</p>
                    <p class="text-gray-600 text-sm">Tech enthusiast focused on creating intuitive user experiences.</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-6 text-center hover:shadow-lg transition">
                    <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&h=150&q=80" 
                         alt="Team Member" class="w-24 h-24 rounded-full mx-auto mb-4 object-cover">
                    <h3 class="text-xl font-semibold mb-2">David Rodriguez</h3>
                    <p class="text-primary font-medium mb-2">Community Manager</p>
                    <p class="text-gray-600 text-sm">Building and nurturing our vibrant fitness community worldwide.</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-6 text-center hover:shadow-lg transition">
                    <img src="https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&h=150&q=80" 
                         alt="Team Member" class="w-24 h-24 rounded-full mx-auto mb-4 object-cover">
                    <h3 class="text-xl font-semibold mb-2">Lisa Thompson</h3>
                    <p class="text-primary font-medium mb-2">Customer Success</p>
                    <p class="text-gray-600 text-sm">Ensuring every user has an amazing experience on their fitness journey.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-20 bg-gradient-to-r from-primary to-secondary text-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold mb-4">Our Impact</h2>
                <p class="text-xl text-blue-100">Making a difference in people's lives every day</p>
            </div>
            <div class="grid md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="text-5xl font-bold mb-2">50K+</div>
                    <div class="text-blue-100">Active Members</div>
                </div>
                <div>
                    <div class="text-5xl font-bold mb-2">1M+</div>
                    <div class="text-blue-100">Workouts Completed</div>
                </div>
                <div>
                    <div class="text-5xl font-bold mb-2">500+</div>
                    <div class="text-blue-100">Expert Trainers</div>
                </div>
                <div>
                    <div class="text-5xl font-bold mb-2">98%</div>
                    <div class="text-blue-100">Satisfaction Rate</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Story Section -->
    <section class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Our Story</h2>
                <p class="text-xl text-gray-600">How FIT Platform came to life</p>
            </div>
            <div class="prose prose-lg mx-auto text-gray-600">
                <p class="text-lg leading-relaxed mb-6">
                    FIT Platform was born from a simple observation: traditional fitness solutions weren't working for most people. 
                    Gym memberships went unused, workout plans were too generic, and motivation was hard to maintain without proper support.
                </p>
                <p class="text-lg leading-relaxed mb-6">
                    In 2020, our founder Alex Johnson, a former Olympic trainer, decided to create something different. 
                    He envisioned a platform that would combine the expertise of professional trainers with the convenience 
                    of modern technology, making fitness truly accessible to everyone.
                </p>
                <p class="text-lg leading-relaxed mb-6">
                    What started as a small team of fitness enthusiasts has grown into a comprehensive platform serving 
                    thousands of users worldwide. We've helped people lose weight, build strength, improve their health, 
                    and most importantly, develop sustainable fitness habits that last a lifetime.
                </p>
                <p class="text-lg leading-relaxed">
                    Today, FIT Platform continues to evolve, always putting our users first and staying true to our mission 
                    of making fitness accessible, enjoyable, and effective for everyone.
                </p>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Ready to Start Your Journey?</h2>
            <p class="text-xl text-gray-600 mb-8">
                Join thousands of others who have transformed their lives with FIT Platform
            </p>
            <?php if (!$is_logged_in): ?>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="register.php" class="bg-primary text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                        <i class="fas fa-user-plus mr-2"></i>Get Started Free
                    </a>
                    <a href="contact.php" class="border-2 border-primary text-primary px-8 py-3 rounded-lg font-semibold hover:bg-primary hover:text-white transition">
                        <i class="fas fa-envelope mr-2"></i>Contact Us
                    </a>
                </div>
            <?php else: ?>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="workouts.php" class="bg-primary text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                        <i class="fas fa-dumbbell mr-2"></i>Browse Workouts
                    </a>
                    <a href="products.php" class="border-2 border-primary text-primary px-8 py-3 rounded-lg font-semibold hover:bg-primary hover:text-white transition">
                        <i class="fas fa-shopping-bag mr-2"></i>Shop Products
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        }

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>
