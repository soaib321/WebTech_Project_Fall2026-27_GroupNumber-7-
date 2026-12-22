<?php

require_once __DIR__ . '/../Model/db.php';

session_start();
header('Cache-Control: no-store');
if (!empty($_SESSION['wandervista_admin']['id'])) {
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
        try {
            $db = new AdminDatabase();
            $User = $db->loginUser($UserName, $Password);
            if ($User && $User['role'] !== 'Super Admin') {
                $LoginError = 'This is still under development.';
                return;
            }
            if ($User) {
                session_regenerate_id(true);
                $_SESSION['wandervista_admin'] = [
                    'id' => $User['id'],
                    'username' => $User['username'],
                    'role' => $User['role']
                ];
                setcookie('wandervista_admin_remember_user', $Remember ? $UserName : '', [
                    'expires' => time() + ($Remember ? 86400 : -86400),
                    'path' => '/',
                    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
                    'httponly' => true,
                    'samesite' => 'Lax'
                ]);
                $_SESSION['wandervista_admin_login_success'] = 'Login successful.';
                header('Location: AdminDashboard.php', true, 303);
                exit;
            }
            $LoginError = 'Incorrect username or password.';
        } catch (Throwable $exception) {
            $LoginError = 'Login is unavailable. Please try again.';
        }
    }
}
