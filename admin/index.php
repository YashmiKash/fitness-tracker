<?php
require_once '../includes/auth.php';
requireAdmin(); // Ensure only admins can access this page

// Redirect to manage-products.php as it's the primary admin functionality for now
header("location: manage-products.php");
exit;
?>