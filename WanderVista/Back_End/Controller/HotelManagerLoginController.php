<?php
require_once __DIR__ . "/../Model/HotelManagerDB.php"; 

session_start();
if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["logout"]))
{
    unset($_SESSION["hotelManagerLoggedIn"], $_SESSION["hotelManagerName"], $_SESSION["hotelManagerId"]);
    session_regenerate_id(true);
    header("Location: HotelManagerLogin.php");
    exit();
}
function validateUserName($UserName)
{
    if(!preg_match("/^[A-Za-z][A-Za-z0-9_]{3,14}$/", $UserName))
    {
        return "Enter a valid username";
    }
    return "";
}

function validatePassword($Password)
{
    if($Password == "")
    {
        return "Password Is Required";
    }
    return "";
}

$UserName = "";
$Password = "";
$UserNameError = "";
$PasswordError = "";


$Message = "";
$Remember = false;

//check that rememeber selected or not
if(isset($_COOKIE["hotel_remember_user"]))
{
    $UserName = $_COOKIE["hotel_remember_user"];
    $Remember = true;
   
}


if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        
        $UserName = is_string($_POST["UserName"] ?? null) ? trim($_POST["UserName"]) : "";
        $Password = is_string($_POST["Password"] ?? null) ? $_POST["Password"] : "";
        $Remember = isset($_POST["remember"]);
        $UserNameError = validateUserName($UserName);
        $PasswordError = validatePassword($Password);

        if($UserNameError == "" && $PasswordError == "")
            {
                $db = new HotelManagerDatabase();
                $User = $db->loginUser($UserName, $Password);
            
                if($User)
                {
                //header("Location: Dashboard.php");
                //exit();

                session_regenerate_id(true);
                $_SESSION["hotelManagerLoggedIn"] = true;
                $_SESSION["hotelManagerName"] = $User["name"];
                $_SESSION["hotelManagerId"] = $User["id"];
                $Message = "Loged In Succcess";

                if($Remember)
                    {
                        setcookie("hotel_remember_user", $UserName, time() + 86400, "/");
                    }
                else{
                    setcookie("hotel_remember_user", "", time() - 86400, "/");
                }
                header("Location: HotelManagerDashboard.php");
                exit();
                }
                else
                {
                    $Message = "Invalid Username or Password";
                }

            }
    }
?>