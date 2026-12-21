<?php

require_once __DIR__ . "/../Model/db.php";

session_start();

if(!isset($_SESSION["tourist_logged_in"]) || $_SESSION["tourist_logged_in"] != true)
    {
        header("Location: TouristLogin.php");
        exit();
    }

$UserName = $_SESSION["tourist_username"] ?? "";

$db = new Database();

$User = $db->getTouristProfile($UserName);

if(!$User)
    {
        unset($_SESSION["tourist_logged_in"]);
        unset($_SESSION["tourist_username"]);

        header("Location: TouristLogin.php");
        exit();
    }

$Name = $User["name"];
$Email = $User["email"];
$Phone = $User["phone"];
$Age = $User["age"];
$Gender = $User["gender"];
$Nationality = $User["nationality"];
$Destination = $User["destination"];

?>
