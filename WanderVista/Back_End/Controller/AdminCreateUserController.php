<?php
require_once __DIR__ . '/AdminManageUserController.php';
[$db,$tabs,$type,$adminId] = adminAccess();
$editing = isset($_GET['edit']);
$original = $editing ? accountTarget($db,$type,$_GET['edit'],$adminId) : [];
$token = accountToken($editing ? 'update' : 'create',$type,$original['id'] ?? 0);
$listUrl = 'AdminManageUser.php?' . http_build_query([
    'type'=>$type, 'q'=>is_string($_GET['q'] ?? null) ? $_GET['q'] : '',
    'page'=>(int)($_GET['page'] ?? 1)
]);
$notice = $_SESSION['created'] ?? $_SESSION['wandervista_admin_login_success'] ?? '';
unset($_SESSION['created'], $_SESSION['wandervista_admin_login_success']);
// Each field defines its label, control and length, range or allowed choices.
$contact = [
    'name'=>['Full name','text',150],
    'email'=>['Email address','email',254],
    'phone'=>['Phone number','tel',32]
];
if ($type !== 'admins') {
    $contact['gender'] = ['Gender','select',['Male','Female','Other']];
    if ($type === 'hotel_managers') {
        $contact['dob'] = ['Date of birth','date',10];
    } else {
        $contact['age'] = ['Age','number',[$type === 'tourists' ? 0 : 18,120]];
    }
}
$details = [
    'tourists'=>['Travel details', [
        'nationality'=>['Nationality','text',50],
        'destination'=>['Destination','text',60],
        'address'=>['Home address','text',65535],
        'emergency_phone'=>['Emergency phone','tel',32],
        'interests'=>['Interests','checks',['Adventure','Beach','Mountains','Nature']],
        'travel_document'=>['Travel document (optional, PDF, JPG or PNG up to 2 MB)','file',0]
    ]],
    'tour_managers'=>['Tour assignments', [
        'manager_id'=>['Manager ID','text',64],
        'experience'=>['Years of experience','number',[0,120]],
        'specialty'=>['Tour specialty','text',50],
        'location'=>['Base location','text',150],
        'available_days'=>['Available days','checks',['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday']]
    ]],
    'hotel_managers'=>['Hotel details', [
        'hotel_name'=>['Hotel name','text',150],
        'hotel_type'=>['Hotel type','select',['Hotel','Resort','Guest House','Boutique Hotel']],
        'address'=>['Hotel address','text',65535],
        'city'=>['City','text',100],
        'rooms'=>['Number of rooms','number',[1,10000]],
        'website'=>['Website (optional)','url',65535],
        'position'=>['Position','select',['General Manager','Assistant Manager','Hotel Manager','Operations Manager']],
        'experience'=>['Years of experience','number',[0,40]],
        'license'=>['License (HL123456)','text',30],
        'business_reg'=>['Business registration (BR123456)','text',30]
    ]],
    'admins'=>['Admin access', [
        'admin_code'=>['Admin ID (ADM-1234)','text',8],
        'role'=>['Admin role','select',['Super Admin','Tour Operations Admin','Hotel & Booking Admin']]
    ]]
];
$access = ['username'=>['Username','text',15]];
if ($type !== 'admins') {
    $access['status'] = ['Account status','select',['Active','Pending','Suspended']];
}
$access['password'] = ['Password','password',72];
$access['confirm'] = ['Confirm password','password',72];
[$title,$specific] = $details[$type];
$sections = ['Contact details'=>$contact, $title=>$specific, 'Sign-in details'=>$access];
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

foreach ($contact + $specific + $access as $key => [$label,$control,$rule]) {
    if ($control === 'file') continue;
    $raw = $_POST[$key] ?? '';
    if ($control === 'checks') {
        $selected = is_array($raw) ? array_values(array_filter($rule, function ($item) use ($raw) {
            return in_array($item,$raw,true);
        })) : [];
        if (!$selected || count($selected) !== count($raw)) $errors[$key] = 'Choose at least one valid option.';
        $values[$key] = $selected;
        $data[$key] = implode(', ', $selected);
        continue;
    }
    $v = is_string($raw) ? $raw : '';
    if ($control !== 'password') $values[$key] = $v = trim($v);
    $data[$key] = $v;
    if ($v === '' && $key !== 'website') {
        $errors[$key] = 'This field is required.';
    } elseif ($control === 'select') {
        if (!in_array($v,$rule,true)) $errors[$key] = 'Choose a listed option.';
    } elseif ($control === 'number') {
        if (!preg_match('/^[0-9]+$/D',$v) || $v < $rule[0] || $v > $rule[1])
            $errors[$key] = "Enter a whole number from $rule[0] to $rule[1].";
    } elseif (strlen($v) > $rule || strpos($v, chr(0)) !== false) {
        $errors[$key] = "Use up to $rule bytes of valid text.";
    }
}
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email address.';
$patterns = [
    'phone'=>['/^\+?[0-9]{7,15}$/D','Use 7 to 15 digits with an optional +.'],
    'username'=>['/^[A-Za-z0-9_]{4,15}$/D','Use 4–15 letters, digits or underscores.'],
    'password'=>['/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9]).{8,72}$/D','Use 8–72 bytes with uppercase, lowercase and a digit.']
];
if ($type === 'admins') {
    $patterns['admin_code'] = ['/^ADM-[0-9]{4}$/D','Use the format ADM-1234.'];
    $patterns['phone'] = ['/^[0-9]{11}$/D','Enter 11 digits.'];
}
if ($type === 'hotel_managers') {
    $patterns['phone'] = ['/^01[3-9][0-9]{8}$/D','Enter an 11-digit Bangladeshi mobile number.'];
    $patterns['username'] = ['/^[A-Za-z][A-Za-z0-9_]{3,14}$/D','Use 4–15 characters starting with a letter.'];
    $patterns['license'] = ['/^HL[0-9]{6}$/D','Use the format HL123456.'];
    $patterns['business_reg'] = ['/^BR[0-9]{6}$/D','Use the format BR123456.'];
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
    $patterns['emergency_phone'] = $patterns['phone'];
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
foreach ($patterns as $key=>[$pattern,$message])
    if (!preg_match($pattern,$data[$key])) $errors[$key] = $message;
if ($data['password'] !== $data['confirm']) $errors['confirm'] = 'Passwords must match.';
if ($editing && $data['password'] === '' && $data['confirm'] === '') {
    unset($errors['password'], $errors['confirm']);
}
if ($errors) return;

try {
    if ($editing) {
        $saved = $db->updateAccount($type, $original['id'], $data);
        $_SESSION['managed'] = $saved ? 'Updated account for ' . $data['username'] . '.' : 'Account no longer exists.';
        header('Location: ' . $listUrl, true, 303);
        exit;
    }
    $db->insertAccount($type, $data);
    $_SESSION['created'] = $tabs[$type] . ' account created for ' . $data['username'] . '.';
    header('Location: AdminCreateUser.php?type=' . $type, true, 303);
    exit;
} catch (Throwable $e) {
    $errors['form'] = $e->getCode() === 1062
        ? 'That username, email or unique ID is already registered for this account type.'
        : 'Account could not be saved. Check the database connection and tables.';
}
