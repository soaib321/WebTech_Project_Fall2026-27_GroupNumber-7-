<?php

require_once __DIR__ . "/../Model/db.php";

session_start();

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
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/",$Password))
        {
            return "Password must contain an uppercase letter, a lowercase letter, a number and a special character";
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
        $UserName = trim($_POST["username"] ?? "");
        $Password = $_POST["password"] ?? "";
        $Remember = isset($_POST["remember"]);
        $UserNameError = validateUserName($UserName);
        $PasswordError = validatePassword($Password);

        if($UserNameError == "" && $PasswordError == "")
            {
                $db = new Database();
                $User = $db->loginUser($UserName, $Password);

                if($User)
                {
                    session_regenerate_id(true);
                    $_SESSION["tourist_logged_in"] = true;
                    $_SESSION["tourist_username"] = $UserName;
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
                    $Message = "Invalid Username or Password";
                }
            }
    }

?>
