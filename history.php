<?php
require_once __DIR__ . '/includes/auth_check.php';
$page_title = 'Checkup History';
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
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
  <div class="page-wrapper">
    <?php include __DIR__ . '/includes/sidebar.php'; ?>
    <main class="main-content">
      <header class="main-header">
        <button class="lang-toggle" id="langToggleBtn">EN</button>
        <button class="theme-toggle" id="themeToggleBtn">🌓</button>
        <a href="logout.php" class="btn btn-sm btn-outline-secondary" data-en-text="Logout" data-ta-text="வெளியேறு">Logout</a>
      </header>
      <div class="container-fluid">
        <h3 class="mb-4" data-en-text="Checkup History" data-ta-text="பரிசோதனை வரலாறு">Checkup History</h3>
        <div id="history-container"></div>
      </div>
    </main>
  </div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // --- State and UI Elements ---
        let currentLang = 'en';
        const ui = {
            historyContainer: document.getElementById('history-container'),
            langToggleBtn: document.getElementById('langToggleBtn'),
            themeToggleBtn: document.getElementById('themeToggleBtn')
        };
        
        const content = {
            en: { history: "Checkup History", noHistory: "No history found. Perform an analysis to see results here.", symptoms: "Symptoms", topMatch: "Top Match", noMatch: "No Match Found" },
            ta: { history: "பரிசோதனை வரலாறு", noHistory: "வரலாறு எதுவும் இல்லை. முடிவுகளை இங்கே காண ஒரு பகுப்பாய்வு செய்யுங்கள்.", symptoms: "அறிகுறிகள்", topMatch: "சிறந்த பொருத்தம்", noMatch: "பொருத்தம் இல்லை" }
        };

        // --- Core Functions ---
        const updateUIlanguage = () => {
            document.querySelectorAll('[data-en-text]').forEach(el => { el.textContent = el.dataset[`${currentLang}Text`]; });
            if (ui.langToggleBtn) ui.langToggleBtn.textContent = currentLang.toUpperCase();
            showHistory(); // Re-render history with new language
        };

        const toggleTheme = () => {
            const isDark = document.body.classList.toggle('dark-mode');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
        };

        const showHistory = () => {
            try {
                const history = JSON.parse(localStorage.getItem('symptomHistory')) || [];
                let html = '';
                if (history.length === 0) {
                    html = `<div class="card p-3"><p class="text-muted mb-0">${content[currentLang].noHistory}</p></div>`;
                } else {
                    history.forEach(item => {
                        const topMatch = item.results && item.results.length > 0 ? item.results[0].name : content[currentLang].noMatch;
                        html += `<div class="card mb-3"><div class="card-body"><p class="mb-1"><strong>${content[currentLang].symptoms}:</strong> ${item.symptoms_logged || ''}</p><p class="mb-1"><strong>${content[currentLang].topMatch}:</strong> ${topMatch}</p><small class="text-muted">${new Date(item.timestamp).toLocaleString()}</small></div></div>`;
                    });
                }
                if (ui.historyContainer) ui.historyContainer.innerHTML = html;
            } catch (e) {
                console.error("Failed to show history:", e);
                if (ui.historyContainer) ui.historyContainer.innerHTML = `<div class="alert alert-danger">Could not load history.</div>`;
            }
        };

        // --- Initial Setup ---
        if (localStorage.getItem('theme') === 'dark') document.body.classList.add('dark-mode');
        updateUIlanguage(); // This will also call showHistory() for the first time

        // --- Event Listeners ---
        if (ui.langToggleBtn) ui.langToggleBtn.addEventListener('click', () => { currentLang = currentLang === 'en' ? 'ta' : 'en'; updateUIlanguage(); });
        if (ui.themeToggleBtn) ui.themeToggleBtn.addEventListener('click', toggleTheme);
    });
</script>
</body>
</html>