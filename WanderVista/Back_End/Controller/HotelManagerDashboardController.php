<?php
require_once __DIR__ . "/../Model/HotelManagerDB.php";
require_once __DIR__ . "/HotelManagerSession.php";

$ManagerName = $_SESSION["hotelManagerName"] ?? "Hotel Manager";
$HotelName = "";
$RoomLimit = 0;
// Placeholders for older dashboard templates that still display statistics.
$RoomCount = $BookingCount = "N/A";
$DashboardError = "";

try
{
    $db = new HotelManagerDatabase();
    $Manager = $db->getManager($ManagerId);
    if(!$Manager)
    {
        unset($_SESSION["hotelManagerId"], $_SESSION["hotelManagerLoggedIn"], $_SESSION["hotelManagerName"]);
        header("Location: HotelManagerLogin.php");
        exit();
    }
    $ManagerName = $Manager["name"];
    $HotelName = $Manager["hotel_name"];
    $RoomLimit = (int)$Manager["rooms"];
}
catch(mysqli_sql_exception $Exception)
{
    $DashboardError = "Unable to load the hotel profile. Check the hotel_managers table and database connection."; 
}
