// Each input calls its own function. The page supplies the controller name.
// The query string keeps the account type and the ID of the account being edited.

function checkUser(controller)
{
    let input = document.getElementById("username");
    let username = input.value.trim();
    let response = document.getElementById("userresponse");
    response.textContent = "";
    if (username == "") return;

    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function()
    {
        // Ignore an old reply if the user has already changed the input.
        if (this.readyState != 4 || input.value.trim() != username) return;

        response.style.color = "#b42318";
        if (this.status == 200 && this.getResponseHeader("Content-Type") == "text/plain; charset=UTF-8")
        {
            response.textContent = this.responseText;
            if (this.getResponseHeader("X-Available") == "yes")
            {
                response.style.color = "#16703b";
            }
        }
        else
        {
            response.textContent = "Could not check username. Please try again.";
        }
    };

    xhttp.open("POST", "../../Controller/" + controller + location.search, true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.timeout = 8000;
    let data = "checkUser=1&username=" + encodeURIComponent(username);

    // Logged-in forms also send their security token.
    let token = document.getElementById("accountToken");
    if (token) data += "&token=" + encodeURIComponent(token.value);
    xhttp.send(data);
}

function checkEmail(controller)
{
    let input = document.getElementById("email");
    let email = input.value.trim();
    let response = document.getElementById("emailResponse");
    response.textContent = "";
    if (email == "") return;

    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function()
    {
        // Ignore an old reply if the user has already changed the input.
        if (this.readyState != 4 || input.value.trim() != email) return;

        response.style.color = "#b42318";
        if (this.status == 200 && this.getResponseHeader("Content-Type") == "text/plain; charset=UTF-8")
        {
            response.textContent = this.responseText;
            if (this.getResponseHeader("X-Available") == "yes")
            {
                response.style.color = "#16703b";
            }
        }
        else
        {
            response.textContent = "Could not check email address. Please try again.";
        }
    };

    xhttp.open("POST", "../../Controller/" + controller + location.search, true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.timeout = 8000;
    let data = "checkEmail=1&email=" + encodeURIComponent(email);

    // Logged-in forms also send their security token.
    let token = document.getElementById("accountToken");
    if (token) data += "&token=" + encodeURIComponent(token.value);
    xhttp.send(data);
}

function checkAdminID(controller)
{
    let input = document.getElementById("admin_code");
    let admin_code = input.value.trim();
    let response = document.getElementById("admin_codeResponse");
    response.textContent = "";
    if (admin_code == "") return;

    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function()
    {
        // Ignore an old reply if the user has already changed the input.
        if (this.readyState != 4 || input.value.trim() != admin_code) return;

        response.style.color = "#b42318";
        if (this.status == 200 && this.getResponseHeader("Content-Type") == "text/plain; charset=UTF-8")
        {
            response.textContent = this.responseText;
            if (this.getResponseHeader("X-Available") == "yes")
            {
                response.style.color = "#16703b";
            }
        }
        else
        {
            response.textContent = "Could not check admin id. Please try again.";
        }
    };

    xhttp.open("POST", "../../Controller/" + controller + location.search, true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.timeout = 8000;
    let data = "checkAdminID=1&admin_code=" + encodeURIComponent(admin_code);

    // Logged-in forms also send their security token.
    let token = document.getElementById("accountToken");
    if (token) data += "&token=" + encodeURIComponent(token.value);
    xhttp.send(data);
}

function checkManagerID(controller)
{
    let input = document.getElementById("manager_id");
    let manager_id = input.value.trim();
    let response = document.getElementById("manager_idResponse");
    response.textContent = "";
    if (manager_id == "") return;

    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function()
    {
        // Ignore an old reply if the user has already changed the input.
        if (this.readyState != 4 || input.value.trim() != manager_id) return;

        response.style.color = "#b42318";
        if (this.status == 200 && this.getResponseHeader("Content-Type") == "text/plain; charset=UTF-8")
        {
            response.textContent = this.responseText;
            if (this.getResponseHeader("X-Available") == "yes")
            {
                response.style.color = "#16703b";
            }
        }
        else
        {
            response.textContent = "Could not check tour manager id. Please try again.";
        }
    };

    xhttp.open("POST", "../../Controller/" + controller + location.search, true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.timeout = 8000;
    let data = "checkManagerID=1&manager_id=" + encodeURIComponent(manager_id);

    // Logged-in forms also send their security token.
    let token = document.getElementById("accountToken");
    if (token) data += "&token=" + encodeURIComponent(token.value);
    xhttp.send(data);
}
