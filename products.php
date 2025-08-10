<?php
require_once 'config/database.php';
require_once 'classes/Product.php';
require_once 'classes/Cart.php';
require_once 'includes/auth.php';

requireLogin();

$database = new Database();
$db = $database->getConnection();
$product = new Product($db);
$cart = new Cart($db);

// Fetch products from the database
$products = $product->getAllProducts();

// Sample products with working images if database is empty (for testing)
if (empty($products)) {
    $products = [
        [
            'id' => 1,
            'name' => 'Premium Whey Protein',
            'description' => 'High-quality whey protein powder for muscle building and recovery. Contains 25g protein per serving.',
            'price' => 49.99,
            'sale_price' => 39.99,
            'stock_quantity' => 50,
            'image_url' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=400&h=300&fit=crop&auto=format',
            'category_name' => 'Supplements',
            'category_id' => 1,
            'is_featured' => 1
        ],
        [
            'id' => 2,
            'name' => 'Adjustable Dumbbell Set',
            'description' => 'Professional adjustable dumbbells ranging from 5-50 lbs. Perfect for home workouts.',
            'price' => 299.99,
            'sale_price' => null,
            'stock_quantity' => 15,
            'image_url' => 'https://images.unsplash.com/photo-1590487900762-b9e76100914e?w=400&h=300&fit=crop&auto=format',
            'category_name' => 'Equipment',
            'category_id' => 2,
            'is_featured' => 0
        ],
        [
            'id' => 3,
            'name' => 'Yoga Mat Premium',
            'description' => 'Non-slip yoga mat with excellent grip and cushioning. Eco-friendly material.',
            'price' => 29.99,
            'sale_price' => 24.99,
            'stock_quantity' => 30,
            'image_url' => 'https://images.unsplash.com/photo-1549576490-b0b4831ef60a?w=400&h=300&fit=crop&auto=format',
            'category_name' => 'Accessories',
            'category_id' => 3,
            'is_featured' => 1
        ],
        [
            'id' => 4,
            'name' => 'Resistance Bands Set',
            'description' => 'Complete resistance bands set with multiple resistance levels. Includes door anchor and handles.',
            'price' => 19.99,
            'sale_price' => null,
            'stock_quantity' => 25,
            'image_url' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=400&h=300&fit=crop&auto=format',
            'category_name' => 'Equipment',
            'category_id' => 2,
            'is_featured' => 0
        ],
        [
            'id' => 5,
            'name' => 'BCAA Energy Drink',
            'description' => 'Branch Chain Amino Acids energy drink for pre and post workout energy boost.',
            'price' => 34.99,
            'sale_price' => 29.99,
            'stock_quantity' => 40,
            'image_url' => 'https://images.unsplash.com/photo-1594882645126-14020914d58d?w=400&h=300&fit=crop&auto=format',
            'category_name' => 'Supplements',
            'category_id' => 1,
            'is_featured' => 0
        ],
        [
            'id' => 6,
            'name' => 'Gym Gloves Pro',
            'description' => 'Professional weightlifting gloves with wrist support and anti-slip palm grip.',
            'price' => 24.99,
            'sale_price' => null,
            'stock_quantity' => 35,
            'image_url' => 'https://images.unsplash.com/photo-1584464491033-06628f3a6b7b?w=400&h=300&fit=crop&auto=format',
            'category_name' => 'Accessories',
            'category_id' => 3,
            'is_featured' => 1
        ],
        [
            'id' => 7,
            'name' => 'Premium Kettlebell',
            'description' => 'Cast iron kettlebell with comfortable grip handle. Available in multiple weights.',
            'price' => 59.99,
            'sale_price' => 49.99,
            'stock_quantity' => 20,
            'image_url' => 'https://images.unsplash.com/photo-1517963879433-6ad2b056d712?w=400&h=300&fit=crop&auto=format',
            'category_name' => 'Equipment',
            'category_id' => 2,
            'is_featured' => 1
        ],
        [
            'id' => 8,
            'name' => 'Pre-Workout Formula',
            'description' => 'Advanced pre-workout supplement with caffeine, creatine, and amino acids for maximum energy.',
            'price' => 39.99,
            'sale_price' => null,
            'stock_quantity' => 45,
            'image_url' => 'https://images.unsplash.com/photo-1571770095004-7c615da53a93?w=400&h=300&fit=crop&auto=format',
            'category_name' => 'Supplements',
            'category_id' => 1,
            'is_featured' => 0
        ]
    ];
}

$categories = $product->getCategories();
if (empty($categories)) {
    $categories = [
        ['id' => 1, 'name' => 'Supplements'],
        ['id' => 2, 'name' => 'Equipment'],
        ['id' => 3, 'name' => 'Accessories']
    ];
}

$cart_count = $cart->getCartCount($_SESSION['user_id']);

// Filter by category if requested
$filter_category = isset($_GET['category']) ? $_GET['category'] : '';
if ($filter_category) {
    $products = array_filter($products, function($p) use ($filter_category) {
        return $p['category_id'] == $filter_category;
    });
}

