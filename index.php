<?php
require_once __DIR__ . '/includes/auth_check.php';
$page_title = 'AI Symptom Checker';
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
        <div class="card p-4">
            <h3 class="mb-2" data-en-text="Describe Your Symptoms" data-ta-text="உங்கள் அறிகுறிகளை விவரிக்கவும்">Describe Your Symptoms</h3>
            <p class="text-muted mb-4" data-en-text="Use your voice or type below." data-ta-text="உங்கள் குரலைப் பயன்படுத்தவும் அல்லது கீழே தட்டச்சு செய்யவும்.">Use your voice or type below.</p>
            <form id="symptomForm">
                <div class="symptom-input-wrapper mb-3">
                    <textarea id="symptomText" class="form-control" rows="5" required></textarea>
                    <button type="button" id="voiceBtn" title="Speak Symptoms"><i class="fas fa-microphone"></i></button>
                </div>
                <div class="common-symptoms mb-4"></div>
                <button type="submit" id="analyzeBtn" class="btn btn-primary">
                    <span class="btn-text" data-en-text="Analyze Symptoms" data-ta-text="அறிகுறிகளை பகுப்பாய்வு செய்யவும்">Analyze Symptoms</span>
                    <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                </button>
            </form>
        </div>
        <div id="results-container" class="mt-5"></div>
      </div>
    </main>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
        // --- State and UI Elements ---
        let currentLang = 'en';
        const ui = { symptomForm: document.getElementById('symptomForm'), analyzeBtn: document.getElementById('analyzeBtn'), resultsContainer: document.getElementById('results-container'), symptomText: document.getElementById('symptomText'), langToggleBtn: document.getElementById('langToggleBtn'), themeToggleBtn: document.getElementById('themeToggleBtn'), voiceBtn: document.getElementById('voiceBtn') };
        const content = {
            en: { analyze: "Analyze Symptoms", analyzing: "Analyzing...", add: "Click to add:", noResults: "No matching conditions found for your symptoms.", confidence: "Confidence", results: "Analysis Results", placeholder: "e.g., I have a high fever, a persistent cough..." },
            ta: { analyze: "அறிகுறிகளை பகுப்பாய்வு செய்யவும்", analyzing: "பகுப்பாய்வு செய்கிறது...", add: "சேர்க்க கிளிக் செய்க:", noResults: "உங்கள் அறிகுறிகளுக்குப் பொருந்தும் நிபந்தனைகள் எதுவும் இல்லை.", confidence: "நம்பிக்கை", results: "பகுப்பாய்வு முடிவுகள்", placeholder: "உதாரணமாக, எனக்கு அதிக காய்ச்சல், தொடர் இருமல்..." }
        };
        const commonSymptoms = { en: ["fever", "cough", "headache", "sore throat", "fatigue"], ta: ["காய்ச்சல்", "இருமல்", "தலைவலி", "தொண்டை வலி", "சோர்வு"] };

        // --- Core Functions ---
        const updateUIlanguage = () => { document.querySelectorAll('[data-en-text]').forEach(el => { el.textContent = el.dataset[`${currentLang}Text`]; }); if (ui.langToggleBtn) ui.langToggleBtn.textContent = currentLang.toUpperCase(); if (ui.symptomText) ui.symptomText.placeholder = content[currentLang].placeholder; populateSymptomTags(); };
        const populateSymptomTags = () => { const container = document.querySelector('.common-symptoms'); if (!container) return; container.innerHTML = `<small class="text-muted d-block mb-2">${content[currentLang].add}</small>`; commonSymptoms[currentLang].forEach(symptom => { let tag = document.createElement('span'); tag.className = 'symptom-tag'; tag.textContent = symptom; tag.onclick = () => { if (ui.symptomText) { ui.symptomText.value += (ui.symptomText.value.trim() ? ', ' : '') + symptom; ui.symptomText.focus(); } }; container.appendChild(tag); }); };
        const toggleTheme = () => { document.body.classList.toggle('dark-mode'); localStorage.setItem('theme', document.body.classList.contains('dark-mode') ? 'dark' : 'light'); };
        const saveToHistory = (data) => { try { let history = JSON.parse(localStorage.getItem('symptomHistory')) || []; history.unshift(data); if (history.length > 10) history.pop(); localStorage.setItem('symptomHistory', JSON.stringify(history)); } catch (e) { console.error("Failed to save history:", e); } };
        
        // --- Event Listeners ---
        if (localStorage.getItem('theme') === 'dark') document.body.classList.add('dark-mode');
        updateUIlanguage();

        if (ui.langToggleBtn) ui.langToggleBtn.addEventListener('click', () => { currentLang = currentLang === 'en' ? 'ta' : 'en'; updateUIlanguage(); });
        if (ui.themeToggleBtn) ui.themeToggleBtn.addEventListener('click', toggleTheme);
        
        ui.symptomForm?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const symptoms = ui.symptomText.value.trim();
            if (!symptoms) return;

            const btnText = ui.analyzeBtn.querySelector('.btn-text'), spinner = ui.analyzeBtn.querySelector('.spinner-border');
            btnText.textContent = content[currentLang].analyzing;
            spinner.classList.remove('d-none');
            ui.analyzeBtn.disabled = true;
            ui.resultsContainer.innerHTML = `<div class="typing-indicator"><span></span><span></span><span></span></div>`;

            try {
                const response = await fetch('predict_api.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ symptoms, lang: currentLang }) });
                const data = await response.json();
                if (!response.ok || !data.success) throw new Error(data.error || 'Analysis failed.');
                saveToHistory(data);
                
                if (data.results.length === 0) {
                    ui.resultsContainer.innerHTML = `<div class="alert alert-warning">${content[currentLang].noResults}</div>`;
                } else {
                    let html = `<h3>${content[currentLang].results}</h3><div class="row">${data.results.map(r => { const score = (r.score * 100).toFixed(0); return `<div class="col-lg-4 col-md-6 mb-4"><div class="card h-100"><div class="card-header"><strong>${r.name}</strong></div><div class="card-body"><p class="card-text text-muted">${r.description || ''}</p></div><div class="card-footer bg-white text-center border-0 pb-3"><h5 class="mb-1">${score}%</h5><div class="progress" role="progressbar" style="height: 8px;"><div class="progress-bar" style="width: ${score}%;"></div></div><small class="text-muted">${content[currentLang].confidence}</small></div></div></div>`; }).join('')}</div>`;
                    ui.resultsContainer.innerHTML = html;
                }
            } catch (error) {
                ui.resultsContainer.innerHTML = `<div class="alert alert-danger">${error.message}</div>`;
            } finally {
                btnText.textContent = content[currentLang].analyze;
                spinner.classList.add('d-none');
                ui.analyzeBtn.disabled = false;
            }
        });

        // --- Voice Recognition ---
        const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
        if (SpeechRecognition && ui.voiceBtn) { /* ... same as before ... */ }
    });
</script>
</body>
</html>