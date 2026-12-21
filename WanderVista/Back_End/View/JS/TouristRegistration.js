console.log("TouristRegistration.js Connected");
function validateTouristForm()
{
    let validName = validateName();
    let validateAge = validAge();
    let validateEmail = validEmail();
    let validphone = validatePhone();
    let validategender = validateGender();
    let validDestination = validateDestination();
    let validAddress = validateAddress();
    let validNationality = validateNationality();
    let validInterest = validateInterest();
    let validEmergency = validateEmergencyPhone();
    let validFile = validateFile();
    let validUserName = validateUserName();
    let validPassword = validatePassword();
    let validConfirm = validateConfirmPassword();

    return validName && validateAge && validateEmail &&
           validphone && validategender && validDestination &&
           validAddress && validNationality && validInterest &&
           validEmergency && validFile && validUserName &&
           validPassword && validConfirm;
}

function validateName()
{
    let Name = document.getElementById("TouristName").value.trim();
    let Error = document.getElementById("NameError");

    if(Name == "")
    {
        Error.innerHTML = "Enter your full name.";
        return false;
    }
    else if(Name.length < 4)
    {
        Error.innerHTML = "Name must be at least 4 characters.";
        return false;
    }
    else
    {
        Error.innerHTML = "";
        return true;
    }
}

function validAge()
{
    let Age = Number(document.getElementById("TouristAge").value);
    let ErrorAge = document.getElementById("AgeError");

    if(document.getElementById("TouristAge").value === "")
    {
        ErrorAge.innerHTML = "Please enter your age.";
        return false;
    }
    else if(Age < 0 || Age > 120 || Age % 1 != 0)
    {
        ErrorAge.innerHTML = "Enter age from 0 to 120.";
        return false;
    }
    else
    {
        ErrorAge.innerHTML = "";
        return true;
    }
}

function validEmail()
{
    let Email = document.getElementById("TouristEmail").value.trim();
    let Error = document.getElementById("EmailError");
    let regexpression = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if(Email === "")
    {
        Error.innerHTML = "Please enter your email.";
        return false;
    }
    else if(!regexpression.test(Email))
    {
        Error.innerHTML = "Enter a valid email.";
        return false;
    }
    else
    {
        Error.innerHTML = "";
        return true;
    }
}

function validatePhone()
{
    let Phone = document.getElementById("TouristPhone").value.trim();
    let Error = document.getElementById("PhoneError");
    let regexpression = /^\+?[0-9]{7,15}$/;

    if(Phone == "")
    {
        Error.innerHTML = "Please enter your phone number.";
        return false;
    }
    else if(!regexpression.test(Phone))
    {
        Error.innerHTML = "Enter a valid phone number.";
        return false;
    }
    else
    {
        Error.innerHTML = "";
        return true;
    }
}

function validateGender()
{
    let genders = document.querySelectorAll('input[name="gender"]');
    let GenderError = document.getElementById("GenderError");
    let selectGender = "";

    for(let i = 0; i < genders.length; i++)
    {
        if(genders[i].checked)
        {
            selectGender = genders[i].value;
            break;
        }
    }

    if(selectGender == "")
    {
        GenderError.innerHTML = "Select your gender.";
        return false;
    }
    else
    {
        GenderError.innerHTML = "";
        return true;
    }
}

function validateDestination()
{
    let Destination = document.getElementById("Destination").value;
    let Error = document.getElementById("DestinationError");

    if(Destination == "")
    {
        Error.innerHTML = "Select a destination.";
        return false;
    }
    else
    {
        Error.innerHTML = "";
        return true;
    }
}

function validateAddress()
{
    let Address = document.getElementById("Address").value.trim();
    let Error = document.getElementById("AddressError");

    if(Address == "")
    {
        Error.innerHTML = "Please enter your address.";
        return false;
    }
    else if(Address.length < 3)
    {
        Error.innerHTML = "Enter at least 3 characters.";
        return false;
    }
    else
    {
        Error.innerHTML = "";
        return true;
    }
}

function validateNationality()
{
    let Nationality = document.getElementById("Nationality").value;
    let Error = document.getElementById("NationalityError");

    if(Nationality == "")
    {
        Error.innerHTML = "Select your nationality.";
        return false;
    }
    else
    {
        Error.innerHTML = "";
        return true;
    }
}

