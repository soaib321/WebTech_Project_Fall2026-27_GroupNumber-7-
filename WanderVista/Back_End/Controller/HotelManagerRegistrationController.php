<?php
require_once __DIR__ . "/../Model/HotelManagerDB.php";

function validateName($Name)
{
    if($Name == "")
    {
        return "Name Is Required";
    }
    if(strlen($Name) < 3 || !preg_match("/^[A-Za-z. ]+$/", $Name))
    {
        return "Enter a valid name (at least 3 characters)";
    }
    return "";
}

function validateEmail($Email)
{
    if($Email == "")
    {
        return "Email Is Required";
    }
    if(!filter_var($Email, FILTER_VALIDATE_EMAIL))
    {
        return "Enter a valid email";
    }
    return "";
}

function validatePhone($Phone)
{
    if($Phone == "")
    {
        return "Phone Is Required";
    }
    if(!preg_match("/^01[3-9][0-9]{8}$/", $Phone))
    {
        return "Enter an 11 digit Bangladeshi phone number";
    }
    return "";
}

function validateGender($Gender)
{
    if($Gender == "")
    {
        return "Gender Is Required";
    }
    if(!in_array($Gender, ["Male", "Female", "Other"], true))
    {
        return "Select a valid gender";
    }
    return "";
}

function validateDOB($DOB)
{
    if($DOB == "")
    {
        return "DOB Is Required";
    }
    $date = DateTime::createFromFormat("!Y-m-d", $DOB);
    $today = new DateTime("today");
    if(!$date || $date->format("Y-m-d") != $DOB || $date > $today || $date->diff($today)->y < 18 || $date->diff($today)->y > 120)
    {
        return "Age must be 18 to 120 years";
    }
    return "";
}

function validateHotelName($HotelName)
{
    if($HotelName == "")
    {
        return "HotelName Is Required";
    }
    if(strlen($HotelName) < 2)
    {
        return "Hotel name must be at least 2 characters";
    }
    return "";
}

function validateHotelType($HotelType)
{
    if($HotelType == "")
    {
        return "HotelType Is Required";
    }
    if(!in_array($HotelType, ["Hotel", "Resort", "Guest House", "Boutique Hotel"], true))
    {
        return "Select a valid hotel type";
    }
    return "";
}

function validateAddress($Address)
{
    if($Address == "")
    {
        return "Address Is Required";
    }
    if(strlen($Address) < 10)
    {
        return "Address must be at least 10 characters";
    }
    return "";
}

function validateCity($City)
{
    if($City == "")
    {
        return "City Is Required";
    }
    if(strlen($City) < 2)
    {
        return "City must be at least 2 characters";
    }
    return "";
}

function validateRooms($Rooms)
{
    if($Rooms == "")
    {
        return "Rooms Is Required";
    }
    if(!ctype_digit($Rooms) || $Rooms < 1 || $Rooms > 10000)
    {
        return "Rooms must be a whole number from 1 to 10000";
    }
    return "";
}

function validateWebsite($Website)
{
    if($Website == "")
    {
        return "";
    }
    if(!preg_match("~^https?://[A-Za-z0-9.-]+\.[A-Za-z]{2,}(/.*)?$~", $Website) || !filter_var($Website, FILTER_VALIDATE_URL))
    {
        return "Enter a valid website URL";
    }
    return "";
}

function validatePosition($Position)
{
    if($Position == "")
    {
        return "Position Is Required";
    }
    if(!in_array($Position, ["General Manager", "Assistant Manager", "Hotel Manager", "Operations Manager"], true))
    {
        return "Select a valid position";
    }
    return "";
}

function validateExperience($Experience)
{
    if($Experience == "")
    {
        return "Experience Is Required";
    }
    if(!ctype_digit($Experience) || $Experience > 40)
    {
        return "Experience must be a whole number from 0 to 40";
    }
    return "";
}

function validateLicense($License)
{
    if($License == "")
    {
        return "License Is Required";
    }
    if(!preg_match("/^HL[0-9]{6}$/", $License))
    {
        return "License must look like HL123456";
    }
    return "";
}

function validateBusinessReg($BusinessReg)
{
    if($BusinessReg == "")
    {
        return "BusinessReg Is Required";
    }
    if(!preg_match("/^BR[0-9]{6}$/", $BusinessReg))
    {
        return "Registration must look like BR123456";
    }
    return "";
}

