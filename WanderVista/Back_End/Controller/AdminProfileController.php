<?php
require_once __DIR__ . '/AdminAccess.php';
[$db,$tabs,$type,$adminId] = adminAccess();
$token = accountToken('profile','admins',$adminId);
$notice = $_SESSION['profile_saved'] ?? '';
unset($_SESSION['profile_saved']);
$errors = [];
try {
    $admin = $db->account('admins',$adminId);
    if (!$admin) throw new RuntimeException();
} catch (Throwable $e) {
    http_response_code(503);
    exit('Profile unavailable.');
}
$fields = ['name'=>'Full name','email'=>'Email address','phone'=>'Phone number'];
if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
if (!is_string($_POST['token'] ?? null) || !hash_equals($token,$_POST['token'])) {
    $errors['form'] = 'Your form expired. Please try again.';
    return;
}
if (isset($_POST['checkEmail'])) {
    require_once __DIR__ . '/AdminUsername.php';
    checkAdminField('admins', $db, $admin);
}
foreach ($fields as $key=>$label) {
    $admin[$key] = is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
}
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
try {
    $verified = $db->loginUser($admin['username'],$current);
    if (!$verified || (int)$verified['id'] !== $adminId) {
        $errors['current'] = 'Incorrect current password.';
        return;
    }
    if ($db->emailExists('admins', $admin['email'], $adminId)) {
        $errors['email'] = 'Email address already exists.';
        return;
    }
    $db->saveProfile($adminId,$admin['name'],$admin['email'],$admin['phone'],$password);
    if ($password !== '') {
        session_regenerate_id(true);
        unset($_SESSION['account_key']);
    }
    $_SESSION['profile_saved'] = 'Your account was updated.';
    header('Location: AdminProfile.php',true,303);
    exit;
} catch (Throwable $e) {
    $errors['form'] = $e->getCode() === 1062 ? 'That email is already registered.' : 'Could not save your changes.';
}
