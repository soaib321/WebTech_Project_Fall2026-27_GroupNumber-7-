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

function validateAdminName($Name)
{
    if ($Name === '' || strlen($Name) > 150) {
        return 'Enter your full name (up to 150 bytes).';
    }
    return '';
}

function validateAdminID($AdminID)
{
    if (!preg_match('/\AADM-[0-9]{4}\z/', $AdminID)) {
        return 'Use the format ADM-1234.';
    }
    return '';
}

function validateAdminEmail($Email)
{
    if (strlen($Email) > 254 || !filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        return 'Enter a valid email address.';
    }
    return '';
}

function validateAdminPhone($Phone)
{
    if (!preg_match('/\A[0-9]{11}\z/', $Phone)) {
        return 'Enter an 11-digit phone number.';
    }
    return '';
}

function validateAdminUsername($username)
{
    if (!preg_match('/\A[A-Za-z0-9_]{4,15}\z/', $username)) {
        return 'Use 4-15 letters, numbers or underscores.';
    }
    return '';
}

// AJAX runs while typing. Each check sends one message and stops here.

if (isset($_POST['checkUser']))
{
    $username = $_POST['username'] ?? '';
    if (!is_string($username)) exit('Invalid value.');
    $username = trim($username);
    $error = validateAdminUsername($username);
    if ($error !== '') exit($error);
    $db = new AdminDatabase();
    if ($db->usernameExists('admins', $username)) {
        echo 'Username already exists.';
    } else {
        echo "<span class='success'>Username available.</span>";
    }
    exit;
}

if (isset($_POST['checkEmail']))
{
    $email = $_POST['email'] ?? '';
    if (!is_string($email)) exit('Invalid value.');
    $email = trim($email);
    $error = validateAdminEmail($email);
    if ($error !== '') exit($error);
    $db = new AdminDatabase();
    if ($db->emailExists('admins', $email)) {
        echo 'Email address already exists.';
    } else {
        echo "<span class='success'>Email address available.</span>";
    }
    exit;
}

if (isset($_POST['checkAdminID']))
{
    $admin_code = $_POST['admin_code'] ?? '';
    if (!is_string($admin_code)) exit('Invalid value.');
    $admin_code = trim($admin_code);
    $error = validateAdminID($admin_code);
    if ($error !== '') exit($error);
    $db = new AdminDatabase();
    if ($db->adminIDExists($admin_code)) {
        echo 'Admin ID already exists.';
    } else {
        echo "<span class='success'>Admin ID available.</span>";
    }
    exit;
}

function validateAdminPassword($Password)
{
    if (strlen($Password) < 8 || strlen($Password) > 72 || strpos($Password, "\0") !== false ||
        !preg_match('/[A-Z]/', $Password) || !preg_match('/[a-z]/', $Password) ||
        !preg_match('/[0-9]/', $Password)) {
        return 'Use at least 8 characters with uppercase, lowercase and a number, up to 72 bytes.';
    }
    return '';
}

$Name = $AdminID = $Email = $Phone = $Role = $UserName = '';
$NameError = $AdminIDError = $EmailError = $PhoneError = $RoleError = '';
$UserNameError = $PasswordError = $ConfirmError = $ResultError = '';

$roles = ['Super Admin', 'Tour Operations Admin', 'Hotel & Booking Admin'];

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $Name = $_POST['AdminName'] ?? '';
    $Name = is_string($Name) ? trim($Name) : '';
    $AdminID = $_POST['AdminID'] ?? '';
    $AdminID = is_string($AdminID) ? trim($AdminID) : '';
    $Email = $_POST['AdminEmail'] ?? '';
    $Email = is_string($Email) ? trim($Email) : '';
    $Phone = $_POST['AdminPhone'] ?? '';
    $Phone = is_string($Phone) ? trim($Phone) : '';
    $Role = $_POST['AdminRole'] ?? '';
    $Role = is_string($Role) ? trim($Role) : '';
    $UserName = $_POST['UserName'] ?? '';
    $UserName = is_string($UserName) ? trim($UserName) : '';
    $Password = $_POST['Password'] ?? '';
    $Password = is_string($Password) ? $Password : '';
    $ConfirmPassword = $_POST['ConfirmPassword'] ?? '';
    $ConfirmPassword = is_string($ConfirmPassword) ? $ConfirmPassword : '';

    $NameError = validateAdminName($Name);
    $AdminIDError = validateAdminID($AdminID);
    $EmailError = validateAdminEmail($Email);
    $PhoneError = validateAdminPhone($Phone);
    $UserNameError = validateAdminUsername($UserName);
    $PasswordError = validateAdminPassword($Password);

    if (!in_array($Role,$roles,true)) {
        $RoleError = 'Select an admin role.';
    }
    if ($Password === '' || $Password !== $ConfirmPassword) {
        $ConfirmError = 'Passwords do not match.';
    }

    if ($NameError === '' && $AdminIDError === '' && $EmailError === '' &&
        $PhoneError === '' && $RoleError === '' && $UserNameError === '' &&
        $PasswordError === '' && $ConfirmError === '') {
        $db = new AdminDatabase();
        if ($db->userExist($AdminID, $Email, $UserName)) {
            $ResultError = 'That admin ID, email address or username is already registered.';
        } else {
            if (!$db->createUser($AdminID, $Name, $Email, $Phone, $Role, $UserName, $Password)) {
                $ResultError = 'Registration failed. Please try again.';
                return;
            }
            $_SESSION['wandervista_admin_registered_username'] = $UserName;
            header('Location: AdminLogin.php', true, 303);
            exit;
        }
    } else {
        $ResultError = 'Please correct the highlighted fields.';
    }
}
