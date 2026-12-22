<?php

require_once __DIR__ . "/../Model/TourManagerDB.php";

function validateName($Name)
{
    if($Name == "")
    {
        return "Name is required";
    }
    if(strlen($Name) < 3 || strlen($Name) > 50)
    {
        return "Name must contain 3 to 50 characters";
    }
    if(!preg_match("/^[A-Z][a-zA-Z ]*$/", $Name))
    {
        return "Name must start with a capital letter and contain only letters";
    }
    return "";
}

function validateEmail($Email)
{
    if($Email == "")
    {
        return "Email is required";
    }
    if(!filter_var($Email, FILTER_VALIDATE_EMAIL))
    {
        return "Enter a valid email address";
    }
    if(strlen($Email) > 150)
    {
        return "Email must not exceed 150 characters";
    }
    return "";
}

function validatePhone($Phone)
{
    if($Phone == "")
    {
        return "Phone number is required";
    }
    if(!preg_match("/^01[3-9][0-9]{8}$/", $Phone))
    {
        return "Enter a valid 11 digit phone number";
    }
    return "";
}

function validateAge($Age)
{
    if($Age == "")
    {
        return "Age is required";
    }
    if(!ctype_digit($Age) || $Age < 18 || $Age > 100)
    {
        return "Age must be a whole number from 18 to 100";
    }
    return "";
}

function validateManagerId($ManagerId)
{
    if($ManagerId == "")
    {
        return "Manager ID is required";
    }
    if(!preg_match("/^[a-zA-Z0-9_-]{4,50}$/", $ManagerId))
    {
        return "Manager ID must be 4 to 50 characters using letters, numbers, underscore or hyphen";
    }
    return "";
}

function validateExperience($Experience)
{
    if($Experience == "")
    {
        return "Experience is required";
    }
    if(!ctype_digit($Experience) || $Experience > 60)
    {
        return "Enter experience from 0 to 60";
    }
    return "";
}

function validateLocation($Location)
{
    if($Location == "")
    {
        return "Location is required";
    }
    if(strlen($Location) < 3 || strlen($Location) > 100)
    {
        return "Location must contain 3 to 100 characters";
    }
    return "";
}

function validateUserName($Username)
{
    if($Username == "")
    {
        return "Username is required";
    }
    if(!preg_match("/^[a-zA-Z0-9_]{4,50}$/", $Username))
    {
        return "Username must be 4 to 50 characters using letters, numbers or underscore";
    }
    return "";
}

function validatePassword($Password)
{
    if($Password == "")
    {
        return "Password is required";
    }
    if(strlen($Password) < 8)
    {
        return "Password must have at least 8 characters";
    }
    if(!preg_match("/[A-Z]/", $Password))
    {
        return "Password must contain a capital letter";
    }
    if(!preg_match("/[a-z]/", $Password))
    {
        return "Password must contain a small letter";
    }
    if(!preg_match("/[0-9]/", $Password))
    {
        return "Password must contain a number";
    }
    return "";
}

// AJAX: called directly by checkTourManager.js, without submitting the registration form.
if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["checkTourManager"]))
{
    header("Content-Type: text/plain; charset=UTF-8");
    header("Cache-Control: no-store");

    $Field = $_POST["field"] ?? "";
    $Value = $_POST["value"] ?? "";

    if(!is_string($Field) || !is_string($Value))
    {
        http_response_code(400);
        echo "invalid";
        exit();
    }

    $Value = trim($Value);

    if($Field == "username")
    {
        if(validateUserName($Value) != "")
        {
            echo "invalid";
            exit();
        }

        try
        {
            $db = new TourManagerDatabase();
            echo $db->usernameExists($Value) ? "taken" : "available";
        }
        catch(Throwable $e)
        {
            http_response_code(500);
            echo "error";
        }
        exit();
    }
    elseif($Field == "email")
    {
        if(validateEmail($Value) != "")
        {
            echo "invalid";
            exit();
        }

        try
        {
            $db = new TourManagerDatabase();
            echo $db->emailExists($Value) ? "taken" : "available";
        }
        catch(Throwable $e)
        {
            http_response_code(500);
            echo "error";
        }
        exit();
    }

    http_response_code(400);
    echo "invalid";
    exit();
}

function tourManagerPostText($key)
{
    $value = $_POST[$key] ?? "";
    return is_string($value) ? trim($value) : "";
}

