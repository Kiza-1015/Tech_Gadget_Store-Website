// Mobile menu toggle
const hamburger = document.getElementById('hamburger');
const mainNav = document.querySelector('.main-nav');
if (hamburger && mainNav) {
    hamburger.addEventListener('click', () => {
        mainNav.style.display = mainNav.style.display === 'flex' ? 'none' : 'flex';
        mainNav.style.flexDirection = 'column';
        mainNav.style.position = 'absolute';
        mainNav.style.top = '70px';
        mainNav.style.left = '0';
        mainNav.style.right = '0';
        mainNav.style.background = '#0f172a';
        mainNav.style.padding = '10px 0';
        mainNav.style.zIndex = '999';
    });
}

// Qty controls on product detail
function changeQty(delta) {
    const input = document.getElementById('qty');
    if (!input) return;
    let val = parseInt(input.value) + delta;
    const max = parseInt(input.max) || 99;
    if (val < 1) val = 1;
    if (val > max) val = max;
    input.value = val;
}

// Auto-close alerts
document.querySelectorAll('.alert').forEach(el => {
    setTimeout(() => {
        el.style.opacity = '0';
        el.style.transition = 'opacity .4s';
        setTimeout(() => el.remove(), 400);
    }, 4000);
});

// Form validation
function validateForm(formId, rules) {
    const form = document.getElementById(formId);
    if (!form) return;
    form.addEventListener('submit', function(e) {
        let valid = true;
        rules.forEach(rule => {
            const field = form.querySelector(`[name="${rule.name}"]`);
            if (!field) return;
            const errEl = form.querySelector(`[data-error="${rule.name}"]`);
            let msg = '';
            if (rule.required && !field.value.trim()) msg = `${rule.label} is required.`;
            else if (rule.email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value)) msg = 'Enter a valid email.';
            else if (rule.min && field.value.trim().length < rule.min) msg = `${rule.label} must be at least ${rule.min} characters.`;
            else if (rule.match) {
                const other = form.querySelector(`[name="${rule.match}"]`);
                if (other && field.value !== other.value) msg = 'Passwords do not match.';
            }
            if (msg) { valid = false; if (errEl) errEl.textContent = msg; field.style.borderColor = '#ef4444'; }
            else { if (errEl) errEl.textContent = ''; field.style.borderColor = ''; }
        });
        if (!valid) e.preventDefault();
    });
}

validateForm('registerForm', [
    { name: 'name', label: 'Name', required: true, min: 2 },
    { name: 'email', label: 'Email', required: true, email: true },
    { name: 'password', label: 'Password', required: true, min: 6 },
    { name: 'confirm_password', label: 'Confirm Password', required: true, match: 'password' }
]);
validateForm('loginForm', [
    { name: 'email', label: 'Email', required: true, email: true },
    { name: 'password', label: 'Password', required: true }
]);
validateForm('checkoutForm', [
    { name: 'full_name', label: 'Full Name', required: true },
    { name: 'address', label: 'Address', required: true },
    { name: 'city', label: 'City', required: true },
    { name: 'phone', label: 'Phone', required: true }
]);
