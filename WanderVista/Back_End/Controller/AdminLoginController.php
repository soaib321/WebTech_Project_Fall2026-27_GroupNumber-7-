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
if (!empty($_SESSION['wandervista_admin_id'])) {
    header('Location: AdminDashboard.php', true, 303);
    exit;
}

function validateLoginUsername($UserName)
{
    if ($UserName === '') {
        return 'Enter your username.';
    }
    if (!preg_match('/\A[A-Za-z0-9_]{4,15}\z/', $UserName)) {
        return 'Use 4-15 letters, numbers or underscores.';
    }
    return '';
}

function validateLoginPassword($Password)
{
    if ($Password === '') {
        return 'Enter your password.';
    }
    if (strlen($Password) > 72 || strpos($Password, "\0") !== false) {
        return 'Enter a valid password.';
    }
    return '';
}

$RememberedUser = $_COOKIE['wandervista_admin_remember_user'] ?? '';
$Remember = is_string($RememberedUser) && validateLoginUsername($RememberedUser) === '';
$RegisteredUser = $_SESSION['wandervista_admin_registered_username'] ?? '';
unset($_SESSION['wandervista_admin_registered_username']);

$RegistrationMessage = '';
$UserName = '';
if ($Remember) {
    $UserName = $RememberedUser;
}
if ($RegisteredUser !== '') {
    $RegistrationMessage = 'Registration successful. You can now log in.';
    $UserName = $RegisteredUser;
    if ($RegisteredUser !== $RememberedUser) {
        $Remember = false;
    }
}
$UsernameError = $PasswordError = $LoginError = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $UserName = $_POST['LoginUsername'] ?? '';
    $UserName = is_string($UserName) ? trim($UserName) : '';
    $Password = $_POST['LoginPassword'] ?? '';
    $Password = is_string($Password) ? $Password : '';
    $Remember = isset($_POST['remember']);
    $UsernameError = validateLoginUsername($UserName);
    $PasswordError = validateLoginPassword($Password);

    if ($UsernameError === '' && $PasswordError === '') {
        $db = new AdminDatabase();
        $User = $db->loginUser($UserName, $Password);
        if ($User && $User['role'] !== 'Super Admin') {
            $LoginError = 'This is still under development.';
            return;
        }
        if ($User) {
            session_regenerate_id(true);
            $_SESSION['wandervista_admin_id'] = $User['id'];
            $_SESSION['wandervista_admin_name'] = $UserName;
            if ($Remember) {
                setcookie('wandervista_admin_remember_user', $UserName, time() + 86400, '/');
            } else {
                setcookie('wandervista_admin_remember_user', '', time() - 86400, '/');
            }
            $_SESSION['wandervista_admin_login_success'] = 'Login successful.';
            header('Location: AdminDashboard.php', true, 303);
            exit;
        }
        $LoginError = 'Incorrect username or password.';
    }
}
