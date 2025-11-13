<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/db.php';
$page_title = 'My Profile';

$user_id = $_SESSION['user_id'];
$message = '';
$error = '';

// --- Handle Password Change Form Submission ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Fetch the current user's password hash from the database
    $stmt = $pdo->prepare("SELECT password_hash, email, name FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();

    // 1. Verify the current password is correct
    if (!password_verify($current_password, $user['password_hash'])) {
        $error = "Your current password is incorrect.";
    }
    // 2. Validate the new password
    elseif (strlen($new_password) < 8) {
        $error = "New password must be at least 8 characters long.";
    }
    // 3. Check if the new passwords match
    elseif ($new_password !== $confirm_password) {
        $error = "The new passwords do not match.";
    }
    // 4. If all checks pass, update the password
    else {
        $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
        $update_stmt = $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
        $update_stmt->execute([$new_hash, $user_id]);
        $message = "Your password has been updated successfully!";
    }
} else {
    // Fetch user data for display on initial page load
    $stmt = $pdo->prepare("SELECT email, name FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($page_title) ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="assets/css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script>
    function toggleTheme(){
      const dark=document.body.classList.toggle('dark-mode');
      localStorage.setItem('theme',dark?'dark':'light');
    }
    window.addEventListener('DOMContentLoaded',()=>{
      if(localStorage.getItem('theme')==='dark') document.body.classList.add('dark-mode');
    });
  </script>
</head>
<body>
  <div class="page-wrapper">
    <?php include __DIR__ . '/includes/sidebar.php'; ?>
    <main class="main-content">
      <header class="main-header">
        <span>Hi, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
        <button class="theme-toggle" onclick="toggleTheme()">🌓</button>
        <a href="logout.php" class="btn btn-sm btn-outline-primary">Logout</a>
      </header>

      <div class="container-fluid">
        <h3>My Profile</h3>
        <div class="row">
          <div class="col-md-6">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">Account Details</h5>
                <div class="form-group mb-3">
                  <label>Full Name</label>
                  <input type="text" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" disabled>
                </div>
                <div class="form-group">
                  <label>Email Address</label>
                  <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">Change Password</h5>
                
                <?php if ($message): ?><div class="alert alert-success"><?= $message ?></div><?php endif; ?>
                <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

                <form method="post">
                  <div class="form-group mb-3">
                    <label for="current_password">Current Password</label>
                    <input type="password" id="current_password" name="current_password" class="form-control" required>
                  </div>
                  <div class="form-group mb-3">
                    <label for="new_password">New Password</label>
                    <input type="password" id="new_password" name="new_password" class="form-control" required>
                  </div>
                  <div class="form-group mb-3">
                    <label for="confirm_password">Confirm New Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                  </div>
                  <button type="submit" class="btn btn-primary">Update Password</button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</body>
</html>