<?php
require_once __DIR__ . '/db.php';
session_start();
$error = '';
$success_msg = '';
if (isset($_GET['status']) && $_GET['status'] === 'registered') {
    $success_msg = "Registration successful! Please log in.";
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ... (PHP logic remains exactly the same) ...
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (empty($email) || empty($password)) {
        $error = "Email and password are required.";
    } else {
        $stmt = $pdo->prepare("SELECT id, password_hash, name FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if (!$user || !password_verify($password, $user['password_hash'])) {
            $error = "Invalid email or password.";
        } else {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header('Location: index.php');
            exit;
        }
    }
}
$page_title = 'Login';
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
    <div class="auth-logo"><i class="fas fa-stethoscope"></i></div>
    <h3>Welcome Back</h3>
    <p>Please enter your details to sign in.</p>
    
    <?php if (!empty($error)): ?><div class="alert alert-danger mb-3"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if (!empty($success_msg)): ?><div class="alert alert-success mb-3"><?= htmlspecialchars($success_msg) ?></div><?php endif; ?>

    <form method="post" id="loginForm" novalidate>
      <div class="input-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" required>
      </div>
      <div class="input-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
        <i class="fa fa-eye-slash toggle-password" id="togglePassword"></i>
      </div>
      <button type="submit" class="btn-primary-auth">Sign In</button>
    </form>
    <p class="auth-switch">Don't have an account? <a href="register.php">Sign Up</a></p>
  </div>
  <script src="assets/js/auth.js"></script>
</body>
</html>