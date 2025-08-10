<?php
class WorkoutPlan {
    private $conn;
    private $table_name = "workout_plans";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAllWorkoutPlans() {
        try {
            $query = "SELECT * FROM " . $this->table_name . " WHERE is_active = 1 ORDER BY created_at DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(Exception $e) {
            return [];
        }
    }

    public function getWorkoutPlan($id) {
        try {
            $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? AND is_active = 1";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(1, $id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch(Exception $e) {
            return false;
        }
    }

    public function getWorkoutsByDifficulty($difficulty) {
        try {
            $query = "SELECT * FROM " . $this->table_name . " WHERE difficulty_level = ? AND is_active = 1 ORDER BY created_at DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(1, $difficulty);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(Exception $e) {
            return [];
        }
    }
}
?>
