document.addEventListener("DOMContentLoaded", () => {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, {
        threshold: 0.1 // Trigger when 10% of the element is visible
    });

    // Find all elements with the 'reveal' class and observe them
    document.querySelectorAll('.reveal').forEach(element => {
        observer.observe(element);
    });
});

// Add this to your CSS to handle the visible state
// .reveal { opacity: 0; transform: translateY(20px); transition: opacity 0.8s, transform 0.8s; }
// .reveal.visible { opacity: 1; transform: translateY(0); }