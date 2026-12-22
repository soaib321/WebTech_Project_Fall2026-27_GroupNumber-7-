<?php
require_once __DIR__ . "/../Model/TouristDB.php";

function validateName($Name)
{
    if($Name == "")
        {
            return "Name Required";
        }
    if(!preg_match("/^[A-Z][a-zA-Z .]{3,49}$/", $Name))
        {
            return "Name must start with a capital letter and contain only letters, spaces or dots (4-50 characters)";
        }
    return "";
}

function validateAge($Age)
{
    if($Age == "")
        {
            return "Age Is Required";
        }
    if(!preg_match("/^[0-9]+$/", $Age) || $Age < 0 || $Age > 120)
        {
            return "Enter a Valid Age from 0 to 120";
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
            return "Enter a Valid Email Address";
        }
    return "";
}

function validatePhone($Phone)
{
    if($Phone == "")
        {
            return "Phone Number Required";
        }
    if(!preg_match("/^\+?[0-9]{7,15}$/", $Phone))
        {
            return "Enter a Valid Phone Number";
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
            return "Select a Valid Gender";
        }
    return "";
}

function validateDestination($Destination)
{
    if($Destination == "")
        {
            return "Destination Is Required";
        }
    if(!in_array($Destination, ["Cox's Bazar", "Sajek", "Sylhet", "Bandarban", "Saint Martin"], true))
        {
            return "Select a Valid Destination";
        }
    return "";
}

function validateAddress($Address)
{
    if($Address == "")
        {
            return "Address Is Required";
        }
    if(strlen($Address) < 3)
        {
            return "Address Must be at least 3 characters";
        }
    return "";
}

function validateNationality($Nationality)
{
    if($Nationality == "")
        {
            return "Nationality Is Required";
        }
    if(!in_array($Nationality, ["Bangladesh", "USA", "UK", "Canada"], true))
        {
            return "Select a Valid Nationality";
        }
    return "";
}

function validateInterest($Interest)
{
    if(!is_array($Interest) || count($Interest) == 0)
        {
            return "Select at least one Interest";
        }

    foreach($Interest as $value)
        {
            if(!in_array($value, ["Adventure", "Beach", "Mountains", "Nature"], true))
                {
                    return "Select a Valid Interest";
                }
        }
    return "";
}

function validateEmergencyPhone($EmergencyPhone, $Phone)
{
    if($EmergencyPhone == "")
        {
            return "Emergency Phone Is Required";
        }
    if(!preg_match("/^\+?[0-9]{7,15}$/", $EmergencyPhone))
        {
            return "Enter a Valid Emergency Phone Number";
        }
    if(ltrim($EmergencyPhone, "+") == ltrim($Phone, "+"))
        {
            return "Emergency Number Must be Different";
        }
    return "";
}

function validateFile($File)
{
    if($File["error"] == UPLOAD_ERR_NO_FILE)
        {
            return "";
        }
    if($File["error"] != UPLOAD_ERR_OK)
        {
            return "File Upload Failed";
        }
    if(!preg_match("/\.(pdf|jpg|jpeg|png)$/i", $File["name"]))
        {
            return "Select PDF, JPG or PNG File";
        }
    if($File["size"] > 2097152)
        {
            return "File Size Must Not Exceed 2 MB";
        }
    return "";
}

function validateUserName($UserName)
{
    if($UserName == "")
        {
            return "Username Is Required";
        }
    if(!preg_match("/^[a-zA-Z0-9_]{4,15}$/", $UserName))
        {
            return "Username Must be 4-15 characters (letters, numbers, underscore)";
        }
    return "";
}

function validatePassword($Password)
{
    if($Password == "")
        {
            return "Password Is Required";
        }
    if(strlen($Password) < 8)
        {
            return "Password Must be at least 8 characters";
        }
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $Password))
        {
            return "Password must contain an uppercase letter, a lowercase letter, a number and a special character";
        }
    return "";
}

function validateConfirmPassword($ConfirmPassword, $Password)
{
    if($ConfirmPassword == "")
        {
            return "Confirm Password Is Required";
        }
    if($ConfirmPassword !== $Password)
        {
            return "Passwords Do Not Match";
        }
    return "";
}



