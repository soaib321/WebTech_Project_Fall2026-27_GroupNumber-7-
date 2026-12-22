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

function accountTarget($db, $type, $rawId, $adminId)
{
    $id = is_string($rawId) ? filter_var($rawId, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) : false;
    if (!$id || ($type === 'admins' && $id === $adminId)) {
        http_response_code(403);
        exit('You cannot manage this account.');
    }
    $account = $db->account($type, $id);
    if (!$account) {
        http_response_code(404);
        exit('Account no longer exists.');
    }
    return $account;
}

$original = accountTarget($db, $type, $_GET['edit'] ?? null, $adminId);
$search = $_GET['q'] ?? '';
$filter = $_GET['filter'] ?? '';
if (!is_string($search)) $search = '';
if (!is_string($filter)) $filter = '';
$page = (int)($_GET['page'] ?? 1);
$listUrl = 'AdminManageUser.php?type=' . $type . '&q=' . urlencode($search);
$listUrl .= '&filter=' . urlencode($filter) . '&page=' . $page;
$notice = '';

// Read one text input. Passwords are kept exactly as entered.
function readInput($name)
{
    $value = $_POST[$name] ?? '';
    if (!is_string($value)) return '';
    return trim($value);
}

function validateAdminUsername($username, $type = 'admins')
{
    if ($type === 'hotel_managers' && !preg_match('/\A[A-Za-z][A-Za-z0-9_]{3,14}\z/', $username)) {
        return 'Use 4–15 characters starting with a letter. Only letters, digits and underscores are allowed.';
    }
    if (!preg_match('/\A[A-Za-z0-9_]{4,15}\z/', $username)) {
        return 'Use 4-15 letters, numbers or underscores.';
    }
    return '';
}

function validateName($value)
{
    if ($value === '') return 'This field is required.';
    if (strlen($value) > 150 || strpos($value, chr(0)) !== false) return 'Use up to 150 bytes of valid text.';
    return '';
}

function validateEmail($value)
{
    if ($value === '') return 'This field is required.';
    if (strlen($value) > 254 || strpos($value, chr(0)) !== false) return 'Use up to 254 bytes of valid text.';
    if (!filter_var($value, FILTER_VALIDATE_EMAIL)) return 'Enter a valid email address.';
    return '';
}

function validatePhone($value, $type)
{
    if ($value === '') return 'This field is required.';
    if (strlen($value) > 32 || strpos($value, chr(0)) !== false) return 'Use up to 32 bytes of valid text.';
    if ($type === 'admins') {
        if (!preg_match('/^[0-9]{11}$/D', $value)) return 'Enter 11 digits.';
    } elseif ($type === 'hotel_managers') {
        if (!preg_match('/^01[3-9][0-9]{8}$/D', $value)) return 'Enter an 11-digit Bangladeshi mobile number.';
    } else {
        if (!preg_match('/^\+?[0-9]{7,15}$/D', $value)) return 'Use 7 to 15 digits with an optional +.';
    }
    return '';
}

function validateGender($value)
{
    if ($value === '') return 'This field is required.';
    if (!in_array($value, ['Male','Female','Other'], true)) return 'Choose a listed option.';
    return '';
}

function validateStatus($value)
{
    if ($value === '') return 'This field is required.';
    if (!in_array($value, ['Active','Pending','Suspended'], true)) return 'Choose a listed option.';
    return '';
}

function validateAge($value, $type)
{
    if ($value === '') return 'This field is required.';
    $minimum = 18;
    if ($type == 'tourists') $minimum = 0;
    $maximum = 120;
    if (!ctype_digit($value) || $value < $minimum || $value > $maximum) {
        return "Enter a whole number from $minimum to $maximum.";
    }
    return '';
}

function validateNationality($value)
{
    if ($value === '') return 'This field is required.';
    if (strlen($value) > 50 || strpos($value, chr(0)) !== false) return 'Use up to 50 bytes of valid text.';
    return '';
}

function validateDestination($value)
{
    if ($value === '') return 'This field is required.';
    if (strlen($value) > 60 || strpos($value, chr(0)) !== false) return 'Use up to 60 bytes of valid text.';
    return '';
}

function validateAddress($value)
{
    if ($value === '') return 'This field is required.';
    if (strlen($value) > 65535 || strpos($value, chr(0)) !== false) return 'Use up to 65535 bytes of valid text.';
    return '';
}

