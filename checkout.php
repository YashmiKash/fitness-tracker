<?php
require_once 'config/database.php';
require_once 'classes/Cart.php';
require_once 'classes/Order.php';
require_once 'includes/auth.php';

requireLogin();

$database = new Database();
$db = $database->getConnection();
$cart = new Cart($db);
$order = new Order($db);

$user_id = $_SESSION['user_id'];
$cart_items = $cart->getCartItems($user_id);
$total = 0;

foreach ($cart_items as $item) {
    $total += $item['total_price'];
}

$shipping = $total >= 75 ? 0 : 9.99;
$tax = $total * 0.085;
$final_total = $total + $shipping + $tax;

$confirmation_message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_order'])) {
    $order_number = $order->placeOrder($user_id, $cart_items, $final_total);
    $cart->clearCart($user_id);
    $confirmation_message = "Thank you! Your order <strong>#$order_number</strong> has been placed.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - FIT Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<div class="max-w-3xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Checkout</h1>

    <?php if (!empty($confirmation_message)): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-4 rounded mb-6">
            <?php echo $confirmation_message; ?>
        </div>
        <a href="dashboard.php" class="text-blue-600 underline">Back to Dashboard</a>
    <?php elseif (empty($cart_items)): ?>
        <div class="bg-white p-6 rounded shadow text-center">
            <p class="text-gray-600">Your cart is empty. <a href="products.php" class="text-blue-500 underline">Shop now</a>.</p>
        </div>
    <?php else: ?>
        <div class="bg-white p-6 rounded shadow mb-6">
            <h2 class="text-xl font-semibold text-gray-700 mb-4">Order Summary</h2>
            <ul class="space-y-2 mb-4">
                <?php foreach ($cart_items as $item): ?>
                    <li class="flex justify-between">
                        <span><?php echo htmlspecialchars($item['name']) . ' x' . $item['quantity']; ?></span>
                        <span>$<?php echo number_format($item['total_price'], 2); ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
            <hr class="my-4">
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span>Subtotal:</span>
                    <span>$<?php echo number_format($total, 2); ?></span>
                </div>
                <div class="flex justify-between">
                    <span>Shipping:</span>
                    <span><?php echo $shipping == 0 ? 'FREE' : '$' . number_format($shipping, 2); ?></span>
                </div>
                <div class="flex justify-between">
                    <span>Tax (8.5%):</span>
                    <span>$<?php echo number_format($tax, 2); ?></span>
                </div>
                <div class="flex justify-between font-semibold text-lg">
                    <span>Total:</span>
                    <span>$<?php echo number_format($final_total, 2); ?></span>
                </div>
            </div>
        </div>

        <form method="POST">
            <input type="hidden" name="confirm_order" value="1">
            <button type="submit" class="w-full bg-primary text-white py-3 px-4 rounded-lg hover:bg-blue-700 transition text-center block">
                <i class="fas fa-check-circle mr-2"></i>Confirm Order
            </button>
        </form>
    <?php endif; ?>
</div>
</body>
</html>
