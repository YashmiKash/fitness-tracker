<?php
require_once 'config/database.php';
require_once 'classes/User.php';
require_once 'includes/auth.php';

requireLogin();

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$user_data = $user->getUserById($_SESSION['user_id']);
$success = '';
$error = '';

if ($_POST) {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $date_of_birth = $_POST['date_of_birth'];
    $gender = $_POST['gender'];

    if (empty($full_name) || empty($email)) {
        $error = 'Full name and email are required';
    } else {
        // Update basic profile info
        if ($user->updateProfile($_SESSION['user_id'], $full_name, $email)) {
            // Update additional fields
            $query = "UPDATE users SET phone = ?, address = ?, date_of_birth = ?, gender = ? WHERE id = ?";
            $stmt = $db->prepare($query);
            $stmt->bindParam(1, $phone);
            $stmt->bindParam(2, $address);
            $stmt->bindParam(3, $date_of_birth);
            $stmt->bindParam(4, $gender);
            $stmt->bindParam(5, $_SESSION['user_id']);
            
            if ($stmt->execute()) {
                $_SESSION['full_name'] = $full_name;
                $_SESSION['email'] = $email;
                $success = 'Profile updated successfully!';
                $user_data = $user->getUserById($_SESSION['user_id']); // Refresh data
            } else {
                $error = 'Error updating profile';
            }
        } else {
            $error = 'Error updating profile';
        }
    }
}

