<?php
class Product {
    private $conn;
    private $table_name = "products";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAllProducts($limit = null, $offset = 0) {
        try {
            $query = "SELECT p.*, pc.name as category_name 
                     FROM " . $this->table_name . " p 
                     LEFT JOIN product_categories pc ON p.category_id = pc.id 
                     WHERE p.is_active = 1 
                     ORDER BY p.created_at DESC";
            
            if ($limit) {
                $query .= " LIMIT " . $limit . " OFFSET " . $offset;
            }
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(Exception $e) {
            return [];
        }
    }

    public function getProduct($id) {
        try {
            $query = "SELECT p.*, pc.name as category_name 
                     FROM " . $this->table_name . " p 
                     LEFT JOIN product_categories pc ON p.category_id = pc.id 
                     WHERE p.id = ? AND p.is_active = 1";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(1, $id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch(Exception $e) {
            return false;
        }
    }

    public function getFeaturedProducts($limit = 6) {
        try {
            $query = "SELECT p.*, pc.name as category_name 
                     FROM " . $this->table_name . " p 
                     LEFT JOIN product_categories pc ON p.category_id = pc.id 
                     WHERE p.is_featured = 1 AND p.is_active = 1 
                     ORDER BY p.created_at DESC 
                     LIMIT " . $limit;
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(Exception $e) {
            return [];
        }
    }

    public function createProduct($name, $description, $price, $image_url, $category_id, $stock_quantity) {
        try {
            $query = "INSERT INTO " . $this->table_name . " (name, description, price, image_url, category_id, stock_quantity) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($query);
            
            $stmt->bindParam(1, $name);
            $stmt->bindParam(2, $description);
            $stmt->bindParam(3, $price);
            $stmt->bindParam(4, $image_url);
            $stmt->bindParam(5, $category_id);
            $stmt->bindParam(6, $stock_quantity);

            return $stmt->execute();
        } catch(Exception $e) {
            return false;
        }
    }

    public function updateProduct($id, $name, $description, $price, $image_url, $category_id, $stock_quantity) {
        try {
            $query = "UPDATE " . $this->table_name . " SET name = ?, description = ?, price = ?, image_url = ?, category_id = ?, stock_quantity = ? WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            
            $stmt->bindParam(1, $name);
            $stmt->bindParam(2, $description);
            $stmt->bindParam(3, $price);
            $stmt->bindParam(4, $image_url);
            $stmt->bindParam(5, $category_id);
            $stmt->bindParam(6, $stock_quantity);
            $stmt->bindParam(7, $id);

            return $stmt->execute();
        } catch(Exception $e) {
            return false;
        }
    }

    public function deleteProduct($id) {
        try {
            $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(1, $id);
            return $stmt->execute();
        } catch(Exception $e) {
            return false;
        }
    }

    public function getCategories() {
        try {
            $query = "SELECT * FROM product_categories WHERE is_active = 1 ORDER BY name";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(Exception $e) {
            return [];
        }
    }
}
?>
