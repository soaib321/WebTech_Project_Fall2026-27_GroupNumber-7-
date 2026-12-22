function showPassword()
{
    let password = document.getElementById("LoginPassword");
    if (document.getElementById("ShowPassword").checked)
    {
        password.type = "text";
    }
    else
    {
        password.type = "password";
    }
}

function hidePassword()
{
    document.getElementById("LoginPassword").type = "password";
}
