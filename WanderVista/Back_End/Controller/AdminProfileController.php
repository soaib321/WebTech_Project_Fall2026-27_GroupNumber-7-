<?php
require_once __DIR__ . '/../Model/db.php';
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

header('Cache-Control: no-store');

// Only a logged-in Super Admin can open this page.
$adminId = (int)($_SESSION['wandervista_admin_id'] ?? 0);
if (!$adminId) {
    if (isset($_POST['checkEmail']) || isset($_POST['checkUser']) || isset($_POST['checkAdminID']) || isset($_POST['checkManagerID'])) {
        exit('Please log in again.');
    }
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

$notice = $_SESSION['profile_saved'] ?? '';
unset($_SESSION['profile_saved']);
$errors = [];
$admin = $db->account('admins',$adminId);
if (!$admin) exit('Profile unavailable.');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

// AJAX runs while typing. Each check sends one message and stops here.

if (isset($_POST['checkEmail']))
{
    $email = $_POST['email'] ?? '';
    if (!is_string($email)) exit('Invalid value.');
    $email = trim($email);
    if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        exit('Enter a valid email address.');
    }
    if ($db->emailExists('admins', $email, $adminId)) {
        echo 'Email address already exists.';
    } elseif ($email === $admin['email']) {
        echo "<span class='success'>Email address unchanged.</span>";
    } else {
        echo "<span class='success'>Email address available.</span>";
    }
    exit;
}
$admin['name'] = trim($_POST['name'] ?? '');
$admin['email'] = trim($_POST['email'] ?? '');
$admin['phone'] = trim($_POST['phone'] ?? '');
if (!$admin['name'] || strlen($admin['name']) > 150) $errors['name'] = 'Enter your name (up to 150 bytes).';
if (!filter_var($admin['email'],FILTER_VALIDATE_EMAIL) || strlen($admin['email']) > 254) $errors['email'] = 'Enter a valid email address.';
if (!preg_match('/^[0-9]{11}$/D',$admin['phone'])) $errors['phone'] = 'Enter 11 digits.';
$current = $_POST['current'] ?? '';
$password = $_POST['password'] ?? '';
if (!is_string($current) || $current === '' || strlen($current)>72 || strpos($current,chr(0))!==false)
    $errors['current'] = 'Enter your current password.';
if (!is_string($password) || ($password !== '' && (!preg_match('/^(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9]).{8,72}$/D',$password) || strpos($password,chr(0))!==false)))
    $errors['password'] = 'Use 8–72 bytes with uppercase, lowercase and a number.';
if ($password !== ($_POST['confirm'] ?? '')) $errors['confirm'] = 'The new passwords must match.';
if ($errors) return;
$verified = $db->loginUser($admin['username'],$current);
if (!$verified || (int)$verified['id'] !== $adminId) {
    $errors['current'] = 'Incorrect current password.';
    return;
}
if ($db->emailExists('admins', $admin['email'], $adminId)) {
    $errors['email'] = 'Email address already exists.';
    return;
}
if (!$db->saveProfile($adminId,$admin['name'],$admin['email'],$admin['phone'],$password)) {
    $errors['form'] = 'Could not save your changes.';
    return;
}
if ($password !== '') {
    session_regenerate_id(true);
}
$_SESSION['profile_saved'] = 'Your account was updated.';
header('Location: AdminProfile.php',true,303);
exit;