// Handle password change
if (isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error = 'All password fields are required';
    } elseif ($new_password !== $confirm_password) {
        $error = 'New passwords do not match';
    } elseif (strlen($new_password) < 6) {
        $error = 'New password must be at least 6 characters long';
    } else {
        // Verify current password
        if (password_verify($current_password, $user_data['password'])) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $query = "UPDATE users SET password = ? WHERE id = ?";
            $stmt = $db->prepare($query);
            $stmt->bindParam(1, $hashed_password);
            $stmt->bindParam(2, $_SESSION['user_id']);
            
            if ($stmt->execute()) {
                $success = 'Password changed successfully!';
            } else {
                $error = 'Error changing password';
            }
        } else {
            $error = 'Current password is incorrect';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - FIT Platform</title>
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
                    <a href="workouts.php" class="text-gray-600 hover:text-primary transition">
                        <i class="fas fa-dumbbell mr-1"></i>Workouts
                    </a>
                    <a href="products.php" class="text-gray-600 hover:text-primary transition">
                        <i class="fas fa-shopping-bag mr-1"></i>Shop
                    </a>
                    <a href="profile.php" class="text-primary font-semibold">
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
                <a href="profile.php" class="block py-2 text-primary font-semibold">Profile</a>
                <a href="logout.php" class="block py-2 text-red-600">Sign Out</a>
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">My Profile</h1>
            <p class="text-gray-600">Manage your account settings and preferences</p>
        </div>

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

        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Profile Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="text-center mb-6">
                        <div class="w-24 h-24 bg-primary rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-user text-white text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-800"><?php echo htmlspecialchars($user_data['full_name']); ?></h3>
                        <p class="text-gray-600"><?php echo htmlspecialchars($user_data['email']); ?></p>
                        <span class="inline-block px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm mt-2">
                            <?php echo ucfirst($user_data['role']); ?>
                        </span>
                    </div>
                    
                    <div class="space-y-2">
                        <button onclick="showTab('profile')" id="profile-tab" class="w-full text-left px-4 py-2 rounded-lg bg-primary text-white">
                            <i class="fas fa-user mr-2"></i>Profile Information
                        </button>
                        <button onclick="showTab('password')" id="password-tab" class="w-full text-left px-4 py-2 rounded-lg text-gray-600 hover:bg-gray-100">
                            <i class="fas fa-lock mr-2"></i>Change Password
                        </button>
                        <button onclick="showTab('preferences')" id="preferences-tab" class="w-full text-left px-4 py-2 rounded-lg text-gray-600 hover:bg-gray-100">
                            <i class="fas fa-cog mr-2"></i>Preferences
                        </button>
                    </div>
                </div>
            </div>

            <!-- Profile Content -->
            <div class="lg:col-span-2">
                <!-- Profile Information Tab -->
                <div id="profile-content" class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Profile Information</h2>
                    
                    <form method="POST" class="space-y-6">
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">
                                    <i class="fas fa-user mr-2"></i>Full Name *
                                </label>
                                <input type="text" name="full_name" required 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary transition"
                                       value="<?php echo htmlspecialchars($user_data['full_name']); ?>">
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">
                                    <i class="fas fa-envelope mr-2"></i>Email *
                                </label>
                                <input type="email" name="email" required 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary transition"
                                       value="<?php echo htmlspecialchars($user_data['email']); ?>">
                            </div>
                        </div>

                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">
                                    <i class="fas fa-phone mr-2"></i>Phone
                                </label>
                                <input type="tel" name="phone" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary transition"
                                       value="<?php echo htmlspecialchars($user_data['phone'] ?? ''); ?>">
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">
                                    <i class="fas fa-calendar mr-2"></i>Date of Birth
                                </label>
                                <input type="date" name="date_of_birth" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary transition"
                                       value="<?php echo $user_data['date_of_birth'] ?? ''; ?>">
                            </div>
                        </div>

                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">
                                    <i class="fas fa-venus-mars mr-2"></i>Gender
                                </label>
                                <select name="gender" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary transition">
                                    <option value="">Select Gender</option>
                                    <option value="male" <?php echo ($user_data['gender'] ?? '') == 'male' ? 'selected' : ''; ?>>Male</option>
                                    <option value="female" <?php echo ($user_data['gender'] ?? '') == 'female' ? 'selected' : ''; ?>>Female</option>
                                    <option value="other" <?php echo ($user_data['gender'] ?? '') == 'other' ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">
                                    <i class="fas fa-calendar-check mr-2"></i>Member Since
                                </label>
                                <input type="text" readonly 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100"
                                       value="<?php echo date('M j, Y', strtotime($user_data['created_at'])); ?>">
                            </div>
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">
                                <i class="fas fa-map-marker-alt mr-2"></i>Address
                            </label>
                            <textarea name="address" rows="3" 
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary transition"
                                      placeholder="Enter your address"><?php echo htmlspecialchars($user_data['address'] ?? ''); ?></textarea>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="bg-primary text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                                <i class="fas fa-save mr-2"></i>Update Profile
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Change Password Tab -->
                <div id="password-content" class="bg-white rounded-lg shadow-md p-6 hidden">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Change Password</h2>
                    
                    <form method="POST" class="space-y-6">
                        <input type="hidden" name="change_password" value="1">
                        
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">
                                <i class="fas fa-lock mr-2"></i>Current Password
                            </label>
                            <input type="password" name="current_password" required 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary transition"
                                   placeholder="Enter your current password">
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">
                                <i class="fas fa-key mr-2"></i>New Password
                            </label>
                            <input type="password" name="new_password" required 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary transition"
                                   placeholder="Enter new password (min 6 characters)">
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">
                                <i class="fas fa-key mr-2"></i>Confirm New Password
                            </label>
                            <input type="password" name="confirm_password" required 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary transition"
                                   placeholder="Confirm your new password">
                        </div>

                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <div class="flex">
                                <i class="fas fa-exclamation-triangle text-yellow-600 mr-2 mt-1"></i>
                                <div class="text-sm text-yellow-800">
                                    <p class="font-semibold mb-1">Password Requirements:</p>
                                    <ul class="list-disc list-inside space-y-1">
                                        <li>At least 6 characters long</li>
                                        <li>Mix of letters and numbers recommended</li>
                                        <li>Avoid using personal information</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="bg-red-500 text-white px-6 py-2 rounded-lg hover:bg-red-600 transition">
                                <i class="fas fa-key mr-2"></i>Change Password
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Preferences Tab -->
                <div id="preferences-content" class="bg-white rounded-lg shadow-md p-6 hidden">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Preferences</h2>
                    
                    <div class="space-y-6">
                        <div class="border-b pb-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Notifications</h3>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-medium text-gray-800">Email Notifications</p>
                                        <p class="text-sm text-gray-600">Receive updates about your workouts and orders</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer" checked>
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                                    </label>
                                </div>
                                
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-medium text-gray-800">Workout Reminders</p>
                                        <p class="text-sm text-gray-600">Get reminded about your scheduled workouts</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer" checked>
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                                    </label>
                                </div>

                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-medium text-gray-800">Marketing Emails</p>
                                        <p class="text-sm text-gray-600">Receive promotional offers and fitness tips</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="border-b pb-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Privacy</h3>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-medium text-gray-800">Profile Visibility</p>
                                        <p class="text-sm text-gray-600">Make your profile visible to other users</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer" checked>
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                                    </label>
                                </div>

                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-medium text-gray-800">Activity Tracking</p>
                                        <p class="text-sm text-gray-600">Allow tracking of your workout activities</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer" checked>
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Account Actions</h3>
                            <div class="space-y-4">
                                <button class="w-full bg-yellow-500 text-white py-2 px-4 rounded-lg hover:bg-yellow-600 transition text-left">
                                    <i class="fas fa-download mr-2"></i>Download My Data
                                </button>
                                <button class="w-full bg-red-500 text-white py-2 px-4 rounded-lg hover:bg-red-600 transition text-left">
                                    <i class="fas fa-trash mr-2"></i>Delete Account
                                </button>
                            </div>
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

        function showTab(tabName) {
            // Hide all content
            document.getElementById('profile-content').classList.add('hidden');
            document.getElementById('password-content').classList.add('hidden');
            document.getElementById('preferences-content').classList.add('hidden');

            // Reset all tab buttons
            document.getElementById('profile-tab').className = 'w-full text-left px-4 py-2 rounded-lg text-gray-600 hover:bg-gray-100';
            document.getElementById('password-tab').className = 'w-full text-left px-4 py-2 rounded-lg text-gray-600 hover:bg-gray-100';
            document.getElementById('preferences-tab').className = 'w-full text-left px-4 py-2 rounded-lg text-gray-600 hover:bg-gray-100';

            // Show selected content and highlight tab
            document.getElementById(tabName + '-content').classList.remove('hidden');
            document.getElementById(tabName + '-tab').className = 'w-full text-left px-4 py-2 rounded-lg bg-primary text-white';
        }
    </script>
</body>
</html>
