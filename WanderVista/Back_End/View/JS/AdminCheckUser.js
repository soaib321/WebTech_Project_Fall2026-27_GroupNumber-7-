function checkUser(controller)
{
    let username = document.getElementById("username").value;
    let response = document.getElementById("userresponse");
    response.innerHTML = "";
    if (username == "") return;

    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function()
    {
        if (document.getElementById("username").value != username) return;
        if (this.readyState == 4 && this.status == 200)
        {
            response.innerHTML = this.responseText;
        }
        else if (this.readyState == 4)
        {
            response.innerHTML = "Please try again.";
        }
    };

    xhttp.open("POST", "../../Controller/" + controller + location.search, true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkUser=1&username=" + encodeURIComponent(username));
}

function checkEmail(controller)
{
    let email = document.getElementById("email").value;
    let response = document.getElementById("emailResponse");
    response.innerHTML = "";
    if (email == "") return;

    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function()
    {
        if (document.getElementById("email").value != email) return;
        if (this.readyState == 4 && this.status == 200)
        {
            response.innerHTML = this.responseText;
        }
        else if (this.readyState == 4)
        {
            response.innerHTML = "Please try again.";
        }
    };

    xhttp.open("POST", "../../Controller/" + controller + location.search, true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkEmail=1&email=" + encodeURIComponent(email));
}

function checkAdminID(controller)
{
    let admin_code = document.getElementById("admin_code").value;
    let response = document.getElementById("admin_codeResponse");
    response.innerHTML = "";
    if (admin_code == "") return;

    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function()
    {
        if (document.getElementById("admin_code").value != admin_code) return;
        if (this.readyState == 4 && this.status == 200)
        {
            response.innerHTML = this.responseText;
        }
        else if (this.readyState == 4)
        {
            response.innerHTML = "Please try again.";
        }
    };

    xhttp.open("POST", "../../Controller/" + controller + location.search, true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkAdminID=1&admin_code=" + encodeURIComponent(admin_code));
}

function checkManagerID(controller)
{
    let manager_id = document.getElementById("manager_id").value;
    let response = document.getElementById("manager_idResponse");
    response.innerHTML = "";
    if (manager_id == "") return;

    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function()
    {
        if (document.getElementById("manager_id").value != manager_id) return;
        if (this.readyState == 4 && this.status == 200)
        {
            response.innerHTML = this.responseText;
        }
        else if (this.readyState == 4)
        {
            response.innerHTML = "Please try again.";
        }
    };

    xhttp.open("POST", "../../Controller/" + controller + location.search, true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkManagerID=1&manager_id=" + encodeURIComponent(manager_id));
}

