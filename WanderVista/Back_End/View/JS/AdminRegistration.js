document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector("form");

    if (form) {
        form.addEventListener("reset", clearAllErrors);
    }
});

function clearAllErrors() {
    const errorMessages = document.querySelectorAll('p[id$="Error"], p[role="status"]');

    for (let i = 0; i < errorMessages.length; i++) {
        errorMessages[i].innerHTML = "";
    }

    document.getElementById("ResultError").hidden = true;
}
