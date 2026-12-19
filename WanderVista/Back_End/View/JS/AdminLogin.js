document.addEventListener("DOMContentLoaded", function () {
    const password = document.getElementById("LoginPassword");
    const showPassword = document.getElementById("ShowPassword");

    showPassword.addEventListener("change", function () {
        password.type = showPassword.checked ? "text" : "password";
    });

    password.form.addEventListener("reset", function () {
        password.type = "password";
    });
});
