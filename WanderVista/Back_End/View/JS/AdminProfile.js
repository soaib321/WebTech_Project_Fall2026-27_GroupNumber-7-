// PHP also checks these fields before saving.
function validateProfile()
{
    let name = document.getElementById("name");
    let email = document.getElementById("email");
    let phone = document.getElementById("phone");
    let current = document.getElementById("current");
    let password = document.getElementById("password");
    let confirm = document.getElementById("confirm");

    name.setCustomValidity("");
    email.setCustomValidity("");
    phone.setCustomValidity("");
    current.setCustomValidity("");
    password.setCustomValidity("");
    confirm.setCustomValidity("");

    if (name.value.trim() == "" || name.value.trim() == "0" || byteLength(name.value.trim()) > 150)
    {
        name.setCustomValidity("Enter your full name using up to 150 bytes.");
    }
    if (byteLength(email.value.trim()) > 254 || !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(email.value.trim()))
    {
        email.setCustomValidity("Enter a valid email address.");
    }
    if (!/^[0-9]{11}$/.test(phone.value))
    {
        phone.setCustomValidity("Enter exactly 11 digits.");
    }
    if (current.value == "" || byteLength(current.value) > 72 || current.value.includes("\0"))
    {
        current.setCustomValidity("Enter your current password.");
    }

    // Leave both new password fields blank to keep the current password.
    if (password.value != "")
    {
        let size = byteLength(password.value);
        if (size < 8 || size > 72 || !/[A-Z]/.test(password.value) ||
            !/[a-z]/.test(password.value) || !/[0-9]/.test(password.value) || /[\0\r\n]/.test(password.value))
        {
            password.setCustomValidity("Use 8–72 bytes with uppercase, lowercase and a number.");
        }
    }
    if (password.value != confirm.value)
    {
        confirm.setCustomValidity("The new passwords must match.");
    }
}

// PHP counts bytes. A Bangla character can take more than one byte.
function byteLength(text)
{
    return new TextEncoder().encode(text).length;
}

let profileForm = document.getElementById("profileForm");
profileForm.oninput = validateProfile;
profileForm.onchange = validateProfile;
profileForm.onsubmit = function()
{
    validateProfile();
    return profileForm.reportValidity();
};
