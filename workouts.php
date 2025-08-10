<?php
require_once 'config/database.php';
require_once 'classes/WorkoutPlan.php';
require_once 'includes/auth.php';

requireLogin();

$database = new Database();
$db = $database->getConnection();
$workoutPlan = new WorkoutPlan($db);

$workouts = $workoutPlan->getAllWorkoutPlans();

// Filter by difficulty if requested
$filter_difficulty = isset($_GET['difficulty']) ? $_GET['difficulty'] : '';
if ($filter_difficulty) {
    $workouts = $workoutPlan->getWorkoutsByDifficulty($filter_difficulty);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workouts - FIT Platform</title>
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
                    <a href="dashboard.php" class="text-gray-600 hover:text-primary transition">
                        <i class="fas fa-tachometer-alt mr-1"></i>Dashboard
                    </a>
                    <a href="workouts.php" class="text-primary font-semibold">
                        <i class="fas fa-dumbbell mr-1"></i>Workouts
                    </a>
                    <a href="products.php" class="text-gray-600 hover:text-primary transition">
                        <i class="fas fa-shopping-bag mr-1"></i>Shop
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
                            <button onclick="showSignOutModal()" class="w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100">
                                <i class="fas fa-sign-out-alt mr-2"></i>Sign Out
                            </button>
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
                <a href="workouts.php" class="block py-2 text-primary font-semibold">Workouts</a>
                <a href="products.php" class="block py-2 text-gray-600">Shop</a>
                <a href="profile.php" class="block py-2 text-gray-600">Profile</a>
                <button onclick="showSignOutModal()" class="block py-2 text-red-600 text-left w-full">Sign Out</button>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Workout Plans</h1>
            <p class="text-gray-600">Choose from our collection of expertly designed workout plans</p>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h3 class="text-lg font-semibold mb-4">Filter by Difficulty</h3>
            <div class="flex flex-wrap gap-4">
                <a href="workouts.php" class="px-4 py-2 rounded-lg <?php echo !$filter_difficulty ? 'bg-primary text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?> transition">
                    All Levels
                </a>
                <a href="workouts.php?difficulty=beginner" class="px-4 py-2 rounded-lg <?php echo $filter_difficulty == 'beginner' ? 'bg-green-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?> transition">
                    <i class="fas fa-seedling mr-1"></i>Beginner
                </a>
                <a href="workouts.php?difficulty=intermediate" class="px-4 py-2 rounded-lg <?php echo $filter_difficulty == 'intermediate' ? 'bg-orange-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?> transition">
                    <i class="fas fa-fire mr-1"></i>Intermediate
                </a>
                <a href="workouts.php?difficulty=advanced" class="px-4 py-2 rounded-lg <?php echo $filter_difficulty == 'advanced' ? 'bg-red-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?> transition">
                    <i class="fas fa-bolt mr-1"></i>Advanced
                </a>
            </div>
        </div>

        <!-- Workout Plans Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
    <?php foreach ($workouts as $workout): ?>
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition group">
            <div class="relative">
                <?php
                // Method 1: Assign images based on workout ID
                $workout_images = [
                    1 => 'images/push-up-exercises.jpg',
                    2 => 'images/2image.jpg',
                    3 => 'images/3image.jpg',
                    4 => 'images/4image.jpg',
                    5 => 'images/5image.jpg',
                    6 => 'images/6image.jpg',
                    7 => 'images/7image.jpg',
                    8 => 'images/8images.jpg',
                    9 => 'images/9image.jpg',
                    10 => 'images/10image.jpg'
                ];
                
                // Get image for this workout, fallback to default if not found
                $workout_image = isset($workout_images[$workout['id']]) 
                    ? $workout_images[$workout['id']] 
                    : 'images/default-workout.jpg';
                ?>
                <img src="<?php echo $workout_image; ?>" 
                     alt="<?php echo htmlspecialchars($workout['title']); ?>"
                     class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300">
                <div class="absolute top-4 left-4">
                    <?php
                    $difficulty_colors = [
                        'beginner' => 'bg-green-500',
                        'intermediate' => 'bg-orange-500',
                        'advanced' => 'bg-red-500'
                    ];
                    $color = $difficulty_colors[$workout['difficulty_level']] ?? 'bg-gray-500';
                    ?>
                    <span class="<?php echo $color; ?> text-white px-3 py-1 rounded-full text-sm font-semibold">
                        <?php echo ucfirst($workout['difficulty_level']); ?>
                    </span>
                </div>
                <div class="absolute top-4 right-4 bg-black bg-opacity-50 text-white px-2 py-1 rounded text-sm">
                    <i class="fas fa-clock mr-1"></i><?php echo $workout['duration']; ?>
                </div>
            </div>
            <!-- Rest of your workout card content -->
            <div class="p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-2"><?php echo htmlspecialchars($workout['title']); ?></h3>
                <p class="text-gray-600 mb-4 line-clamp-3"><?php echo htmlspecialchars(substr($workout['description'], 0, 120)) . '...'; ?></p>
                
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center text-sm text-gray-500">
                        <i class="fas fa-bullseye mr-1"></i>
                        <span><?php echo htmlspecialchars($workout['target_muscle']); ?></span>
                    </div>
                    <?php if ($workout['calories_burned']): ?>
                        <div class="flex items-center text-sm text-orange-600">
                            <i class="fas fa-fire mr-1"></i>
                            <span><?php echo $workout['calories_burned']; ?> cal</span>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="flex gap-2">
                    <button onclick="viewWorkout(<?php echo $workout['id']; ?>)" 
                            class="flex-1 bg-primary text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition">
                        <i class="fas fa-eye mr-1"></i>View Details
                    </button>
                    <button onclick="startWorkout(<?php echo $workout['id']; ?>, '<?php echo htmlspecialchars($workout['title']); ?>')" 
                            class="bg-green-500 text-white py-2 px-4 rounded-lg hover:bg-green-600 transition">
                        <i class="fas fa-play mr-1"></i>Start
                    </button>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

        <?php if (empty($workouts)): ?>
            <div class="text-center py-12">
                <i class="fas fa-dumbbell text-gray-300 text-6xl mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">No workouts found</h3>
                <p class="text-gray-500">Try adjusting your filters or check back later for new workouts.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Workout Detail Modal -->
    <div id="workoutModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 id="modalTitle" class="text-2xl font-bold text-gray-800"></h2>
                    <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div id="modalContent">
                    <!-- Content will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    <!-- Workout Timer Modal -->
    <div id="workoutTimerModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg max-w-md w-full p-6">
            <div class="text-center">
                <h2 id="timerWorkoutTitle" class="text-2xl font-bold text-gray-800 mb-4"></h2>
                
                <div class="mb-6">
                    <div id="timerDisplay" class="text-6xl font-bold text-primary mb-2">00:00</div>
                    <p class="text-gray-600">Workout Time</p>
                </div>

                <div class="flex gap-4 mb-4">
                    <button id="startPauseBtn" onclick="toggleTimer()" 
                            class="flex-1 bg-green-500 text-white py-3 px-4 rounded-lg hover:bg-green-600 transition">
                        <i class="fas fa-play mr-2"></i>Start
                    </button>
                    <button onclick="resetTimer()" 
                            class="bg-yellow-500 text-white py-3 px-4 rounded-lg hover:bg-yellow-600 transition">
                        <i class="fas fa-redo mr-2"></i>Reset
                    </button>
                    <button onclick="stopWorkout()" 
                            class="bg-red-500 text-white py-3 px-4 rounded-lg hover:bg-red-600 transition">
                        <i class="fas fa-stop mr-2"></i>Finish
                    </button>
                </div>

                <div class="text-sm text-gray-600">
                    <p>Stay focused and give your best effort!</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Sign Out Modal -->
    <div id="signOutModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg max-w-md w-full p-6">
            <div class="text-center">
                <i class="fas fa-sign-out-alt text-red-500 text-4xl mb-4"></i>
                <h2 class="text-2xl font-bold text-gray-800 mb-2">Sign Out</h2>
                <p class="text-gray-600 mb-6">Are you sure you want to sign out?</p>
                
                <div class="flex gap-4">
                    <button onclick="closeSignOutModal()" 
                            class="flex-1 bg-gray-500 text-white py-2 px-4 rounded-lg hover:bg-gray-600 transition">
                        Cancel
                    </button>
                    <button onclick="window.location.href='index.html'" 
                            class="flex-1 bg-blue-500 text-white py-2 px-4 rounded-lg hover:bg-blue-600 transition">
                        <i class="fas fa-home mr-2"></i>Go to Home
                    </button>
                    <button onclick="window.location.href='logout.php'" 
                            class="flex-1 bg-red-500 text-white py-2 px-4 rounded-lg hover:bg-red-600 transition">
                        <i class="fas fa-sign-out-alt mr-2"></i>Sign Out
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let workoutTimer = null;
        let workoutSeconds = 0;
        let isTimerRunning = false;

        // Define the same workout image mapping in JavaScript
        const workoutImages = {
            1: 'images/push-up-exercises.jpg',
            2: 'images/2image.jpg',
            3: 'images/3image.jpg',
            4: 'images/4image.jpg',
            5: 'images/5image.jpg',
            6: 'images/6image.jpg',
            7: 'images/7image.jpg',
            8: 'images/8images.jpg',
            9: 'images/9image.jpg',
            10: 'images/10image.jpg'
        };

        function getWorkoutImage(workoutId) {
            return workoutImages[workoutId] || 'images/default-workout.jpg';
        }

        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        }

        function showSignOutModal() {
            document.getElementById('signOutModal').classList.remove('hidden');
        }

        function closeSignOutModal() {
            document.getElementById('signOutModal').classList.add('hidden');
        }

        function viewWorkout(workoutId) {
            fetch(`api/get-workout.php?id=${workoutId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Use the same image mapping logic
                        const workoutImage = getWorkoutImage(data.workout.id);
                        
                        document.getElementById('modalTitle').textContent = data.workout.title;
                        document.getElementById('modalContent').innerHTML = `
                            <img src="${workoutImage}" 
                                 alt="${data.workout.title}" class="w-full h-64 object-cover rounded-lg mb-4">
                            <div class="grid md:grid-cols-2 gap-4 mb-4">
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <h4 class="font-semibold mb-2">Workout Details</h4>
                                    <p><strong>Difficulty:</strong> ${data.workout.difficulty_level}</p>
                                    <p><strong>Duration:</strong> ${data.workout.duration}</p>
                                    <p><strong>Target:</strong> ${data.workout.target_muscle}</p>
                                    <p><strong>Calories:</strong> ${data.workout.calories_burned || 'N/A'}</p>
                                </div>
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <h4 class="font-semibold mb-2">Equipment Needed</h4>
                                    <p>${data.workout.equipment_needed || 'No equipment needed'}</p>
                                </div>
                            </div>
                            <div class="mb-4">
                                <h4 class="font-semibold mb-2">Description</h4>
                                <p class="text-gray-600">${data.workout.description}</p>
                            </div>
                            <div class="mb-6">
                                <h4 class="font-semibold mb-2">Instructions</h4>
                                <p class="text-gray-600">${data.workout.instructions}</p>
                            </div>
                            <div class="flex gap-4">
                                <button onclick="startWorkout(${data.workout.id}, '${data.workout.title}')" class="bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-600 transition">
                                    <i class="fas fa-play mr-2"></i>Start Workout
                                </button>
                                <button onclick="addToFavorites(${data.workout.id})" class="bg-red-500 text-white px-6 py-2 rounded-lg hover:bg-red-600 transition">
                                    <i class="fas fa-heart mr-2"></i>Add to Favorites
                                </button>
                            </div>
                        `;
                        document.getElementById('workoutModal').classList.remove('hidden');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error loading workout details');
                });
        }

        function startWorkout(workoutId, workoutTitle) {
            closeModal();
            document.getElementById('timerWorkoutTitle').textContent = workoutTitle;
            document.getElementById('workoutTimerModal').classList.remove('hidden');
            resetTimer();
        }

        function toggleTimer() {
            const btn = document.getElementById('startPauseBtn');
            
            if (isTimerRunning) {
                // Pause timer
                clearInterval(workoutTimer);
                isTimerRunning = false;
                btn.innerHTML = '<i class="fas fa-play mr-2"></i>Resume';
                btn.className = btn.className.replace('bg-red-500', 'bg-green-500').replace('hover:bg-red-600', 'hover:bg-green-600');
            } else {
                // Start timer
                workoutTimer = setInterval(() => {
                    workoutSeconds++;
                    updateTimerDisplay();
                }, 1000);
                isTimerRunning = true;
                btn.innerHTML = '<i class="fas fa-pause mr-2"></i>Pause';
                btn.className = btn.className.replace('bg-green-500', 'bg-red-500').replace('hover:bg-green-600', 'hover:bg-red-600');
            }
        }

        function resetTimer() {
            clearInterval(workoutTimer);
            workoutSeconds = 0;
            isTimerRunning = false;
            updateTimerDisplay();
            const btn = document.getElementById('startPauseBtn');
            btn.innerHTML = '<i class="fas fa-play mr-2"></i>Start';
            btn.className = btn.className.replace('bg-red-500', 'bg-green-500').replace('hover:bg-red-600', 'hover:bg-green-600');
        }

        function updateTimerDisplay() {
            const minutes = Math.floor(workoutSeconds / 60);
            const seconds = workoutSeconds % 60;
            document.getElementById('timerDisplay').textContent = 
                `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        }

        function stopWorkout() {
            clearInterval(workoutTimer);
            const minutes = Math.floor(workoutSeconds / 60);
            const seconds = workoutSeconds % 60;
            
            alert(`Great job! You worked out for ${minutes} minutes and ${seconds} seconds.`);
            
            // Reset and close
            resetTimer();
            document.getElementById('workoutTimerModal').classList.add('hidden');
        }

        function addToFavorites(workoutId) {
            fetch('api/add-to-favorites.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    item_type: 'workout',
                    item_id: workoutId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Added to favorites!');
                } else {
                    alert('Error adding to favorites');
                }
            });
        }

        function closeModal() {
            document.getElementById('workoutModal').classList.add('hidden');
        }

        // Close modals when clicking outside
        document.getElementById('workoutModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        document.getElementById('signOutModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeSignOutModal();
            }
        });

        document.getElementById('workoutTimerModal').addEventListener('click', function(e) {
            if (e.target === this) {
                // Don't close timer modal by clicking outside
            }
        });
    </script>
</body>
</html>