function validateUserName($UserName)
{
    if($UserName == "")
    {
        return "UserName Is Required";
    }
    if(!preg_match("/^[A-Za-z][A-Za-z0-9_]{3,14}$/", $UserName))
    {
        return "Username must start with a letter and contain 4-15 characters";
    }
    return "";
}

function validatePassword($Password)
{
    if($Password == "")
    {
        return "Password Is Required";
    }
    if(strlen($Password) > 72 || !preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9]).{8,}$/", $Password))
    {
        return "Password must have 8-72 bytes, uppercase, lowercase and number";
    }
    return "";
}

function validateConfirmPassword($ConfirmPassword, $Password)
{
    if($ConfirmPassword == "")
    {
        return "ConfirmPassword Is Required";
    }
    if($ConfirmPassword !== $Password)
    {
        return "Passwords do not match";
    }
    return "";
}

$Name = $NameError = "";
$Email = $EmailError = "";
$Phone = $PhoneError = "";
$Gender = $GenderError = "";
$DOB = $DOBError = "";
$HotelName = $HotelNameError = "";
$HotelType = $HotelTypeError = "";
$Address = $AddressError = "";
$City = $CityError = "";
$Rooms = $RoomError = "";
$Website = $WebsiteError = "";
$Position = $PositionError = "";
$Experience = $ExperienceError = "";
$License = $LicenseError = "";
$BusinessReg = $BusinessRegError = "";
$UserName = $UserNameError = "";
$Password = $PasswordError = "";
$ConfirmPassword = $ConfirmError = "";

// Handle live checks before processing a full registration.
if(isset($_POST["checkUser"]))
{
    $UserName = trim($_POST["UserName"] ?? "");
    $UserNameError = validateUserName($UserName);

    if($UserNameError != "")
    {
        echo $UserNameError;
        exit();
    }

    $db = new HotelManagerDatabase();
    if($db->userExist($UserName, ""))
    {
        echo "Username already exists";
    }
    else
    {
        echo "<span style='color:green'>Username available</span>";
    }
    exit();
}

if(isset($_POST["checkEmail"]))
{
    $Email = trim($_POST["ManagerEmail"] ?? "");
    $EmailError = validateEmail($Email);

    if($EmailError != "")
    {
        echo $EmailError;
        exit();
    }

    $db = new HotelManagerDatabase();
    if($db->userExist("", $Email))
    {
        echo "Email already exists";
    }
    else
    {
        echo "<span style='color:green'>Email available</span>";
    }
    exit();
}

if(isset($_POST["checkPhone"]))
{
    $Phone = trim($_POST["ManagerPhone"] ?? "");
    $PhoneError = validatePhone($Phone);

    if($PhoneError != "")
    {
        echo $PhoneError;
        exit();
    }

    $db = new HotelManagerDatabase();
    if($db->phoneExist($Phone))
    {
        echo "Phone number already exists";
    }
    else
    {
        echo "<span style='color:green'>Phone number available</span>";
    }
    exit();
}

if(isset($_POST["checkLicense"]))
{
    $License = trim($_POST["LicenseNo"] ?? "");
    $LicenseError = validateLicense($License);

    if($LicenseError != "")
    {
        echo $LicenseError;
        exit();
    }

    $db = new HotelManagerDatabase();
    if($db->licenseExist($License))
    {
        echo "Hotel license number already exists";
    }
    else
    {
        echo "<span style='color:green'>Hotel license number available</span>";
    }
    exit();
}

