<?php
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

// Registration, Create User, Update User and My Account share these AJAX checks.
// Only fixed messages are sent back to the page.
function showAvailability($label, $taken, $unchanged)
{
    if ($taken) {
        echo $label . ' already exists.';
    } else {
        header('X-Available: yes');
        if ($unchanged) {
            echo $label . ' unchanged.';
        } else {
            echo $label . ' available.';
        }
    }
}

// A request checks one field. exit stops it before the normal form submission.
function checkAdminField($type, $db = null, $original = [])
{
    header('Content-Type: text/plain; charset=UTF-8');
    $id = $original['id'] ?? 0;

    try {
        if ($db === null) {
            $db = new AdminDatabase();
        }

        if (isset($_POST['checkUser'])) {
            $username = $_POST['username'] ?? '';
            if (!is_string($username)) exit('Invalid value.');
            $username = trim($username);
            $error = validateAdminUsername($username, $type);
            if ($error !== '') exit($error);
            $taken = $db->usernameExists($type, $username, $id);
            $unchanged = ($original['username'] ?? '') === $username;
            showAvailability('Username', $taken, $unchanged);
            exit;
        }

        if (isset($_POST['checkEmail'])) {
            $email = $_POST['email'] ?? '';
            if (!is_string($email)) exit('Invalid value.');
            $email = trim($email);
            if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                exit('Enter a valid email address.');
            }
            $taken = $db->emailExists($type, $email, $id);
            $unchanged = ($original['email'] ?? '') === $email;
            showAvailability('Email address', $taken, $unchanged);
            exit;
        }

        if (isset($_POST['checkAdminID'])) {
            if ($type !== 'admins') exit('Invalid account type.');
            $admin_code = $_POST['admin_code'] ?? '';
            if (!is_string($admin_code)) exit('Invalid value.');
            $admin_code = trim($admin_code);
            if (!preg_match('/^ADM-[0-9]{4}$/D', $admin_code)) {
                exit('Use the format ADM-1234.');
            }
            $taken = $db->adminIDExists($admin_code, $id);
            $unchanged = ($original['admin_code'] ?? '') === $admin_code;
            showAvailability('Admin ID', $taken, $unchanged);
            exit;
        }

        if (isset($_POST['checkManagerID'])) {
            if ($type !== 'tour_managers') exit('Invalid account type.');
            $manager_id = $_POST['manager_id'] ?? '';
            if (!is_string($manager_id)) exit('Invalid value.');
            $manager_id = trim($manager_id);
            if ($manager_id === '' || strlen($manager_id) > 64 || strpos($manager_id, chr(0)) !== false) {
                exit('Enter a valid manager ID up to 64 bytes.');
            }
            $taken = $db->managerIDExists($manager_id, $id);
            $unchanged = ($original['manager_id'] ?? '') === $manager_id;
            showAvailability('Tour Manager ID', $taken, $unchanged);
            exit;
        }
        http_response_code(400);
        exit('Unknown check.');
    } catch (Throwable $e) {
        http_response_code(503);
        exit('Availability check unavailable.');
    }
}
