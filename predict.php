<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/db.php';

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$raw = $input['symptoms'] ?? '';
$user_id = $_SESSION['user_id'];

if (empty($raw)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'No symptoms were provided.']);
    exit;
}

// 1. Save user input
$st = $pdo->prepare("INSERT INTO user_symptoms (user_id, raw_text) VALUES (?, ?)");
$st->execute([$user_id, $raw]);
$user_symptom_id = $pdo->lastInsertId();

// 2. --- NEW, SIMPLIFIED ANALYSIS LOGIC ---
$norm = mb_strtolower($raw, 'UTF-8');
$condition_scores = [];
$matched_symptom_ids = [];

// Get ALL possible symptoms from the database
$symptoms_stmt = $pdo->query("SELECT id, symptom FROM symptoms");
$all_symptoms = $symptoms_stmt->fetchAll();

// Check which of these symptoms are present in the user's text
foreach ($all_symptoms as $symptom) {
    // Use strpos for a reliable substring search (e.g., finds "cough" in "I have a bad cough")
    if (strpos($norm, $symptom['symptom']) !== false) {
        $matched_symptom_ids[] = $symptom['id'];
    }
}
// --- END OF NEW LOGIC ---

if (!empty($matched_symptom_ids)) {
    // Now, find conditions linked to the matched symptoms
    $placeholders = implode(',', array_fill(0, count($matched_symptom_ids), '?'));
    $map_stmt = $pdo->prepare("SELECT condition_id, weight FROM symptom_condition_map WHERE symptom_id IN ($placeholders)");
    $map_stmt->execute($matched_symptom_ids);
    
    foreach ($map_stmt->fetchAll() as $row) {
        $condition_id = $row['condition_id'];
        $condition_scores[$condition_id] = ($condition_scores[$condition_id] ?? 0) + floatval($row['weight']);
    }

    // Save the predictions to the database if any were found
    if (!empty($condition_scores)) {
        $max_score = max($condition_scores) ?: 1;
        foreach ($condition_scores as $condition_id => $score) {
            $normalized_score = $score / $max_score;
            $insert_stmt = $pdo->prepare("INSERT INTO predictions (user_symptom_id, condition_id, score) VALUES (?, ?, ?)");
            $insert_stmt->execute([$user_symptom_id, $condition_id, $normalized_score]);
        }
    }
}

// 3. Fetch results to send back to the page
$stmt = $pdo->prepare("
    SELECT p.score, c.name, c.description
    FROM predictions p 
    JOIN conditions c ON p.condition_id = c.id
    WHERE p.user_symptom_id = ? 
    ORDER BY p.score DESC
    LIMIT 3
");
$stmt->execute([$user_symptom_id]);
$predictions = $stmt->fetchAll();

// 4. Send the final response
$response = [
    'success' => true,
    'results' => $predictions,
    'user_symptom_id' => $user_symptom_id,
    'symptoms_logged' => $raw,
    'timestamp' => date('Y-m-d H:i:s')
];

echo json_encode($response);
exit;