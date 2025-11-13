<?php
require_once __DIR__ . '/db.php';
session_start();
header('Content-Type: application/json');

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$user_symptom_id = $input['user_symptom_id'] ?? null;
$is_helpful = $input['is_helpful'] ?? null;
$user_id = $_SESSION['user_id'];

// Validate input
if ($user_symptom_id === null || $is_helpful === null) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid input.']);
    exit;
}

// Check if feedback for this entry already exists to prevent duplicates
$stmt = $pdo->prepare("SELECT id FROM prediction_feedback WHERE user_symptom_id = ? AND user_id = ?");
$stmt->execute([$user_symptom_id, $user_id]);
if ($stmt->fetch()) {
    http_response_code(409); // Conflict
    echo json_encode(['message' => 'Feedback already submitted.']);
    exit;
}

// Insert the new feedback
try {
    $stmt = $pdo->prepare(
        "INSERT INTO prediction_feedback (user_symptom_id, user_id, is_helpful) VALUES (?, ?, ?)"
    );
    $stmt->execute([$user_symptom_id, $user_id, (bool)$is_helpful]);
    echo json_encode(['success' => true, 'message' => 'Thank you for your feedback!']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Could not save feedback.']);
}