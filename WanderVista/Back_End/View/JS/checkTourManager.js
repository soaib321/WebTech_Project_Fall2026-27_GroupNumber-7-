function checkTourManagerUsername()
{
    let username = document.getElementById("Username").value.trim();
    let response = document.getElementById("UsernameError");

    if(username == "")
    {
        response.innerHTML = "";
        return;
    }

    let xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function()
    {
        if(this.readyState == 4)
        {
            if(document.getElementById("Username").value.trim() != username)
            {
                return;
            }

            if(this.status == 200)
            {
                if(this.responseText.trim() == "taken")
                {
                    response.innerHTML = "Username already exists";
                    response.style.color = "red";
                }
                else if(this.responseText.trim() == "available")
                {
                    response.innerHTML = "Username is available";
                    response.style.color = "green";
                }
                else
                {
                    response.innerHTML = "Invalid username";
                    response.style.color = "red";
                }
            }
            else
            {
                response.innerHTML = "Unable to check username";
                response.style.color = "red";
            }
        }
    };

    xhttp.open("POST", "../../Controller/TourManagerRegistrationController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkTourManager=1&field=username&value=" + encodeURIComponent(username));
}

function checkTourManagerEmail()
{
    let email = document.getElementById("Email").value.trim();
    let response = document.getElementById("EmailError");

    if(email == "")
    {
        response.innerHTML = "";
        return;
    }

    let xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function()
    {
        if(this.readyState == 4)
        {
            if(document.getElementById("Email").value.trim() != email)
            {
                return;
            }

            if(this.status == 200)
            {
                if(this.responseText.trim() == "taken")
                {
                    response.innerHTML = "Email already exists";
                    response.style.color = "red";
                }
                else if(this.responseText.trim() == "available")
                {
                    response.innerHTML = "Email is available";
                    response.style.color = "green";
                }
                else
                {
                    response.innerHTML = "Invalid email";
                    response.style.color = "red";
                }
            }
            else
            {
                response.innerHTML = "Unable to check email";
                response.style.color = "red";
            }
        }
    };

    xhttp.open("POST", "../../Controller/TourManagerRegistrationController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkTourManager=1&field=email&value=" + encodeURIComponent(email));
}

function clearTourManagerCheck(field)
{
    if(field == "username")
    {
        document.getElementById("UsernameError").innerHTML = "";
        checkTourManagerUsername();
    }
    else if(field == "email")
    {
        document.getElementById("EmailError").innerHTML = "";
        checkTourManagerEmail();
    }
}
