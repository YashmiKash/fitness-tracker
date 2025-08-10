<?php
class User {
    private $conn;
    private $table_name = "users";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function login($email, $password) {
        try {
            $query = "SELECT id, full_name, email, password, role FROM " . $this->table_name . " WHERE email = ? AND is_active = 1";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(1, $email);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                if (password_verify($password, $row['password'])) {
                    $_SESSION['user_id'] = $row['id'];
                    $_SESSION['full_name'] = $row['full_name'];
                    $_SESSION['email'] = $row['email'];
                    $_SESSION['role'] = $row['role'];
                    return true;
                }
            }
            return false;
        } catch(Exception $e) {
            return false;
        }
    }

    public function register($full_name, $email, $password) {
        try {
            // Check if email already exists
            $check_query = "SELECT id FROM " . $this->table_name . " WHERE email = ?";
            $check_stmt = $this->conn->prepare($check_query);
            $check_stmt->bindParam(1, $email);
            $check_stmt->execute();
            
            if ($check_stmt->rowCount() > 0) {
                return false; // Email already exists
            }

            $query = "INSERT INTO " . $this->table_name . " (full_name, email, password) VALUES (?, ?, ?)";
            $stmt = $this->conn->prepare($query);
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            $stmt->bindParam(1, $full_name);
            $stmt->bindParam(2, $email);
            $stmt->bindParam(3, $hashed_password);

            return $stmt->execute();
        } catch(Exception $e) {
            return false;
        }
    }

    public function getAllUsers() {
        try {
            $query = "SELECT id, full_name, email, role, created_at FROM " . $this->table_name . " ORDER BY created_at DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(Exception $e) {
            return [];
        }
    }

    public function deleteUser($id) {
        try {
            $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(1, $id);
            return $stmt->execute();
        } catch(Exception $e) {
            return false;
        }
    }

    public function updateProfile($id, $full_name, $email) {
        try {
            $query = "UPDATE " . $this->table_name . " SET full_name = ?, email = ? WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(1, $full_name);
            $stmt->bindParam(2, $email);
            $stmt->bindParam(3, $id);
            return $stmt->execute();
        } catch(Exception $e) {
            return false;
        }
    }

    public function getUserById($id) {
        try {
            $query = "SELECT * FROM " . $this->table_name . " WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(1, $id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch(Exception $e) {
            return false;
        }
    }
}
?>
