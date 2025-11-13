<?php
// Script to import symptom data from symptoms_dataset.csv
// Run this script only ONCE. Delete it after use.

require_once __DIR__ . '/db.php';

echo "<h1>Starting Data Import...</h1>";
set_time_limit(300); // Set execution time limit to 5 minutes for large datasets

$csv_file_path = __DIR__ . '/symptoms_dataset.csv';
$default_weight = 0.75;

// Caches to speed up the process
$condition_cache = [];
$symptom_cache = [];

if (!file_exists($csv_file_path)) {
    die("<p style='color:red;'><b>Error:</b> `symptoms_dataset.csv` was not found.</p>");
}

$file_handle = fopen($csv_file_path, 'r');
if (!$file_handle) {
    die("<p style='color:red;'><b>Error:</b> Could not open the CSV file.</p>");
}

$pdo->beginTransaction(); // Use a transaction for faster inserts
$row_count = 0;

try {
    fgetcsv($file_handle); // Skip the header row

    while (($row_data = fgetcsv($file_handle)) !== FALSE) {
        $row_count++;
        $condition_name = trim($row_data[0]);
        if (empty($condition_name)) continue;

        // 1. Get or Create the Condition
        if (!isset($condition_cache[$condition_name])) {
            $stmt = $pdo->prepare("SELECT id FROM conditions WHERE name = ?");
            $stmt->execute([$condition_name]);
            $condition_id = $stmt->fetchColumn();
            if (!$condition_id) {
                $stmt = $pdo->prepare("INSERT INTO conditions (name, description) VALUES (?, ?)");
                $stmt->execute([$condition_name, "Information about " . $condition_name]);
                $condition_id = $pdo->lastInsertId();
                echo "<p>Created new condition: <strong>{$condition_name}</strong></p>";
            }
            $condition_cache[$condition_name] = $condition_id;
        }
        $condition_id = $condition_cache[$condition_name];

        // 2. Process all symptoms in the row
        for ($i = 1; $i < count($row_data); $i++) {
            $symptom_text = trim(str_replace('_', ' ', $row_data[$i]));
            if (empty($symptom_text)) continue;

            // 3. Get or Create the Symptom
            if (!isset($symptom_cache[$symptom_text])) {
                $stmt = $pdo->prepare("SELECT id FROM symptoms WHERE symptom = ?");
                $stmt->execute([$symptom_text]);
                $symptom_id = $stmt->fetchColumn();
                if (!$symptom_id) {
                    $stmt = $pdo->prepare("INSERT INTO symptoms (symptom) VALUES (?)");
                    $stmt->execute([$symptom_text]);
                    $symptom_id = $pdo->lastInsertId();
                }
                $symptom_cache[$symptom_text] = $symptom_id;
            }
            $symptom_id = $symptom_cache[$symptom_text];
            
            // 4. Create the Mapping
            $stmt = $pdo->prepare("SELECT id FROM symptom_condition_map WHERE symptom_id = ? AND condition_id = ?");
            $stmt->execute([$symptom_id, $condition_id]);
            if (!$stmt->fetch()) {
                $stmt = $pdo->prepare("INSERT INTO symptom_condition_map (symptom_id, condition_id, weight) VALUES (?, ?, ?)");
                $stmt->execute([$symptom_id, $condition_id, $default_weight]);
            }
        }
    }

    $pdo->commit(); // Finalize all database changes
    echo "<h2>✅ Import Complete!</h2>";
    echo "<p style='color:green;'>Successfully processed <strong>{$row_count} rows</strong>.</p>";

} catch (Exception $e) {
    $pdo->rollBack(); // Undo all changes if an error occurred
    die("<p style='color:red;'><b>Error during import:</b> " . $e->getMessage() . "</p>");
} finally {
    fclose($file_handle);
}
?>