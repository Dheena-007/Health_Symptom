document.addEventListener('DOMContentLoaded', () => {
  const analyzeBtn = document.getElementById('analyzeBtn');
  const symptomText = document.getElementById('symptomText');
  const resultsContainer = document.getElementById('results-container');

  analyzeBtn.addEventListener('click', async () => {
      const text = symptomText.value.trim();
      if (!text) {
          alert('Please enter your symptoms.');
          return;
      }

      // --- 1. Show Loading State ---
      analyzeBtn.disabled = true;
      analyzeBtn.textContent = 'Analyzing...';
      resultsContainer.innerHTML = '';

      try {
          // --- 2. Send data to the backend API ---
          const response = await fetch('predict.php', {
              method: 'POST',
              headers: { 'Content-Type': 'application/json' },
              body: JSON.stringify({ text: text })
          });

          if (!response.ok) {
              throw new Error('Network response was not ok.');
          }

          const data = await response.json();

          // --- 3. Build and Display the HTML for results ---
          let html = '';
          if (data.results && data.results.length > 0) {
              html = `
                  <div class="glass-card">
                      <h3>Analysis Results</h3>
                      <p>Based on your symptoms, here are the most likely conditions.</p>
                      <div class="row">
              `;

              data.results.forEach(r => {
                  html += `
                      <div class="col-md-4 mb-3">
                          <div class="glass-card h-100">
                              <h5 style="color: var(--secondary-accent); margin-bottom: 0.5rem;">${r.name}</h5>
                              <p style="font-size: 0.9rem;">${r.description || 'No description available.'}</p>
                              <h4 class="mt-auto">${Math.round(r.score * 100)}% <small style="font-size: 0.8rem; color: var(--text-secondary);">Confidence</small></h4>
                          </div>
                      </div>
                  `;
              });

              html += `</div></div>`;
          } else {
              html = `<div class="glass-card"><p>No matching conditions were found for your symptoms.</p></div>`;
          }
          resultsContainer.innerHTML = html;

      } catch (error) {
          console.error('Analysis Error:', error);
          resultsContainer.innerHTML = `<div class="glass-card"><p class="text-danger">An error occurred during analysis. Please try again.</p></div>`;
      } finally {
          // --- 4. Reset Button State ---
          analyzeBtn.disabled = false;
          analyzeBtn.textContent = 'Analyze Symptoms';
      }
  });
});