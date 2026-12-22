function checkUser()
{
    let input = document.getElementById("UserName");
    let value = input.value;
    let response = document.getElementById("UserNameError");
    response.innerHTML = "";

    if(value.trim() == "")
    {
        return;
    }

    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function()
    {
        // Ignore an old reply if the user has changed the field.
        if(input.value != value)
        {
            return;
        }

        if(this.readyState == 4 && this.status == 200)
        {
            response.innerHTML = this.responseText;
        }
        else if(this.readyState == 4)
        {
            response.innerHTML = "Could not check username. Please try again.";
        }
    };

    xhttp.open("POST", "../../Controller/HotelManagerRegistrationController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkUser=1&UserName=" + encodeURIComponent(value));
}

function checkEmail()
{
    let input = document.getElementById("ManagerEmail");
    let value = input.value;
    let response = document.getElementById("EmailError");
    response.innerHTML = "";

    if(value.trim() == "")
    {
        return;
    }

    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function()
    {
        // Ignore an old reply if the user has changed the field.
        if(input.value != value)
        {
            return;
        }

        if(this.readyState == 4 && this.status == 200)
        {
            response.innerHTML = this.responseText;
        }
        else if(this.readyState == 4)
        {
            response.innerHTML = "Could not check email. Please try again.";
        }
    };

    xhttp.open("POST", "../../Controller/HotelManagerRegistrationController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkEmail=1&ManagerEmail=" + encodeURIComponent(value));
}


function checkPhone()
{
    let input = document.getElementById("ManagerPhone");
    let value = input.value;
    let response = document.getElementById("PhoneError");
    response.innerHTML = "";

    if(value.trim() == "")
    {
        return;
    }

    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function()
    {
        // Ignore an old reply if the user has changed the field.
        if(input.value != value)
        {
            return;
        }

        if(this.readyState == 4 && this.status == 200)
        {
            response.innerHTML = this.responseText;
        }
        else if(this.readyState == 4)
        {
            response.innerHTML = "Could not check phone number. Please try again.";
        }
    };

    xhttp.open("POST", "../../Controller/HotelManagerRegistrationController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkPhone=1&ManagerPhone=" + encodeURIComponent(value));
}


function checkLicense()
{
    let input = document.getElementById("LicenseNo");
    let value = input.value;
    let response = document.getElementById("LicenseError");
    response.innerHTML = "";

    if(value.trim() == "")
    {
        return;
    }

    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function()
    {
        // Ignore an old reply if the user has changed the field.
        if(input.value != value)
        {
            return;
        }

        if(this.readyState == 4 && this.status == 200)
        {
            response.innerHTML = this.responseText;
        }
        else if(this.readyState == 4)
        {
            response.innerHTML = "Could not check hotel license number. Please try again.";
        }
    };

    xhttp.open("POST", "../../Controller/HotelManagerRegistrationController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkLicense=1&LicenseNo=" + encodeURIComponent(value));
}


function checkBusinessReg()
{
    let input = document.getElementById("BusinessRegNo");
    let value = input.value;
    let response = document.getElementById("BusinessRegError");
    response.innerHTML = "";

    if(value.trim() == "")
    {
        return;
    }

    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function()
    {
        // Ignore an old reply if the user has changed the field.
        if(input.value != value)
        {
            return;
        }

        if(this.readyState == 4 && this.status == 200)
        {
            response.innerHTML = this.responseText;
        }
        else if(this.readyState == 4)
        {
            response.innerHTML = "Could not check business registration number. Please try again.";
        }
    };

    xhttp.open("POST", "../../Controller/HotelManagerRegistrationController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkBusinessReg=1&BusinessRegNo=" + encodeURIComponent(value));
}