if(isset($_POST["checkBusinessReg"]))
{
    $BusinessReg = trim($_POST["BusinessRegNo"] ?? "");
    $BusinessRegError = validateBusinessReg($BusinessReg);

    if($BusinessRegError != "")
    {
        echo $BusinessRegError;
        exit();
    }

    $db = new HotelManagerDatabase();
    if($db->businessRegExist($BusinessReg))
    {
        echo "Business registration number already exists";
    }
    else
    {
        echo "<span style='color:green'>Business registration number available</span>";
    }
    exit();
}

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $Name = is_string($_POST["ManagerName"] ?? "") ? trim($_POST["ManagerName"] ?? "") : "";
    $Email = is_string($_POST["ManagerEmail"] ?? "") ? trim($_POST["ManagerEmail"] ?? "") : "";
    $Phone = is_string($_POST["ManagerPhone"] ?? "") ? trim($_POST["ManagerPhone"] ?? "") : "";
    $Gender = is_string($_POST["gender"] ?? "") ? trim($_POST["gender"] ?? "") : "";
    $DOB = is_string($_POST["ManagerDOB"] ?? "") ? trim($_POST["ManagerDOB"] ?? "") : "";
    $HotelName = is_string($_POST["HotelName"] ?? "") ? trim($_POST["HotelName"] ?? "") : "";
    $HotelType = is_string($_POST["HotelType"] ?? "") ? trim($_POST["HotelType"] ?? "") : "";
    $Address = is_string($_POST["HotelAddress"] ?? "") ? trim($_POST["HotelAddress"] ?? "") : "";
    $City = is_string($_POST["HotelCity"] ?? "") ? trim($_POST["HotelCity"] ?? "") : "";
    $Rooms = is_string($_POST["RoomNumber"] ?? "") ? trim($_POST["RoomNumber"] ?? "") : "";
    $Website = is_string($_POST["HotelWebsite"] ?? "") ? trim($_POST["HotelWebsite"] ?? "") : "";
    $Position = is_string($_POST["Position"] ?? "") ? trim($_POST["Position"] ?? "") : "";
    $Experience = is_string($_POST["Experience"] ?? "") ? trim($_POST["Experience"] ?? "") : "";
    $License = is_string($_POST["LicenseNo"] ?? "") ? trim($_POST["LicenseNo"] ?? "") : "";
    $BusinessReg = is_string($_POST["BusinessRegNo"] ?? "") ? trim($_POST["BusinessRegNo"] ?? "") : "";
    $UserName = is_string($_POST["UserName"] ?? "") ? trim($_POST["UserName"] ?? "") : "";
    $Password = is_string($_POST["Password"] ?? "") ? ($_POST["Password"] ?? "") : "";
    $ConfirmPassword = is_string($_POST["ConfirmPassword"] ?? "") ? ($_POST["ConfirmPassword"] ?? "") : "";
    $NameError = validateName($Name);
    $EmailError = validateEmail($Email);
    $PhoneError = validatePhone($Phone);
    $GenderError = validateGender($Gender);
    $DOBError = validateDOB($DOB);
    $HotelNameError = validateHotelName($HotelName);
    $HotelTypeError = validateHotelType($HotelType);
    $AddressError = validateAddress($Address);
    $CityError = validateCity($City);
    $RoomError = validateRooms($Rooms);
    $WebsiteError = validateWebsite($Website);
    $PositionError = validatePosition($Position);
    $ExperienceError = validateExperience($Experience);
    $LicenseError = validateLicense($License);
    $BusinessRegError = validateBusinessReg($BusinessReg);
    $UserNameError = validateUserName($UserName);
    $PasswordError = validatePassword($Password);
    $ConfirmError = validateConfirmPassword($ConfirmPassword, $Password);

    if($NameError == "" &&
       $EmailError == "" &&
       $PhoneError == "" &&
       $GenderError == "" &&
       $DOBError == "" &&
       $HotelNameError == "" &&
       $HotelTypeError == "" &&
       $AddressError == "" &&
       $CityError == "" &&
       $RoomError == "" &&
       $WebsiteError == "" &&
       $PositionError == "" &&
       $ExperienceError == "" &&
       $LicenseError == "" &&
       $BusinessRegError == "" &&
       $UserNameError == "" &&
       $PasswordError == "" &&
       $ConfirmError == "")
    {
        $db = new HotelManagerDatabase();
        // Check again on submit, even if JavaScript is disabled.
        if($db->userExist($UserName, ""))
        {
            $UserNameError = "Username already exists";
        }
        if($db->userExist("", $Email))
        {
            $EmailError = "Email already exists";
        }
        if($db->phoneExist($Phone))
        {
            $PhoneError = "Phone number already exists";
        }
        if($db->licenseExist($License))
        {
            $LicenseError = "Hotel license number already exists";
        }
        if($db->businessRegExist($BusinessReg))
        {
            $BusinessRegError = "Business registration number already exists";
        }
        if($UserNameError == "" && $EmailError == "" && $PhoneError == "" &&
           $LicenseError == "" && $BusinessRegError == "")
        {
            if($db->createuser($Name, $Email, $Phone, $Gender, $DOB, $HotelName, $HotelType, $Address, $City, $Rooms, $Website, $Position, $Experience, $License, $BusinessReg, $UserName, $Password))
            {
                header("Location: HotelManagerLogin.php");
                exit();
            }
            else
            {
                $UserNameError = "Registration failed";
            }
        }
    }
}
?>