<?php
// Ensure session is started at the very beginning if session variables are used
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// --- Mock Backend Classes and Functions (for demonstration purposes) ---
// In a real application, these would be separate files and connect to a real database.

/**
 * Mock Database class to simulate database connection.
 */
class Database {
    public function getConnection() {
        // In a real application, this would return a PDO object or similar.
        // For this mock, we return a simple object to avoid errors.
        return (object)['name' => 'MockDBConnection'];
    }
}

/**
 * Mock Order class to simulate order data retrieval.
 */
class Order {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getUserOrders($userId) {
        // Simulate fetching user orders from a database
        // In a real app, this would involve SQL queries.
        if ($userId == 1) {
            return [
                ['order_number' => 'FIT001', 'items' => 'Protein Powder, Shaker Bottle', 'final_amount' => 49.99, 'status' => 'completed', 'created_at' => '2024-07-18'],
                ['order_number' => 'FIT002', 'items' => 'Resistance Bands Set', 'final_amount' => 29.95, 'status' => 'pending', 'created_at' => '2024-07-15'],
                ['order_number' => 'FIT003', 'items' => 'Yoga Mat', 'final_amount' => 35.00, 'status' => 'shipped', 'created_at' => '2024-07-10'],
            ];
        }
        return []; // No orders found
    }
}

/**
 * Mock User class to simulate user data retrieval.
 */
class User {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getUserById($userId) {
        // Simulate fetching user data from a database
        // In a real app, this would involve SQL queries.
        if ($userId == 1) {
            return ['full_name' => 'John Doe', 'email' => 'john.doe@example.com'];
        }
        return null; // User not found
    }
}

/**
 * Mock authentication function.
 * In a real application, this would check session or token for login status.
 */
function requireLogin() {
    // For demonstration, we'll just set a mock user ID and name.
    // In a real scenario, this would redirect to a login page if not authenticated.
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['user_id'] = 1; // Mock logged-in user
        $_SESSION['full_name'] = 'John Doe'; // Mock user name
    }
}

// --- End Mock Backend ---

// Call the mock login function
requireLogin();

// Initialize mock database, order, and user objects
$database = new Database();
$db = $database->getConnection();
$order = new Order($db);
$user = new User($db);

$recent_orders = $order->getUserOrders($_SESSION['user_id']);
$user_data = $user->getUserById($_SESSION['user_id']);

