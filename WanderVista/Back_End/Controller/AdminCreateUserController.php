<?php

session_start();
if (empty($_SESSION['wandervista_admin']['id'])) {
    header('Location: AdminLogin.php');
    exit;
}

$LoginMessage = $_SESSION['wandervista_admin_login_success'] ?? '';
unset($_SESSION['wandervista_admin_login_success']);

$errors = [];
$createdRole = '';

$form = [];
foreach ([
    'AccountStatus', 'AssignedRole', 'Confirm', 'HMAddress',
    'HMHotelName', 'HMLicense', 'HMRooms', 'HMStars', 'NewUserName',
    'Notes', 'TMExperience', 'TMLicense', 'TMMaxTours', 'TMSpecialization',
    'TouristBudget', 'TouristDestination', 'TouristMembership', 'TouristStyle',
    'UserAddress', 'UserDOB', 'UserEmail', 'UserEmergency', 'UserFullName',
    'UserGender', 'UserNationality', 'UserPhone'
] as $field) {
    $value = $_POST[$field] ?? '';
    $form[$field] = is_string($value) ? trim($value) : '';
}
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    return;
}

function adminChoice(string $value, array $choices): bool
{
    return in_array($value, $choices, true);
}

function adminChoices(string $field, array $choices): bool
{
    $selected = $_POST[$field] ?? [];
    return is_array($selected) && $selected
        && count(array_filter($selected, static function ($value) use ($choices) {
            return in_array($value, $choices, true);
        })) === count($selected);
}

function adminNumberInRange(string $value, int $min, int $max): bool
{
    return is_numeric($value) && (float) $value === (float) (int) $value
        && $value >= $min && $value <= $max;
}

function adminValidPhone(string $number): bool
{
    $digits = preg_replace('/[^0-9]/', '', $number);
    return preg_match('/\A\+?[0-9\s()-]+\z/', $number)
        && strlen($digits) >= 7 && strlen($digits) <= 15;
}

$role = $form['AssignedRole'];
$password = $_POST['TempPassword'] ?? '';
$password = is_string($password) ? $password : '';
$confirmPassword = $_POST['ConfirmTemp'] ?? '';
$validPassword = strlen($password) >= 8 && strlen($password) <= 72
        && strpos($password, "\0") === false
        && preg_match('/[A-Z]/', $password) && preg_match('/[a-z]/', $password)
        && preg_match('/[0-9]/', $password);
$dateText = $form['UserDOB'];
$date = preg_match('~\A[0-9]{4}-[0-9]{2}-[0-9]{2}\z~', $dateText)
    ? DateTimeImmutable::createFromFormat('!Y-m-d', $dateText) : false;
$emergency = $form['UserEmergency'];

$checks = [
    'NameError' => [strlen($form['UserFullName']) >= 2, "Enter the user's full name."],
    'EmailError' => [filter_var($form['UserEmail'], FILTER_VALIDATE_EMAIL), 'Enter a valid email address.'],
    'PhoneError' => [adminValidPhone($form['UserPhone']), 'Enter a valid phone number.'],
    'GenderError' => [adminChoice($form['UserGender'], ['Female', 'Male', 'Other']), 'Select a gender.'],
    'NationalityError' => [adminChoice($form['UserNationality'], [
        'Bangladeshi', 'Indian', 'Nepalese', 'Pakistani', 'Sri Lankan', 'American',
        'British', 'Canadian', 'Australian', 'Other'
    ]), 'Select a nationality.'],
    'DOBError' => [$date && $date->format('Y-m-d') === $dateText
        && $date <= new DateTimeImmutable('today'), 'Enter a valid date of birth that is not in the future.'],
    'AddressError' => [strlen($form['UserAddress']) >= 5, 'Enter a complete home address.'],
    'EmergencyError' => [$emergency === '' || adminValidPhone($emergency), 'Enter a valid emergency contact number.'],
    'RoleError' => [in_array($role, ['Tourist', 'Tour Manager', 'Hotel Manager'], true), 'Select an account type.'],
    'UserNameError' => [preg_match('/\A[A-Za-z0-9_]{4,15}\z/', $form['NewUserName']), 'Use 4-15 letters, numbers, or underscores.'],
    'PasswordError' => [$validPassword, 'Use 8+ characters with uppercase, lowercase, and a number, up to 72 bytes.'],
    'ConfirmError' => [$password !== '' && $password === $confirmPassword, 'Passwords do not match.'],
    'StatusError' => [adminChoice($form['AccountStatus'], ['Active', 'Pending', 'Suspended']), 'Select an account status.'],
    'NotesError' => [strlen($form['Notes']) <= 200, 'Keep the account note within 200 bytes.'],
    'ConfirmBoxError' => [$form['Confirm'] === 'on', 'Confirm that the details are correct.']
];

switch ($role) {
    case 'Tourist':
        $checks += [
            'TouristDestinationError' => [adminChoice($form['TouristDestination'], ['Beach', 'Hills', 'City', 'Heritage', 'Wildlife']), 'Select a preferred destination.'],
            'TouristStyleError' => [adminChoice($form['TouristStyle'], ['Solo', 'Family', 'Group']), 'Select a travel style.'],
            'TouristBudgetError' => [adminChoice($form['TouristBudget'], ['Budget', 'Mid-range', 'Premium']), 'Select a typical travel budget.']
        ];
        break;
    case 'Tour Manager':
        $checks += [
            'TMSpecializationError' => [adminChoice($form['TMSpecialization'], ['Adventure', 'Cultural', 'Beach', 'Wildlife']), 'Select a tour specialization.'],
            'TMExperienceError' => [adminNumberInRange($form['TMExperience'], 0, 50), 'Enter 0 to 50 years of experience.'],
            'TMLicenseError' => [strlen($form['TMLicense']) >= 4, 'Enter a valid license number.'],
            'TMLanguageError' => [adminChoices('TMLanguage', ['Bangla', 'English', 'Hindi']), 'Select at least one language.'],
            'TMMaxToursError' => [adminNumberInRange($form['TMMaxTours'], 1, 20), 'Enter a number from 1 to 20.']
        ];
        break;
    case 'Hotel Manager':
        $checks += [
            'HMHotelNameError' => [strlen($form['HMHotelName']) >= 2, 'Enter the hotel name.'],
            'HMAddressError' => [strlen($form['HMAddress']) >= 5, "Enter the hotel's location."],
            'HMStarsError' => [adminChoice($form['HMStars'], ['1', '2', '3', '4', '5']), "Select the hotel's rating."],
            'HMRoomsError' => [adminNumberInRange($form['HMRooms'], 1, 500), 'Enter a room capacity from 1 to 500.'],
            'HMLicenseError' => [strlen($form['HMLicense']) >= 4, 'Enter a valid license number.'],
            'HMFacilityError' => [adminChoices('HMFacility', ['WiFi', 'Pool', 'Parking', 'Restaurant', 'Spa']), 'Select at least one facility.']
        ];
        break;
}

foreach ($checks as $errorId => [$valid, $message]) {
    if (!$valid) {
        $errors[$errorId] = $message;
    }
}

if ($errors) {
    $errors['ResultError'] = 'Please correct the highlighted fields.';
} else {
    $createdRole = $role === 'Tourist' ? 'Traveler' : $role;
}
