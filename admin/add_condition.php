<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] != 1) { echo "Access denied"; exit; }

$id = intval($_GET['id'] ?? 0);
$name = $description = $red_flags = '';
if ($id) {
    $s = $pdo->prepare("SELECT * FROM conditions WHERE id = ?");
    $s->execute([$id]);
    $row = $s->fetch();
    if ($row) { $name=$row['name']; $description=$row['description']; $red_flags=$row['red_flags']; }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']); $description = trim($_POST['description']); $red_flags = trim($_POST['red_flags']);
    if ($id) {
        $u = $pdo->prepare("UPDATE conditions SET name=?, description=?, red_flags=? WHERE id=?");
        $u->execute([$name,$description,$red_flags,$id]);
    } else {
        $i = $pdo->prepare("INSERT INTO conditions (name,description,red_flags) VALUES (?,?,?)");
        $i->execute([$name,$description,$red_flags]);
    }
    header('Location: index.php'); exit;
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Add Condition</title></head><body>
<h3><?= $id ? 'Edit' : 'Add' ?> Condition</h3>
<form method="post">
  <div><input name="name" value="<?=htmlspecialchars($name)?>" placeholder="Condition name" required></div>
  <div><textarea name="description" placeholder="Description"><?=htmlspecialchars($description)?></textarea></div>
  <div><input name="red_flags" value="<?=htmlspecialchars($red_flags)?>" placeholder="comma-separated red flag symptoms"></div>
  <div><button>Save</button></div>
</form>
<p><a href="index.php">Back</a></p>
</body></html>
