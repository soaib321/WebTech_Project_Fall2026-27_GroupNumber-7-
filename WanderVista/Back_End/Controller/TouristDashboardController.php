<?php
require_once __DIR__ . "/../Model/TouristDB.php";

session_start();
header("Cache-Control: no-store");

if(!isset($_SESSION["tourist_logged_in"]) || $_SESSION["tourist_logged_in"] != true)
    {
        header("Location: TouristLogin.php");
        exit();
    }

$UserId = $_SESSION["tourist_id"] ?? 0;

$db = new TouristDatabase();

$User = $db->getTouristProfile($UserId);

if(!$User)
    {
        unset($_SESSION["tourist_logged_in"]);
        unset($_SESSION["tourist_username"]);
        unset($_SESSION["tourist_id"]);

        header("Location: TouristLogin.php");
        exit();
    }

$UserName = $User["username"];
$_SESSION["tourist_username"] = $UserName;
$Name = $User["name"];
$Email = $User["email"];
$Phone = $User["phone"];
$Age = $User["age"];
$Gender = $User["gender"];
$Nationality = $User["nationality"];
$Destination = $User["destination"];
?>