// The confirmation page also works without JavaScript.
const confirmation = document.querySelector('.confirmation');
if (confirmation) {
    confirmation.addEventListener('submit', function (event) {
        if (confirmation.dataset.pending) {
            event.preventDefault();
            return;
        }
        confirmation.dataset.pending = 'true';
        confirmation.querySelector('button').textContent = 'Deleting…';
    });
    window.addEventListener('pageshow', function () {
        delete confirmation.dataset.pending;
        confirmation.querySelector('button').textContent = 'Delete Account';
    });
}
