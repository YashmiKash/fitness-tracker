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

// Initialize mock database and user objects
$database = new Database();
$db = $database->getConnection();
$user = new User($db);
$user_data = $user->getUserById($_SESSION['user_id']);

// Get user's workout progress data (mock data)
$progress_data = [
    'total_workouts' => 45,
    'total_hours' => 67.5,
    'total_calories' => 12450,
    'current_streak' => 7,
    'longest_streak' => 14,
    'favorite_workout_type' => 'HIIT',
    'avg_workout_duration' => 35,
    'goals_completed' => 8,
    'total_goals' => 12,
];

// Weekly progress data for charts (last 8 weeks) - This data is no longer used for display
$weekly_data = [
    ['week' => 'Week 1', 'workouts' => 3, 'calories' => 850, 'duration' => 105],
    ['week' => 'Week 2', 'workouts' => 4, 'calories' => 1200, 'duration' => 140],
    ['week' => 'Week 3', 'workouts' => 2, 'calories' => 600, 'duration' => 70],
    ['week' => 'Week 4', 'calories' => 1450, 'duration' => 175, 'workouts' => 5],
    ['week' => 'Week 5', 'workouts' => 4, 'calories' => 1100, 'duration' => 140],
    ['week' => 'Week 6', 'workouts' => 6, 'calories' => 1650, 'duration' => 210],
    ['week' => 'Week 7', 'workouts' => 3, 'calories' => 900, 'duration' => 105],
    ['week' => 'Week 8', 'workouts' => 5, 'calories' => 1400, 'duration' => 175],
];

// Monthly goals
$monthly_goals = [
    ['goal' => 'Complete 20 workouts', 'current' => 18, 'target' => 20, 'percentage' => 90],
    ['goal' => 'Burn 5000 calories', 'current' => 4200, 'target' => 5000, 'percentage' => 84],
    ['goal' => 'Exercise 15 hours', 'current' => 12.5, 'target' => 15, 'percentage' => 83],
    ['goal' => 'Try 3 new workouts', 'current' => 2, 'target' => 3, 'percentage' => 67],
];

// Recent achievements
$achievements = [
    ['title' => '7-Day Streak', 'description' => 'Completed workouts for 7 consecutive days', 'icon' => 'fa-fire', 'color' => 'text-orange-500', 'date' => '2024-01-15'],
    ['title' => 'Calorie Crusher', 'description' => 'Burned over 1000 calories in a single week', 'icon' => 'fa-bolt', 'color' => 'text-yellow-500', 'date' => '2024-01-10'],
    ['title' => 'Workout Warrior', 'description' => 'Completed 40 total workouts', 'icon' => 'fa-medal', 'color' => 'text-purple-500', 'date' => '2024-01-08'],
    ['title' => 'Early Bird', 'description' => 'Completed 10 morning workouts', 'icon' => 'fa-sun', 'color' => 'text-blue-500', 'date' => '2024-01-05'],
];

// Workout type distribution
$workout_types = [
    ['type' => 'HIIT', 'count' => 15, 'percentage' => 33],
    ['type' => 'Strength', 'count' => 12, 'percentage' => 27],
    ['type' => 'Cardio', 'count' => 10, 'percentage' => 22],
    ['type' => 'Yoga', 'count' => 5, 'percentage' => 11],
    ['type' => 'Other', 'count' => 3, 'percentage' => 7],
];