/**
 * Function to get the correct image path for a product.
 * Uses predefined mapping similar to workouts page.
 */
function getProductImage($product_id) {
    // Product image mapping - assign specific images to each product ID
    $product_images = [
        1 => 'assets/images/products/premium-whey-protein.jpg',
        2 => 'assets/images/products/resistance-bands-set.jpg',
        3 => 'assets/images/products/yoga-mat-pro.jpg',
        4 => 'assets/images/products/pre-workout-energy.jpg',
        5 => 'assets/images/products/adjustable-dumbbells.jpg',
        6 => 'assets/images/products/fitness-tracker-watch.jpg',
        7 => 'assets/images/products/workout-tank-top.jpg',
        8 => 'assets/images/products/protein-shaker-bottle.jpg',
        9 => 'assets/images/products/foam-roller.jpg',
        10 => 'assets/images/products/creatine-monohydrate.jpg',
        11 => 'assets/images/products/kettlebell-set.jpg',
        12 => 'assets/images/products/sports-water-bottle.jpg',
        13 => 'assets/images/products/workout-gloves.jpg',
        14 => 'assets/images/products/jump-rope.jpg',
        15 => 'assets/images/products/multivitamin.jpg'
        ];
    
    // Get image for this product, fallback to default if not found
    return isset($product_images[$product_id]) 
        ? $product_images[$product_id] 
        : 'images/products/default-product.jpg';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop - FIT Platform</title>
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
    <style>
        .product-image {
            transition: transform 0.3s ease;
        }
        .product-card:hover .product-image {
            transform: scale(1.05);
        }
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</head>
<body class="bg-gray-100">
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
                    <a href="products.php" class="text-primary font-semibold">
                        <i class="fas fa-shopping-bag mr-1"></i>Shop
                    </a>
                    <a href="cart.php" class="text-gray-600 hover:text-primary transition relative">
                        <i class="fas fa-shopping-cart mr-1"></i>Cart
                        <?php if ($cart_count > 0): ?>
                            <span id="cart-count" class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
                                <?php echo $cart_count; ?>
                            </span>
                        <?php endif; ?>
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
                <a href="workouts.php" class="block py-2 text-gray-600">Workouts</a>
                <a href="products.php" class="block py-2 text-primary font-semibold">Shop</a>
                <a href="cart.php" class="block py-2 text-gray-600">Cart</a>
                <a href="profile.php" class="block py-2 text-gray-600">Profile</a>
                <button onclick="showSignOutModal()" class="block py-2 text-red-600 text-left w-full">Sign Out</button>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Fitness Store</h1>
            <p class="text-gray-600">Premium fitness products to support your journey</p>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h3 class="text-lg font-semibold mb-4">Filter by Category</h3>
            <div class="flex flex-wrap gap-4">
                <a href="products.php" class="px-4 py-2 rounded-lg <?php echo !$filter_category ? 'bg-primary text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?> transition">
                    All Products
                </a>
                <?php foreach ($categories as $category): ?>
                    <a href="products.php?category=<?php echo $category['id']; ?>" 
                        class="px-4 py-2 rounded-lg <?php echo $filter_category == $category['id'] ? 'bg-primary text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?> transition">
                        <?php echo htmlspecialchars($category['name']); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <?php foreach ($products as $product_item): ?>
                <div class="product-card bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                    <div class="relative overflow-hidden">
                        <?php
                        // Use the predefined image mapping
                        $product_image = getProductImage($product_item['id']);
                        ?>
                        <img src="<?php echo $product_image; ?>" 
                             alt="<?php echo htmlspecialchars($product_item['name']); ?>" 
                             class="product-image w-full h-48 object-cover"
                             loading="lazy">
                        
                        <?php if ($product_item['sale_price']): ?>
                            <div class="absolute top-2 left-2 bg-red-500 text-white px-2 py-1 rounded text-sm font-semibold">
                                SALE
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($product_item['is_featured']): ?>
                            <div class="absolute top-2 right-2 bg-yellow-500 text-white px-2 py-1 rounded text-sm">
                                <i class="fas fa-star"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="p-4">
                        <div class="mb-2">
                            <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">
                                <?php echo htmlspecialchars($product_item['category_name']); ?>
                            </span>
                        </div>
                        
                        <h3 class="text-lg font-semibold text-gray-800 mb-2 line-clamp-2">
                            <?php echo htmlspecialchars($product_item['name']); ?>
                        </h3>
                        
                        <p class="text-gray-600 text-sm mb-3 line-clamp-2">
                            <?php echo htmlspecialchars(substr($product_item['description'], 0, 100)) . (strlen($product_item['description']) > 100 ? '...' : ''); ?>
                        </p>
                        
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center space-x-2">
                                <?php if ($product_item['sale_price']): ?>
                                    <span class="text-lg font-bold text-green-600">
                                        $<?php echo number_format($product_item['sale_price'], 2); ?>
                                    </span>
                                    <span class="text-sm text-gray-500 line-through">
                                        $<?php echo number_format($product_item['price'], 2); ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-lg font-bold text-gray-800">
                                        $<?php echo number_format($product_item['price'], 2); ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="text-sm text-gray-500">
                                <i class="fas fa-box mr-1"></i>
                                <?php echo $product_item['stock_quantity']; ?> left
                            </div>
                        </div>
                        
                        <div class="flex gap-2">
                            <button onclick="addToCart(<?php echo $product_item['id']; ?>)" 
                                    class="flex-1 bg-primary text-white py-2 px-3 rounded-lg hover:bg-blue-700 transition text-sm <?php echo $product_item['stock_quantity'] <= 0 ? 'opacity-50 cursor-not-allowed' : ''; ?>"
                                    <?php echo $product_item['stock_quantity'] <= 0 ? 'disabled' : ''; ?>>
                                <i class="fas fa-cart-plus mr-1"></i>
                                <?php echo $product_item['stock_quantity'] <= 0 ? 'Out of Stock' : 'Add to Cart'; ?>
                            </button>
                            <button onclick="viewProduct(<?php echo $product_item['id']; ?>)" 
                                    class="bg-gray-200 text-gray-700 py-2 px-3 rounded-lg hover:bg-gray-300 transition text-sm">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($products)): ?>
            <div class="text-center py-12">
                <i class="fas fa-shopping-bag text-gray-300 text-6xl mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">No products found</h3>
                <p class="text-gray-500">Try adjusting your filters or check back later for new products.</p>
            </div>
        <?php endif; ?>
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

    <!-- Notification -->
    <div id="notification" class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg transform translate-x-full transition-transform duration-300 z-50">
        <i class="fas fa-check-circle mr-2"></i>
        <span id="notification-text">Product added to cart!</span>
    </div>

    <script>
        // Define the same product image mapping in JavaScript
        const productImages = {
            1: 'assets/images/products/premium-whey-protein.jpg',
            2: 'assets/images/products/resistance-bands-set.jpg',
            3: 'assets/images/products/yoga-mat-pro.jpg',
            4: 'assets/images/products/pre-workout-energy.jpg',
            5: 'assets/images/products/adjustable-dumbbells.jpg',
            6: 'assets/images/products/fitness-tracker-watch.jpg',
            7: 'assets/images/products/workout-tank-top.jpg',
            8: 'assets/images/products/protein-shaker-bottle.jpg',
            9: 'assets/images/products/foam-roller.jpg',
            10: 'assets/images/products/creatine-monohydrate.jpg',
            11: 'assets/images/products/kettlebell-set.jpg',
            12: 'assets/images/products/sports-water-bottle.jpg',
            13: 'assets/images/products/workout-gloves.jpg',
            14: 'assets/images/products/jump-rope.jpg',
            15: 'assets/images/products/multivitamin.jpg'
        };

        function getProductImage(productId) {
            return productImages[productId] || 'assets/images/products/default-product.jpg';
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

        function addToCart(productId) {
            fetch('api/add-to-cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: 1
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('Product added to cart!', 'success');
                    updateCartCount();
                } else {
                    showNotification(data.message || 'Error adding product to cart', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Error adding product to cart', 'error');
            });
        }

        function viewProduct(productId) {
            window.location.href = `product-detail.php?id=${productId}`;
        }

        function showNotification(message, type = 'success') {
            const notification = document.getElementById('notification');
            const notificationText = document.getElementById('notification-text');
            
            notificationText.textContent = message;
            
            // Reset classes and apply appropriate color
            notification.className = 'fixed top-4 right-4 text-white px-6 py-3 rounded-lg shadow-lg transform translate-x-full transition-transform duration-300 z-50';
            
            if (type === 'error') {
                notification.classList.add('bg-red-500');
            } else {
                notification.classList.add('bg-green-500');
            }
            
            // Show notification
            notification.classList.remove('translate-x-full');
            
            // Hide after 3 seconds
            setTimeout(() => {
                notification.classList.add('translate-x-full');
            }, 3000);
        }

        function updateCartCount() {
            fetch('api/get-cart-count.php')
                .then(response => response.json())
                .then(data => {
                    const cartCount = document.getElementById('cart-count');
                    if (data.count > 0) {
                        if (cartCount) {
                            cartCount.textContent = data.count;
                        } else {
                            // Create cart count badge if it doesn't exist
                            const cartLink = document.querySelector('a[href="cart.php"]');
                            if (cartLink) {
                                const badge = document.createElement('span');
                                badge.id = 'cart-count';
                                badge.className = 'absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center';
                                badge.textContent = data.count;
                                cartLink.style.position = 'relative';
                                cartLink.appendChild(badge);
                            }
                        }
                    } else if (cartCount) {
                        cartCount.remove();
                    }
                })
                .catch(error => {
                    console.error('Error updating cart count:', error);
                });
        }

        // Close modal when clicking outside
        document.getElementById('signOutModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeSignOutModal();
            }
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(e) {
            const mobileMenu = document.getElementById('mobile-menu');
            const menuButton = document.querySelector('[onclick="toggleMobileMenu()"]');
            
            if (!mobileMenu.contains(e.target) && !menuButton.contains(e.target)) {
                mobileMenu.classList.add('hidden');
            }
        });
    </script>
</body>
</html>