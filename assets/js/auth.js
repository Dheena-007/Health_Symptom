document.addEventListener('DOMContentLoaded', () => {
    // --- Password Show/Hide Toggle ---
    const togglePassword = document.getElementById('togglePassword');
    if (togglePassword) {
        togglePassword.addEventListener('click', function () {
            const passwordInput = document.getElementById('password');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    }

    // --- Password Strength Meter (for registration page) ---
    const passwordInput = document.getElementById('password');
    const strengthBar = document.getElementById('password-strength-bar');
    const strengthText = document.getElementById('password-strength-text');

    if (passwordInput && strengthBar && strengthText) {
        passwordInput.addEventListener('input', () => {
            const password = passwordInput.value;
            const strength = checkPasswordStrength(password);
            
            // Update bar width and color
            strengthBar.querySelector('.strength-level').style.width = strength.width;
            strengthBar.querySelector('.strength-level').style.backgroundColor = strength.color;

            // Update text
            strengthText.textContent = strength.text;
            strengthText.style.color = strength.color;
        });
    }

    function checkPasswordStrength(password) {
        let score = 0;
        if (password.length >= 8) score++;
        if (/[a-z]/.test(password) && /[A-Z]/.test(password)) score++;
        if (/[0-9]/.test(password)) score++;
        if (/[^A-Za-z0-9]/.test(password)) score++;

        switch (score) {
            case 0:
            case 1:
                return { width: '25%', color: '#dc3545', text: 'Weak' };
            case 2:
                return { width: '50%', color: '#ffc107', text: 'Medium' };
            case 3:
                return { width: '75%', color: '#0d6efd', text: 'Strong' };
            case 4:
                return { width: '100%', color: '#198754', text: 'Very Strong' };
            default:
                return { width: '0%', color: 'transparent', text: '' };
        }
    }
});