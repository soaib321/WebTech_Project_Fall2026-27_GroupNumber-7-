<?php
require_once __DIR__ . '/../Model/db.php';
session_start();

header('Cache-Control: no-store');

// Only a logged-in Super Admin can open this page.
$adminId = (int)($_SESSION['wandervista_admin_id'] ?? 0);
if (!$adminId) {
    header('Location: AdminLogin.php');
    exit;
}
$db = new AdminDatabase();
$authorized = $db->isSuperAdmin($adminId);
if (!$authorized) {
    unset($_SESSION['wandervista_admin_id'], $_SESSION['wandervista_admin_name'], $_SESSION['wandervista_admin_login_success']);
    session_regenerate_id(true);
    if ($_SERVER['REQUEST_METHOD'] == 'POST') exit('Please log in again.');
    header('Location: AdminLogin.php', true, 303);
    exit;
}
$tabs = ['tourists'=>'Tourist','tour_managers'=>'Tour Manager',
    'hotel_managers'=>'Hotel Manager','admins'=>'Admin'];
$type = $_GET['type'] ?? 'tourists';
if (!is_string($type) || !isset($tabs[$type])) {
    http_response_code(403);
    exit('This account type is unavailable for your role.');
}

$loginMessage = $_SESSION['wandervista_admin_login_success'] ?? '';
unset($_SESSION['wandervista_admin_login_success']);
$admin = $db->account('admins',$adminId);
$counts = [];
foreach ($tabs as $key=>$label) {
    $counts[$key] = $db->summary($key);
}
