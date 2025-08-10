<?php
class Cart {
    private $conn;
    private $table_name = "shopping_cart";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function addToCart($user_id, $product_id, $quantity = 1) {
        try {
            // Check if item already exists in cart
            $check_query = "SELECT id, quantity FROM " . $this->table_name . " WHERE user_id = ? AND product_id = ?";
            $check_stmt = $this->conn->prepare($check_query);
            $check_stmt->bindParam(1, $user_id);
            $check_stmt->bindParam(2, $product_id);
            $check_stmt->execute();

            if ($check_stmt->rowCount() > 0) {
                // Update quantity
                $row = $check_stmt->fetch(PDO::FETCH_ASSOC);
                $new_quantity = $row['quantity'] + $quantity;
                
                $update_query = "UPDATE " . $this->table_name . " SET quantity = ? WHERE id = ?";
                $update_stmt = $this->conn->prepare($update_query);
                $update_stmt->bindParam(1, $new_quantity);
                $update_stmt->bindParam(2, $row['id']);
                return $update_stmt->execute();
            } else {
                // Add new item
                $insert_query = "INSERT INTO " . $this->table_name . " (user_id, product_id, quantity) VALUES (?, ?, ?)";
                $insert_stmt = $this->conn->prepare($insert_query);
                $insert_stmt->bindParam(1, $user_id);
                $insert_stmt->bindParam(2, $product_id);
                $insert_stmt->bindParam(3, $quantity);
                return $insert_stmt->execute();
            }
        } catch(Exception $e) {
            return false;
        }
    }

    public function getCartItems($user_id) {
        try {
            $query = "SELECT c.*, p.name, p.price, p.sale_price, p.image_url, 
                             (CASE WHEN p.sale_price IS NOT NULL THEN p.sale_price ELSE p.price END) as current_price,
                             (c.quantity * (CASE WHEN p.sale_price IS NOT NULL THEN p.sale_price ELSE p.price END)) as total_price
                      FROM " . $this->table_name . " c 
                      JOIN products p ON c.product_id = p.id 
                      WHERE c.user_id = ? AND p.is_active = 1
                      ORDER BY c.created_at DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(1, $user_id);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(Exception $e) {
            return [];
        }
    }

    public function updateCartItem($user_id, $product_id, $quantity) {
        try {
            if ($quantity <= 0) {
                return $this->removeFromCart($user_id, $product_id);
            }

            $query = "UPDATE " . $this->table_name . " SET quantity = ? WHERE user_id = ? AND product_id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(1, $quantity);
            $stmt->bindParam(2, $user_id);
            $stmt->bindParam(3, $product_id);
            return $stmt->execute();
        } catch(Exception $e) {
            return false;
        }
    }

    public function removeFromCart($user_id, $product_id) {
        try {
            $query = "DELETE FROM " . $this->table_name . " WHERE user_id = ? AND product_id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(1, $user_id);
            $stmt->bindParam(2, $product_id);
            return $stmt->execute();
        } catch(Exception $e) {
            return false;
        }
    }

    public function clearCart($user_id) {
        try {
            $query = "DELETE FROM " . $this->table_name . " WHERE user_id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(1, $user_id);
            return $stmt->execute();
        } catch(Exception $e) {
            return false;
        }
    }

    public function getCartCount($user_id) {
        try {
            $query = "SELECT SUM(quantity) as count FROM " . $this->table_name . " WHERE user_id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(1, $user_id);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['count'] ? $result['count'] : 0;
        } catch(Exception $e) {
            return 0;
        }
    }
}
?>
