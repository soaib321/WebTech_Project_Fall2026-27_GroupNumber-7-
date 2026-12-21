const password = document.getElementById('password');
const confirmation = document.getElementById('confirm');
function checkPasswords() {
    confirmation.setCustomValidity(confirmation.value === password.value ? '' : 'Passwords must match.');
}
password.addEventListener('input', checkPasswords);
confirmation.addEventListener('input', checkPasswords);

const documentInput = document.getElementById('travel_document');
if (documentInput) {
    documentInput.addEventListener('change', function () {
        const file = this.files[0];
        this.setCustomValidity(file && file.size > 2097152 ? 'Choose a file up to 2 MB.' : '');
    });
}
