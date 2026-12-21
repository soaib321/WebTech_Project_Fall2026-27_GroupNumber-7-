(() => {
    const form = document.getElementById('accountSearch');
    const type = form.elements.namedItem('type');
    const search = form.elements.namedItem('q');

    function validateSearch() {
        type.setCustomValidity(type.value ? '' : 'Choose an account type.');
        // Empty searches list every account of the selected type.
        search.setCustomValidity(search.value && !search.value.trim()
            ? 'Enter a search term or clear the field to list all accounts.' : '');
    }

    type.addEventListener('change', validateSearch);
    search.addEventListener('input', validateSearch);
    form.addEventListener('submit', event => {
        validateSearch();
        if (!form.reportValidity()) {
            event.preventDefault();
            return;
        }
        search.value = search.value.trim();
    });
})();