function validateEmergencyPhone($value)
{
    if ($value === '') return 'This field is required.';
    if (strlen($value) > 32 || strpos($value, chr(0)) !== false) return 'Use up to 32 bytes of valid text.';
    return '';
}

function validateInterests($value)
{
    $options = ['Adventure','Beach','Mountains','Nature'];
    if (!is_array($value) || empty($value)) return 'Select at least one option.';
    foreach ($value as $item) {
        if (!in_array($item, $options, true)) return 'Invalid selection.';
    }
    if (count(array_unique($value)) != count($value)) return 'Duplicate selection.';
    return '';
}

function validateManagerId($value)
{
    if ($value === '') return 'This field is required.';
    if (strlen($value) > 64 || strpos($value, chr(0)) !== false) return 'Use up to 64 bytes of valid text.';
    return '';
}

function validateExperience($value, $type)
{
    if ($value === '') return 'This field is required.';
    $minimum = 0;
    $maximum = 120;
    if ($type == 'hotel_managers') $maximum = 40;
    if (!ctype_digit($value) || $value < $minimum || $value > $maximum) {
        return "Enter a whole number from $minimum to $maximum.";
    }
    return '';
}

function validateSpecialty($value)
{
    if ($value === '') return 'This field is required.';
    if (strlen($value) > 50 || strpos($value, chr(0)) !== false) return 'Use up to 50 bytes of valid text.';
    return '';
}

function validateLocation($value)
{
    if ($value === '') return 'This field is required.';
    if (strlen($value) > 150 || strpos($value, chr(0)) !== false) return 'Use up to 150 bytes of valid text.';
    return '';
}

function validateAvailableDays($value)
{
    $options = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
    if (!is_array($value) || empty($value)) return 'Select at least one option.';
    foreach ($value as $item) {
        if (!in_array($item, $options, true)) return 'Invalid selection.';
    }
    if (count(array_unique($value)) != count($value)) return 'Duplicate selection.';
    return '';
}

function validateDob($value)
{
    if ($value === '') return 'This field is required.';
    if (strlen($value) > 10 || strpos($value, chr(0)) !== false) return 'Use up to 10 bytes of valid text.';
    return '';
}

function validateHotelName($value)
{
    if ($value === '') return 'This field is required.';
    if (strlen($value) > 150 || strpos($value, chr(0)) !== false) return 'Use up to 150 bytes of valid text.';
    return '';
}

function validateHotelType($value)
{
    if ($value === '') return 'This field is required.';
    if (!in_array($value, ['Hotel','Resort','Guest House','Boutique Hotel'], true)) return 'Choose a listed option.';
    return '';
}

function validateCity($value)
{
    if ($value === '') return 'This field is required.';
    if (strlen($value) > 100 || strpos($value, chr(0)) !== false) return 'Use up to 100 bytes of valid text.';
    return '';
}

function validateRooms($value)
{
    if ($value === '') return 'This field is required.';
    $minimum = 1;
    $maximum = 10000;
    if (!ctype_digit($value) || $value < $minimum || $value > $maximum) {
        return "Enter a whole number from $minimum to $maximum.";
    }
    return '';
}

function validateWebsite($value)
{
    if (strlen($value) > 65535 || strpos($value, chr(0)) !== false) return 'Use up to 65535 bytes of valid text.';
    return '';
}

function validatePosition($value)
{
    if ($value === '') return 'This field is required.';
    if (!in_array($value, ['General Manager','Assistant Manager','Hotel Manager','Operations Manager'], true)) return 'Choose a listed option.';
    return '';
}

function validateLicense($value)
{
    if ($value === '') return 'This field is required.';
    if (strlen($value) > 30 || strpos($value, chr(0)) !== false) return 'Use up to 30 bytes of valid text.';
    if (!preg_match('/^HL[0-9]{6}$/D', $value)) return 'Use the format HL123456.';
    return '';
}

function validateBusinessReg($value)
{
    if ($value === '') return 'This field is required.';
    if (strlen($value) > 30 || strpos($value, chr(0)) !== false) return 'Use up to 30 bytes of valid text.';
    if (!preg_match('/^BR[0-9]{6}$/D', $value)) return 'Use the format BR123456.';
    return '';
}

