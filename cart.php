<?php
require_once 'config/database.php';
require_once 'classes/Cart.php';
require_once 'includes/auth.php';

requireLogin();

$database = new Database();
$db = $database->getConnection();
$cart = new Cart($db);

$cart_items = $cart->getCartItems($_SESSION['user_id']);
$total = 0;

foreach ($cart_items as $item) {
    $total += $item['total_price'];
}

// Handle cart updates
if ($_POST) {
    if (isset($_POST['update_quantity'])) {
        $product_id = $_POST['product_id'];
        $quantity = $_POST['quantity'];
        $cart->updateCartItem($_SESSION['user_id'], $product_id, $quantity);
        header('Location: cart.php');
        exit();
    }
    
    if (isset($_POST['remove_item'])) {
        $product_id = $_POST['product_id'];
        $cart->removeFromCart($_SESSION['user_id'], $product_id);
        header('Location: cart.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - FIT Platform</title>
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
                    <a href="cart.php" class="text-primary font-semibold">
                        <i class="fas fa-shopping-cart mr-1"></i>Cart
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
                            <a href="logout.php" class="block px-4 py-2 text-red-600 hover:bg-gray-100">
                                <i class="fas fa-sign-out-alt mr-2"></i>Sign Out
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Shopping Cart</h1>

        <?php if (empty($cart_items)): ?>
            <div class="bg-white rounded-lg shadow-md p-12 text-center">
                <i class="fas fa-shopping-cart text-gray-300 text-6xl mb-4"></i>
                <h2 class="text-2xl font-semibold text-gray-600 mb-4">Your cart is empty</h2>
                <p class="text-gray-500 mb-6">Add some products to get started!</p>
                <a href="products.php" class="bg-primary text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-shopping-bag mr-2"></i>Continue Shopping
                </a>
            </div>
        <?php else: ?>
            <div class="grid lg:grid-cols-3 gap-8">
                <!-- Cart Items -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-lg shadow-md">
                        <div class="p-6 border-b">
                            <h2 class="text-xl font-semibold text-gray-800">Cart Items (<?php echo count($cart_items); ?>)</h2>
                        </div>
                        <div class="divide-y">
                            <?php foreach ($cart_items as $item): ?>
                                <div class="p-6 flex items-center space-x-4">
                                    <img src="<?php echo $item['image_url'] ?: 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80'; ?>" 
                                         alt="<?php echo htmlspecialchars($item['name']); ?>" 
                                         class="w-20 h-20 object-cover rounded-lg">
                                    
                                    <div class="flex-1">
                                        <h3 class="text-lg font-semibold text-gray-800"><?php echo htmlspecialchars($item['name']); ?></h3>
                                        <p class="text-gray-600">$<?php echo number_format($item['current_price'], 2); ?> each</p>
                                        
                                        <div class="flex items-center mt-2 space-x-4">
                                            <form method="POST" class="flex items-center space-x-2">
                                                <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                                                <label class="text-sm text-gray-600">Qty:</label>
                                                <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" 
                                                       min="1" max="10" 
                                                       class="w-16 px-2 py-1 border border-gray-300 rounded text-center">
                                                <button type="submit" name="update_quantity" 
                                                        class="bg-gray-500 text-white px-3 py-1 rounded text-sm hover:bg-gray-600 transition">
                                                    Update
                                                </button>
                                            </form>
                                            
                                            <form method="POST" class="inline">
                                                <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                                                <button type="submit" name="remove_item" 
                                                        class="text-red-600 hover:text-red-800 text-sm"
                                                        onclick="return confirm('Remove this item from cart?')">
                                                    <i class="fas fa-trash mr-1"></i>Remove
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    
                                    <div class="text-right">
                                        <p class="text-lg font-semibold text-gray-800">
                                            $<?php echo number_format($item['total_price'], 2); ?>
                                        </p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">Order Summary</h2>
                        
                        <div class="space-y-3 mb-4">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Subtotal:</span>
                                <span class="font-semibold">$<?php echo number_format($total, 2); ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Shipping:</span>
                                <span class="font-semibold">
                                    <?php echo $total >= 75 ? 'FREE' : '$9.99'; ?>
                                </span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Tax:</span>
                                <span class="font-semibold">$<?php echo number_format($total * 0.085, 2); ?></span>
                            </div>
                            <hr>
                            <div class="flex justify-between text-lg">
                                <span class="font-semibold">Total:</span>
                                <span class="font-bold text-primary">
                                    $<?php echo number_format($total + ($total >= 75 ? 0 : 9.99) + ($total * 0.085), 2); ?>
                                </span>
                            </div>
                        </div>

                        <?php if ($total < 75): ?>
                            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 mb-4">
                                <p class="text-sm text-yellow-800">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Add $<?php echo number_format(75 - $total, 2); ?> more for free shipping!
                                </p>
                            </div>
                        <?php endif; ?>

                        <div class="space-y-3">
                            <a href="checkout.php" class="w-full bg-primary text-white py-3 px-4 rounded-lg hover:bg-blue-700 transition text-center block">
                                <i class="fas fa-credit-card mr-2"></i>Proceed to Checkout
                            </a>
                            <a href="products.php" class="w-full bg-gray-200 text-gray-700 py-3 px-4 rounded-lg hover:bg-gray-300 transition text-center block">
                                <i class="fas fa-shopping-bag mr-2"></i>Continue Shopping
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