// Personal Records
$personal_records = [
    ['title' => 'Longest Workout', 'value' => '75 min', 'description' => 'HIIT Cardio Blast', 'icon' => 'fa-stopwatch', 'bgColor' => 'bg-blue-50', 'textColor' => 'text-primary'],
    ['title' => 'Most Calories', 'value' => '650', 'description' => 'Advanced Strength', 'icon' => 'fa-fire', 'bgColor' => 'bg-green-50', 'textColor' => 'text-green-600'],
    ['title' => 'Best Week', 'value' => '6', 'description' => 'workouts completed', 'icon' => 'fa-calendar-week', 'bgColor' => 'bg-orange-50', 'textColor' => 'text-orange-600'],
    ['title' => 'Favorite Time', 'value' => '7 AM', 'description' => 'most active hour', 'icon' => 'fa-medal', 'bgColor' => 'bg-purple-50', 'textColor' => 'text-secondary'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Progress - FIT Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Chart.js is no longer needed if weekly progress chart is removed -->
    <!-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3B82F6',
                        secondary: '#8B5CF6',
                        'green-600': '#10B981',
                        'orange-600': '#F59E0B',
                        'yellow-500': '#F59E0B',
                        'purple-500': '#8B5CF6',
                        'blue-500': '#3B82F6',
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
                    <a href="dashboard.php" class="text-gray-600 hover:text-primary transition">
                        <i class="fas fa-tachometer-alt mr-1"></i>Dashboard
                    </a>
                    <a href="workouts.php" class="text-gray-600 hover:text-primary transition">
                        <i class="fas fa-dumbbell mr-1"></i>Workouts
                    </a>
                    <a href="products.php" class="text-gray-600 hover:text-primary transition">
                        <i class="fas fa-shopping-bag mr-1"></i>Shop
                    </a>
                    <a href="progress.php" class="text-primary font-semibold">
                        <i class="fas fa-chart-line mr-1"></i>Progress
                    </a>
                    <a href="profile.php" class="text-gray-600 hover:text-primary transition">
                        <i class="fas fa-user mr-1"></i>Profile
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
                <div class="md:hidden">
                    <button onclick="toggleMobileMenu()" class="text-gray-600">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
            <div id="mobile-menu" class="hidden md:hidden pb-4">
                <a href="dashboard.php" class="block py-2 text-gray-600">Dashboard</a>
                <a href="workouts.php" class="block py-2 text-gray-600">Workouts</a>
                <a href="products.php" class="block py-2 text-gray-600">Shop</a>
                <a href="progress.php" class="block py-2 text-primary font-semibold">Progress</a>
                <a href="profile.php" class="block py-2 text-gray-600">Profile</a>
                <a href="logout.php" class="block py-2 text-red-600">Sign Out</a>
            </div>
        </div>
    </nav>
    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Your Progress</h1>
            <p class="text-gray-600">Track your fitness journey and celebrate your achievements</p>
        </div>
        <!-- Overview Stats -->
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Workouts</p>
                        <p class="text-3xl font-bold text-primary"><?php echo $progress_data['total_workouts']; ?></p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-full">
                        <i class="fas fa-dumbbell text-primary text-xl"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <span class="text-green-600 text-sm font-medium">
                        <i class="fas fa-arrow-up mr-1"></i>+12% from last month
                    </span>
                </div>
            </div>
            <div class="bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Hours Trained</p>
                        <p class="text-3xl font-bold text-green-600"><?php echo $progress_data['total_hours']; ?></p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-full">
                        <i class="fas fa-clock text-green-600 text-xl"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <span class="text-green-600 text-sm font-medium">
                        <i class="fas fa-arrow-up mr-1"></i>+8% from last month
                    </span>
                </div>
            </div>
            <div class="bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Calories Burned</p>
                        <p class="text-3xl font-bold text-orange-600"><?php echo number_format($progress_data['total_calories']); ?></p>
                    </div>
                    <div class="bg-orange-100 p-3 rounded-full">
                        <i class="fas fa-fire text-orange-600 text-xl"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <span class="text-green-600 text-sm font-medium">
                        <i class="fas fa-arrow-up mr-1"></i>+15% from last month
                    </span>
                </div>
            </div>
            <div class="bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Current Streak</p>
                        <p class="text-3xl font-bold text-secondary"><?php echo $progress_data['current_streak']; ?></p>
                    </div>
                    <div class="bg-purple-100 p-3 rounded-full">
                        <i class="fas fa-fire text-secondary text-xl"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <span class="text-gray-600 text-sm">
                        Best: <?php echo $progress_data['longest_streak']; ?> days
                    </span>
                </div>
            </div>
        </div>
        <!-- Charts Section -->
        <div class="grid lg:grid-cols-2 gap-8 mb-8">
            <!-- Weekly Progress Chart (REMOVED) -->
            <!-- Workout Types Distribution -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Workout Types</h3>
                <div class="space-y-4">
                    <?php foreach ($workout_types as $type): ?>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-4 h-4 rounded-full mr-3" style="background-color: <?php
                                    $colors = ['#3B82F6', '#10B981', '#F59E0B', '#8B5CF6', '#6B7280'];
                                    echo $colors[array_search($type, $workout_types) % count($colors)];
                                ?>"></div>
                                <span class="text-gray-700"><?php echo $type['type']; ?></span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="text-gray-600"><?php echo $type['count']; ?></span>
                                <div class="w-20 bg-gray-200 rounded-full h-2">
                                    <div class="h-2 rounded-full" style="width: <?php echo $type['percentage']; ?>%; background-color: <?php
                                        echo $colors[array_search($type, $workout_types) % count($colors)];
                                    ?>"></div>
                                </div>
                                <span class="text-sm text-gray-500"><?php echo $type['percentage']; ?>%</span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <!-- If only one chart remains, adjust grid layout or remove grid if not needed -->
            <?php if (count($workout_types) > 0): ?>
                <!-- This div ensures the layout remains consistent if there's only one chart left -->
                <div class="bg-white rounded-lg shadow-md p-6 flex items-center justify-center text-gray-500">
                    <p>No weekly progress chart available.</p>
                </div>
            <?php endif; ?>
        </div>
        <!-- Goals and Achievements -->
        <div class="grid lg:grid-cols-2 gap-8 mb-8">
            <!-- Monthly Goals -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Monthly Goals</h3>
                <div class="space-y-4">
                    <?php foreach ($monthly_goals as $goal): ?>
                        <div class="border rounded-lg p-4">
                            <div class="flex justify-between items-center mb-2">
                                <h4 class="font-semibold text-gray-800"><?php echo $goal['goal']; ?></h4>
                                <span class="text-sm font-medium <?php echo $goal['percentage'] >= 100 ? 'text-green-600' : 'text-gray-600'; ?>">
                                    <?php echo $goal['percentage']; ?>%
                                </span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2 mb-2">
                                <div class="h-2 rounded-full <?php echo $goal['percentage'] >= 100 ? 'bg-green-500' : 'bg-primary'; ?>"
                                    style="width: <?php echo min($goal['percentage'], 100); ?>%"></div>
                            </div>
                            <p class="text-sm text-gray-600">
                                <?php echo $goal['current']; ?> / <?php echo $goal['target']; ?>
                                <?php if ($goal['percentage'] >= 100): ?>
                                    <i class="fas fa-check-circle text-green-500 ml-2"></i>
                                <?php endif; ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <!-- Recent Achievements -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Recent Achievements</h3>
                <div class="space-y-4">
                    <?php foreach ($achievements as $achievement): ?>
                        <div class="flex items-start space-x-4 p-3 bg-gray-50 rounded-lg">
                            <div class="bg-white p-2 rounded-full shadow-sm">
                                <i class="fas <?php echo $achievement['icon']; ?> <?php echo $achievement['color']; ?>"></i>
                            </div>
                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-800"><?php echo $achievement['title']; ?></h4>
                                <p class="text-sm text-gray-600"><?php echo $achievement['description']; ?></p>
                                <p class="text-xs text-gray-500 mt-1">
                                    <i class="fas fa-calendar mr-1"></i>
                                    <?php echo date('M j, Y', strtotime($achievement['date'])); ?>
                                </p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="mt-4 text-center">
                    <button class="text-primary hover:underline text-sm">
                        <i class="fas fa-trophy mr-1"></i>View All Achievements
                    </button>
                </div>
            </div>
        </div>
        <!-- Personal Records -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Personal Records</h3>
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php foreach ($personal_records as $record): ?>
                    <div class="text-center p-4 rounded-lg <?php echo $record['bgColor']; ?>">
                        <i class="fas <?php echo $record['icon']; ?> <?php echo $record['textColor']; ?> text-2xl mb-2"></i>
                        <h4 class="font-semibold text-gray-800"><?php echo $record['title']; ?></h4>
                        <p class="text-2xl font-bold <?php echo $record['textColor']; ?>"><?php echo $record['value']; ?></p>
                        <p class="text-sm text-gray-600"><?php echo $record['description']; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <!-- Progress Summary -->
        <div class="bg-gradient-to-r from-primary to-secondary rounded-lg p-8 text-white">
            <div class="text-center">
                <h3 class="text-2xl font-bold mb-4">Keep Up the Great Work!</h3>
                <p class="text-blue-100 mb-6">
                    You've completed <?php echo $progress_data['total_workouts']; ?> workouts and burned
                    <?php echo number_format($progress_data['total_calories']); ?> calories. You're on fire! 🔥
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="workouts.php" class="bg-white text-primary px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                        <i class="fas fa-dumbbell mr-2"></i>Start New Workout
                    </a>
                    <button onclick="shareProgress()" class="border-2 border-white text-white px-6 py-3 rounded-lg font-semibold hover:bg-white hover:text-primary transition">
                        <i class="fas fa-share mr-2"></i>Share Progress
                    </button>
                </div>
            </div>
        </div>
    </div>
    <script>
        // Removed Chart.js related variables and functions (progressChart, weeklyData, initChart, showChart)
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        }
        
        function shareProgress() {
            if (navigator.share) {
                navigator.share({
                    title: 'My FIT Platform Progress',
                    text: `I've completed <?php echo $progress_data['total_workouts']; ?> workouts and burned <?php echo number_format($progress_data['total_calories']); ?> calories on FIT Platform!`,
                    url: window.location.href
                });
            } else {
                // Fallback for browsers that don't support Web Share API
                const text = `I've completed <?php echo $progress_data['total_workouts']; ?> workouts and burned <?php echo number_format($progress_data['total_calories']); ?> calories on FIT Platform!`;
                navigator.clipboard.writeText(text).then(() => {
                    alert('Progress copied to clipboard!');
                });
            }
        }
        // Removed initChart call from DOMContentLoaded
        document.addEventListener('DOMContentLoaded', function() {
            // No chart initialization needed
        });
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