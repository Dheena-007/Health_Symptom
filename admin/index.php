<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../db.php';

// --- Admin Access Check ---
if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] != 1) {
    header('Location: ../index.php'); // Redirect non-admins
    exit;
}
$page_title = 'Admin Dashboard';

// --- Fetch Analytics Data ---
$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_checks = $pdo->query("SELECT COUNT(*) FROM user_symptoms")->fetchColumn();
$top_conditions_query = $pdo->query("
    SELECT c.name, COUNT(p.id) as prediction_count
    FROM predictions p
    JOIN conditions c ON p.condition_id = c.id
    GROUP BY c.name
    ORDER BY prediction_count DESC
    LIMIT 5
");
$top_conditions = $top_conditions_query->fetchAll();

// Prepare data for Chart.js
$chart_labels = json_encode(array_column($top_conditions, 'name'));
$chart_data = json_encode(array_column($top_conditions, 'prediction_count'));
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?= $page_title ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="../assets/css/style.css" rel="stylesheet">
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
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>
    <main class="main-content">
       <header class="main-header">
        <span>Hi, <?= htmlspecialchars($_SESSION['user_name']) ?> (Admin)</span>
        <button class="theme-toggle" onclick="toggleTheme()">🌓</button>
        <a href="../logout.php" class="btn btn-sm btn-outline-primary">Logout</a>
      </header>

      <div class="container-fluid">
        <h3>Admin Dashboard</h3>
        
        <div class="row">
          <div class="col-md-6">
            <div class="stat-card">
              <h4><i class="fas fa-users"></i> Total Users</h4>
              <p class="stat-number"><?= $total_users ?></p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="stat-card">
              <h4><i class="fas fa-check-circle"></i> Total Symptom Checks</h4>
              <p class="stat-number"><?= $total_checks ?></p>
            </div>
          </div>
        </div>

        <div class="card mt-4">
          <div class="card-body">
            <h5 class="card-title">Top 5 Predicted Conditions</h5>
            <canvas id="topConditionsChart"></canvas>
          </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-body">
                <h5 class="card-title">Data Management</h5>
                <a href="add_condition.php" class="btn btn-secondary">Manage Conditions</a>
                <a href="add_symptom.php" class="btn btn-secondary">Manage Symptoms</a>
                <a href="add_mapping.php" class="btn btn-secondary">Manage Mappings</a>
            </div>
        </div>

      </div>
    </main>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    // --- Chart.js Logic ---
    const ctx = document.getElementById('topConditionsChart');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: <?= $chart_labels ?>,
        datasets: [{
          label: '# of Predictions',
          data: <?= $chart_data ?>,
          backgroundColor: ['#0d6efd', '#198754', '#ffc107', '#dc3545', '#6f42c1'],
          borderWidth: 1
        }]
      },
      options: {
        scales: { y: { beginAtZero: true } },
        plugins: { legend: { display: false } }
      }
    });
  </script>
</body>
</html>