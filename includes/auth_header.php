<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?= $page_title ?? 'AI Symptom Checker' ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="assets/css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <script>
    function toggleTheme(){
      const body=document.body;
      const dark=body.classList.toggle('dark-mode');
      localStorage.setItem('theme',dark?'dark':'light');
    }
    window.addEventListener('DOMContentLoaded',()=>{
      if(localStorage.getItem('theme')==='dark') document.body.classList.add('dark-mode');
    });
  </script>
</head>
<body>
  <nav class="topnav">
    <div class="brand"><a href="index.php">🤖 AI Symptom Checker</a></div>
    <div class="nav-right">
      <button class="theme-toggle" onclick="toggleTheme()">🌓</button>
      <?php if (basename($_SERVER['PHP_SELF']) == 'login.php'): ?>
        <a href="register.php">Register</a>
      <?php else: ?>
        <a href="login.php">Login</a>
      <?php endif; ?>
    </div>
  </nav>