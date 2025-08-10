<?php
class Order {
    private $conn;
    private $table_name = "orders";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function createOrder($user_id, $total_amount, $items, $shipping_address) {
        try {
            $this->conn->beginTransaction();

            // Generate order number
            $order_number = 'ORD-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);

            // Create order
            $query = "INSERT INTO " . $this->table_name . " (user_id, order_number, total_amount, final_amount, shipping_address) VALUES (?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(1, $user_id);
            $stmt->bindParam(2, $order_number);
            $stmt->bindParam(3, $total_amount);
            $stmt->bindParam(4, $total_amount);
            $stmt->bindParam(5, $shipping_address);
            $stmt->execute();

            $order_id = $this->conn->lastInsertId();

            // Add order items
            $item_query = "INSERT INTO order_items (order_id, product_id, product_name, quantity, unit_price, total_price) VALUES (?, ?, ?, ?, ?, ?)";
            $item_stmt = $this->conn->prepare($item_query);

            foreach ($items as $item) {
                $item_stmt->bindParam(1, $order_id);
                $item_stmt->bindParam(2, $item['product_id']);
                $item_stmt->bindParam(3, $item['product_name']);
                $item_stmt->bindParam(4, $item['quantity']);
                $item_stmt->bindParam(5, $item['price']);
                $item_stmt->bindParam(6, $item['total']);
                $item_stmt->execute();
            }

            $this->conn->commit();
            return $order_id;
        } catch (Exception $e) {
            $this->conn->rollback();
            return false;
        }
    }
    public function placeOrder($userId, $items, $totalAmount)
{
    // Normally, you'd insert the order into a database.
    // For now, this is a mock implementation.

    // Here’s how you might store it in a real DB:
    /*
    $query = "INSERT INTO orders (user_id, total_amount, status, created_at) VALUES (?, ?, 'pending', NOW())";
    $stmt = $this->db->prepare($query);
    $stmt->execute([$userId, $totalAmount]);
    $orderId = $this->db->lastInsertId();

    foreach ($items as $item) {
        $productId = $item['product_id'];
        $quantity = $item['quantity'];
        $price = $item['current_price'];
        $stmt = $this->db->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt->execute([$orderId, $productId, $quantity, $price]);
    }
    */

    // Just a mock return for now
    return true;
}


    public function getUserOrders($user_id) {
        try {
            $query = "SELECT o.*, GROUP_CONCAT(CONCAT(oi.product_name, ' (', oi.quantity, ')') SEPARATOR ', ') as items 
                      FROM " . $this->table_name . " o 
                      LEFT JOIN order_items oi ON o.id = oi.order_id 
                      WHERE o.user_id = ? 
                      GROUP BY o.id 
                      ORDER BY o.created_at DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(1, $user_id);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(Exception $e) {
            return [];
        }
    }

    public function getAllOrders() {
        try {
            $query = "SELECT o.*, u.full_name, u.email, GROUP_CONCAT(CONCAT(oi.product_name, ' (', oi.quantity, ')') SEPARATOR ', ') as items 
                      FROM " . $this->table_name . " o 
                      LEFT JOIN users u ON o.user_id = u.id 
                      LEFT JOIN order_items oi ON o.id = oi.order_id 
                      GROUP BY o.id 
                      ORDER BY o.created_at DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(Exception $e) {
            return [];
        }
    }

    public function deleteOrder($id) {
        try {
            $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(1, $id);
            return $stmt->execute();
        } catch(Exception $e) {
            return false;
        }
    }
}
?>
