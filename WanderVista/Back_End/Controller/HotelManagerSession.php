<?php
session_start();
$ManagerId = (int)($_SESSION["hotelManagerId"] ?? 0);
if(empty($_SESSION["hotelManagerLoggedIn"]) || $ManagerId < 1)
{
    header("Location: HotelManagerLogin.php");
    exit();
}

