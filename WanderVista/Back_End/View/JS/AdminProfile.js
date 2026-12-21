(() => {
    const form = document.getElementById('profileForm');
    const field = key => form.elements.namedItem(key);
    const bytes = text => new TextEncoder().encode(text).length;

    function validateProfile() {
        const name = field('name').value.trim();
        const email = field('email').value.trim();
        const phone = field('phone').value.trim();
        const current = field('current').value;
        const password = field('password').value;
        const confirm = field('confirm').value;

        field('name').setCustomValidity(!name || name === '0' || bytes(name) > 150
            ? 'Enter your full name using up to 150 bytes.' : '');
        // The email input also performs the browser's built-in format check.
        field('email').setCustomValidity(!email || bytes(email) > 254 || !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(email)
            ? 'Enter a valid email address.' : '');
        field('phone').setCustomValidity(/^\d{11}$/.test(phone) ? '' : 'Enter exactly 11 digits.');
        field('current').setCustomValidity(!current || bytes(current) > 72 || current.includes('\0')
            ? 'Enter your current password.' : '');

        // Blank new password fields preserve the existing password.
        const strong = bytes(password) >= 8 && bytes(password) <= 72 &&
            /[A-Z]/.test(password) && /[a-z]/.test(password) && /[0-9]/.test(password) &&
            !/[\0\r\n]/.test(password);
        field('password').setCustomValidity(password && !strong
            ? 'Use 8–72 bytes with uppercase and lowercase letters and a number.' : '');
        field('confirm').setCustomValidity(password === confirm ? '' : 'The new passwords must match.');
    }

    form.addEventListener('input', validateProfile);
    form.addEventListener('change', validateProfile);
    form.addEventListener('submit', event => {
        validateProfile();
        if (!form.reportValidity()) event.preventDefault();
    });
})();