$Name = $Email = $Phone = $Age = $Gender = "";
$ManagerId = $Experience = $Specialty = $Location = "";
$Username = "";
$Days = array();

$NameError = $EmailError = $PhoneError = $AgeError = "";
$GenderError = $ManagerIdError = $ExperienceError = "";
$SpecialtyError = $LocationError = $DaysError = "";
$UsernameError = $PasswordError = $ConfirmError = "";

$RegistrationMessage = "";
$RegistrationSuccess = false;

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $Name = tourManagerPostText("FullName");
    $Email = tourManagerPostText("Email");
    $Phone = tourManagerPostText("Phone");
    $Age = tourManagerPostText("Age");
    $Gender = tourManagerPostText("gender");

    $ManagerId = tourManagerPostText("ManagerId");
    $Experience = tourManagerPostText("Experience");
    $Specialty = tourManagerPostText("Specialty");
    $Location = tourManagerPostText("Location");

    $Days = $_POST["days"] ?? array();

    $Username = tourManagerPostText("Username");
    $Password = is_string($_POST["Password"] ?? null) ? $_POST["Password"] : "";
    $ConfirmPassword = is_string($_POST["ConfirmPassword"] ?? null) ? $_POST["ConfirmPassword"] : "";

    if(!is_array($Days))
    {
        $Days = array();
    }

    $NameError = validateName($Name);
    $EmailError = validateEmail($Email);
    $PhoneError = validatePhone($Phone);
    $AgeError = validateAge($Age);
    $ManagerIdError = validateManagerId($ManagerId);
    $ExperienceError = validateExperience($Experience);
    $LocationError = validateLocation($Location);
    $UsernameError = validateUserName($Username);
    $PasswordError = validatePassword($Password);

    if($Gender != "Male" && $Gender != "Female" && $Gender != "Other")
    {
        $GenderError = "Select gender";
    }

    if($Specialty != "Adventure" &&
       $Specialty != "Nature" &&
       $Specialty != "Cultural" &&
       $Specialty != "City Tours")
    {
        $SpecialtyError = "Select specialty";
    }

    $AllowedDays = array(
        "Friday", "Saturday", "Sunday", "Monday",
        "Tuesday", "Wednesday", "Thursday"
    );

    foreach($Days as $Day)
    {
        if(!is_string($Day) || !in_array($Day, $AllowedDays))
        {
            $DaysError = "Select valid available days";
            break;
        }
    }

    if($DaysError == "")
    {
        $Days = array_unique($Days);

        if(count($Days) < 2)
        {
            $DaysError = "Select at least 2 days";
        }
    }

    if($ConfirmPassword == "" || $Password != $ConfirmPassword)
    {
        $ConfirmError = "Passwords do not match";
    }

    if($NameError == "" &&
       $EmailError == "" &&
       $PhoneError == "" &&
       $AgeError == "" &&
       $GenderError == "" &&
       $ManagerIdError == "" &&
       $ExperienceError == "" &&
       $SpecialtyError == "" &&
       $LocationError == "" &&
       $DaysError == "" &&
       $UsernameError == "" &&
       $PasswordError == "" &&
       $ConfirmError == "")
    {
        try
        {
            $db = new TourManagerDatabase();
    
            if($db->usernameExists($Username))
            {
                $UsernameError = "Username already exists";
            }
    
            if($db->emailExists($Email))
            {
                $EmailError = "Email already exists";
            }
    
            if($db->managerIdExists($ManagerId))
            {
                $ManagerIdError = "Manager ID already exists";
            }
    
            if($UsernameError != "" || $EmailError != "" || $ManagerIdError != "")
            {
                $RegistrationMessage = "Please correct the errors above.";
            }
            else
            {
                $AvailableDays = implode(", ", $Days);
    
                if($db->createUser(
                    $Name,
                    $Email,
                    $Phone,
                    $Age,
                    $Gender,
                    $ManagerId,
                    $Experience,
                    $Specialty,
                    $Location,
                    $AvailableDays,
                    $Username,
                    $Password
                ))
                {
                    $RegistrationMessage = "Registration Successful!";
                    $RegistrationSuccess = true;
                }
                else
                {
                    $RegistrationMessage = "Registration failed. Try again.";
                }
            }
        }
        catch(Throwable $e)
        {
            $RegistrationMessage = "Registration is unavailable. Please try again.";
        }
    }
}
