<?php
require_once __DIR__ . "/../Model/TouristDB.php";

session_start();
header("Cache-Control: no-store");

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
    return "";
}

$UserName = "";
$Password = "";
$UserNameError = "";
$PasswordError = "";
$Message = "";
$Remember = false;

if(isset($_COOKIE["tourist_remember_user"]))
{
    $UserName = $_COOKIE["tourist_remember_user"];
    $Remember = true;
}

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $UserName = is_string($_POST["username"] ?? null) ? trim($_POST["username"]) : "";
        $Password = is_string($_POST["password"] ?? null) ? $_POST["password"] : "";
        $Remember = isset($_POST["remember"]);
        $UserNameError = validateUserName($UserName);
        $PasswordError = validatePassword($Password);

        if($UserNameError == "" && $PasswordError == "")
            {
                $db = new TouristDatabase();
                $User = $db->loginUser($UserName, $Password);

                if($User)
                {
                    session_regenerate_id(true);
                    $_SESSION["tourist_logged_in"] = true;
                    $_SESSION["tourist_username"] = $User["username"];
                    $_SESSION["tourist_id"] = $User["id"];
                    $Message = "Logged In Successfully";

                    if($Remember)
                        {
                            setcookie("tourist_remember_user", $UserName, time() + 86400, "/");
                        }
                    else{
                        setcookie("tourist_remember_user", "", time() - 86400, "/");
                    }

                    header("Location: TouristDashboard.php");
                    exit();
                }
                else
                {
                    $Message = "Invalid Username or Password, or Account Not Active";
                }
            }
    }

?>