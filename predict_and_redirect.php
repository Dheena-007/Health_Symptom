<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/db.php';

// 1. Get the symptom text from the form submission
$raw = $_POST['symptomText'] ?? '';
$user_id = $_SESSION['user_id'];

if (empty($raw)) {
    header('Location: index.php');
    exit;
}

// 2. Save the user's input and get a unique ID for this submission
$st = $pdo->prepare("INSERT INTO user_symptoms (user_id, raw_text) VALUES (?, ?)");
$st->execute([$user_id, $raw]);
$user_symptom_id = $pdo->lastInsertId();

// 3. Analyze the symptoms to find matching conditions
$norm = mb_strtolower($raw, 'UTF-8');
$tokens = array_filter(array_map('trim', preg_split('/\s+/', $norm)));

if (!empty($tokens)) {
    $where = []; 
    $params = [];
    foreach ($tokens as $t) {
        if (mb_strlen($t) < 3) continue;
        $where[] = "LOWER(symptom) LIKE ?";
        $params[] = "%$t%";
    }
    
    if (!empty($where)) {
        $sql = "SELECT id FROM symptoms WHERE " . implode(' OR ', $where);
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $matched_symptoms = $stmt->fetchAll();
        
        $condition_scores = [];
        foreach ($matched_symptoms as $ms) {
            $symptom_id = $ms['id'];
            $map_stmt = $pdo->prepare("SELECT condition_id, weight FROM symptom_condition_map WHERE symptom_id = ?");
            $map_stmt->execute([$symptom_id]);
            foreach ($map_stmt->fetchAll() as $row) {
                $condition_id = $row['condition_id'];
                $condition_scores[$condition_id] = ($condition_scores[$condition_id] ?? 0) + floatval($row['weight']);
            }
        }

        // 4. Save the predictions to the database
        if (!empty($condition_scores)) {
            $max_score = max($condition_scores) ?: 1;
            foreach ($condition_scores as $condition_id => $score) {
                $normalized_score = $score / $max_score;
                $insert_stmt = $pdo->prepare("INSERT INTO predictions (user_symptom_id, condition_id, score) VALUES (?, ?, ?)");
                $insert_stmt->execute([$user_symptom_id, $condition_id, $normalized_score]);
            }
        }
    }
}

// 5. CORRECTED REDIRECT: Build a full, reliable URL
$host = $_SERVER['HTTP_HOST']; // Gets 'localhost'
$uri = rtrim(dirname($_SERVER['PHP_SELF']), '/\\'); // Gets your project folder path
$redirect_url = "http://$host$uri/results.php?id=$user_symptom_id";

header("Location: " . $redirect_url);
exit;