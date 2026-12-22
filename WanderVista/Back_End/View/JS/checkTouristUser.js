function checkUser()
{
    let username = document.getElementById("UserName").value;
    let response = document.getElementById("UserNameError");
    let xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function()
    {
        if(this.readyState == 4 && this.status == 200)
        {
            response.innerHTML = this.responseText;
        }
        else if(this.readyState == 4)
        {
            response.innerHTML = "Unable to check username.";
        }
    }

    xhttp.open("POST", "../../Controller/TouristRegistrationController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkUser=1&username=" + encodeURIComponent(username));
}

function checkEmail()
{
    let email = document.getElementById("TouristEmail").value;
    let response = document.getElementById("EmailError");
    let xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function()
    {
        if(this.readyState == 4 && this.status == 200)
        {
            response.innerHTML = this.responseText;
        }
        else if(this.readyState == 4)
        {
            response.innerHTML = "Unable to check email.";
        }
    }

    xhttp.open("POST", "../../Controller/TouristRegistrationController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkEmail=1&email=" + encodeURIComponent(email));
}