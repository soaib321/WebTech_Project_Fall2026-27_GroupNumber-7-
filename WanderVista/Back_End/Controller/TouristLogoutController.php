<?php
session_start();

unset($_SESSION["tourist_logged_in"]);
unset($_SESSION["tourist_username"]);

header("Location: ../View/Pages/TouristLogin.php");
exit();
?>
