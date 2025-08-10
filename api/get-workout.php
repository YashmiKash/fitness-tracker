<?php
require_once '../config/database.php';
require_once '../classes/WorkoutPlan.php';
require_once '../includes/auth.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'Workout ID required']);
    exit();
}

$database = new Database();
$db = $database->getConnection();
$workoutPlan = new WorkoutPlan($db);

$workout = $workoutPlan->getWorkoutPlan($_GET['id']);

if ($workout) {
    echo json_encode(['success' => true, 'workout' => $workout]);
} else {
    echo json_encode(['success' => false, 'message' => 'Workout not found']);
}
?>
