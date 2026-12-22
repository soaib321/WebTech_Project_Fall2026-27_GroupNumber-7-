<?php
require_once __DIR__ . "/../Model/TourManagerDB.php";

session_start();
header("Cache-Control: no-store");

// Log out only the Tour Manager, not Admin, Tourist or Hotel Manager.
if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["logout"]))
{
    unset($_SESSION["wandervista_tour_manager"]);
    session_regenerate_id(true);
    header("Location: ../View/Pages/TourManagerLogin.php");
    exit();
}

function validateTourManagerLoginUsername($Username)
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

function validateTourManagerLoginPassword($Password)
{
    if($Password == "")
    {
        return "Password is required";
    }
    if(strlen($Password) < 8)
    {
        return "Password must have at least 8 characters";
    }
    return "";
}

$LoginUsername = "";
$LoginUsernameError = "";
$LoginPasswordError = "";
$LoginMessage = "";
$LoginSuccess = false;
$Remember = false;

$RememberedUsername = $_COOKIE["wandervista_tour_manager_remember_user"] ?? "";
if(is_string($RememberedUsername) && validateTourManagerLoginUsername($RememberedUsername) == "")
{
    $LoginUsername = $RememberedUsername;
    $Remember = true;
}

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $LoginUsername = is_string($_POST["LoginUsername"] ?? null) ? trim($_POST["LoginUsername"]) : "";
    $LoginPassword = is_string($_POST["LoginPassword"] ?? null) ? $_POST["LoginPassword"] : "";
    $Remember = isset($_POST["remember"]);
    $LoginUsernameError = validateTourManagerLoginUsername($LoginUsername);
    $LoginPasswordError = validateTourManagerLoginPassword($LoginPassword);

    if($LoginUsernameError == "" && $LoginPasswordError == "")
    {
        try
        {
            $db = new TourManagerDatabase();
            $User = $db->loginUser($LoginUsername, $LoginPassword);
            if($User)
            {
                session_regenerate_id(true);
                $_SESSION["wandervista_tour_manager"] = array(
                    "id" => (int)$User["id"],
                    "username" => $User["username"],
                    "full_name" => $User["full_name"],
                    "role" => "tour_manager"
                );
                setcookie("wandervista_tour_manager_remember_user", $Remember ? $LoginUsername : "", array(
                    "expires" => time() + ($Remember ? 86400 : -86400),
                    "path" => "/",
                    "httponly" => true,
                    "secure" => !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] != "off",
                    "samesite" => "Lax"
                ));
                $LoginMessage = "Login Successful!";
                $LoginSuccess = true;
            }
            else
            {
                $LoginMessage = "Invalid Username or Password";
            }
        }
        catch(Throwable $e)
        {
            $LoginMessage = "Login is unavailable. Please try again.";
        }
    }
}
