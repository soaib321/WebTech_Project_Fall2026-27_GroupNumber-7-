<?php

session_start();

// Check the browser's form address before changing data.
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SERVER['HTTP_ORIGIN'])) {
    $site = 'http://' . $_SERVER['HTTP_HOST'];
    if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 'on') {
        $site = 'https://' . $_SERVER['HTTP_HOST'];
    }
    if ($_SERVER['HTTP_ORIGIN'] != $site) {
        exit('Please submit this form from WanderVista.');
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['admin_logout'])) {
    http_response_code(405);
    exit;
}
unset($_SESSION['wandervista_admin_id'], $_SESSION['wandervista_admin_name'], $_SESSION['created'],
      $_SESSION['managed'], $_SESSION['profile_saved'], $_SESSION['wandervista_admin_login_success']);
session_regenerate_id(true);
header('Location: ../View/Pages/AdminLogin.php', true, 303);
exit;
