<?php
session_start();

unset($_SESSION["tourist_logged_in"]);
unset($_SESSION["tourist_username"]);
unset($_SESSION["tourist_id"]);
session_regenerate_id(true);

header("Location: ../View/Pages/TouristLogin.php");
exit();
?>