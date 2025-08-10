<?php
require_once '../config/database.php';
require_once '../classes/Cart.php';
require_once '../includes/auth.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['count' => 0]);
    exit();
}

$database = new Database();
$db = $database->getConnection();
$cart = new Cart($db);

$count = $cart->getCartCount($_SESSION['user_id']);

echo json_encode(['count' => $count]);
?>