function validateInterest()
{
    let interests = document.querySelectorAll('input[name="interest[]"]');
    let InterestError = document.getElementById("InterestError");
    let selectedInterests = [];

    for(let i = 0; i < interests.length; i++)
    {
        if(interests[i].checked)
        {
            selectedInterests.push(interests[i].value);
        }
    }

    if(selectedInterests.length === 0)
    {
        InterestError.innerHTML = "Select at least one interest.";
        return false;
    }
    else
    {
        InterestError.innerHTML = "";
        return true;
    }
}

function validateEmergencyPhone()
{
    let EmergencyPhone = document.getElementById("EmergencyPhone").value.trim();
    let Phone = document.getElementById("TouristPhone").value.trim();
    let Error = document.getElementById("EmergencyError");
    let regexpression = /^\+?[0-9]{7,15}$/;

    if(EmergencyPhone == "")
    {
        Error.innerHTML = "Enter your emergency phone number.";
        return false;
    }
    else if(!regexpression.test(EmergencyPhone))
    {
        Error.innerHTML = "Enter a valid emergency number.";
        return false;
    }
    else if(EmergencyPhone.replace(/\D/g, "") == Phone.replace(/\D/g, ""))
    {
        Error.innerHTML = "Emergency number must be different.";
        return false;
    }
    else
    {
        Error.innerHTML = "";
        return true;
    }
}

function validateFile()
{
    let File = document.getElementById("TravelDocument").files[0];
    let Error = document.getElementById("FileError");
    let regexpression = /\.(pdf|jpg|jpeg|png)$/i;

    if(!File)
    {
        Error.innerHTML = "";
        return true;
    }
    else if(!regexpression.test(File.name))
    {
        Error.innerHTML = "Select PDF, JPG or PNG file.";
        return false;
    }
    else if(File.size > 2097152)
    {
        Error.innerHTML = "File size must not exceed 2 MB.";
        return false;
    }
    else
    {
        Error.innerHTML = "";
        return true;
    }
}

function validateUserName()
{
    let UserName = document.getElementById("UserName").value.trim();
    let Error = document.getElementById("UserNameError");
    let regexpression = /^[A-Za-z0-9_]{4,15}$/;

    if(UserName == "")
    {
        Error.innerHTML = "Please enter your username.";
        return false;
    }
    else if(!regexpression.test(UserName))
    {
        Error.innerHTML = "Username must be 4-15 characters (letters, numbers, underscore).";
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
    let Password = document.getElementById("Password").value;
    let Error = document.getElementById("PasswordError");
    let regexpression = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/;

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
    else if(!regexpression.test(Password))
    {
        Error.innerHTML = "Use uppercase, lowercase and number.";
        return false;
    }
    else
    {
        Error.innerHTML = "";
        return true;
    }
}

function validateConfirmPassword()
{
    let Password = document.getElementById("Password").value;
    let ConfirmPassword = document.getElementById("ConfirmPassword").value;
    let Error = document.getElementById("ConfirmError");

    if(ConfirmPassword == "")
    {
        Error.innerHTML = "Please confirm your password.";
        return false;
    }
    else if(Password != ConfirmPassword)
    {
        Error.innerHTML = "Passwords do not match.";
        return false;
    }
    else
    {
        Error.innerHTML = "";
        return true;
    }
}

function clearAllErrors()
{
    document.getElementById("NameError").innerHTML = "";
    document.getElementById("AgeError").innerHTML = "";
    document.getElementById("EmailError").innerHTML = "";
    document.getElementById("PhoneError").innerHTML = "";
    document.getElementById("GenderError").innerHTML = "";
    document.getElementById("DestinationError").innerHTML = "";
    document.getElementById("AddressError").innerHTML = "";
    document.getElementById("NationalityError").innerHTML = "";
    document.getElementById("InterestError").innerHTML = "";
    document.getElementById("EmergencyError").innerHTML = "";
    document.getElementById("FileError").innerHTML = "";
    document.getElementById("UserNameError").innerHTML = "";
    document.getElementById("PasswordError").innerHTML = "";
    document.getElementById("ConfirmError").innerHTML = "";
    document.getElementById("ResultText").innerHTML = "";
}
