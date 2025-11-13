<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] != 1) { echo "Access denied"; exit; }

$id = intval($_GET['id'] ?? 0);
$symptom_id = $condition_id = ''; $weight = 0.5;
$allSymptoms = $pdo->query("SELECT * FROM symptoms")->fetchAll();
$allConditions = $pdo->query("SELECT * FROM conditions")->fetchAll();

if ($id) {
    $s = $pdo->prepare("SELECT * FROM symptom_condition_map WHERE id = ?");
    $s->execute([$id]);
    $row = $s->fetch();
    if ($row) { $symptom_id=$row['symptom_id']; $condition_id=$row['condition_id']; $weight=$row['weight']; }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $symptom_id = intval($_POST['symptom_id']);
    $condition_id = intval($_POST['condition_id']);
    $weight = floatval($_POST['weight']);
    if ($id) {
        $u = $pdo->prepare("UPDATE symptom_condition_map SET symptom_id=?, condition_id=?, weight=? WHERE id=?");
        $u->execute([$symptom_id,$condition_id,$weight,$id]);
    } else {
        $i = $pdo->prepare("INSERT INTO symptom_condition_map (symptom_id,condition_id,weight) VALUES (?,?,?)");
        $i->execute([$symptom_id,$condition_id,$weight]);
    }
    header('Location: index.php'); exit;
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Add Mapping</title></head><body>
<h3><?= $id ? 'Edit' : 'Add' ?> Mapping</h3>
<form method="post">
  <div>
    <label>Symptom</label>
    <select name="symptom_id" required>
      <option value="">--select--</option>
      <?php foreach($allSymptoms as $s): ?>
      <option value="<?=$s['id']?>" <?=($s['id']==$symptom_id)?'selected':''?>><?=htmlspecialchars($s['symptom'])?></option>
      <?php endforeach;?>
    </select>
  </div>
  <div>
    <label>Condition</label>
    <select name="condition_id" required>
      <option value="">--select--</option>
      <?php foreach($allConditions as $c): ?>
      <option value="<?=$c['id']?>" <?=($c['id']==$condition_id)?'selected':''?>><?=htmlspecialchars($c['name'])?></option>
      <?php endforeach;?>
    </select>
  </div>
  <div><label>Weight (0.0 - 1.0)</label><input name="weight" value="<?=htmlspecialchars($weight)?>" required></div>
  <div><button>Save</button></div>
</form>
<p><a href="index.php">Back</a></p>
</body></html>
