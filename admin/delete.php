<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] != 1) { echo "Access denied"; exit; }

$t = $_GET['t'] ?? '';
$id = intval($_GET['id'] ?? 0);
if (!$t || !$id) { header('Location: index.php'); exit; }

if ($t === 'condition') {
    $stmt = $pdo->prepare("DELETE FROM conditions WHERE id = ?");
    $stmt->execute([$id]);
} elseif ($t === 'symptom') {
    $stmt = $pdo->prepare("DELETE FROM symptoms WHERE id = ?");
    $stmt->execute([$id]);
} elseif ($t === 'mapping') {
    $stmt = $pdo->prepare("DELETE FROM symptom_condition_map WHERE id = ?");
    $stmt->execute([$id]);
}
header('Location: index.php');
exit;
