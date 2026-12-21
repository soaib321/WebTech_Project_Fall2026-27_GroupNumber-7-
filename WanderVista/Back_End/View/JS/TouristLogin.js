console.log("TouristLogin.js Connected");

function validateUserName()
{
    let UserName = document.getElementById("LoginUsername").value.trim();
    let Error = document.getElementById("UserNameError");

    if(UserName == "")
    {
        Error.innerHTML = "Please enter your username.";
        return false;
    }
    else if(UserName.length < 4 || UserName.length > 15)
    {
        Error.innerHTML = "Username must be 4-15 characters.";
        return false;
    }
    else
    {
        Error.innerHTML = "";
        return true;
    }
}

function validatePassword()
{
    let Password = document.getElementById("LoginPassword").value;
    let Error = document.getElementById("PasswordError");

    if(Password == "")
    {
        Error.innerHTML = "Please enter your password.";
        return false;
    }
    else if(Password.length < 8)
    {
        Error.innerHTML = "Password must be at least 8 characters.";
        return false;
    }
    else
    {
        Error.innerHTML = "";
        return true;
    }
}

function validateLoginForm()
{
    let validUserName = validateUserName();
    let validPassword = validatePassword();

    document.getElementById("LoginMessage").innerHTML = "";

    return validUserName && validPassword;
}

function clearLoginMessage()
{
    document.getElementById("UserNameError").innerHTML = "";
    document.getElementById("PasswordError").innerHTML = "";
    document.getElementById("LoginMessage").innerHTML = "";
}