// Mock data for stats (you can replace with real data later)
$stats = [
    'workouts_completed' => 12,
    'calories_burned' => 2450,
    'hours_trained' => 8.5,
    'goals_achieved' => 5
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - FIT Platform</title>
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
                    <a href="dashboard.php" class="text-primary font-semibold">
                        <i class="fas fa-tachometer-alt mr-1"></i>Dashboard
                    </a>
                    <a href="workouts.php" class="text-gray-600 hover:text-primary transition">
                        <i class="fas fa-dumbbell mr-1"></i>Workouts
                    </a>
                    <a href="products.php" class="text-gray-600 hover:text-primary transition">
                        <i class="fas fa-shopping-bag mr-1"></i>Shop
                    </a>
                    <a href="profile.php" class="text-gray-600 hover:text-primary transition">
                        <i class="fas fa-user mr-1"></i>Profile
                    </a>
                    <a href="progress.php" class="text-gray-600 hover:text-primary transition">
                        <i class="fas fa-chart-line mr-1"></i>Progress
                    </a>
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
                            <a href="orders.php" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">
                                <i class="fas fa-shopping-cart mr-2"></i>My Orders
                            </a>
                            <hr class="my-1">
                            <a href="logout.php" class="block px-4 py-2 text-red-600 hover:bg-gray-100">
                                <i class="fas fa-sign-out-alt mr-2"></i>Sign Out
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Mobile Menu Button -->
                <div class="md:hidden">
                    <button onclick="toggleMobileMenu()" class="text-gray-600">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden pb-4">
                <a href="dashboard.php" class="block py-2 text-primary font-semibold">Dashboard</a>
                <a href="workouts.php" class="block py-2 text-gray-600">Workouts</a>
                <a href="products.php" class="block py-2 text-gray-600">Shop</a>
                <a href="profile.php" class="block py-2 text-gray-600">Profile</a>
                <a href="progress.php" class="block py-2 text-gray-600">
                    <i class="fas fa-chart-line mr-1"></i>Progress
                </a>
                <a href="logout.php" class="block py-2 text-red-600">Sign Out</a>
            </div>
        </div>
    </nav>
    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Welcome Section -->
        <div class="bg-gradient-to-r from-primary to-secondary rounded-lg p-8 text-white mb-8">
            <h1 class="text-3xl font-bold mb-2">Welcome back, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h1>
            <p class="text-blue-100">Ready to continue your fitness journey?</p>
        </div>
        <!-- Quick Stats -->
        <div class="grid md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition">
                <div class="flex items-center">
                    <div class="bg-blue-100 p-3 rounded-full">
                        <i class="fas fa-dumbbell text-primary text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-2xl font-bold text-gray-800"><?php echo $stats['workouts_completed']; ?></h3>
                        <p class="text-gray-600">Workouts Completed</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition">
                <div class="flex items-center">
                    <div class="bg-green-100 p-3 rounded-full">
                        <i class="fas fa-fire text-green-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-2xl font-bold text-gray-800"><?php echo number_format($stats['calories_burned']); ?></h3>
                        <p class="text-gray-600">Calories Burned</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition">
                <div class="flex items-center">
                    <div class="bg-orange-100 p-3 rounded-full">
                        <i class="fas fa-clock text-orange-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-2xl font-bold text-gray-800"><?php echo $stats['hours_trained']; ?></h3>
                        <p class="text-gray-600">Hours Trained</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition">
                <div class="flex items-center">
                    <div class="bg-purple-100 p-3 rounded-full">
                        <i class="fas fa-trophy text-secondary text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-2xl font-bold text-gray-800"><?php echo $stats['goals_achieved']; ?></h3>
                        <p class="text-gray-600">Goals Achieved</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="grid lg:grid-cols-2 gap-8">
            <!-- Recent Orders -->
            <div class="bg-white rounded-lg shadow-md">
                <div class="p-6 border-b">
                    <h2 class="text-xl font-bold text-gray-800 flex items-center">
                        <i class="fas fa-shopping-cart mr-2 text-primary"></i>Recent Orders
                    </h2>
                </div>
                <div class="p-6">
                    <?php if (empty($recent_orders)): ?>
                        <div class="text-center py-8">
                            <i class="fas fa-shopping-cart text-gray-300 text-4xl mb-4"></i>
                            <p class="text-gray-600 mb-4">No orders yet.</p>
                            <a href="products.php" class="bg-primary text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                                <i class="fas fa-shopping-bag mr-2"></i>Start shopping!
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="space-y-4">
                            <?php foreach (array_slice($recent_orders, 0, 5) as $order): ?>
                                <div class="flex justify-between items-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                                    <div>
                                        <p class="font-semibold text-gray-800">Order #<?php echo $order['order_number']; ?></p>
                                        <p class="text-sm text-gray-600"><?php echo $order['items']; ?></p>
                                        <p class="text-sm text-gray-500">
                                            <i class="fas fa-calendar mr-1"></i>
                                            <?php echo date('M j, Y', strtotime($order['created_at'])); ?>
                                        </p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-bold text-green-600">$<?php echo number_format($order['final_amount'], 2); ?></p>
                                        <span class="inline-block px-2 py-1 text-xs bg-green-100 text-green-800 rounded-full">
                                            <?php echo ucfirst($order['status']); ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                            <div class="text-center pt-4">
                                <a href="orders.php" class="text-primary hover:underline">
                                    <i class="fas fa-eye mr-1"></i>View All Orders
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <!-- Quick Actions -->
            <div class="bg-white rounded-lg shadow-md">
                <div class="p-6 border-b">
                    <h2 class="text-xl font-bold text-gray-800 flex items-center">
                        <i class="fas fa-bolt mr-2 text-primary"></i>Quick Actions
                    </h2>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-2 gap-4">
                        <a href="workouts.php" class="flex flex-col items-center p-6 bg-blue-50 rounded-lg hover:bg-blue-100 transition group">
                            <i class="fas fa-dumbbell text-primary text-3xl mb-3 group-hover:scale-110 transition-transform"></i>
                            <span class="text-sm font-semibold text-primary">Browse Workouts</span>
                        </a>
                        <a href="products.php" class="flex flex-col items-center p-6 bg-green-50 rounded-lg hover:bg-green-100 transition group">
                            <i class="fas fa-shopping-bag text-green-600 text-3xl mb-3 group-hover:scale-110 transition-transform"></i>
                            <span class="text-sm font-semibold text-green-600">Shop Products</span>
                        </a>
                        <a href="profile.php" class="flex flex-col items-center p-6 bg-orange-50 rounded-lg hover:bg-orange-100 transition group">
                            <i class="fas fa-user text-orange-600 text-3xl mb-3 group-hover:scale-110 transition-transform"></i>
                            <span class="text-sm font-semibold text-orange-600">Edit Profile</span>
                        </a>
                        <a href="progress.php" class="flex flex-col items-center p-6 bg-purple-50 rounded-lg hover:bg-purple-100 transition group">
                            <i class="fas fa-chart-line text-secondary text-3xl mb-3 group-hover:scale-110 transition-transform"></i>
                            <span class="text-sm font-semibold text-secondary">View Progress</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Recent Activity -->
        <div class="mt-8 bg-white rounded-lg shadow-md">
            <div class="p-6 border-b">
                <h2 class="text-xl font-bold text-gray-800 flex items-center">
                    <i class="fas fa-clock mr-2 text-primary"></i>Recent Activity
                </h2>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                        <div class="bg-blue-100 p-2 rounded-full mr-4">
                            <i class="fas fa-dumbbell text-primary"></i>
                        </div>
                        <div>
                            <p class="font-semibold">Completed HIIT Cardio Blast</p>
                            <p class="text-sm text-gray-600">2 hours ago</p>
                        </div>
                    </div>
                    <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                        <div class="bg-green-100 p-2 rounded-full mr-4">
                            <i class="fas fa-shopping-cart text-green-600"></i>
                        </div>
                        <div>
                            <p class="font-semibold">Purchased Premium Whey Protein</p>
                            <p class="text-sm text-gray-600">1 day ago</p>
                        </div>
                    </div>
                    <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                        <div class="bg-orange-100 p-2 rounded-full mr-4">
                            <i class="fas fa-trophy text-orange-600"></i>
                        </div>
                        <div>
                            <p class="font-semibold">Achieved 7-day workout streak!</p>
                            <p class="text-sm text-gray-600">3 days ago</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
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