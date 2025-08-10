<?php
require_once 'includes/auth.php';

// Check if user is logged in to show appropriate navigation
$is_logged_in = isLoggedIn();
$page_title = "Contact Us";

$success = '';
$error = '';

// Handle contact form submission
if ($_POST) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = 'All fields are required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address';
    } else {
        // In a real application, you would send an email or save to database
        // For now, we'll just show a success message
        $success = 'Thank you for your message! We\'ll get back to you within 24 hours.';
        
        // Clear form data
        $name = $email = $subject = $message = '';
    }
}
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
                    <a href="about.php" class="text-gray-600 hover:text-primary transition">About</a>
                    <a href="contact.php" class="text-primary font-semibold">Contact</a>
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
                <a href="about.php" class="block py-2 text-gray-600">About</a>
                <a href="contact.php" class="block py-2 text-primary font-semibold">Contact</a>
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
            <h1 class="text-5xl font-bold mb-6">Get In Touch</h1>
            <p class="text-xl text-blue-100 max-w-3xl mx-auto">
                Have questions, feedback, or need support? We're here to help you on your fitness journey.
            </p>
        </div>
    </section>

    <!-- Contact Form & Info Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid lg:grid-cols-2 gap-12">
                <!-- Contact Form -->
                <div>
                    <h2 class="text-3xl font-bold text-gray-800 mb-6">Send Us a Message</h2>
                    
                    <?php if ($success): ?>
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                            <i class="fas fa-check-circle mr-2"></i><?php echo $success; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($error): ?>
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                            <i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" class="space-y-6">
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">
                                    <i class="fas fa-user mr-2"></i>Full Name *
                                </label>
                                <input type="text" name="name" required 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary transition"
                                       placeholder="Enter your full name"
                                       value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>">
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">
                                    <i class="fas fa-envelope mr-2"></i>Email Address *
                                </label>
                                <input type="email" name="email" required 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary transition"
                                       placeholder="Enter your email"
                                       value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">
                                <i class="fas fa-tag mr-2"></i>Subject *
                            </label>
                            <select name="subject" required 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary transition">
                                <option value="">Select a subject</option>
                                <option value="General Inquiry" <?php echo (isset($subject) && $subject == 'General Inquiry') ? 'selected' : ''; ?>>General Inquiry</option>
                                <option value="Technical Support" <?php echo (isset($subject) && $subject == 'Technical Support') ? 'selected' : ''; ?>>Technical Support</option>
                                <option value="Billing Question" <?php echo (isset($subject) && $subject == 'Billing Question') ? 'selected' : ''; ?>>Billing Question</option>
                                <option value="Workout Help" <?php echo (isset($subject) && $subject == 'Workout Help') ? 'selected' : ''; ?>>Workout Help</option>
                                <option value="Product Question" <?php echo (isset($subject) && $subject == 'Product Question') ? 'selected' : ''; ?>>Product Question</option>
                                <option value="Partnership" <?php echo (isset($subject) && $subject == 'Partnership') ? 'selected' : ''; ?>>Partnership Opportunity</option>
                                <option value="Feedback" <?php echo (isset($subject) && $subject == 'Feedback') ? 'selected' : ''; ?>>Feedback & Suggestions</option>
                                <option value="Other" <?php echo (isset($subject) && $subject == 'Other') ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">
                                <i class="fas fa-comment mr-2"></i>Message *
                            </label>
                            <textarea name="message" required rows="6"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary transition"
                                      placeholder="Tell us how we can help you..."><?php echo isset($message) ? htmlspecialchars($message) : ''; ?></textarea>
                        </div>
                        
                        <button type="submit" 
                                class="w-full bg-primary text-white py-3 px-6 rounded-lg hover:bg-blue-700 transition duration-200 font-semibold">
                            <i class="fas fa-paper-plane mr-2"></i>Send Message
                        </button>
                    </form>
                </div>

                <!-- Contact Information -->
                <div>
                    <h2 class="text-3xl font-bold text-gray-800 mb-6">Contact Information</h2>
                    <p class="text-gray-600 mb-8">
                        We're here to help! Reach out to us through any of the following channels, 
                        and we'll get back to you as soon as possible.
                    </p>

                    <div class="space-y-6">
                        <div class="flex items-start space-x-4">
                            <div class="bg-primary text-white p-3 rounded-full">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800 mb-1">Address</h3>
                                <p class="text-gray-600">
                                    123 Fitness Street<br>
                                    Health District, HD 12345<br>
                                    United States
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div class="bg-green-500 text-white p-3 rounded-full">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800 mb-1">Phone</h3>
                                <p class="text-gray-600">
                                    <a href="tel:+1-800-FIT-HELP" class="hover:text-primary transition">+1 (800) FIT-HELP</a><br>
                                    <span class="text-sm">Monday - Friday: 8AM - 8PM EST</span>
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div class="bg-orange-500 text-white p-3 rounded-full">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800 mb-1">Email</h3>
                                <p class="text-gray-600">
                                    <a href="mailto:support@fitplatform.com" class="hover:text-primary transition">support@fitplatform.com</a><br>
                                    <span class="text-sm">We respond within 24 hours</span>
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div class="bg-purple-500 text-white p-3 rounded-full">
                                <i class="fas fa-comments"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800 mb-1">Live Chat</h3>
                                <p class="text-gray-600">
                                    Available 24/7 for premium members<br>
                                    <button class="text-primary hover:underline text-sm">Start Live Chat</button>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Social Media -->
                    <div class="mt-8">
                        <h3 class="font-semibold text-gray-800 mb-4">Follow Us</h3>
                        <div class="flex space-x-4">
                            <a href="#" class="bg-blue-600 text-white p-3 rounded-full hover:bg-blue-700 transition">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="bg-blue-400 text-white p-3 rounded-full hover:bg-blue-500 transition">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="bg-pink-600 text-white p-3 rounded-full hover:bg-pink-700 transition">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="#" class="bg-red-600 text-white p-3 rounded-full hover:bg-red-700 transition">
                                <i class="fab fa-youtube"></i>
                            </a>
                            <a href="#" class="bg-blue-800 text-white p-3 rounded-full hover:bg-blue-900 transition">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-4xl mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Frequently Asked Questions</h2>
                <p class="text-xl text-gray-600">Quick answers to common questions</p>
            </div>

            <div class="space-y-4">
                <div class="bg-white rounded-lg shadow-md">
                    <button class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition"
                            onclick="toggleFAQ(1)">
                        <span class="font-semibold text-gray-800">How do I get started with FIT Platform?</span>
                        <i class="fas fa-chevron-down text-gray-500" id="faq-icon-1"></i>
                    </button>
                    <div class="px-6 pb-4 hidden" id="faq-content-1">
                        <p class="text-gray-600">
                            Getting started is easy! Simply create a free account, complete your fitness profile, 
                            and browse our extensive library of workouts and nutrition plans. Our onboarding process 
                            will guide you through setting up your goals and preferences.
                        </p>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md">
                    <button class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition"
                            onclick="toggleFAQ(2)">
                        <span class="font-semibold text-gray-800">What equipment do I need for the workouts?</span>
                        <i class="fas fa-chevron-down text-gray-500" id="faq-icon-2"></i>
                    </button>
                    <div class="px-6 pb-4 hidden" id="faq-content-2">
                        <p class="text-gray-600">
                            We offer workouts for all equipment levels! Many of our routines require no equipment at all, 
                            using just bodyweight exercises. For those with equipment, we have workouts for dumbbells, 
                            resistance bands, kettlebells, and full gym setups.
                        </p>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md">
                    <button class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition"
                            onclick="toggleFAQ(3)">
                        <span class="font-semibold text-gray-800">Can I cancel my subscription anytime?</span>
                        <i class="fas fa-chevron-down text-gray-500" id="faq-icon-3"></i>
                    </button>
                    <div class="px-6 pb-4 hidden" id="faq-content-3">
                        <p class="text-gray-600">
                            Yes! You can cancel your subscription at any time from your account settings. 
                            There are no cancellation fees, and you'll continue to have access to premium 
                            features until the end of your current billing period.
                        </p>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md">
                    <button class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition"
                            onclick="toggleFAQ(4)">
                        <span class="font-semibold text-gray-800">Do you offer personal training sessions?</span>
                        <i class="fas fa-chevron-down text-gray-500" id="faq-icon-4"></i>
                    </button>
                    <div class="px-6 pb-4 hidden" id="faq-content-4">
                        <p class="text-gray-600">
                            Yes! We offer virtual one-on-one personal training sessions with certified trainers. 
                            These sessions can be booked through your dashboard and are conducted via video call. 
                            Contact us for pricing and availability.
                        </p>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md">
                    <button class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition"
                            onclick="toggleFAQ(5)">
                        <span class="font-semibold text-gray-800">Is there a mobile app available?</span>
                        <i class="fas fa-chevron-down text-gray-500" id="faq-icon-5"></i>
                    </button>
                    <div class="px-6 pb-4 hidden" id="faq-content-5">
                        <p class="text-gray-600">
                            Our mobile app is currently in development and will be available soon on both iOS and Android. 
                            In the meantime, our website is fully optimized for mobile devices and works great on smartphones and tablets.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Support Hours -->
    <section class="py-12 bg-primary text-white">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h3 class="text-2xl font-bold mb-4">Need Immediate Help?</h3>
            <p class="text-blue-100 mb-6">Our support team is available during these hours:</p>
            <div class="grid md:grid-cols-3 gap-6">
                <div>
                    <h4 class="font-semibold mb-2">Email Support</h4>
                    <p class="text-blue-100">24/7 - We respond within 24 hours</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-2">Phone Support</h4>
                    <p class="text-blue-100">Mon-Fri: 8AM - 8PM EST</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-2">Live Chat</h4>
                    <p class="text-blue-100">24/7 for Premium Members</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        }

        function toggleFAQ(id) {
            const content = document.getElementById(`faq-content-${id}`);
            const icon = document.getElementById(`faq-icon-${id}`);
            
            if (content.classList.contains('hidden')) {
                content.classList.remove('hidden');
                icon.classList.remove('fa-chevron-down');
                icon.classList.add('fa-chevron-up');
            } else {
                content.classList.add('hidden');
                icon.classList.remove('fa-chevron-up');
                icon.classList.add('fa-chevron-down');
            }
        }

        // Auto-hide mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const menu = document.getElementById('mobile-menu');
            const button = event.target.closest('button');
            
            if (!button && !menu.contains(event.target)) {
                menu.classList.add('hidden');
            }
        });
    </script>
</body>
</html>