function validateAdminCode($value)
{
    if ($value === '') return 'This field is required.';
    if (strlen($value) > 8 || strpos($value, chr(0)) !== false) return 'Use up to 8 bytes of valid text.';
    if (!preg_match('/^ADM-[0-9]{4}$/D', $value)) return 'Use the format ADM-1234.';
    return '';
}

function validateRole($value)
{
    if ($value === '') return 'This field is required.';
    if (!in_array($value, ['Super Admin','Tour Operations Admin','Hotel & Booking Admin'], true)) return 'Choose a listed option.';
    return '';
}

function validatePassword($value)
{
    if (strlen($value) > 72 || strpos($value, chr(0)) !== false) return 'Use up to 72 bytes of valid text.';
    if ($value === '') return '';
    if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9]).{8,72}$/D', $value)) return 'Use 8–72 bytes with uppercase, lowercase and a digit.';
    return '';
}

function validateConfirm($value)
{
    if (strlen($value) > 72 || strpos($value, chr(0)) !== false) return 'Use up to 72 bytes of valid text.';
    return '';
}

$errors = [];
$values = [];
$data = [];
$values = $original;
if (isset($values['interests'])) {
    $values['interests'] = [];
    foreach (explode(',', $original['interests']) as $item) {
        $values['interests'][] = trim($item);
    }
}
if (isset($values['available_days'])) {
    $values['available_days'] = [];
    foreach (explode(',', $original['available_days']) as $item) {
        $values['available_days'][] = trim($item);
    }
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

// AJAX runs while typing. Each check sends one message and stops here.

if (isset($_POST['checkUser']))
{
    $username = $_POST['username'] ?? '';
    if (!is_string($username)) exit('Invalid value.');
    $username = trim($username);
    $error = validateAdminUsername($username, $type);
    if ($error !== '') exit($error);
    if ($db->usernameExists($type, $username, $original['id'])) {
        echo 'Username already exists.';
    } elseif ($username === $original['username']) {
        echo "<span class='success'>Username unchanged.</span>";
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
    if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        exit('Enter a valid email address.');
    }
    if ($db->emailExists($type, $email, $original['id'])) {
        echo 'Email address already exists.';
    } elseif ($email === $original['email']) {
        echo "<span class='success'>Email address unchanged.</span>";
    } else {
        echo "<span class='success'>Email address available.</span>";
    }
    exit;
}

if (isset($_POST['checkAdminID']))
{
    if ($type !== 'admins') exit('Invalid account type.');
    $admin_code = $_POST['admin_code'] ?? '';
    if (!is_string($admin_code)) exit('Invalid value.');
    $admin_code = trim($admin_code);
    if (!preg_match('/^ADM-[0-9]{4}$/D', $admin_code)) {
        exit('Use the format ADM-1234.');
    }
    if ($db->adminIDExists($admin_code, $original['id'])) {
        echo 'Admin ID already exists.';
    } elseif ($admin_code === $original['admin_code']) {
        echo "<span class='success'>Admin ID unchanged.</span>";
    } else {
        echo "<span class='success'>Admin ID available.</span>";
    }
    exit;
}

if (isset($_POST['checkManagerID']))
{
    if ($type !== 'tour_managers') exit('Invalid account type.');
    $manager_id = $_POST['manager_id'] ?? '';
    if (!is_string($manager_id)) exit('Invalid value.');
    $manager_id = trim($manager_id);
    if ($manager_id === '' || strlen($manager_id) > 64 || strpos($manager_id, chr(0)) !== false) {
        exit('Enter a valid manager ID up to 64 bytes.');
    }
    if ($db->managerIDExists($manager_id, $original['id'])) {
        echo 'Tour Manager ID already exists.';
    } elseif ($manager_id === $original['manager_id']) {
        echo "<span class='success'>Tour Manager ID unchanged.</span>";
    } else {
        echo "<span class='success'>Tour Manager ID available.</span>";
    }
    exit;
}

// Submit button: read and validate the complete form.

$data['name'] = readInput('name');
$error = validateName($data['name']);
if ($error !== '') $errors['name'] = $error;

$data['email'] = readInput('email');
$error = validateEmail($data['email']);
if ($error !== '') $errors['email'] = $error;

$data['phone'] = readInput('phone');
$error = validatePhone($data['phone'], $type);
if ($error !== '') $errors['phone'] = $error;
if ($type !== 'admins') {

    $data['gender'] = readInput('gender');
    $error = validateGender($data['gender']);
    if ($error !== '') $errors['gender'] = $error;

    $data['status'] = readInput('status');
    $error = validateStatus($data['status']);
    if ($error !== '') $errors['status'] = $error;
}
if ($type === 'tourists' || $type === 'tour_managers') {

    $data['age'] = readInput('age');
    $error = validateAge($data['age'], $type);
    if ($error !== '') $errors['age'] = $error;
}
if ($type === 'tourists') {

    $data['nationality'] = readInput('nationality');
    $error = validateNationality($data['nationality']);
    if ($error !== '') $errors['nationality'] = $error;

    $data['destination'] = readInput('destination');
    $error = validateDestination($data['destination']);
    if ($error !== '') $errors['destination'] = $error;

    $data['address'] = readInput('address');
    $error = validateAddress($data['address']);
    if ($error !== '') $errors['address'] = $error;

    $data['emergency_phone'] = readInput('emergency_phone');
    $error = validateEmergencyPhone($data['emergency_phone']);
    if ($error !== '') $errors['emergency_phone'] = $error;

    $selected = $_POST['interests'] ?? [];
    $error = validateInterests($selected);
    if ($error !== '') {
        $errors['interests'] = $error;
        $selected = [];
    }
    $values['interests'] = $selected;
    $data['interests'] = implode(', ', $selected);
}
if ($type === 'tour_managers') {

    $data['manager_id'] = readInput('manager_id');
    $error = validateManagerId($data['manager_id']);
    if ($error !== '') $errors['manager_id'] = $error;

    $data['experience'] = readInput('experience');
    $error = validateExperience($data['experience'], $type);
    if ($error !== '') $errors['experience'] = $error;

    $data['specialty'] = readInput('specialty');
    $error = validateSpecialty($data['specialty']);
    if ($error !== '') $errors['specialty'] = $error;

    $data['location'] = readInput('location');
    $error = validateLocation($data['location']);
    if ($error !== '') $errors['location'] = $error;

    $selected = $_POST['available_days'] ?? [];
    $error = validateAvailableDays($selected);
    if ($error !== '') {
        $errors['available_days'] = $error;
        $selected = [];
    }
    $values['available_days'] = $selected;
    $data['available_days'] = implode(', ', $selected);
}
if ($type === 'hotel_managers') {

    $data['dob'] = readInput('dob');
    $error = validateDob($data['dob']);
    if ($error !== '') $errors['dob'] = $error;

    $data['hotel_name'] = readInput('hotel_name');
    $error = validateHotelName($data['hotel_name']);
    if ($error !== '') $errors['hotel_name'] = $error;

    $data['hotel_type'] = readInput('hotel_type');
    $error = validateHotelType($data['hotel_type']);
    if ($error !== '') $errors['hotel_type'] = $error;

    $data['address'] = readInput('address');
    $error = validateAddress($data['address']);
    if ($error !== '') $errors['address'] = $error;

    $data['city'] = readInput('city');
    $error = validateCity($data['city']);
    if ($error !== '') $errors['city'] = $error;

    $data['rooms'] = readInput('rooms');
    $error = validateRooms($data['rooms']);
    if ($error !== '') $errors['rooms'] = $error;

    $data['website'] = readInput('website');
    $error = validateWebsite($data['website']);
    if ($error !== '') $errors['website'] = $error;

    $data['position'] = readInput('position');
    $error = validatePosition($data['position']);
    if ($error !== '') $errors['position'] = $error;

    $data['experience'] = readInput('experience');
    $error = validateExperience($data['experience'], $type);
    if ($error !== '') $errors['experience'] = $error;

    $data['license'] = readInput('license');
    $error = validateLicense($data['license']);
    if ($error !== '') $errors['license'] = $error;

    $data['business_reg'] = readInput('business_reg');
    $error = validateBusinessReg($data['business_reg']);
    if ($error !== '') $errors['business_reg'] = $error;
}
if ($type === 'admins') {

    $data['admin_code'] = readInput('admin_code');
    $error = validateAdminCode($data['admin_code']);
    if ($error !== '') $errors['admin_code'] = $error;

    $data['role'] = readInput('role');
    $error = validateRole($data['role']);
    if ($error !== '') $errors['role'] = $error;
}

$data['username'] = readInput('username');
$error = validateAdminUsername($data['username'], $type);
if ($error !== '') $errors['username'] = $error;

$data['password'] = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
$error = validatePassword($data['password']);
if ($error !== '') $errors['password'] = $error;

$data['confirm'] = is_string($_POST['confirm'] ?? null) ? $_POST['confirm'] : '';
$error = validateConfirm($data['confirm']);
if ($error !== '') $errors['confirm'] = $error;

// Keep text fields filled in when an error is shown.
$values = $data;
unset($values['password'], $values['confirm']);
if (isset($data['interests'])) $values['interests'] = explode(', ', $data['interests']);
if (isset($data['available_days'])) $values['available_days'] = explode(', ', $data['available_days']);

// Hotel details
if ($type === 'hotel_managers') {
    $date = explode('-', $data['dob']);
    if (count($date) != 3 || !checkdate((int)$date[1], (int)$date[2], (int)$date[0]) ||
        !preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D', $data['dob'])) {
        $errors['dob'] = 'Enter a valid birth date.';
    } else {
        date_default_timezone_set('Asia/Dhaka');
        $age = date('Y') - $date[0];
        if (date('m-d') < $date[1] . '-' . $date[2]) $age--;
        if ($age < 18 || $age > 120) $errors['dob'] = 'Age must be 18 to 120.';
    }
    if ($data['website'] !== '' && (!filter_var($data['website'],FILTER_VALIDATE_URL) || !preg_match('~^https?://~i',$data['website'])))
        $errors['website'] = 'Enter a full HTTP or HTTPS address.';
    if (strlen($data['name']) < 3) $errors['name'] = 'Enter at least 3 characters.';
    if (strlen($data['hotel_name']) < 2) $errors['hotel_name'] = 'Enter at least 2 characters.';
    if (strlen($data['address']) < 10) $errors['address'] = 'Enter at least 10 characters.';
    if (strlen($data['city']) < 2) $errors['city'] = 'Enter at least 2 characters.';
}
if ($type === 'tourists') {
    if (!preg_match('/^\+?[0-9]{7,15}$/D', $data['emergency_phone'])) {
        $errors['emergency_phone'] = 'Use 7 to 15 digits with an optional +.';
    }
    if (ltrim($data['phone'],'+') === ltrim($data['emergency_phone'],'+'))
        $errors['emergency_phone'] = 'Provide a different emergency number.';
    $data['document_type'] = $data['travel_document'] = null;
    $file = $_FILES['travel_document'] ?? [];
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2097152 || !is_uploaded_file($file['tmp_name'])) {
            $errors['travel_document'] = 'Choose a file up to 2 MB.';
        } else {
            $mime = mime_content_type($file['tmp_name']);
            if (in_array($mime,['image/jpeg','image/png','application/pdf'],true)) {
                $data['document_type'] = $mime;
                $data['travel_document'] = file_get_contents($file['tmp_name']);
                if ($data['travel_document'] === false) $errors['travel_document'] = 'Upload failed.';
            } else $errors['travel_document'] = 'Choose a JPG, PNG or PDF.';
        }
    }
}

if ($data['password'] !== $data['confirm']) {
    $errors['confirm'] = 'Passwords must match.';
}
// Recheck on submission even when JavaScript is disabled.
if (!$errors) {
    $id = $original['id'];
    if ($db->usernameExists($type, $data['username'], $id)) {
        $errors['username'] = 'Username already exists.';
    }
    if ($db->emailExists($type, $data['email'], $id)) {
        $errors['email'] = 'Email address already exists.';
    }
    if ($type === 'admins' && $db->adminIDExists($data['admin_code'], $id)) {
        $errors['admin_code'] = 'Admin ID already exists.';
    }
    if ($type === 'tour_managers' && $db->managerIDExists($data['manager_id'], $id)) {
        $errors['manager_id'] = 'Tour Manager ID already exists.';
    }
}

if ($errors) return;

// All checks passed. Save the account.

$saved = $db->updateAccount($type, $original['id'], $data);
$_SESSION['managed'] = $saved ? 'Updated account for ' . $data['username'] . '.' : 'Account no longer exists.';
header('Location: ' . $listUrl, true, 303);
exit;