$Name = $Age = $Email = $Phone = $Gender = "";
$Destination = $Address = $Nationality = $EmergencyPhone = "";
$UserName = $Password = $ConfirmPassword = "";
$Interest = [];

$NameError = $AgeError = $EmailError = $PhoneError = "";
$GenderError = $DestinationError = $AddressError = "";
$NationalityError = $InterestError = $EmergencyError = "";
$FileError = $UserNameError = $PasswordError = $ConfirmError = "";

$ResultText = "";

if(isset($_POST["checkUser"]))
    {
        $UserName = trim($_POST["username"] ?? "");
        $UserNameError = validateUserName($UserName);

        if($UserNameError == "")
            {
                $db = new TouristDatabase();

                if($db->userExist($UserName, ""))
                    {
                        $UserNameError = "UserName Already Exists";
                    }
            }

        echo $UserNameError == ""
            ? "<span class='success'>User Name Available</span>"
            : $UserNameError;

        exit();
    }

if(isset($_POST["checkEmail"]))
    {
        $Email = trim($_POST["email"] ?? "");
        $EmailError = validateEmail($Email);

        if($EmailError == "")
            {
                $db = new TouristDatabase();

                if($db->userExist(null, $Email))
                    {
                        $EmailError = "Email Already Exists";
                    }
            }

        echo $EmailError == ""
            ? "<span class='success'>Email Available</span>"
            : $EmailError;

        exit();
    }    
    
if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $Name = trim($_POST["TouristName"] ?? "");
        $Age = trim($_POST["TouristAge"] ?? "");
        $Email = trim($_POST["TouristEmail"] ?? "");
        $Phone = trim($_POST["TouristPhone"] ?? "");
        $Gender = $_POST["gender"] ?? "";
        $Destination = $_POST["Destination"] ?? "";
        $Address = trim($_POST["Address"] ?? "");
        $Nationality = $_POST["Nationality"] ?? "";
        $Interest = $_POST["interest"] ?? [];
        $EmergencyPhone = trim($_POST["EmergencyPhone"] ?? "");
        $File = $_FILES["TravelDocument"] ?? ["error" => UPLOAD_ERR_NO_FILE];
        $UserName = trim($_POST["username"] ?? "");
        $Password = $_POST["password"] ?? "";
        $ConfirmPassword = $_POST["ConfirmPassword"] ?? "";

        $NameError = validateName($Name);
        $AgeError = validateAge($Age);
        $EmailError = validateEmail($Email);
        $PhoneError = validatePhone($Phone);
        $GenderError = validateGender($Gender);
        $DestinationError = validateDestination($Destination);
        $AddressError = validateAddress($Address);
        $NationalityError = validateNationality($Nationality);
        $InterestError = validateInterest($Interest);
        $EmergencyError = validateEmergencyPhone($EmergencyPhone, $Phone);
        $FileError = validateFile($File);
        $UserNameError = validateUserName($UserName);
        $PasswordError = validatePassword($Password);
        $ConfirmError = validateConfirmPassword($ConfirmPassword, $Password);

        if($FileError == "" && $File["error"] == UPLOAD_ERR_OK)
            {
                $FileError = "Please register without a travel document for now";
            }

        if($NameError == "" && $AgeError == "" &&
           $EmailError == "" && $PhoneError == "" &&
           $GenderError == "" && $DestinationError == "" &&
           $AddressError == "" && $NationalityError == "" &&
           $InterestError == "" && $EmergencyError == "" &&
           $FileError == "" && $UserNameError == "" &&
           $PasswordError == "" && $ConfirmError == "")
            {
                $InterestText = implode(", ", $Interest);
                $DocumentType = null;
                $TravelDocument = null;

                $db = new TouristDatabase();
                if($db->userExist($UserName, $Email))
                    {
                        $UserNameError = "Username or Email Already Exists";
                    }
                else if($db->createuser($Name, $Age, $Email, $Phone, $Gender, $Destination, $Address, $Nationality, $InterestText, $EmergencyPhone, $DocumentType, $TravelDocument, $UserName, $Password))
                    {
                          header("Location: TouristLogin.php");
                          exit();
                    }
                else{
                    $UserNameError = "Registration Failed, try again";
                }
            }
    }

?>