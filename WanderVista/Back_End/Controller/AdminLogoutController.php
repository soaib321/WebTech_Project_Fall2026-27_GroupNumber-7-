<?php
require_once __DIR__ . '/AdminAccess.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['admin_logout'])) {
    http_response_code(405);
    exit;
}
$logout = $_POST['admin_logout'];
if (!is_string($logout) || !hash_equals(accountToken('logout','admins',0),$logout)) {
    http_response_code(403);
    exit('Invalid logout request.');
}
unset($_SESSION['wandervista_admin'], $_SESSION['account_key'], $_SESSION['created'],
      $_SESSION['managed'], $_SESSION['profile_saved'], $_SESSION['wandervista_admin_login_success']);
session_regenerate_id(true);
header('Location: ../View/Pages/AdminLogin.php', true, 303);
exit;
