document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector("form");

    if (form) {
        form.addEventListener("reset", clearAllErrors);
    }

    const roleField = document.getElementById("AdminRole");

    if (roleField) {
        roleField.addEventListener("change", setAdminRolePermissions);
        setAdminRolePermissions();
    }
});

function setAdminRolePermissions() {
    const role = document.getElementById("AdminRole").value;
    const permissions = document.querySelectorAll('input[name="permission"]');

    for (let i = 0; i < permissions.length; i++) {
        permissions[i].checked = false;
        permissions[i].disabled = true;

        if (role === "Super Admin") {
            permissions[i].checked = true;
        } else if (role === "Tour Operations Admin") {
            if (permissions[i].value === "TourManagers" || permissions[i].value === "Tourists") {
                permissions[i].checked = true;
            }
        } else if (role === "Hotel & Booking Admin") {
            if (permissions[i].value === "HotelManagers" || permissions[i].value === "Reports") {
                permissions[i].checked = true;
            }
        }
    }

    document.getElementById("PermissionError").innerHTML = "";
}

function clearAllErrors() {
    const errorMessages = document.querySelectorAll('p[id$="Error"]');

    for (let i = 0; i < errorMessages.length; i++) {
        errorMessages[i].innerHTML = "";
    }

    document.getElementById("ResultError").hidden = true;

    window.setTimeout(setAdminRolePermissions, 0);
}
