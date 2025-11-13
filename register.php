<?php
require_once __DIR__ . '/db.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ... (PHP logic remains exactly the same) ...
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (empty($name)) { $errors[] = "Name is required."; }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = "A valid email is required."; }
    if (strlen($password) < 8) { $errors[] = "Password must be at least 8 characters long."; }
    if (empty($errors)) {
        $s = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $s->execute([$email]);
        if ($s->fetch()) {
            $errors[] = "This email address is already registered.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $pdo->prepare("INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)");
            $ins->execute([$name, $email, $hash]);
            header('Location: login.php?status=registered');
            exit;
        }
    }
}
$page_title = 'Create an Account';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($page_title) ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="auth-body">
  <div class="auth-wrapper">
    <div class="auth-logo"><i class="fas fa-user-plus"></i></div>
    <h3>Create an Account</h3>
    <p>Start your health journey with us today.</p>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger mb-3">
        <?php foreach ($errors as $error): ?><p class="mb-0"><?= htmlspecialchars($error) ?></p><?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="post" id="registerForm" novalidate>
      <div class="input-group">
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" required>
      </div>
      <div class="input-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" required>
      </div>
      <div class="input-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
        <i class="fa fa-eye-slash toggle-password" id="togglePassword"></i>
      </div>
      <button type="submit" class="btn-primary-auth">Create Account</button>
    </form>
    <p class="auth-switch">Already have an account? <a href="login.php">Log In</a></p>
  </div>
  <script src="assets/js/auth.js"></script>
</body>
</html>