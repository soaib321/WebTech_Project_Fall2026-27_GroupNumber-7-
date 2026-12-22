function checkPasswords()
{
    let password = document.getElementById("password").value;
    let confirm = document.getElementById("confirm");
    if (password != confirm.value)
    {
        confirm.setCustomValidity("Passwords must match.");
    }
    else
    {
        confirm.setCustomValidity("");
    }
}

function checkDocument()
{
    let input = document.getElementById("travel_document");
    input.setCustomValidity("");
    if (input.files.length > 0 && input.files[0].size > 2097152)
    {
        input.setCustomValidity("Choose a file up to 2 MB.");
    }
}
