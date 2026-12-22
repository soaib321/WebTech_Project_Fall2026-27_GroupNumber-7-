<?php

require_once __DIR__ . '/../Model/db.php';

session_start();
header('Cache-Control: no-store');
if (!empty($_SESSION['wandervista_admin']['id'])) {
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

require_once __DIR__ . '/AdminUsername.php';
// AJAX checks finish here. A normal Submit continues below.
if (isset($_POST['checkUser']) || isset($_POST['checkEmail']) ||
    isset($_POST['checkAdminID']) || isset($_POST['checkManagerID'])) {
    checkAdminField('admins');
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
        try {
            $db = new AdminDatabase();
            if ($db->userExist($AdminID, $Email, $UserName)) {
                $ResultError = 'That admin ID, email address or username is already registered.';
            } else {
                $db->createUser($AdminID, $Name, $Email, $Phone, $Role, $UserName, $Password);
                $_SESSION['wandervista_admin_registered_username'] = $UserName;
                header('Location: AdminLogin.php', true, 303);
                exit;
            }
        } catch (mysqli_sql_exception $exception) {
            $ResultError = $exception->getCode() === 1062
                ? 'That admin ID, email address or username is already registered.'
                : 'Registration is unavailable. Please try again.';
        } catch (Throwable $exception) {
            $ResultError = 'Registration is unavailable. Please try again.';
        }
    } else {
        $ResultError = 'Please correct the highlighted fields.';
    }
}
