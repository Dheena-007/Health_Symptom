<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] != 1) { echo "Access denied"; exit; }

$id = intval($_GET['id'] ?? 0);
$symptom = $normalized = '';
if ($id) {
    $s = $pdo->prepare("SELECT * FROM symptoms WHERE id = ?");
    $s->execute([$id]);
    $row = $s->fetch();
    if ($row) { $symptom=$row['symptom']; $normalized=$row['normalized']; }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $symptom = trim($_POST['symptom']); $normalized = trim($_POST['normalized']);
    try {
      if ($id) {
          $u = $pdo->prepare("UPDATE symptoms SET symptom=?, normalized=? WHERE id=?");
          $u->execute([$symptom,$normalized,$id]);
      } else {
          $i = $pdo->prepare("INSERT INTO symptoms (symptom,normalized) VALUES (?,?)");
          $i->execute([$symptom,$normalized]);
      }
      header('Location: index.php'); exit;
    } catch (Exception $e) {
      $err = $e->getMessage();
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Add Symptom</title></head><body>
<h3><?= $id ? 'Edit' : 'Add' ?> Symptom</h3>
<?php if (!empty($err)) echo "<p style='color:red;'>$err</p>"; ?>
<form method="post">
  <div><input name="symptom" value="<?=htmlspecialchars($symptom)?>" placeholder="Symptom text (e.g., fever)" required></div>
  <div><input name="normalized" value="<?=htmlspecialchars($normalized)?>" placeholder="Normalized token (optional)"></div>
  <div><button>Save</button></div>
</form>
<p><a href="index.php">Back</a></p>
</body></html>
