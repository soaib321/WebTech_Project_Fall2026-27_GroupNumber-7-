<?php
if (!isset($token, $type, $db)) exit;
require_once __DIR__ . '/AdminUsername.php';
// AJAX checks finish here. A normal Submit continues below.
if (isset($_POST['checkUser']) || isset($_POST['checkEmail']) ||
    isset($_POST['checkAdminID']) || isset($_POST['checkManagerID'])) {
    if (!is_string($_POST['token'] ?? null) || !hash_equals($token, $_POST['token'])) {
        http_response_code(403);
        exit('Form expired.');
    }
    checkAdminField($type, $db, $original);
}

function readField($key, $max, $optional = false)
{
    global $data, $errors, $values;
    $raw = $_POST[$key] ?? '';
    $value = is_string($raw) ? $raw : '';
    if ($key !== 'password' && $key !== 'confirm') {
        $value = trim($value);
        $values[$key] = $value;
    }
    $data[$key] = $value;
    if ($value === '' && !$optional) $errors[$key] = 'This field is required.';
    elseif (strlen($value) > $max || strpos($value, chr(0)) !== false)
        $errors[$key] = "Use up to $max bytes of valid text.";
}

function readNumber($key, $min, $max)
{
    global $data, $errors;
    readField($key, 10);
    if (!ctype_digit($data[$key]) || $data[$key] < $min || $data[$key] > $max)
        $errors[$key] = "Enter a whole number from $min to $max.";
}

function readChoice($key, $options)
{
    global $data, $errors;
    readField($key, 100);
    if (!in_array($data[$key], $options, true)) $errors[$key] = 'Choose a listed option.';
}

function readChecks($key, $options)
{
    global $data, $errors, $values;
    $raw = $_POST[$key] ?? [];
    $values[$key] = [];
    foreach ($options as $option) {
        if (is_array($raw) && in_array($option, $raw, true)) $values[$key][] = $option;
    }
    if (!$values[$key] || count($values[$key]) !== count($raw)) $errors[$key] = 'Choose at least one valid option.';
    $data[$key] = implode(', ', $values[$key]);
}

$errors = $values = $data = [];
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $values = $original;
    foreach (['interests','available_days'] as $field) {
        if (isset($values[$field])) $values[$field] = array_map('trim', explode(',', $values[$field]));
    }
    return;
}
if (!is_string($_POST['token'] ?? null) || !hash_equals($token, $_POST['token'])) {
    $errors['form'] = 'The form expired or the upload was too large. Please try again.';
    return;
}

readField('name', 150);
readField('email', 254);
readField('phone', 32);
if ($type !== 'admins') {
    readChoice('gender', ['Male','Female','Other']);
    readChoice('status', ['Active','Pending','Suspended']);
}
if ($type === 'tourists' || $type === 'tour_managers') {
    readNumber('age', $type === 'tourists' ? 0 : 18,120);
}
if ($type === 'tourists') {
    readField('nationality', 50);
    readField('destination', 60);
    readField('address', 65535);
    readField('emergency_phone', 32);
    readChecks('interests', ['Adventure','Beach','Mountains','Nature']);
}
if ($type === 'tour_managers') {
    readField('manager_id', 64);
    readNumber('experience', 0,120);
    readField('specialty', 50);
    readField('location', 150);
    readChecks('available_days', ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday']);
}
if ($type === 'hotel_managers') {
    readField('dob', 10);
    readField('hotel_name', 150);
    readChoice('hotel_type', ['Hotel','Resort','Guest House','Boutique Hotel']);
    readField('address', 65535);
    readField('city', 100);
    readNumber('rooms', 1,10000);
    readField('website', 65535, true);
    readChoice('position', ['General Manager','Assistant Manager','Hotel Manager','Operations Manager']);
    readNumber('experience', 0,40);
    readField('license', 30);
    readField('business_reg', 30);
}
if ($type === 'admins') {
    readField('admin_code', 8);
    readChoice('role', ['Super Admin','Tour Operations Admin','Hotel & Booking Admin']);
}
readField('username', 15);
readField('password', 72);
readField('confirm', 72);

if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email address.';
$usernameError = validateAdminUsername($data['username'], $type);
if ($usernameError !== '') $errors['username'] = $usernameError;

// Each account type has its own phone rule.
if ($type === 'admins') {
    if (!preg_match('/^[0-9]{11}$/D', $data['phone'])) {
        $errors['phone'] = 'Enter 11 digits.';
    }
    if (!preg_match('/^ADM-[0-9]{4}$/D', $data['admin_code'])) {
        $errors['admin_code'] = 'Use the format ADM-1234.';
    }
} elseif ($type === 'hotel_managers') {
    if (!preg_match('/^01[3-9][0-9]{8}$/D', $data['phone'])) {
        $errors['phone'] = 'Enter an 11-digit Bangladeshi mobile number.';
    }
} else {
    if (!preg_match('/^\+?[0-9]{7,15}$/D', $data['phone'])) {
        $errors['phone'] = 'Use 7 to 15 digits with an optional +.';
    }
}

if ($type === 'hotel_managers') {
    if (!preg_match('/^HL[0-9]{6}$/D', $data['license'])) {
        $errors['license'] = 'Use the format HL123456.';
    }
    if (!preg_match('/^BR[0-9]{6}$/D', $data['business_reg'])) {
        $errors['business_reg'] = 'Use the format BR123456.';
    }
    $dob = isset($errors['dob']) ? false : DateTimeImmutable::createFromFormat('!Y-m-d', $data['dob'], new DateTimeZone('Asia/Dhaka'));
    $today = new DateTimeImmutable('today', new DateTimeZone('Asia/Dhaka'));
    if (!$dob || $dob->format('Y-m-d') !== $data['dob'] || $dob > $today || $dob->diff($today)->y < 18 || $dob->diff($today)->y > 120)
        $errors['dob'] = 'Enter a birth date for an age of 18–120.';
    if ($data['website'] !== '' && (!filter_var($data['website'],FILTER_VALIDATE_URL) || !preg_match('~^https?://~i',$data['website'])))
        $errors['website'] = 'Enter a full HTTP or HTTPS address.';
    foreach (['name'=>3,'hotel_name'=>2,'address'=>10,'city'=>2] as $key=>$min)
        if (strlen($data[$key]) < $min) $errors[$key] = "Enter at least $min characters.";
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
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
            if (in_array($mime,['image/jpeg','image/png','application/pdf'],true)) {
                $data['document_type'] = $mime;
                $data['travel_document'] = file_get_contents($file['tmp_name']);
                if ($data['travel_document'] === false) $errors['travel_document'] = 'Upload failed.';
            } else $errors['travel_document'] = 'Choose a JPG, PNG or PDF.';
        }
    }
}
// On Update, leave both password fields empty to keep the existing password.
if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9]).{8,72}$/D', $data['password'])) {
    $errors['password'] = 'Use 8–72 bytes with uppercase, lowercase and a digit.';
}
if ($data['password'] !== $data['confirm']) $errors['confirm'] = 'Passwords must match.';
if ($editing && $data['password'] === '' && $data['confirm'] === '') {
    unset($errors['password'], $errors['confirm']);
}

// Recheck on submission even when JavaScript is disabled.
if (!$errors) {
    try {
        $id = $original['id'] ?? 0;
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
    } catch (Throwable $e) {
        $errors['form'] = 'Could not verify account details. Please try again.';
    }
}
